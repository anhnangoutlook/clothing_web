import 'dart:async';

import 'package:connectivity_plus/connectivity_plus.dart';
import 'package:path/path.dart' as path;
import 'package:sqflite/sqflite.dart';
import 'package:uuid/uuid.dart';

import 'api_client.dart';

class SyncStatus {
  const SyncStatus({required this.online, required this.message});

  final bool online;
  final String message;
}

class OfflineSyncService {
  OfflineSyncService(this._api);

  final ApiClient _api;
  final Connectivity _connectivity = Connectivity();
  final Uuid _uuid = const Uuid();
  final StreamController<SyncStatus> _statusController =
      StreamController<SyncStatus>.broadcast();
  Database? _database;
  StreamSubscription<List<ConnectivityResult>>? _connectivitySubscription;
  Timer? _retryTimer;
  bool _syncing = false;
  SyncStatus _currentStatus = const SyncStatus(online: false, message: 'Starting offline sync');

  Stream<SyncStatus> get status => _statusController.stream;

  SyncStatus get currentStatus => _currentStatus;

  Future<void> start() async {
    await _openDatabase();
    final connectivity = await _connectivity.checkConnectivity();
    _updateStatus(connectivity.any((result) => result != ConnectivityResult.none));
    _connectivitySubscription = _connectivity.onConnectivityChanged.listen((results) {
      final online = results.any((result) => result != ConnectivityResult.none);
      _updateStatus(online);
      if (online) {
        unawaited(syncPending());
      }
    });
    if (_currentStatus.online) {
      unawaited(syncPending());
    }
  }

  Future<void> queueCartAdd({required int productId, int? variantId, int quantity = 1}) {
    return _enqueue('cart.add', productId, variantId, quantity);
  }

  Future<void> queueWishlistAdd({required int productId}) {
    return _enqueue('wishlist.add', productId, null, null);
  }

  Future<void> queueCartSet({required int productId, int? variantId, required int quantity}) {
    return _enqueue('cart.set', productId, variantId, quantity);
  }

  Future<void> queueCartRemove({required int productId, int? variantId}) {
    return _enqueue('cart.remove', productId, variantId, null);
  }

  Future<void> queueWishlistRemove({required int productId}) {
    return _enqueue('wishlist.remove', productId, null, null);
  }

  Future<void> syncPending() async {
    if (_syncing || !_currentStatus.online) {
      return;
    }
    _syncing = true;
    try {
      final database = await _openDatabase();
      final due = await database.query(
        'pending_operations',
        where: 'next_attempt_at <= ?',
        whereArgs: [DateTime.now().toUtc().toIso8601String()],
        orderBy: 'created_at, rowid',
        limit: 50,
      );
      if (due.isEmpty) {
        final pendingCount = Sqflite.firstIntValue(
          await database.rawQuery('SELECT COUNT(*) FROM pending_operations'),
        )!;
        _publish(SyncStatus(
          online: true,
          message: pendingCount == 0 ? 'All changes are synced' : 'Changes are waiting for retry',
        ));
        return;
      }

      final operations = due.map(_operationPayload).toList();
      final results = await _api.sync(operations);
      final syncedIds = results
          .where((result) => result['synced'] == true)
          .map((result) => result['operation_id'] as String)
          .toSet();
      await database.transaction((transaction) async {
        for (final operationId in syncedIds) {
          await transaction.delete(
            'pending_operations',
            where: 'operation_id = ?',
            whereArgs: [operationId],
          );
        }
      });
      _publish(SyncStatus(
        online: true,
        message: '${syncedIds.length} changes synced',
      ));
      if (due.length == 50) {
        _retryTimer?.cancel();
        _retryTimer = Timer(Duration.zero, () => unawaited(syncPending()));
      }
    } on Exception catch (exception) {
      await _scheduleRetry(exception);
    } finally {
      _syncing = false;
    }
  }

  Future<void> _enqueue(
    String type,
    int productId,
    int? variantId,
    int? quantity,
  ) async {
    final database = await _openDatabase();
    await database.insert('pending_operations', {
      'operation_id': _uuid.v4(),
      'type': type,
      'product_id': productId,
      'variant_id': variantId,
      'quantity': quantity,
      'attempt_count': 0,
      'next_attempt_at': DateTime.now().toUtc().toIso8601String(),
      'created_at': DateTime.now().toUtc().toIso8601String(),
      'last_error': null,
    });
    _publish(SyncStatus(
      online: _currentStatus.online,
      message: _currentStatus.online ? 'Change queued for sync' : 'Change saved offline',
    ));
    if (_currentStatus.online) {
      unawaited(syncPending());
    }
  }

  Map<String, dynamic> _operationPayload(Map<String, Object?> row) {
    return {
      'operation_id': row['operation_id'],
      'type': row['type'],
      'product_id': row['product_id'],
      if (row['variant_id'] != null) 'variant_id': row['variant_id'],
      if (row['quantity'] != null) 'quantity': row['quantity'],
    };
  }

  Future<void> _scheduleRetry(Exception exception) async {
    final database = await _openDatabase();
    final rows = await database.query('pending_operations', orderBy: 'created_at, rowid');
    var nextDelay = const Duration(minutes: 5);
    for (final row in rows) {
      final attempts = (row['attempt_count'] as int) + 1;
      final seconds = 2 * (1 << (attempts.clamp(1, 8) - 1));
      final cappedSeconds = seconds > 300 ? 300 : seconds;
      final retryAt = DateTime.now().toUtc().add(Duration(seconds: cappedSeconds));
      await database.update(
        'pending_operations',
        {
          'attempt_count': attempts,
          'next_attempt_at': retryAt.toIso8601String(),
          'last_error': exception.toString(),
        },
        where: 'operation_id = ?',
        whereArgs: [row['operation_id']],
      );
      if (cappedSeconds < nextDelay.inSeconds) {
        nextDelay = Duration(seconds: cappedSeconds);
      }
    }
    _publish(SyncStatus(online: _currentStatus.online, message: 'Sync retry scheduled: $exception'));
    _retryTimer?.cancel();
    _retryTimer = Timer(nextDelay, () => unawaited(syncPending()));
  }

  Future<Database> _openDatabase() async {
    if (_database != null) {
      return _database!;
    }
    final databaseDirectory = await getDatabasesPath();
    _database = await openDatabase(
      path.join(databaseDirectory, 'kakashop_offline.db'),
      version: 1,
      onCreate: (database, version) async {
        await database.execute('''
          CREATE TABLE pending_operations (
            operation_id TEXT PRIMARY KEY,
            type TEXT NOT NULL,
            product_id INTEGER NOT NULL,
            variant_id INTEGER,
            quantity INTEGER,
            attempt_count INTEGER NOT NULL DEFAULT 0,
            next_attempt_at TEXT NOT NULL,
            created_at TEXT NOT NULL,
            last_error TEXT
          )
        ''');
        await database.execute(
          'CREATE INDEX pending_operations_due_index ON pending_operations(next_attempt_at, created_at)',
        );
      },
    );
    return _database!;
  }

  void _updateStatus(bool online) {
    _publish(SyncStatus(
      online: online,
      message: online ? 'Online. Syncing pending changes' : 'Offline. Changes are saved on this device',
    ));
  }

  void _publish(SyncStatus status) {
    _currentStatus = status;
    if (!_statusController.isClosed) {
      _statusController.add(status);
    }
  }

  Future<void> dispose() async {
    _retryTimer?.cancel();
    await _connectivitySubscription?.cancel();
    await _database?.close();
    await _statusController.close();
  }
}
