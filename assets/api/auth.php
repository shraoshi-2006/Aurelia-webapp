<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$raw = file_get_contents('php://input');
$payload = (is_string($raw) && trim($raw) !== '') ? (json_decode($raw, true) ?: []) : $_POST;
if (!is_array($payload)) $payload = [];
$action = strtolower(trim((string)($_GET['action'] ?? ($payload['action'] ?? ($method === 'GET' ? 'me' : '')))));

// Extract token from aurelia_session cookie or Authorization: Bearer header
$headers = function_exists('getallheaders') ? getallheaders() : [];
$authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? ($headers['Authorization'] ?? $headers['authorization'] ?? '');
$token = trim((string)($_COOKIE['aurelia_session'] ?? ''));
if ($token === '' && stripos($authHeader, 'Bearer ') === 0) {
  $token = trim(substr($authHeader, 7));
}

try {
  $pdo = aurelia_get_db();

  // 1. VERIFY CURRENT SESSION (GET ?action=me)
  if ($method === 'GET' && $action === 'me') {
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

    $nowMs = (int)round(microtime(true) * 1000);
    if (!$session || (int)$session['expires_at'] < $nowMs) {
      if ($session) {
        $pdo->prepare('DELETE FROM sessions WHERE token = :token')->execute([':token' => $token]);
      }
      aurelia_json_response(401, ['authenticated' => false, 'message' => 'Session invalid or expired.']);
    }

    aurelia_json_response(200, [
      'authenticated' => true,
      'token' => $token,
      'user' => [
        'id'       => (string)$session['user_uid'],
        'db_id'    => (int)$session['id'],
        'name'     => (string)$session['name'],
        'username' => (string)($session['username'] ?? ''),
        'email'    => (string)$session['email'],
        'role'     => (string)$session['role'],
      ],
    ]);
  }

  // 2. REGISTER / LOGIN / LOGOUT / FORGOT PASSWORD (POST)
  if ($method === 'POST') {

    // 2a. REGISTER NEW USER
    if ($action === 'register') {
      $name     = trim((string)($payload['name'] ?? ''));
      $username = ltrim(trim((string)($payload['username'] ?? '')), '@');
      $email    = strtolower(trim((string)($payload['email'] ?? '')));
      $password = trim((string)($payload['password'] ?? ''));
      $role     = trim((string)($payload['role'] ?? 'Front Desk Supervisor')) ?: 'Front Desk Supervisor';

      if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        aurelia_json_response(400, ['success' => false, 'error' => 'Valid name, email, and 6+ char password required.']);
      }

      $chk = $pdo->prepare('SELECT id FROM users WHERE LOWER(email) = :email LIMIT 1');
      $chk->execute([':email' => $email]);
      if ($chk->fetchColumn() !== false) {
        aurelia_json_response(409, ['success' => false, 'error' => 'An account with this email address already exists.']);
      }

      $userUid = 'usr-' . bin2hex(random_bytes(8));
      $hash    = password_hash($password, PASSWORD_DEFAULT);
      $nowSql  = date('Y-m-d H:i:s');

      $stmt = $pdo->prepare(
        'INSERT INTO users (user_uid, name, username, email, password_hash, salt, role, created_at)
         VALUES (:user_uid, :name, :username, :email, :password_hash, NULL, :role, :created_at)'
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

    // 2b. LOGIN & CREATE SESSION
    if ($action === 'login') {
      $email      = strtolower(trim((string)($payload['email'] ?? '')));
      $password   = trim((string)($payload['password'] ?? ''));
      $rememberMe = !empty($payload['rememberMe']);

      if ($email === '' || $password === '') {
        aurelia_json_response(400, ['success' => false, 'error' => 'Email and password are required.']);
      }

      $stmt = $pdo->prepare('SELECT id, user_uid, name, username, email, password_hash, role FROM users WHERE LOWER(email) = :email LIMIT 1');
      $stmt->execute([':email' => $email]);
      $user = $stmt->fetch();

      if (!$user || !password_verify($password, (string)$user['password_hash'])) {
        aurelia_json_response(401, ['success' => false, 'error' => 'Invalid email address or password.']);
      }

      $newToken    = bin2hex(random_bytes(32));
      $durationSec = $rememberMe ? (30 * 24 * 60 * 60) : (24 * 60 * 60);
      $expiresMs   = (int)round(microtime(true) * 1000) + ($durationSec * 1000);

      $pdo->prepare(
        'INSERT INTO sessions (token, user_id, expires_at, created_at) VALUES (:token, :user_id, :expires_at, :created_at)'
      )->execute([
        ':token'      => $newToken,
        ':user_id'    => (int)$user['id'],
        ':expires_at' => $expiresMs,
        ':created_at' => date('Y-m-d H:i:s'),
      ]);

      setcookie('aurelia_session', $newToken, [
        'expires' => time() + $durationSec, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax',
      ]);

      aurelia_json_response(200, [
        'success' => true,
        'token'   => $newToken,
        'user' => [
          'id'       => (string)$user['user_uid'],
          'db_id'    => (int)$user['id'],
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
      setcookie('aurelia_session', '', ['expires' => time() - 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
      aurelia_json_response(200, ['success' => true, 'message' => 'Logged out successfully.']);
    }

    // 2d. FORGOT PASSWORD
    if ($action === 'forgot-password') {
      $email = strtolower(trim((string)($payload['email'] ?? '')));
      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        aurelia_json_response(400, ['success' => false, 'error' => 'Please enter a valid email address.']);
      }
      aurelia_json_response(200, ['success' => true, 'message' => 'If an account exists with this email, recovery instructions have been sent.']);
    }

    aurelia_json_response(400, ['success' => false, 'error' => 'Unsupported action.']);
  }

  aurelia_json_response(405, ['success' => false, 'error' => 'Method not allowed.']);
} catch (PDOException $e) {
  if ((string)$e->getCode() === '23000') {
    aurelia_json_response(409, ['success' => false, 'error' => 'An account with this email address already exists.']);
  }
  aurelia_json_response(500, ['success' => false, 'error' => 'Database error occurred.']);
} catch (Throwable $e) {
  aurelia_json_response(500, ['success' => false, 'error' => $e->getMessage()]);
}
