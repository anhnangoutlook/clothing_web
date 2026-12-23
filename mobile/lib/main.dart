import 'dart:async';
import 'package:flutter/material.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';

import 'services/api_client.dart';
import 'services/offline_sync_service.dart';

void main() {
  runApp(const KakaShopApp());
}

class KakaShopApp extends StatelessWidget {
  const KakaShopApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'KAKASHOP',
      theme: ThemeData(colorSchemeSeed: Colors.deepOrange, useMaterial3: true),
      home: const StorefrontPage(),
    );
  }
}

class StorefrontPage extends StatefulWidget {
  const StorefrontPage({super.key});

  @override
  State<StorefrontPage> createState() => _StorefrontPageState();
}

class _StorefrontPageState extends State<StorefrontPage> {
  final _baseUrlController = TextEditingController(
    text: const String.fromEnvironment('API_BASE_URL'),
  );
  final _emailController = TextEditingController();
  final _passwordController = TextEditingController();
  final _storage = const FlutterSecureStorage();
  ApiClient? _api;
  OfflineSyncService? _sync;
  List<Map<String, dynamic>> _products = [];
  String? _error;
  bool _busy = false;
  bool _signedIn = false;

  @override
  void initState() {
    super.initState();
    unawaited(_restoreSession());
  }

  Future<void> _restoreSession() async {
    final savedBaseUrl = await _storage.read(key: 'api_base_url');
    if (_baseUrlController.text.trim().isEmpty && savedBaseUrl != null) {
      _baseUrlController.text = savedBaseUrl;
    }
    if (_baseUrlController.text.trim().isEmpty
        || await _storage.read(key: 'refresh_token') == null) {
      return;
    }

    final api = ApiClient(_baseUrlController.text.trim(), _storage);
    try {
      await api.restoreSession();
      await _storage.write(key: 'api_base_url', value: _baseUrlController.text.trim());
      final sync = OfflineSyncService(api);
      await sync.start();
      final products = await api.fetchProducts();
      if (!mounted) {
        await sync.dispose();
        api.close();
        return;
      }
      setState(() {
        _api = api;
        _sync = sync;
        _products = products;
        _signedIn = true;
      });
    } on Exception catch (exception) {
      api.close();
      if (mounted) {
        setState(() => _error = exception.toString());
      }
    }
  }

  @override
  void dispose() {
    _baseUrlController.dispose();
    _emailController.dispose();
    _passwordController.dispose();
    _sync?.dispose();
    _api?.close();
    super.dispose();
  }

  Future<void> _signIn() async {
    setState(() {
      _busy = true;
      _error = null;
    });
    ApiClient? api;
    try {
      api = ApiClient(_baseUrlController.text.trim(), _storage);
      await api.login(_emailController.text.trim(), _passwordController.text);
      await _storage.write(key: 'api_base_url', value: _baseUrlController.text.trim());
      final sync = OfflineSyncService(api);
      await sync.start();
      final products = await api.fetchProducts();
      if (!mounted) {
        await sync.dispose();
        api.close();
        return;
      }
      setState(() {
        _api = api;
        _sync = sync;
        _products = products;
        _signedIn = true;
      });
    } on Exception catch (exception) {
      api?.close();
      if (mounted) {
        setState(() => _error = exception.toString());
      }
    } finally {
      if (mounted) {
        setState(() => _busy = false);
      }
    }
  }

  Future<void> _refreshProducts() async {
    try {
      final products = await _api!.fetchProducts();
      if (mounted) {
        setState(() {
          _products = products;
          _error = null;
        });
      }
    } on Exception catch (exception) {
      if (mounted) {
        setState(() => _error = exception.toString());
      }
    }
  }

  Future<void> _queueIntent(
    Map<String, dynamic> product,
    String action,
  ) async {
    try {
      if (action == 'cart.add') {
        await _sync!.queueCartAdd(productId: product['id'] as int);
      } else {
        await _sync!.queueWishlistAdd(productId: product['id'] as int);
      }
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Saved locally. Sync will retry online.')),
        );
      }
    } on Exception catch (exception) {
      if (mounted) {
        setState(() => _error = exception.toString());
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (!_signedIn) {
      return Scaffold(
        appBar: AppBar(title: const Text('KAKASHOP')),
        body: ListView(
          padding: const EdgeInsets.all(24),
          children: [
            TextField(
              controller: _baseUrlController,
              keyboardType: TextInputType.url,
              decoration: const InputDecoration(
                labelText: 'Store API URL',
              ),
            ),
            TextField(
              controller: _emailController,
              keyboardType: TextInputType.emailAddress,
              decoration: const InputDecoration(labelText: 'Email'),
            ),
            TextField(
              controller: _passwordController,
              obscureText: true,
              decoration: const InputDecoration(labelText: 'Password'),
            ),
            const SizedBox(height: 16),
            FilledButton(
              onPressed: _busy ? null : _signIn,
              child: Text(_busy ? 'Signing in…' : 'Sign in'),
            ),
            if (_error != null) ...[
              const SizedBox(height: 16),
              Text(_error!, style: TextStyle(color: Theme.of(context).colorScheme.error)),
            ],
          ],
        ),
      );
    }

    return Scaffold(
      appBar: AppBar(
        title: const Text('KAKASHOP'),
        actions: [
          IconButton(onPressed: _refreshProducts, icon: const Icon(Icons.refresh)),
          IconButton(
            onPressed: () async {
              try {
                await _api?.logout();
              } on Exception catch (exception) {
                if (mounted) {
                  setState(() => _error = exception.toString());
                }
              } finally {
                await _storage.deleteAll();
                await _sync?.dispose();
                if (mounted) {
                  setState(() {
                    _signedIn = false;
                    _api = null;
                    _sync = null;
                  });
                }
              }
            },
            icon: const Icon(Icons.logout),
          ),
        ],
      ),
      body: Column(
        children: [
          if (_sync != null)
            StreamBuilder<SyncStatus>(
              stream: _sync!.status,
              initialData: _sync!.currentStatus,
              builder: (context, snapshot) => ListTile(
                dense: true,
                leading: Icon(
                  snapshot.data?.online == true ? Icons.cloud_done : Icons.cloud_off,
                ),
                title: Text(snapshot.data?.message ?? 'Sync ready'),
              ),
            ),
          if (_error != null)
            Padding(
              padding: const EdgeInsets.all(12),
              child: Text(
                _error!,
                style: TextStyle(color: Theme.of(context).colorScheme.error),
              ),
            ),
          Expanded(
            child: RefreshIndicator(
              onRefresh: _refreshProducts,
              child: ListView.builder(
                itemCount: _products.length,
                itemBuilder: (context, index) {
                  final product = _products[index];
                  final image = product['image'] as String?;
                  return ListTile(
                    leading: image == null
                        ? const Icon(Icons.checkroom)
                        : Image.network(image, width: 52, height: 64, fit: BoxFit.cover),
                    title: Text(product['name'] as String? ?? 'Product'),
                    subtitle: Text('\$${product['price']}'),
                    trailing: Wrap(
                      spacing: 4,
                      children: [
                        IconButton(
                          tooltip: 'Add to cart offline',
                          onPressed: () => _queueIntent(product, 'cart.add'),
                          icon: const Icon(Icons.add_shopping_cart),
                        ),
                        IconButton(
                          tooltip: 'Save to wishlist offline',
                          onPressed: () => _queueIntent(product, 'wishlist.add'),
                          icon: const Icon(Icons.favorite_border),
                        ),
                      ],
                    ),
                  );
                },
              ),
            ),
          ),
        ],
      ),
    );
  }
}
