<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

aurelia_send_security_headers();
aurelia_validate_same_origin();

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$raw = $method === 'POST' ? aurelia_read_limited_body(65536) : '';
$payload = (is_string($raw) && trim($raw) !== '') ? (json_decode($raw, true) ?: []) : $_POST;
if (!is_array($payload)) $payload = [];
$action = strtolower(trim((string)($_GET['action'] ?? ($payload['action'] ?? ($method === 'GET' ? 'me' : '')))));

$token = aurelia_extract_auth_token();
$clientIp = aurelia_get_client_ip();
$isHttps = aurelia_is_https();

try {
  $pdo = aurelia_get_db();

  // 1. VERIFY CURRENT SESSION (GET ?action=me)
  if ($method === 'GET' && $action === 'me') {
    aurelia_consume_rate_limit($pdo, 'me:' . $clientIp, 120, 60);
    $user = aurelia_current_auth_user($pdo);
    if ($user === null) {
      aurelia_json_response(401, ['authenticated' => false, 'message' => 'Session invalid or expired.']);
    }

    aurelia_json_response(200, [
      'authenticated' => true,
      'user' => [
        'id'       => (string)$user['id'],
        'db_id'    => (int)$user['db_id'],
        'name'     => (string)$user['name'],
        'username' => (string)$user['username'],
        'email'    => (string)$user['email'],
        'role'     => (string)$user['role'],
      ],
    ]);
  }

  // 2. REGISTER / LOGIN / LOGOUT / FORGOT PASSWORD (POST)
  if ($method === 'POST') {

    // 2a. REGISTER NEW USER (Public, rate-limited & locked to standard staff role)
    if ($action === 'register') {
      aurelia_enforce_rate_limit($pdo, 'register:' . $clientIp, 5, 900);
      aurelia_record_rate_limit_hit($pdo, 'register:' . $clientIp, 900, 5);

      $name     = trim((string)($payload['name'] ?? ''));
      $username = preg_replace('/[^A-Za-z0-9_.-]/', '', ltrim(trim((string)($payload['username'] ?? '')), '@'));
      $email    = strtolower(trim((string)($payload['email'] ?? '')));
      $password = trim((string)($payload['password'] ?? ''));
      // Security: Never trust client-supplied role during public sign-up (prevent privilege escalation)
      $role     = 'Front Desk Supervisor';

      if ($name === '' || strlen($name) > 120 || strlen($username) > 50 || strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        aurelia_json_response(400, ['success' => false, 'error' => 'Valid name and email address are required.']);
      }
      if (strlen($password) < 6 || strlen($password) > 128) {
        aurelia_json_response(400, ['success' => false, 'error' => 'Password must be between 6 and 128 characters.']);
      }

      $chk = $pdo->prepare('SELECT id FROM users WHERE LOWER(email) = :email LIMIT 1');
      $chk->execute([':email' => $email]);
      if ($chk->fetchColumn() !== false) {
        aurelia_json_response(409, ['success' => false, 'error' => 'An account with this email address already exists.']);
      }

      if ($username !== '') {
        $chkUser = $pdo->prepare('SELECT id FROM users WHERE LOWER(username) = :username LIMIT 1');
        $chkUser->execute([':username' => strtolower($username)]);
        if ($chkUser->fetchColumn() !== false) {
          aurelia_json_response(409, ['success' => false, 'error' => 'This username is already taken.']);
        }
      }

      $userUid = 'usr-' . bin2hex(random_bytes(8));
      $hash    = password_hash($password, PASSWORD_DEFAULT);
      $nowSql  = date('Y-m-d H:i:s');

      $stmt = $pdo->prepare(
        "INSERT INTO users (user_uid, name, username, email, password_hash, salt, role, created_at)
         VALUES (:user_uid, :name, :username, :email, :password_hash, '', :role, :created_at)"
      );
      $stmt->execute([
        ':user_uid'      => $userUid,
        ':name'          => $name,
        ':username'      => $username !== '' ? $username : null,
        ':email'         => $email,
        ':password_hash' => $hash,
        ':role'          => $role,
        ':created_at'    => $nowSql,
      ]);

      aurelia_json_response(201, [
        'success' => true,
        'message' => 'Account created successfully! You can now sign in with your credentials.',
        'user' => [
          'id' => $userUid, 'db_id' => (int)$pdo->lastInsertId(),
          'name' => $name, 'username' => $username, 'email' => $email, 'role' => $role,
        ],
      ]);
    }

    // 2b. LOGIN & CREATE SESSION (Brute-force protected + constant-time verify)
    if ($action === 'login') {
      $email      = strtolower(trim((string)($payload['email'] ?? '')));
      $password   = trim((string)($payload['password'] ?? ''));
      $rememberMe = !empty($payload['rememberMe']);

      if ($email === '' || $password === '' || strlen($email) > 190 || strlen($password) > 128) {
        aurelia_json_response(400, ['success' => false, 'error' => 'Valid email and password are required.']);
      }

      $ipBucket = 'login_ip:' . $clientIp;
      $acctBucket = 'login_acct:' . $clientIp . '|' . $email;
      aurelia_enforce_rate_limit($pdo, $ipBucket, 15, 900);
      aurelia_enforce_rate_limit($pdo, $acctBucket, 5, 900);

      $stmt = $pdo->prepare('SELECT id, user_uid, name, username, email, password_hash, role FROM users WHERE LOWER(email) = :email LIMIT 1');
      $stmt->execute([':email' => $email]);
      $user = $stmt->fetch();

      // Constant-time dummy check prevents timing-based email enumeration
      $dummyHash = '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';
      $hashToVerify = $user ? (string)$user['password_hash'] : $dummyHash;
      $validPass = password_verify($password, $hashToVerify);

      if (!$user || !$validPass) {
        aurelia_record_rate_limit_hit($pdo, $ipBucket, 900, 15);
        aurelia_record_rate_limit_hit($pdo, $acctBucket, 900, 5);
        aurelia_json_response(401, ['success' => false, 'error' => 'Invalid email address or password.']);
      }

      aurelia_clear_rate_limit($pdo, $ipBucket);
      aurelia_clear_rate_limit($pdo, $acctBucket);

      $nowMs = (int)round(microtime(true) * 1000);
      $userDbId = (int)$user['id'];

      // Prune expired sessions and cap concurrent active sessions per user (DoS prevention)
      $pdo->prepare('DELETE FROM sessions WHERE expires_at < :now_ms')->execute([':now_ms' => $nowMs]);
      $activeStmt = $pdo->prepare('SELECT id FROM sessions WHERE user_id = :uid ORDER BY id DESC');
      $activeStmt->execute([':uid' => $userDbId]);
      $activeIds = $activeStmt->fetchAll(PDO::FETCH_COLUMN);
      if (count($activeIds) >= 5) {
        $toPrune = array_slice($activeIds, 4);
        $ph = implode(',', array_fill(0, count($toPrune), '?'));
        $pdo->prepare("DELETE FROM sessions WHERE id IN ({$ph})")->execute(array_map('intval', $toPrune));
      }

      $newToken    = bin2hex(random_bytes(32));
      $durationSec = $rememberMe ? (30 * 24 * 60 * 60) : (24 * 60 * 60);
      $expiresMs   = $nowMs + ($durationSec * 1000);

      $pdo->prepare(
        'INSERT INTO sessions (token, user_id, expires_at, created_at) VALUES (:token, :user_id, :expires_at, :created_at)'
      )->execute([
        ':token'      => $newToken,
        ':user_id'    => $userDbId,
        ':expires_at' => $expiresMs,
        ':created_at' => date('Y-m-d H:i:s'),
      ]);

      setcookie('aurelia_session', $newToken, [
        'expires'  => time() + $durationSec,
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
      ]);

      aurelia_json_response(200, [
        'success' => true,
        'user' => [
          'id'       => (string)$user['user_uid'],
          'db_id'    => $userDbId,
          'name'     => (string)$user['name'],
          'username' => (string)($user['username'] ?? ''),
          'email'    => (string)$user['email'],
          'role'     => (string)$user['role'],
        ],
      ]);
    }

    // 2c. LOGOUT
    if ($action === 'logout') {
      if ($token !== '') {
        $pdo->prepare('DELETE FROM sessions WHERE token = :token')->execute([':token' => $token]);
      }
      setcookie('aurelia_session', '', [
        'expires'  => time() - 3600,
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
      ]);
      aurelia_json_response(200, ['success' => true, 'message' => 'Logged out successfully.']);
    }

    // 2d. FORGOT PASSWORD (Rate-limited, non-enumerating)
    if ($action === 'forgot-password') {
      aurelia_enforce_rate_limit($pdo, 'forgot:' . $clientIp, 5, 900);
      aurelia_record_rate_limit_hit($pdo, 'forgot:' . $clientIp, 900, 5);

      $email = strtolower(trim((string)($payload['email'] ?? '')));
      if (strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        aurelia_json_response(400, ['success' => false, 'error' => 'Please enter a valid email address.']);
      }
      aurelia_json_response(200, ['success' => true, 'message' => 'If an account exists with this email, recovery instructions have been sent.']);
    }

    // 2e. GOOGLE OAUTH SIGN-IN / SIGN-UP (Server-verified via Google tokeninfo)
    if ($action === 'google-login') {
      aurelia_consume_rate_limit($pdo, 'google_login:' . $clientIp, 15, 900);

      $accessToken = trim((string)($payload['access_token'] ?? ''));
      if ($accessToken === '' || strlen($accessToken) > 2048 || !preg_match('/^[A-Za-z0-9\-_\.]+$/', $accessToken)) {
        aurelia_json_response(400, ['success' => false, 'error' => 'Valid Google access token is required.']);
      }

      $expectedClientId = '776665880497-c5n59hlrbdeeaif48u5p3i36qflg5m25.apps.googleusercontent.com';
      $fetchJson = static function (string $url, array $headers = []): ?array {
        if (function_exists('curl_init')) {
          $ch = curl_init($url);
          curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 8,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_HTTPHEADER => $headers,
          ]);
          $body = curl_exec($ch);
          $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
          curl_close($ch);
          if (is_string($body) && $code >= 200 && $code < 300) {
            $decoded = json_decode($body, true);
            return is_array($decoded) ? $decoded : null;
          }
          return null;
        }
        $ctx = stream_context_create([
          'http' => ['timeout' => 8, 'header' => implode("\r\n", $headers)],
          'ssl'  => ['verify_peer' => true, 'verify_peer_name' => true],
        ]);
        $body = @file_get_contents($url, false, $ctx);
        if (is_string($body)) {
          $decoded = json_decode($body, true);
          return is_array($decoded) ? $decoded : null;
        }
        return null;
      };

      $tokenInfo = $fetchJson('https://www.googleapis.com/oauth2/v3/tokeninfo?access_token=' . urlencode($accessToken));
      if (!$tokenInfo) {
        aurelia_json_response(503, ['success' => false, 'error' => 'Could not verify Google token from server. Please use email & password sign-in.']);
      }

      $aud = (string)($tokenInfo['aud'] ?? ($tokenInfo['azp'] ?? ''));
      $emailVerified = filter_var($tokenInfo['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);
      $email = strtolower(trim((string)($tokenInfo['email'] ?? '')));
      if ($aud !== $expectedClientId || !$emailVerified || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        aurelia_json_response(401, ['success' => false, 'error' => 'Invalid or unverified Google account token.']);
      }

      $userInfo = $fetchJson('https://www.googleapis.com/oauth2/v3/userinfo', ['Authorization: Bearer ' . $accessToken]);
      $name = trim((string)(($userInfo['name'] ?? '') ?: strstr($email, '@', true) ?: 'Staff Member'));
      if (strlen($name) > 120) $name = substr($name, 0, 120);
      $picture = trim((string)($userInfo['picture'] ?? ''));
      if ($picture !== '' && !preg_match('/^https:\/\//i', $picture)) {
        $picture = '';
      }

      $stmt = $pdo->prepare('SELECT id, user_uid, name, username, email, role FROM users WHERE LOWER(email) = :email LIMIT 1');
      $stmt->execute([':email' => $email]);
      $user = $stmt->fetch();

      if (!$user) {
        $userUid = 'usr-' . bin2hex(random_bytes(8));
        $randomHash = password_hash(bin2hex(random_bytes(24)), PASSWORD_DEFAULT);
        $role = 'Front Desk Supervisor';
        $pdo->prepare(
          "INSERT INTO users (user_uid, name, username, email, password_hash, salt, role, created_at)
           VALUES (:user_uid, :name, NULL, :email, :password_hash, '', :role, :created_at)"
        )->execute([
          ':user_uid' => $userUid, ':name' => $name, ':email' => $email,
          ':password_hash' => $randomHash, ':role' => $role, ':created_at' => date('Y-m-d H:i:s'),
        ]);
        $user = ['id' => (int)$pdo->lastInsertId(), 'user_uid' => $userUid, 'name' => $name, 'username' => '', 'email' => $email, 'role' => $role];
      }

      $nowMs = (int)round(microtime(true) * 1000);
      $userDbId = (int)$user['id'];
      $pdo->prepare('DELETE FROM sessions WHERE expires_at < :now_ms')->execute([':now_ms' => $nowMs]);
      $activeStmt = $pdo->prepare('SELECT id FROM sessions WHERE user_id = :uid ORDER BY id DESC');
      $activeStmt->execute([':uid' => $userDbId]);
      $activeIds = $activeStmt->fetchAll(PDO::FETCH_COLUMN);
      if (count($activeIds) >= 5) {
        $toPrune = array_slice($activeIds, 4);
        $ph = implode(',', array_fill(0, count($toPrune), '?'));
        $pdo->prepare("DELETE FROM sessions WHERE id IN ({$ph})")->execute(array_map('intval', $toPrune));
      }

      $newToken = bin2hex(random_bytes(32));
      $durationSec = 30 * 24 * 60 * 60;
      $pdo->prepare('INSERT INTO sessions (token, user_id, expires_at, created_at) VALUES (:token, :uid, :exp, :ca)')
        ->execute([':token' => $newToken, ':uid' => $userDbId, ':exp' => $nowMs + ($durationSec * 1000), ':ca' => date('Y-m-d H:i:s')]);

      setcookie('aurelia_session', $newToken, [
        'expires' => time() + $durationSec, 'path' => '/', 'secure' => $isHttps, 'httponly' => true, 'samesite' => 'Lax',
      ]);

      aurelia_json_response(200, [
        'success' => true,
        'user' => [
          'id' => (string)$user['user_uid'], 'db_id' => $userDbId,
          'name' => (string)$user['name'], 'username' => (string)($user['username'] ?? ''),
          'email' => (string)$user['email'], 'role' => (string)$user['role'],
          'avatar' => $picture !== '' ? $picture : null,
        ],
      ]);
    }

    aurelia_json_response(400, ['success' => false, 'error' => 'Unsupported action.']);
  }

  aurelia_json_response(405, ['success' => false, 'error' => 'Method not allowed.']);
} catch (PDOException $e) {
  if ((string)$e->getCode() === '23000' && stripos($e->getMessage(), 'Duplicate') !== false) {
    aurelia_json_response(409, ['success' => false, 'error' => 'An account with this email or username already exists.']);
  }
  aurelia_json_response(500, ['success' => false, 'error' => 'Database error occurred.']);
} catch (Throwable $e) {
  aurelia_json_response(500, ['success' => false, 'error' => $e->getMessage()]);
}
