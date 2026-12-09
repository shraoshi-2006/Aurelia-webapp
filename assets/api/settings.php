<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
  $pdo = aurelia_get_db();
  aurelia_send_security_headers();

  // 1. FETCH ALL SETTINGS (GET)
  if ($method === 'GET') {
    $authUser = aurelia_current_auth_user($pdo);
    if ($authUser === null) {
      aurelia_consume_rate_limit($pdo, 'settings_pub:' . aurelia_get_client_ip(), 120, 60);
      // Unauthenticated: expose ONLY public branding keys needed by Login screen
      $stmt = $pdo->query(
        "SELECT setting_key, setting_value FROM app_settings
         WHERE setting_key IN ('aurelia_theme_settings', 'aurelia_custom_brand_name', 'aurelia_custom_brand_logo_img')
         ORDER BY id ASC"
      );
      $rows = $stmt->fetchAll();
      $map = [];
      foreach ($rows as $r) {
        $map[(string)$r['setting_key']] = $r['setting_value'];
      }
      aurelia_json_response(200, ['success' => true, 'data' => [], 'map' => $map]);
    }

    aurelia_consume_rate_limit($pdo, 'api_read:' . aurelia_get_client_ip() . ':' . (int)$authUser['db_id'], 180, 60);
    $stmt = $pdo->query(
      'SELECT id, setting_key, setting_value, updated_at FROM app_settings ORDER BY id ASC'
    );
    $rows = $stmt->fetchAll();
    $map = [];
    foreach ($rows as $r) {
      $map[(string)$r['setting_key']] = $r['setting_value'];
    }
    aurelia_json_response(200, ['success' => true, 'data' => $rows, 'map' => $map]);
  }

  // 2. SAVE SETTING (POST - Authenticated + Same-Origin + Size-limited)
  if ($method === 'POST') {
    aurelia_require_auth($pdo);
    $raw = aurelia_read_limited_body(2097152);
    $payload = (is_string($raw) && trim($raw) !== '') ? (json_decode($raw, true) ?: $_POST) : $_POST;

    $key = trim((string)($payload['setting_key'] ?? ''));
    $val = $payload['setting_value'] ?? '';
    if (is_array($val) || is_object($val)) {
      $val = json_encode($val, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
    $valStr = (string)$val;

    if ($key === '') {
      aurelia_json_response(422, ['success' => false, 'message' => 'setting_key is required.']);
    }

    $stmt = $pdo->prepare(
      'INSERT INTO app_settings (setting_key, setting_value)
       VALUES (:setting_key, :setting_value)
       ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
    );
    $stmt->execute([':setting_key' => $key, ':setting_value' => $valStr]);

    aurelia_json_response(200, ['success' => true, 'message' => 'Setting saved to MySQL.']);
  }

  aurelia_json_response(405, ['success' => false, 'message' => 'Method not allowed.']);
} catch (Throwable $e) {
  aurelia_json_response(500, ['success' => false, 'message' => $e->getMessage()]);
}
