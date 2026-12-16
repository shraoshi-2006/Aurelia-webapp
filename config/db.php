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

if (!function_exists('aurelia_send_security_headers')) {
  /**
   * Emit baseline HTTP hardening headers when headers have not yet been sent.
   */
  function aurelia_send_security_headers(): void
  {
    if (!headers_sent()) {
      header('X-Content-Type-Options: nosniff');
      header('X-Frame-Options: SAMEORIGIN');
      header('Referrer-Policy: strict-origin-when-cross-origin');
      header('X-XSS-Protection: 0');
    }
  }
}

if (!function_exists('aurelia_is_https')) {
  /**
   * Detect whether the current HTTP request arrived over TLS (direct or proxied).
   */
  function aurelia_is_https(): bool
  {
    $https = strtolower((string)($_SERVER['HTTPS'] ?? ''));
    if ($https !== '' && $https !== 'off') {
      return true;
    }
    if ((int)($_SERVER['SERVER_PORT'] ?? 0) === 443) {
      return true;
    }
    if (strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https') {
      return true;
    }
    if (strtolower((string)($_SERVER['HTTP_X_FORWARDED_SSL'] ?? '')) === 'on') {
      return true;
    }
    return false;
  }
}

if (!function_exists('aurelia_get_client_ip')) {
  /**
   * Return normalized client IP address using REMOTE_ADDR to avoid spoofable proxy headers.
   */
  function aurelia_get_client_ip(): string
  {
    $ip = trim((string)($_SERVER['REMOTE_ADDR'] ?? ''));
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
  }
}

if (!function_exists('aurelia_read_limited_body')) {
  /**
   * Read php://input safely up to a strict byte limit to prevent payload-flood DoS.
   */
  function aurelia_read_limited_body(int $maxBytes = 1048576): string
  {
    $contentLength = (int)($_SERVER['CONTENT_LENGTH'] ?? 0);
    if ($contentLength > $maxBytes) {
      aurelia_json_response(413, [
        'success' => false,
        'error' => 'Request payload too large.',
        'message' => 'Request payload too large.',
      ]);
    }
    $raw = file_get_contents('php://input', false, null, 0, $maxBytes + 1);
    if (!is_string($raw)) {
      return '';
    }
    if (strlen($raw) > $maxBytes) {
      aurelia_json_response(413, [
        'success' => false,
        'error' => 'Request payload too large.',
        'message' => 'Request payload too large.',
      ]);
    }
    return $raw;
  }
}

if (!function_exists('aurelia_validate_same_origin')) {
  /**
   * Verify Origin/Referer host matches HTTP_HOST on state-changing requests (CSRF guard).
   */
  function aurelia_validate_same_origin(): void
  {
    $method = strtoupper((string)($_SERVER['REQUEST_METHOD'] ?? 'GET'));
    if (in_array($method, ['GET', 'HEAD', 'OPTIONS'], true)) {
      return;
    }

    $host = strtolower(trim((string)($_SERVER['HTTP_HOST'] ?? '')));
    if ($host === '') {
      return;
    }
    $hostOnly = explode(':', $host)[0];

    $origin = trim((string)($_SERVER['HTTP_ORIGIN'] ?? ''));
    if ($origin !== '') {
      $originHost = strtolower((string)(parse_url($origin, PHP_URL_HOST) ?? ''));
      if ($originHost === '' || $originHost !== $hostOnly) {
        aurelia_json_response(403, [
          'success' => false,
          'error' => 'Cross-origin request blocked.',
          'message' => 'Cross-origin request blocked.',
        ]);
      }
      return;
    }

    $referer = trim((string)($_SERVER['HTTP_REFERER'] ?? ''));
    if ($referer !== '') {
      $refHost = strtolower((string)(parse_url($referer, PHP_URL_HOST) ?? ''));
      if ($refHost === '' || $refHost !== $hostOnly) {
        aurelia_json_response(403, [
          'success' => false,
          'error' => 'Cross-origin request blocked.',
          'message' => 'Cross-origin request blocked.',
        ]);
      }
    }
  }
}

if (!function_exists('aurelia_extract_auth_token')) {
  /**
   * Extract session token strictly from HttpOnly cookie or Authorization Bearer header.
   */
  function aurelia_extract_auth_token(): string
  {
    $token = trim((string)($_COOKIE['aurelia_session'] ?? ''));
    if ($token === '') {
      $headers = function_exists('getallheaders') ? getallheaders() : [];
      $authHeader = (string)($_SERVER['HTTP_AUTHORIZATION']
        ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
        ?? ($headers['Authorization'] ?? $headers['authorization'] ?? ''));
      if (stripos($authHeader, 'Bearer ') === 0) {
        $token = trim(substr($authHeader, 7));
      }
    }
    if ($token === '' || !preg_match('/^[A-Za-z0-9_\-\.]{32,256}$/', $token)) {
      return '';
    }
    return $token;
  }
}

if (!function_exists('aurelia_current_auth_user')) {
  /**
   * Validate session token against MySQL sessions + users and return authenticated user or null.
   *
   * @return array<string,mixed>|null
   */
  function aurelia_current_auth_user(?PDO $pdo = null): ?array
  {
    static $cachedToken = null;
    static $cachedUser = null;

    $token = aurelia_extract_auth_token();
    if ($token === '') {
      return null;
    }
    if ($cachedToken === $token && $cachedUser !== null) {
      return $cachedUser;
    }

    $db = $pdo instanceof PDO ? $pdo : aurelia_get_db();
    aurelia_ensure_users_avatar_column($db);
    $stmt = $db->prepare(
      'SELECT s.token, s.expires_at, u.id, u.user_uid, u.name, u.username, u.email, u.role, u.avatar
       FROM sessions s
       JOIN users u ON s.user_id = u.id
       WHERE s.token = :token
       LIMIT 1'
    );
    $stmt->execute([':token' => $token]);
    $session = $stmt->fetch();

    $nowMs = (int)round(microtime(true) * 1000);
    if (!$session || (int)$session['expires_at'] < $nowMs) {
      if ($session) {
        $db->prepare('DELETE FROM sessions WHERE token = :token')->execute([':token' => $token]);
      }
      return null;
    }

    $avatarVal = isset($session['avatar']) ? trim((string)$session['avatar']) : '';
    $cachedToken = $token;
    $cachedUser = [
      'id'       => (string)$session['user_uid'],
      'db_id'    => (int)$session['id'],
      'name'     => (string)$session['name'],
      'username' => (string)($session['username'] ?? ''),
      'email'    => (string)$session['email'],
      'role'     => (string)$session['role'],
      'avatar'   => $avatarVal !== '' ? $avatarVal : null,
      'token'    => $token,
    ];
    return $cachedUser;
  }
}

if (!function_exists('aurelia_require_auth')) {
  /**
   * Enforce authenticated MySQL session + same-origin CSRF check on protected API endpoints.
   *
   * @param array<int,string> $allowedRoles
   * @return array<string,mixed>
   */
  function aurelia_require_auth(?PDO $pdo = null, array $allowedRoles = []): array
  {
    aurelia_send_security_headers();
    aurelia_validate_same_origin();

    $db = $pdo instanceof PDO ? $pdo : aurelia_get_db();
    $user = aurelia_current_auth_user($db);
    if ($user === null) {
      aurelia_json_response(401, [
        'success' => false,
        'authenticated' => false,
        'error' => 'Unauthorized. Please sign in to continue.',
        'message' => 'Unauthorized. Please sign in to continue.',
      ]);
    }

    if ($allowedRoles !== []) {
      $roleLower = strtolower(trim((string)($user['role'] ?? '')));
      $normalizedAllowed = array_map(static fn(string $r): string => strtolower(trim($r)), $allowedRoles);
      if (!in_array($roleLower, $normalizedAllowed, true)) {
        aurelia_json_response(403, [
          'success' => false,
          'error' => 'Forbidden. Insufficient permissions.',
          'message' => 'Forbidden. Insufficient permissions.',
        ]);
      }
    }

    $method = strtoupper((string)($_SERVER['REQUEST_METHOD'] ?? 'GET'));
    $clientIp = aurelia_get_client_ip();
    if (in_array($method, ['GET', 'HEAD'], true)) {
      aurelia_consume_rate_limit($db, 'api_read:' . $clientIp . ':' . (int)$user['db_id'], 180, 60);
    } else {
      aurelia_consume_rate_limit($db, 'api_write:' . $clientIp . ':' . (int)$user['db_id'], 60, 60);
    }

    return $user;
  }
}

if (!function_exists('aurelia_ensure_rate_limit_table')) {
  function aurelia_ensure_rate_limit_table(PDO $pdo): void
  {
    static $ensured = false;
    if ($ensured) {
      return;
    }
    $pdo->exec('
      CREATE TABLE IF NOT EXISTS auth_rate_limits (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        bucket_key VARCHAR(128) NOT NULL,
        attempts INT UNSIGNED NOT NULL DEFAULT 0,
        window_start INT UNSIGNED NOT NULL DEFAULT 0,
        locked_until INT UNSIGNED NOT NULL DEFAULT 0,
        UNIQUE KEY uq_rate_bucket (bucket_key),
        KEY idx_rate_window (window_start)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ');
    $ensured = true;
  }
}

if (!function_exists('aurelia_consume_rate_limit')) {
  /**
   * Atomically enforce and record a fixed-window rate limit hit (used for general API flood/DoS protection).
   */
  function aurelia_consume_rate_limit(PDO $pdo, string $bucketKey, int $maxAttempts, int $windowSeconds): void
  {
    aurelia_enforce_rate_limit($pdo, $bucketKey, $maxAttempts, $windowSeconds);
    aurelia_record_rate_limit_hit($pdo, $bucketKey, $windowSeconds, $maxAttempts);

    // Opportunistic cleanup of expired buckets (~2% of calls)
    if (random_int(1, 50) === 1) {
      $now = time();
      $cutoff = $now - 86400;
      $pdo->prepare('DELETE FROM auth_rate_limits WHERE window_start < :cutoff AND locked_until < :now')
        ->execute([':cutoff' => $cutoff, ':now' => $now]);
    }
  }
}

if (!function_exists('aurelia_enforce_rate_limit')) {
  /**
   * Block requests exceeding rate limit or currently in cooldown with HTTP 429.
   */
  function aurelia_enforce_rate_limit(PDO $pdo, string $bucketKey, int $maxAttempts, int $windowSeconds): void
  {
    aurelia_ensure_rate_limit_table($pdo);
    $hash = hash('sha256', $bucketKey);
    $now = time();

    $stmt = $pdo->prepare('SELECT attempts, window_start, locked_until FROM auth_rate_limits WHERE bucket_key = :k LIMIT 1');
    $stmt->execute([':k' => $hash]);
    $row = $stmt->fetch();
    if (!$row) {
      return;
    }

    $lockedUntil = (int)($row['locked_until'] ?? 0);
    $windowStart = (int)($row['window_start'] ?? 0);
    $attempts = (int)($row['attempts'] ?? 0);

    if ($lockedUntil > $now) {
      $retryAfter = max(1, $lockedUntil - $now);
      if (!headers_sent()) {
        header('Retry-After: ' . $retryAfter);
      }
      $mins = (int)ceil($retryAfter / 60);
      aurelia_json_response(429, [
        'success' => false,
        'error' => "Too many attempts. Please wait {$mins} minute(s) before trying again.",
        'message' => "Too many attempts. Please wait {$mins} minute(s) before trying again.",
      ]);
    }

    if (($now - $windowStart) < $windowSeconds && $attempts >= $maxAttempts) {
      $retryAfter = max(1, ($windowStart + $windowSeconds) - $now);
      $pdo->prepare('UPDATE auth_rate_limits SET locked_until = :lu WHERE bucket_key = :k')
        ->execute([':lu' => $now + $retryAfter, ':k' => $hash]);
      if (!headers_sent()) {
        header('Retry-After: ' . $retryAfter);
      }
      $mins = (int)ceil($retryAfter / 60);
      aurelia_json_response(429, [
        'success' => false,
        'error' => "Too many attempts. Please wait {$mins} minute(s) before trying again.",
        'message' => "Too many attempts. Please wait {$mins} minute(s) before trying again.",
      ]);
    }
  }
}

if (!function_exists('aurelia_record_rate_limit_hit')) {
  function aurelia_record_rate_limit_hit(PDO $pdo, string $bucketKey, int $windowSeconds, int $maxAttempts = 5): void
  {
    aurelia_ensure_rate_limit_table($pdo);
    $hash = hash('sha256', $bucketKey);
    $now = time();

    $stmt = $pdo->prepare('SELECT id, attempts, window_start FROM auth_rate_limits WHERE bucket_key = :k LIMIT 1');
    $stmt->execute([':k' => $hash]);
    $row = $stmt->fetch();

    if (!$row || ($now - (int)$row['window_start']) >= $windowSeconds) {
      $pdo->prepare(
        'INSERT INTO auth_rate_limits (bucket_key, attempts, window_start, locked_until)
         VALUES (:k, 1, :ws, 0)
         ON DUPLICATE KEY UPDATE attempts = 1, window_start = VALUES(window_start), locked_until = 0'
      )->execute([':k' => $hash, ':ws' => $now]);
      return;
    }

    $nextAttempts = (int)$row['attempts'] + 1;
    $lockedUntil = $nextAttempts >= $maxAttempts ? ($now + $windowSeconds) : 0;
    $pdo->prepare('UPDATE auth_rate_limits SET attempts = :att, locked_until = :lu WHERE id = :id')
      ->execute([':att' => $nextAttempts, ':lu' => $lockedUntil, ':id' => (int)$row['id']]);
  }
}

if (!function_exists('aurelia_clear_rate_limit')) {
  function aurelia_clear_rate_limit(PDO $pdo, string $bucketKey): void
  {
    aurelia_ensure_rate_limit_table($pdo);
    $hash = hash('sha256', $bucketKey);
    $pdo->prepare('DELETE FROM auth_rate_limits WHERE bucket_key = :k')->execute([':k' => $hash]);
  }
}

if (!function_exists('aurelia_parse_int_id_list')) {
  /**
   * Parse a single ID and/or JSON/array/CSV list of positive integer IDs.
   *
   * @param mixed $rawIds
   * @return int[]
   */
  function aurelia_parse_int_id_list($rawIds, int $singleId = 0): array
  {
    $ids = [];
    if ($singleId > 0) {
      $ids[] = $singleId;
    }

    $items = [];
    if (is_array($rawIds)) {
      $items = $rawIds;
    } elseif (is_string($rawIds) && trim($rawIds) !== '') {
      $decoded = json_decode($rawIds, true);
      if (is_array($decoded)) {
        $items = $decoded;
      } else {
        $items = array_map('trim', explode(',', $rawIds));
      }
    }

    foreach ($items as $item) {
      $num = (int)$item;
      if ($num > 0) {
        $ids[] = $num;
      }
    }

    return array_values(array_unique($ids));
  }
}

if (!function_exists('aurelia_delete_by_int_ids')) {
  /**
   * Delete rows by integer IDs from an allowlisted table using a prepared statement.
   *
   * @param int[] $ids
   */
  function aurelia_delete_by_int_ids(PDO $pdo, string $table, array $ids): int
  {
    $allowedTables = [
      'departments',
      'staff',
      'hr_documents',
      'holidays',
      'attendance_records',
      'salary_grades',
      'leave_requests',
      'leave_categories',
      'leave_records',
      'sessions',
    ];
    if (!in_array($table, $allowedTables, true) || empty($ids)) {
      return 0;
    }

    $cleanIds = array_values(array_filter(array_map('intval', $ids), static function (int $v): bool {
      return $v > 0;
    }));
    if (empty($cleanIds)) {
      return 0;
    }

    $placeholders = implode(', ', array_fill(0, count($cleanIds), '?'));
    $stmt = $pdo->prepare("DELETE FROM {$table} WHERE id IN ({$placeholders})");
    $stmt->execute($cleanIds);
    return $stmt->rowCount();
  }
}

if (!function_exists('aurelia_detect_device_from_ua')) {
  /**
   * Parse User-Agent into a clean device label and category ('Desktop', 'Tablet', 'Mobile').
   *
   * @return array{device_name:string,device_type:string}
   */
  function aurelia_detect_device_from_ua(?string $ua = null): array
  {
    $rawUa = $ua !== null ? $ua : (string)($_SERVER['HTTP_USER_AGENT'] ?? '');
    $u = strtolower($rawUa);

    $browser = 'Browser';
    if (strpos($u, 'edg/') !== false || strpos($u, 'edge/') !== false) {
      $browser = 'Edge';
    } elseif (strpos($u, 'opr/') !== false || strpos($u, 'opera') !== false) {
      $browser = 'Opera';
    } elseif (strpos($u, 'firefox/') !== false || strpos($u, 'fxios/') !== false) {
      $browser = 'Firefox';
    } elseif (strpos($u, 'chrome/') !== false || strpos($u, 'crios/') !== false) {
      $browser = 'Chrome';
    } elseif (strpos($u, 'safari/') !== false) {
      $browser = 'Safari';
    }

    if (strpos($u, 'ipad') !== false || (strpos($u, 'tablet') !== false && strpos($u, 'mobile') === false)) {
      return [
        'device_name' => "iPad / Tablet (iPadOS / {$browser})",
        'device_type' => 'Tablet',
      ];
    }
    if (strpos($u, 'iphone') !== false) {
      return [
        'device_name' => "iPhone (iOS / {$browser})",
        'device_type' => 'Mobile',
      ];
    }
    if (strpos($u, 'android') !== false && strpos($u, 'mobile') !== false) {
      return [
        'device_name' => "Android Phone ({$browser})",
        'device_type' => 'Mobile',
      ];
    }
    if (strpos($u, 'android') !== false) {
      return [
        'device_name' => "Android Tablet ({$browser})",
        'device_type' => 'Tablet',
      ];
    }
    if (strpos($u, 'mobile') !== false) {
      return [
        'device_name' => "Mobile Device ({$browser})",
        'device_type' => 'Mobile',
      ];
    }
    if (strpos($u, 'macintosh') !== false || strpos($u, 'mac os x') !== false) {
      return [
        'device_name' => "MacBook / iMac (macOS / {$browser})",
        'device_type' => 'Desktop',
      ];
    }
    if (strpos($u, 'windows') !== false) {
      return [
        'device_name' => "Windows PC (Win / {$browser})",
        'device_type' => 'Desktop',
      ];
    }
    if (strpos($u, 'linux') !== false) {
      return [
        'device_name' => "Linux PC ({$browser})",
        'device_type' => 'Desktop',
      ];
    }

    return [
      'device_name' => "Web Terminal ({$browser})",
      'device_type' => 'Desktop',
    ];
  }
}

if (!function_exists('aurelia_ensure_sessions_device_columns')) {
  /**
   * Lazily add device tracking columns to MySQL sessions table if missing.
   */
  function aurelia_ensure_sessions_device_columns(PDO $pdo): void
  {
    static $checked = false;
    if ($checked) {
      return;
    }
    $checked = true;

    try {
      $cols = $pdo->query('SHOW COLUMNS FROM sessions')->fetchAll(PDO::FETCH_COLUMN);
      $existing = array_flip(array_map('strtolower', array_map('strval', $cols)));
      if (!isset($existing['device_name'])) {
        $pdo->exec('ALTER TABLE sessions ADD COLUMN device_name VARCHAR(120) NULL DEFAULT NULL AFTER user_id');
      }
      if (!isset($existing['device_type'])) {
        $pdo->exec("ALTER TABLE sessions ADD COLUMN device_type VARCHAR(24) NOT NULL DEFAULT 'Desktop' AFTER device_name");
      }
      if (!isset($existing['last_seen_at'])) {
        $pdo->exec('ALTER TABLE sessions ADD COLUMN last_seen_at DATETIME NULL DEFAULT NULL AFTER created_at');
      }
      if (!isset($existing['ip_address'])) {
        $pdo->exec('ALTER TABLE sessions ADD COLUMN ip_address VARCHAR(45) NULL DEFAULT NULL AFTER device_type');
      }
    } catch (Throwable $e) {
      // Non-fatal if DB permissions disallow ALTER on constrained environments
    }
  }
}

if (!function_exists('aurelia_ensure_users_avatar_column')) {
  /**
   * Lazily add avatar column to MySQL users table if missing.
   */
  function aurelia_ensure_users_avatar_column(PDO $pdo): void
  {
    static $checked = false;
    if ($checked) {
      return;
    }
    $checked = true;

    try {
      $cols = $pdo->query('SHOW COLUMNS FROM users')->fetchAll(PDO::FETCH_COLUMN);
      $existing = array_flip(array_map('strtolower', array_map('strval', $cols)));
      if (!isset($existing['avatar'])) {
        $pdo->exec('ALTER TABLE users ADD COLUMN avatar MEDIUMTEXT NULL DEFAULT NULL AFTER role');
      }
    } catch (Throwable $e) {
      // Non-fatal if DB permissions disallow ALTER on constrained environments
    }
  }
}

if (!function_exists('aurelia_json_response')) {
  /**
   * Send a JSON HTTP response cleanly and terminate.
   */
  function aurelia_json_response(int $statusCode, array $payload): void
  {
    aurelia_send_security_headers();
    if (!headers_sent()) {
      http_response_code($statusCode);
      header('Content-Type: application/json; charset=UTF-8');
      header('Cache-Control: no-cache, no-store, must-revalidate');
    }
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
  }
}
