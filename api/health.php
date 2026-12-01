<?php
/**
 * Aurelia Hotel & Restaurant - Database Connection Health Check
 * Returns connectivity and table count without exposing credentials.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/db.php';

try {
  $pdo = aurelia_get_db();
  $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
  aurelia_json_response(200, [
    'ok' => true,
    'database' => 'connected',
    'tables_count' => count($tables),
    'tables' => $tables,
  ]);
} catch (RuntimeException $e) {
  aurelia_json_response(503, [
    'ok' => false,
    'database' => 'unconfigured',
    'message' => $e->getMessage(),
  ]);
} catch (Throwable $e) {
  aurelia_json_response(500, [
    'ok' => false,
    'database' => 'error',
    'message' => 'Failed to connect to MySQL database. Verify credentials in config/db.local.php.',
  ]);
}
