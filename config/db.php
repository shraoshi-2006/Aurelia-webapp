<?php
/**
 * Aurelia Hotel & Restaurant - Shared MySQL PDO Connection Helper
 *
 * Loads private credentials from config/db.local.php (gitignored) or AURELIA_DB_*
 * environment variables without storing any secrets in version control.
 */

declare(strict_types=1);

if (!function_exists('aurelia_load_db_config')) {
  /**
   * Load MySQL connection settings from db.local.php or environment variables.
   *
   * @return array{host:string,port:int,name:string,user:string,pass:string,charset:string}
   */
  function aurelia_load_db_config(): array
  {
    $localFile = __DIR__ . '/db.local.php';
    $cfg = [];

    if (is_file($localFile)) {
      $loaded = require $localFile;
      if (is_array($loaded)) {
        $cfg = $loaded;
      }
    }

    $host = (string)($cfg['host'] ?? (getenv('AURELIA_DB_HOST') ?: ''));
    $port = (int)($cfg['port'] ?? (getenv('AURELIA_DB_PORT') ?: 3306));
    $name = (string)($cfg['name'] ?? (getenv('AURELIA_DB_NAME') ?: ''));
    $user = (string)($cfg['user'] ?? (getenv('AURELIA_DB_USER') ?: ''));
    $pass = (string)($cfg['pass'] ?? (getenv('AURELIA_DB_PASS') ?: ''));
    $charset = (string)($cfg['charset'] ?? 'utf8mb4');

    if ($host === '' || $name === '' || $user === '') {
      throw new RuntimeException('Database configuration missing. Create config/db.local.php from config/db.local.example.php.');
    }

    if ($pass === 'YOUR_INFINITYFREE_MYSQL_PASSWORD') {
      throw new RuntimeException('Database password placeholder has not been replaced in config/db.local.php.');
    }

    return [
      'host' => $host,
      'port' => $port > 0 ? $port : 3306,
      'name' => $name,
      'user' => $user,
      'pass' => $pass,
      'charset' => $charset !== '' ? $charset : 'utf8mb4',
    ];
  }
}

if (!function_exists('aurelia_get_db')) {
  /**
   * Return a shared PDO instance connected to InfinityFree MySQL.
   */
  function aurelia_get_db(): PDO
  {
    static $pdo = null;
    if ($pdo instanceof PDO) {
      return $pdo;
    }

    if (!class_exists('PDO') || !in_array('mysql', PDO::getAvailableDrivers(), true)) {
      throw new RuntimeException('PHP PDO MySQL driver is not enabled on this server.');
    }

    $cfg = aurelia_load_db_config();
    $dsn = sprintf(
      'mysql:host=%s;port=%d;dbname=%s;charset=%s',
      $cfg['host'],
      $cfg['port'],
      $cfg['name'],
      $cfg['charset']
    );

    $pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
  }
}

if (!function_exists('aurelia_json_response')) {
  /**
   * Send a JSON HTTP response cleanly and terminate.
   */
  function aurelia_json_response(int $statusCode, array $payload): void
  {
    if (!headers_sent()) {
      http_response_code($statusCode);
      header('Content-Type: application/json; charset=UTF-8');
      header('Cache-Control: no-cache, no-store, must-revalidate');
    }
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
  }
}
