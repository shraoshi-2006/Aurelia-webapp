<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

/**
 * Send JSON error containing both "error" (expected by auth.js) and "message".
 */
function aurelia_auth_error(int $statusCode, string $message): void
{
    aurelia_json_response($statusCode, [
        'success' => false,
        'error' => $message,
        'message' => $message,
    ]);
}

/**
 * Read JSON request body or fallback $_POST payload.
 *
 * @return array<string,mixed>
 */
function aurelia_auth_read_payload(): array
{
    $raw = file_get_contents('php://input');
    if (is_string($raw) && trim($raw) !== '') {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return $decoded;
        }
    }
    return is_array($_POST) ? $_POST : [];
}

/**
 * Extract active session token from aurelia_session cookie, Authorization Bearer header, or query/body.
 *
 * @param array<string,mixed> $payload
 */
function aurelia_auth_get_token(array $payload = []): string
{
    if (!empty($_COOKIE['aurelia_session'])) {
        return trim((string) $_COOKIE['aurelia_session']);
    }

    $authHeader = '';
    if (!empty($_SERVER['HTTP_AUTHORIZATION'])) {
        $authHeader = (string) $_SERVER['HTTP_AUTHORIZATION'];
    } elseif (!empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
        $authHeader = (string) $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
    } elseif (function_exists('getallheaders')) {
        foreach (getallheaders() as $k => $v) {
            if (strcasecmp((string) $k, 'Authorization') === 0) {
                $authHeader = (string) $v;
                break;
            }
        }
    }

    if ($authHeader !== '' && stripos($authHeader, 'Bearer ') === 0) {
        return trim(substr($authHeader, 7));
    }

    if (!empty($_GET['token'])) {
        return trim((string) $_GET['token']);
    }
    if (!empty($payload['token'])) {
        return trim((string) $payload['token']);
    }

    return '';
}

/**
 * Set or clear the aurelia_session HTTP-only cookie.
 */
function aurelia_auth_set_session_cookie(string $token, int $maxAgeSeconds): void
{
    $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ((int) ($_SERVER['SERVER_PORT'] ?? 0) === 443);

    setcookie('aurelia_session', $token, [
        'expires' => $maxAgeSeconds > 0 ? (time() + $maxAgeSeconds) : (time() - 3600),
        'path' => '/',
        'secure' => $isSecure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

/**
 * Salsa20/8 core for RFC 7914 scrypt compatibility with legacy Node.js users.
 *
 * @param array<int,int> $B
 */
function aurelia_scrypt_salsa20_8(array &$B): void
{
    $x = $B;
    for ($i = 0; $i < 8; $i += 2) {
        $t = ($x[0] + $x[12]) & 0xffffffff; $x[4]  ^= (($t << 7)  | ($t >> 25)) & 0xffffffff;
        $t = ($x[4] + $x[0])  & 0xffffffff; $x[8]  ^= (($t << 9)  | ($t >> 23)) & 0xffffffff;
        $t = ($x[8] + $x[4])  & 0xffffffff; $x[12] ^= (($t << 13) | ($t >> 19)) & 0xffffffff;
        $t = ($x[12] + $x[8]) & 0xffffffff; $x[0]  ^= (($t << 18) | ($t >> 14)) & 0xffffffff;

        $t = ($x[5] + $x[1])  & 0xffffffff; $x[9]  ^= (($t << 7)  | ($t >> 25)) & 0xffffffff;
        $t = ($x[9] + $x[5])  & 0xffffffff; $x[13] ^= (($t << 9)  | ($t >> 23)) & 0xffffffff;
        $t = ($x[13] + $x[9]) & 0xffffffff; $x[1]  ^= (($t << 13) | ($t >> 19)) & 0xffffffff;
        $t = ($x[1] + $x[13]) & 0xffffffff; $x[5]  ^= (($t << 18) | ($t >> 14)) & 0xffffffff;

        $t = ($x[10] + $x[6])  & 0xffffffff; $x[14] ^= (($t << 7)  | ($t >> 25)) & 0xffffffff;
        $t = ($x[14] + $x[10]) & 0xffffffff; $x[2]  ^= (($t << 9)  | ($t >> 23)) & 0xffffffff;
        $t = ($x[2] + $x[14])  & 0xffffffff; $x[6]  ^= (($t << 13) | ($t >> 19)) & 0xffffffff;
        $t = ($x[6] + $x[2])   & 0xffffffff; $x[10] ^= (($t << 18) | ($t >> 14)) & 0xffffffff;

        $t = ($x[15] + $x[11]) & 0xffffffff; $x[3]  ^= (($t << 7)  | ($t >> 25)) & 0xffffffff;
        $t = ($x[3] + $x[15])  & 0xffffffff; $x[7]  ^= (($t << 9)  | ($t >> 23)) & 0xffffffff;
        $t = ($x[7] + $x[3])   & 0xffffffff; $x[11] ^= (($t << 13) | ($t >> 19)) & 0xffffffff;
        $t = ($x[11] + $x[7])  & 0xffffffff; $x[15] ^= (($t << 18) | ($t >> 14)) & 0xffffffff;

        $t = ($x[0] + $x[3]) & 0xffffffff; $x[1] ^= (($t << 7)  | ($t >> 25)) & 0xffffffff;
        $t = ($x[1] + $x[0]) & 0xffffffff; $x[2] ^= (($t << 9)  | ($t >> 23)) & 0xffffffff;
        $t = ($x[2] + $x[1]) & 0xffffffff; $x[3] ^= (($t << 13) | ($t >> 19)) & 0xffffffff;
        $t = ($x[3] + $x[2]) & 0xffffffff; $x[0] ^= (($t << 18) | ($t >> 14)) & 0xffffffff;

        $t = ($x[5] + $x[4]) & 0xffffffff; $x[6] ^= (($t << 7)  | ($t >> 25)) & 0xffffffff;
        $t = ($x[6] + $x[5]) & 0xffffffff; $x[7] ^= (($t << 9)  | ($t >> 23)) & 0xffffffff;
        $t = ($x[7] + $x[6]) & 0xffffffff; $x[4] ^= (($t << 13) | ($t >> 19)) & 0xffffffff;
        $t = ($x[4] + $x[7]) & 0xffffffff; $x[5] ^= (($t << 18) | ($t >> 14)) & 0xffffffff;

        $t = ($x[10] + $x[9])  & 0xffffffff; $x[11] ^= (($t << 7)  | ($t >> 25)) & 0xffffffff;
        $t = ($x[11] + $x[10]) & 0xffffffff; $x[8]  ^= (($t << 9)  | ($t >> 23)) & 0xffffffff;
        $t = ($x[8] + $x[11])  & 0xffffffff; $x[9]  ^= (($t << 13) | ($t >> 19)) & 0xffffffff;
        $t = ($x[9] + $x[8])   & 0xffffffff; $x[10] ^= (($t << 18) | ($t >> 14)) & 0xffffffff;

        $t = ($x[15] + $x[14]) & 0xffffffff; $x[12] ^= (($t << 7)  | ($t >> 25)) & 0xffffffff;
        $t = ($x[12] + $x[15]) & 0xffffffff; $x[13] ^= (($t << 9)  | ($t >> 23)) & 0xffffffff;
        $t = ($x[13] + $x[12]) & 0xffffffff; $x[14] ^= (($t << 13) | ($t >> 19)) & 0xffffffff;
        $t = ($x[14] + $x[13]) & 0xffffffff; $x[15] ^= (($t << 18) | ($t >> 14)) & 0xffffffff;
    }

    for ($j = 0; $j < 16; $j++) {
        $B[$j] = ($B[$j] + $x[$j]) & 0xffffffff;
    }
}

/**
 * Verify a legacy Node.js crypto.scryptSync(password, salt, 64) hex digest (N=16384, r=8, p=1).
 */
function aurelia_verify_legacy_scrypt(string $password, string $salt, string $expectedHex): bool
{
    $B = hash_pbkdf2('sha256', $password, $salt, 1, 1024, true);
    $X = array_values(unpack('V256', $B));
    $V = '';

    for ($i = 0; $i < 16384; $i++) {
        $V .= pack('V256', ...$X);
        $T = array_slice($X, 240, 16);
        $Y = array_fill(0, 256, 0);
        for ($k = 0; $k < 16; $k++) {
            $off = $k * 16;
            for ($j = 0; $j < 16; $j++) {
                $T[$j] ^= $X[$off + $j];
            }
            aurelia_scrypt_salsa20_8($T);
            $dest = ($k % 2 === 0) ? (($k >> 1) * 16) : (128 + ($k >> 1) * 16);
            for ($j = 0; $j < 16; $j++) {
                $Y[$dest + $j] = $T[$j];
            }
        }
        $X = $Y;
    }

    for ($i = 0; $i < 16384; $i++) {
        $jIdx = $X[240] & 16383;
        $Vj = array_values(unpack('V256', substr($V, $jIdx * 1024, 1024)));
        for ($m = 0; $m < 256; $m++) {
            $X[$m] ^= $Vj[$m];
        }
        $T = array_slice($X, 240, 16);
        $Y = array_fill(0, 256, 0);
        for ($k = 0; $k < 16; $k++) {
            $off = $k * 16;
            for ($j = 0; $j < 16; $j++) {
                $T[$j] ^= $X[$off + $j];
            }
            aurelia_scrypt_salsa20_8($T);
            $dest = ($k % 2 === 0) ? (($k >> 1) * 16) : (128 + ($k >> 1) * 16);
            for ($j = 0; $j < 16; $j++) {
                $Y[$dest + $j] = $T[$j];
            }
        }
        $X = $Y;
    }

    $derived = bin2hex(hash_pbkdf2('sha256', $password, pack('V256', ...$X), 1, 64, true));
    return hash_equals(strtolower($expectedHex), strtolower($derived));
}

/**
 * Verify either modern PHP password_hash() or legacy Node scryptSync() hash.
 * Returns ['valid' => bool, 'needs_upgrade' => bool].
 *
 * @return array{valid:bool,needs_upgrade:bool}
 */
function aurelia_verify_user_password(string $password, string $storedHash, ?string $salt): array
{
    if (strpos($storedHash, '$') === 0) {
        $valid = password_verify($password, $storedHash);
        return [
            'valid' => $valid,
            'needs_upgrade' => $valid && password_needs_rehash($storedHash, PASSWORD_DEFAULT),
        ];
    }

    if ($salt !== null && $salt !== '' && strlen($storedHash) === 128 && ctype_xdigit($storedHash)) {
        $valid = aurelia_verify_legacy_scrypt($password, $salt, $storedHash);
        return [
            'valid' => $valid,
            'needs_upgrade' => $valid,
        ];
    }

    return ['valid' => false, 'needs_upgrade' => false];
}

/**
 * Generate a UUIDv4-style usr-... identifier matching users.user_uid.
 */
function aurelia_generate_user_uid(): string
{
    $bytes = random_bytes(16);
    $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
    $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);
    $hex = bin2hex($bytes);
    return sprintf(
        'usr-%s-%s-%s-%s-%s',
        substr($hex, 0, 8),
        substr($hex, 8, 4),
        substr($hex, 12, 4),
        substr($hex, 16, 4),
        substr($hex, 20, 12)
    );
}

/**
 * Format user row cleanly for frontend auth state.
 *
 * @param array<string,mixed> $row
 * @return array<string,mixed>
 */
function aurelia_format_user(array $row): array
{
    return [
        'id' => (string) ($row['user_uid'] ?? $row['id']),
        'db_id' => (int) ($row['id'] ?? 0),
        'name' => (string) ($row['name'] ?? ''),
        'username' => (string) ($row['username'] ?? ''),
        'email' => (string) ($row['email'] ?? ''),
        'role' => (string) ($row['role'] ?? 'Front Desk Supervisor'),
    ];
}

try {
    $pdo = aurelia_get_db();
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    $payload = $method === 'POST' ? aurelia_auth_read_payload() : [];
    $action = strtolower(trim((string) ($_GET['action'] ?? ($payload['action'] ?? ($method === 'GET' ? 'me' : '')))));

    // 1. VERIFY CURRENT SESSION (GET ?action=me)
    if ($method === 'GET' && $action === 'me') {
        $token = aurelia_auth_get_token();
        if ($token === '') {
            aurelia_json_response(401, ['authenticated' => false, 'message' => 'No session token provided.']);
        }

        $stmt = $pdo->prepare(
            'SELECT s.token, s.expires_at, u.id, u.user_uid, u.name, u.username, u.email, u.role
             FROM sessions s
             JOIN users u ON s.user_id = u.id
             WHERE s.token = :token
             LIMIT 1'
        );
        $stmt->execute([':token' => $token]);
        $session = $stmt->fetch();

        if (!$session) {
            aurelia_json_response(401, ['authenticated' => false, 'message' => 'Session does not exist.']);
        }

        $nowMs = (int) round(microtime(true) * 1000);
        if ((int) $session['expires_at'] < $nowMs) {
            $pdo->prepare('DELETE FROM sessions WHERE token = :token')->execute([':token' => $token]);
            aurelia_json_response(401, ['authenticated' => false, 'message' => 'Session expired.']);
        }

        aurelia_json_response(200, [
            'authenticated' => true,
            'token' => $token,
            'user' => aurelia_format_user($session),
        ]);
    }

    if ($method !== 'POST') {
        aurelia_auth_error(405, 'Method not allowed.');
    }

    // 2. REGISTER NEW ACCOUNT (POST ?action=register)
    if ($action === 'register') {
        $name = trim((string) ($payload['name'] ?? ''));
        $username = ltrim(trim((string) ($payload['username'] ?? '')), '@');
        $email = strtolower(trim((string) ($payload['email'] ?? '')));
        $password = trim((string) ($payload['password'] ?? ''));
        $role = trim((string) ($payload['role'] ?? 'Front Desk Supervisor'));
        if ($role === '') {
            $role = 'Front Desk Supervisor';
        }

        if ($name === '') {
            aurelia_auth_error(400, 'Full Name is required.');
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            aurelia_auth_error(400, 'Please provide a valid email address.');
        }
        if (strlen($password) < 6) {
            aurelia_auth_error(400, 'Password must be at least 6 characters long.');
        }

        $existsStmt = $pdo->prepare('SELECT id FROM users WHERE LOWER(email) = :email LIMIT 1');
        $existsStmt->execute([':email' => $email]);
        if ($existsStmt->fetchColumn() !== false) {
            aurelia_auth_error(409, 'An account with this email address already exists.');
        }

        $userUid = aurelia_generate_user_uid();
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $createdAt = date('Y-m-d H:i:s');

        $insStmt = $pdo->prepare(
            'INSERT INTO users (user_uid, name, username, email, password_hash, salt, role, created_at)
             VALUES (:user_uid, :name, :username, :email, :password_hash, NULL, :role, :created_at)'
        );
        $insStmt->execute([
            ':user_uid' => $userUid,
            ':name' => $name,
            ':username' => $username !== '' ? $username : null,
            ':email' => $email,
            ':password_hash' => $passwordHash,
            ':role' => $role,
            ':created_at' => $createdAt,
        ]);

        $newId = (int) $pdo->lastInsertId();
        aurelia_json_response(201, [
            'success' => true,
            'message' => 'Account created successfully! You can now sign in with your credentials.',
            'user' => [
                'id' => $userUid,
                'db_id' => $newId,
                'name' => $name,
                'username' => $username,
                'email' => $email,
                'role' => $role,
            ],
        ]);
    }

    // 3. LOGIN & ISSUE SESSION (POST ?action=login)
    if ($action === 'login') {
        $email = strtolower(trim((string) ($payload['email'] ?? '')));
        $password = trim((string) ($payload['password'] ?? ''));
        $rememberMe = !empty($payload['rememberMe']);

        if ($email === '' || $password === '') {
            aurelia_auth_error(400, 'Email and password are required.');
        }

        $stmt = $pdo->prepare(
            'SELECT id, user_uid, name, username, email, password_hash, salt, role
             FROM users
             WHERE LOWER(email) = :email
             LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if (!$user) {
            aurelia_auth_error(401, 'Invalid email address or password.');
        }

        $verify = aurelia_verify_user_password(
            $password,
            (string) ($user['password_hash'] ?? ''),
            $user['salt'] !== null ? (string) $user['salt'] : null
        );

        if (!$verify['valid']) {
            aurelia_auth_error(401, 'Invalid email address or password.');
        }

        if ($verify['needs_upgrade']) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $pdo->prepare('UPDATE users SET password_hash = :hash, salt = NULL WHERE id = :id')
                ->execute([':hash' => $newHash, ':id' => (int) $user['id']]);
        }

        $token = bin2hex(random_bytes(32));
        $durationSeconds = $rememberMe ? (30 * 24 * 60 * 60) : (24 * 60 * 60);
        $nowMs = (int) round(microtime(true) * 1000);
        $expiresAtMs = $nowMs + ($durationSeconds * 1000);
        $createdAt = date('Y-m-d H:i:s');

        $sessStmt = $pdo->prepare(
            'INSERT INTO sessions (token, user_id, expires_at, created_at)
             VALUES (:token, :user_id, :expires_at, :created_at)'
        );
        $sessStmt->execute([
            ':token' => $token,
            ':user_id' => (int) $user['id'],
            ':expires_at' => $expiresAtMs,
            ':created_at' => $createdAt,
        ]);

        aurelia_auth_set_session_cookie($token, $durationSeconds);

        aurelia_json_response(200, [
            'success' => true,
            'token' => $token,
            'user' => aurelia_format_user($user),
        ]);
    }

    // 4. LOGOUT & REVOKE SESSION (POST ?action=logout)
    if ($action === 'logout') {
        $token = aurelia_auth_get_token($payload);
        if ($token !== '') {
            $pdo->prepare('DELETE FROM sessions WHERE token = :token')->execute([':token' => $token]);
        }
        aurelia_auth_set_session_cookie('', 0);
        aurelia_json_response(200, [
            'success' => true,
            'message' => 'Logged out successfully.',
        ]);
    }

    // 5. FORGOT PASSWORD NOTICE (POST ?action=forgot-password)
    if ($action === 'forgot-password') {
        $email = strtolower(trim((string) ($payload['email'] ?? '')));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            aurelia_auth_error(400, 'Please enter a valid email address.');
        }

        aurelia_json_response(200, [
            'success' => true,
            'message' => 'If an account exists with this email, recovery instructions have been sent.',
        ]);
    }

    aurelia_auth_error(400, 'Unsupported authentication action.');
} catch (PDOException $e) {
    if ((string) $e->getCode() === '23000') {
        aurelia_auth_error(409, 'An account with this email address already exists.');
    }
    aurelia_auth_error(500, 'Database error while authenticating.');
} catch (Throwable $e) {
    aurelia_auth_error(500, 'Internal server error during authentication.');
}
