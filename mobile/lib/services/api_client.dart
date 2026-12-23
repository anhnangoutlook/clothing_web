import 'dart:convert';

import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:http/http.dart' as http;

class ApiException implements Exception {
  const ApiException(this.statusCode, this.message);

  final int statusCode;
  final String message;

  @override
  String toString() => 'API request failed ($statusCode): $message';
}

class ApiClient {
  ApiClient(String baseUrl, this._storage) : _baseUri = Uri.parse(baseUrl);

  final Uri _baseUri;
  final FlutterSecureStorage _storage;
  final http.Client _client = http.Client();

  Future<void> login(String email, String password) async {
    final response = await _client.post(
      _uri('/api/auth/token'),
      headers: {'Accept': 'application/json', 'Content-Type': 'application/json'},
      body: jsonEncode({'email': email, 'password': password}),
    ).timeout(const Duration(seconds: 10));
    final body = _decode(response);
    if (response.statusCode < 200 || response.statusCode >= 300) {
      throw ApiException(response.statusCode, body['message']?.toString() ?? 'Sign in failed.');
    }
    final token = body['access_token'];
    if (token is! String || token.isEmpty) {
      throw const FormatException('The API did not return an access token.');
    }
    final refreshToken = body['refresh_token'];
    if (refreshToken is! String || refreshToken.isEmpty) {
      throw const FormatException('The API did not return a refresh token.');
    }
    await _storage.write(key: 'access_token', value: token);
    await _storage.write(key: 'refresh_token', value: refreshToken);
  }

  Future<bool> restoreSession() async {
    if (await _storage.read(key: 'refresh_token') == null) {
      return false;
    }
    await _refreshToken();
    return true;
  }

  Future<List<Map<String, dynamic>>> fetchProducts() async {
    final response = await _sendWithAuth((headers) => _client.get(
          _uri('/api/catalog/products'),
          headers: headers,
        ));
    final body = _decode(response);
    await _checkResponse(response, body);
    final data = body['data'];
    if (data is! List) {
      throw const FormatException('The product catalog response is invalid.');
    }
    return data.cast<Map<String, dynamic>>();
  }

  Future<List<Map<String, dynamic>>> sync(List<Map<String, dynamic>> operations) async {
    final response = await _sendWithAuth((headers) => _client.post(
          _uri('/api/sync'),
          headers: headers,
          body: jsonEncode({'operations': operations}),
        ));
    final body = _decode(response);
    await _checkResponse(response, body);
    final results = body['results'];
    if (results is! List) {
      throw const FormatException('The sync response is invalid.');
    }
    return results.cast<Map<String, dynamic>>();
  }

  Future<Map<String, String>> _headers() async {
    final token = await _storage.read(key: 'access_token');
    return {
      'Accept': 'application/json',
      'Content-Type': 'application/json',
      if (token != null) 'Authorization': 'Bearer $token',
    };
  }

  Uri _uri(String path) => _baseUri.resolve(path);

  Future<void> _clearTokens() async {
    await _storage.delete(key: 'access_token');
    await _storage.delete(key: 'refresh_token');
  }

  Future<void> logout() async {
    final refreshToken = await _storage.read(key: 'refresh_token');
    await _clearTokens();
    if (refreshToken != null) {
      final response = await _client.post(
        _uri('/api/auth/revoke'),
        headers: {'Accept': 'application/json', 'Content-Type': 'application/json'},
        body: jsonEncode({'refresh_token': refreshToken}),
      ).timeout(const Duration(seconds: 10));
      if (response.statusCode < 200 || response.statusCode >= 300) {
        throw ApiException(response.statusCode, 'The server could not revoke this session.');
      }
    }
  }

  Map<String, dynamic> _decode(http.Response response) {
    final decoded = jsonDecode(response.body);
    if (decoded is! Map<String, dynamic>) {
      throw const FormatException('The API returned an invalid response.');
    }
    return decoded;
  }

  Future<http.Response> _sendWithAuth(
    Future<http.Response> Function(Map<String, String> headers) send,
  ) async {
    var response = await send(await _headers()).timeout(const Duration(seconds: 10));
    if (response.statusCode == 401) {
      await _refreshToken();
      response = await send(await _headers()).timeout(const Duration(seconds: 10));
    }
    return response;
  }

  Future<void> _refreshToken() async {
    final refreshToken = await _storage.read(key: 'refresh_token');
    if (refreshToken == null) {
      await _clearTokens();
      throw const ApiException(401, 'Your session expired. Sign in again.');
    }

    final response = await _client.post(
      _uri('/api/auth/refresh'),
      headers: {'Accept': 'application/json', 'Content-Type': 'application/json'},
      body: jsonEncode({'refresh_token': refreshToken}),
    ).timeout(const Duration(seconds: 10));
    final body = _decode(response);
    if (response.statusCode < 200 || response.statusCode >= 300) {
      await _clearTokens();
      throw ApiException(response.statusCode, body['message']?.toString() ?? 'Session refresh failed.');
    }

    final accessToken = body['access_token'];
    final nextRefreshToken = body['refresh_token'];
    if (accessToken is! String || nextRefreshToken is! String) {
      await _clearTokens();
      throw const FormatException('The API returned invalid refreshed credentials.');
    }
    await _storage.write(key: 'access_token', value: accessToken);
    await _storage.write(key: 'refresh_token', value: nextRefreshToken);
  }

  Future<void> _checkResponse(http.Response response, Map<String, dynamic> body) async {
    if (response.statusCode == 401) {
      await _clearTokens();
    }
    if (response.statusCode < 200 || response.statusCode >= 300) {
      throw ApiException(response.statusCode, body['message']?.toString() ?? 'Request failed.');
    }
  }

  void close() {
    _client.close();
  }
}
