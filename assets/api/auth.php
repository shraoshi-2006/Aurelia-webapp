<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

aurelia_send_security_headers();
aurelia_validate_same_origin();

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$raw = $method === 'POST' ? aurelia_read_limited_body(524288) : '';
$payload = (is_string($raw) && trim($raw) !== '') ? (json_decode($raw, true) ?: []) : $_POST;
if (!is_array($payload)) $payload = [];
$action = strtolower(trim((string)($_GET['action'] ?? ($payload['action'] ?? ($method === 'GET' ? 'me' : '')))));

$token = aurelia_extract_auth_token();
$clientIp = aurelia_get_client_ip();
$isHttps = aurelia_is_https();

/**
 * Update last_seen_at and backfill device metadata on the caller's active session.
 */
function aurelia_touch_session(PDO $pdo, string $token, string $clientIp): void
{
  if ($token === '') {
    return;
  }
  $dev = aurelia_detect_device_from_ua();
  try {
    $pdo->prepare(
      "UPDATE sessions
       SET last_seen_at = :now_dt,
           device_name = COALESCE(NULLIF(device_name, ''), :dname),
           device_type = COALESCE(NULLIF(device_type, ''), :dtype),
           ip_address  = COALESCE(NULLIF(ip_address, ''), :ip)
       WHERE token = :token"
    )->execute([
      ':now_dt' => date('Y-m-d H:i:s'),
      ':dname'  => $dev['device_name'],
      ':dtype'  => $dev['device_type'],
      ':ip'     => $clientIp,
      ':token'  => $token,
    ]);
  } catch (Throwable $e) {
    // Non-fatal on constrained DB schemas
  }
}

/**
 * Prune expired/excess sessions for a user and persist a new session with device info.
 */
function aurelia_insert_session(PDO $pdo, int $userDbId, string $token, int $durationSec, string $clientIp): void
{
  $nowMs = (int)round(microtime(true) * 1000);
  $pdo->prepare('DELETE FROM sessions WHERE expires_at < :now_ms')->execute([':now_ms' => $nowMs]);

  $activeStmt = $pdo->prepare('SELECT id FROM sessions WHERE user_id = :uid ORDER BY id DESC');
  $activeStmt->execute([':uid' => $userDbId]);
  $activeIds = $activeStmt->fetchAll(PDO::FETCH_COLUMN);
  if (count($activeIds) >= 5) {
    $toPrune = array_slice($activeIds, 4);
    $ph = implode(',', array_fill(0, count($toPrune), '?'));
    $pdo->prepare("DELETE FROM sessions WHERE id IN ({$ph})")->execute(array_map('intval', $toPrune));
  }

  $dev = aurelia_detect_device_from_ua();
  $nowSql = date('Y-m-d H:i:s');
  $expiresMs = $nowMs + ($durationSec * 1000);

  try {
    $pdo->prepare(
      'INSERT INTO sessions (token, user_id, device_name, device_type, ip_address, expires_at, created_at, last_seen_at)
       VALUES (:token, :user_id, :device_name, :device_type, :ip_address, :expires_at, :created_at, :last_seen_at)'
    )->execute([
      ':token'        => $token,
      ':user_id'      => $userDbId,
      ':device_name'  => $dev['device_name'],
      ':device_type'  => $dev['device_type'],
      ':ip_address'   => $clientIp,
      ':expires_at'   => $expiresMs,
      ':created_at'   => $nowSql,
      ':last_seen_at' => $nowSql,
    ]);
  } catch (Throwable $e) {
    $pdo->prepare(
      'INSERT INTO sessions (token, user_id, expires_at, created_at) VALUES (:token, :user_id, :expires_at, :created_at)'
    )->execute([
      ':token'      => $token,
      ':user_id'    => $userDbId,
      ':expires_at' => $expiresMs,
      ':created_at' => $nowSql,
    ]);
  }
}

/**
 * Format duration and live status for a session row.
 *
 * @return array{time_spent:string,is_live:bool,status:string}
 */
function aurelia_format_session_timing(?string $createdAt, ?string $lastSeenAt, bool $isCurrent): array
{
  $nowTs = time();
  $startTs = $createdAt ? (strtotime($createdAt) ?: $nowTs) : $nowTs;
  $seenTs = $lastSeenAt ? (strtotime($lastSeenAt) ?: $startTs) : $startTs;

  $diffSec = max(0, $nowTs - $startTs);
  if ($diffSec < 60) {
    $timeSpent = 'Active now';
  } elseif ($diffSec < 3600) {
    $mins = (int)floor($diffSec / 60);
    $timeSpent = $mins . ($mins === 1 ? ' min' : ' mins');
  } elseif ($diffSec < 86400) {
    $hrs = (int)floor($diffSec / 3600);
    $mins = (int)floor(($diffSec % 3600) / 60);
    $timeSpent = $hrs . ($hrs === 1 ? ' hr ' : ' hrs ') . $mins . ' mins';
  } else {
    $days = (int)floor($diffSec / 86400);
    $hrs = (int)floor(($diffSec % 86400) / 3600);
    $timeSpent = $days . ($days === 1 ? ' day ' : ' days ') . $hrs . ' hrs';
  }

  $idleSec = max(0, $nowTs - $seenTs);
  $isLive = $isCurrent || $idleSec <= 900;
  $status = $isCurrent ? 'Current Device' : ($isLive ? 'Active Now' : 'Idle');

  return [
    'time_spent' => $timeSpent,
    'is_live'    => $isLive,
    'status'     => $status,
  ];
}

try {
  $pdo = aurelia_get_db();
  aurelia_ensure_sessions_device_columns($pdo);
  aurelia_ensure_users_avatar_column($pdo);

  // 1. VERIFY CURRENT SESSION (GET ?action=me)
  if ($method === 'GET' && $action === 'me') {
    aurelia_consume_rate_limit($pdo, 'me:' . $clientIp, 120, 60);
    $user = aurelia_current_auth_user($pdo);
    if ($user === null) {
      aurelia_json_response(401, ['authenticated' => false, 'message' => 'Session invalid or expired.']);
    }

    aurelia_touch_session($pdo, $token, $clientIp);

    aurelia_json_response(200, [
      'authenticated' => true,
      'user' => [
        'id'       => (string)$user['id'],
        'db_id'    => (int)$user['db_id'],
        'name'     => (string)$user['name'],
        'username' => (string)$user['username'],
        'email'    => (string)$user['email'],
        'role'     => (string)$user['role'],
        'avatar'   => $user['avatar'] ?? null,
      ],
    ]);
  }

  // 1b. FETCH LIVE AUTHENTICATED SESSIONS FOR DEVICE ACTIVITY (GET ?action=sessions)
  if ($method === 'GET' && $action === 'sessions') {
    $authUser = aurelia_require_auth($pdo);
    aurelia_consume_rate_limit($pdo, 'sessions_read:' . $clientIp . ':' . (int)$authUser['db_id'], 120, 60);
    aurelia_touch_session($pdo, $token, $clientIp);

    $nowMs = (int)round(microtime(true) * 1000);
    $pdo->prepare('DELETE FROM sessions WHERE expires_at < :now_ms')->execute([':now_ms' => $nowMs]);

    $stmt = $pdo->prepare(
      'SELECT s.id AS session_id,
              (s.token = :cur_token) AS is_current,
              s.device_name,
              s.device_type,
              s.created_at,
              s.last_seen_at,
              u.id AS user_db_id,
              u.user_uid,
              u.name,
              u.email,
              u.role,
              (SELECT st.emp_code FROM staff st WHERE LOWER(st.email) = LOWER(u.email) LIMIT 1) AS staff_emp_code,
              (SELECT st.phone FROM staff st WHERE LOWER(st.email) = LOWER(u.email) LIMIT 1) AS staff_phone
       FROM sessions s
       JOIN users u ON s.user_id = u.id
       WHERE s.expires_at >= :now_ms
       ORDER BY is_current DESC, COALESCE(s.last_seen_at, s.created_at) DESC, s.id DESC'
    );
    $stmt->execute([
      ':cur_token' => $token,
      ':now_ms'    => $nowMs,
    ]);
    $rows = $stmt->fetchAll();

    $fallbackDev = aurelia_detect_device_from_ua();
    $sessionsOut = [];
    $seenNames = [];
    foreach ($rows as $r) {
      $sid = (int)($r['session_id'] ?? 0);
      $isCur = !empty($r['is_current']);
      $fullName = trim((string)($r['name'] ?? 'Staff'));
      $nameKey = strtolower(preg_replace('/\s+/', ' ', $fullName) ?? $fullName);
      if ($nameKey === '') {
        $nameKey = 'user-' . (int)($r['user_db_id'] ?? $sid);
      }
      // Show at most one row per person name (current / most recently active device)
      if (isset($seenNames[$nameKey])) {
        continue;
      }
      $seenNames[$nameKey] = true;
      $parts = preg_split('/\s+/', $fullName) ?: [];
      $initials = '';
      foreach (array_slice($parts, 0, 2) as $p) {
        if ($p !== '') {
          $initials .= strtoupper(substr($p, 0, 1));
        }
      }
      if ($initials === '') $initials = 'AU';

      $devName = trim((string)($r['device_name'] ?? ''));
      $devType = trim((string)($r['device_type'] ?? ''));
      if ($devName === '') $devName = $isCur ? $fallbackDev['device_name'] : 'Web Terminal (Browser)';
      if ($devType === '') $devType = $isCur ? $fallbackDev['device_type'] : 'Desktop';

      $timing = aurelia_format_session_timing(
        isset($r['created_at']) ? (string)$r['created_at'] : null,
        isset($r['last_seen_at']) ? (string)$r['last_seen_at'] : null,
        $isCur
      );

      $empCode = trim((string)($r['staff_emp_code'] ?? ''));
      if ($empCode === '') {
        $empCode = 'USR-' . str_pad((string)((int)($r['user_db_id'] ?? 0)), 3, '0', STR_PAD_LEFT);
      }

      $sessionsOut[] = [
        'session_id'   => $sid,
        'terminal_id'  => 'SES-' . str_pad((string)$sid, 2, '0', STR_PAD_LEFT),
        'emp_code'     => $empCode,
        'name'         => $fullName,
        'role'         => (string)($r['role'] ?? 'Staff Member'),
        'initials'     => $initials,
        'email'        => (string)($r['email'] ?? ''),
        'phone'        => trim((string)($r['staff_phone'] ?? '')) ?: 'Authenticated',
        'device_name'  => $devName,
        'device_type'  => $devType,
        'time_spent'   => $timing['time_spent'],
        'status'       => $timing['status'],
        'is_live'      => $timing['is_live'],
        'is_current'   => $isCur,
        'created_at'   => (string)($r['created_at'] ?? ''),
        'last_seen_at' => (string)($r['last_seen_at'] ?? ''),
      ];
    }

    aurelia_json_response(200, [
      'success' => true,
      'data'    => $sessionsOut,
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

      $stmt = $pdo->prepare('SELECT id, user_uid, name, username, email, password_hash, role, avatar FROM users WHERE LOWER(email) = :email LIMIT 1');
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

      $userDbId = (int)$user['id'];
      $newToken = bin2hex(random_bytes(32));
      $durationSec = $rememberMe ? (30 * 24 * 60 * 60) : (24 * 60 * 60);
      aurelia_insert_session($pdo, $userDbId, $newToken, $durationSec, $clientIp);

      setcookie('aurelia_session', $newToken, [
        'expires'  => time() + $durationSec,
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
      ]);

      $loginAvatar = isset($user['avatar']) ? trim((string)$user['avatar']) : '';
      aurelia_json_response(200, [
        'success' => true,
        'user' => [
          'id'       => (string)$user['user_uid'],
          'db_id'    => $userDbId,
          'name'     => (string)$user['name'],
          'username' => (string)($user['username'] ?? ''),
          'email'    => (string)$user['email'],
          'role'     => (string)$user['role'],
          'avatar'   => $loginAvatar !== '' ? $loginAvatar : null,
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

      $stmt = $pdo->prepare('SELECT id, user_uid, name, username, email, role, avatar FROM users WHERE LOWER(email) = :email LIMIT 1');
      $stmt->execute([':email' => $email]);
      $user = $stmt->fetch();

      $finalAvatar = $picture;
      if (!$user) {
        $userUid = 'usr-' . bin2hex(random_bytes(8));
        $randomHash = password_hash(bin2hex(random_bytes(24)), PASSWORD_DEFAULT);
        $role = 'Front Desk Supervisor';
        $pdo->prepare(
          "INSERT INTO users (user_uid, name, username, email, password_hash, salt, role, avatar, created_at)
           VALUES (:user_uid, :name, NULL, :email, :password_hash, '', :role, :avatar, :created_at)"
        )->execute([
          ':user_uid' => $userUid, ':name' => $name, ':email' => $email,
          ':password_hash' => $randomHash, ':role' => $role,
          ':avatar' => $picture !== '' ? $picture : null,
          ':created_at' => date('Y-m-d H:i:s'),
        ]);
        $user = [
          'id' => (int)$pdo->lastInsertId(), 'user_uid' => $userUid,
          'name' => $name, 'username' => '', 'email' => $email, 'role' => $role,
          'avatar' => $picture !== '' ? $picture : null,
        ];
      } else {
        $storedAvatar = trim((string)($user['avatar'] ?? ''));
        if ($picture !== '' && ($storedAvatar === '' || stripos($storedAvatar, 'https://') === 0)) {
          $pdo->prepare('UPDATE users SET avatar = :avatar WHERE id = :id')
            ->execute([':avatar' => $picture, ':id' => (int)$user['id']]);
          $finalAvatar = $picture;
        } else {
          $finalAvatar = $storedAvatar;
        }
      }

      $userDbId = (int)$user['id'];
      $newToken = bin2hex(random_bytes(32));
      $durationSec = 30 * 24 * 60 * 60;
      aurelia_insert_session($pdo, $userDbId, $newToken, $durationSec, $clientIp);

      setcookie('aurelia_session', $newToken, [
        'expires' => time() + $durationSec, 'path' => '/', 'secure' => $isHttps, 'httponly' => true, 'samesite' => 'Lax',
      ]);

      aurelia_json_response(200, [
        'success' => true,
        'user' => [
          'id' => (string)$user['user_uid'], 'db_id' => $userDbId,
          'name' => (string)$user['name'], 'username' => (string)($user['username'] ?? ''),
          'email' => (string)$user['email'], 'role' => (string)$user['role'],
          'avatar' => $finalAvatar !== '' ? $finalAvatar : null,
        ],
      ]);
    }

    // 2e-b. UPDATE CURRENT USER PROFILE (NAME & AVATAR)
    if ($action === 'update_profile') {
      $authUser = aurelia_require_auth($pdo);
      aurelia_consume_rate_limit($pdo, 'profile_upd:' . $clientIp . ':' . (int)$authUser['db_id'], 30, 60);

      $newName = trim((string)($payload['name'] ?? $authUser['name']));
      if ($newName === '' || strlen($newName) > 120) {
        aurelia_json_response(400, ['success' => false, 'message' => 'Valid display name (1-120 chars) is required.']);
      }

      $rawAvatar = $payload['avatar'] ?? null;
      $avatarVal = null;
      if (is_string($rawAvatar)) {
        $trimmedAvatar = trim($rawAvatar);
        if ($trimmedAvatar !== '') {
          $isSafeHttps = strlen($trimmedAvatar) <= 512 && preg_match('/^https:\/\//i', $trimmedAvatar);
          $isSafeDataUri = strlen($trimmedAvatar) <= 350000 && preg_match('/^data:image\/(png|jpe?g|webp|gif);base64,[A-Za-z0-9+\/=]+$/i', $trimmedAvatar);
          if (!$isSafeHttps && !$isSafeDataUri) {
            aurelia_json_response(400, ['success' => false, 'message' => 'Invalid profile photo format or size too large.']);
          }
          $avatarVal = $trimmedAvatar;
        }
      }

      $pdo->prepare('UPDATE users SET name = :name, avatar = :avatar WHERE id = :id')
        ->execute([
          ':name'   => $newName,
          ':avatar' => $avatarVal,
          ':id'     => (int)$authUser['db_id'],
        ]);

      aurelia_json_response(200, [
        'success' => true,
        'user' => [
          'id'       => (string)$authUser['id'],
          'db_id'    => (int)$authUser['db_id'],
          'name'     => $newName,
          'username' => (string)$authUser['username'],
          'email'    => (string)$authUser['email'],
          'role'     => (string)$authUser['role'],
          'avatar'   => $avatarVal,
        ],
      ]);
    }

    // 2f. REVOKE / DELETE ACTIVE SESSION(S) BY SESSION ID(S)
    if ($action === 'revoke_session') {
      $authUser = aurelia_require_auth($pdo);
      aurelia_consume_rate_limit($pdo, 'sessions_del:' . $clientIp . ':' . (int)$authUser['db_id'], 60, 60);

      $idList = aurelia_parse_int_id_list($payload['db_ids'] ?? ($payload['ids'] ?? ''), (int)($payload['id'] ?? 0));
      if (empty($idList)) {
        aurelia_json_response(400, ['success' => false, 'message' => 'Valid session ID is required.']);
      }

      // Expand to all active session IDs belonging to the same user(s) / name(s) so hidden duplicate sessions do not resurface
      $phSel = implode(', ', array_fill(0, count($idList), '?'));
      $nameStmt = $pdo->prepare(
        "SELECT DISTINCT LOWER(TRIM(u.name))
         FROM sessions s
         JOIN users u ON s.user_id = u.id
         WHERE s.id IN ({$phSel})"
      );
      $nameStmt->execute($idList);
      $targetNames = array_values(array_filter(array_map('strval', $nameStmt->fetchAll(PDO::FETCH_COLUMN))));

      $allSessionIds = $idList;
      if (!empty($targetNames)) {
        $phNames = implode(', ', array_fill(0, count($targetNames), '?'));
        $allStmt = $pdo->prepare(
          "SELECT s.id
           FROM sessions s
           JOIN users u ON s.user_id = u.id
           WHERE LOWER(TRIM(u.name)) IN ({$phNames})"
        );
        $allStmt->execute($targetNames);
        $matchedIds = array_map('intval', $allStmt->fetchAll(PDO::FETCH_COLUMN));
        $allSessionIds = array_values(array_unique(array_merge($idList, $matchedIds)));
      }

      $revokedCurrent = false;
      if ($token !== '') {
        $curStmt = $pdo->prepare('SELECT id FROM sessions WHERE token = :token LIMIT 1');
        $curStmt->execute([':token' => $token]);
        $curId = (int)$curStmt->fetchColumn();
        if ($curId > 0 && in_array($curId, $allSessionIds, true)) {
          $revokedCurrent = true;
        }
      }

      $deleted = aurelia_delete_by_int_ids($pdo, 'sessions', $allSessionIds);
      if ($revokedCurrent) {
        setcookie('aurelia_session', '', [
          'expires'  => time() - 3600,
          'path'     => '/',
          'secure'   => $isHttps,
          'httponly' => true,
          'samesite' => 'Lax',
        ]);
      }

      aurelia_json_response(200, [
        'success'         => true,
        'message'         => 'Session revoked.',
        'deleted'         => $deleted,
        'revoked_current' => $revokedCurrent,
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
