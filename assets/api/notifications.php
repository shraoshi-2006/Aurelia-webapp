<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
  $pdo = aurelia_get_db();
  aurelia_require_auth($pdo);

  // 1. FETCH ALL NOTIFICATIONS (GET)
  if ($method === 'GET') {
    $stmt = $pdo->query(
      'SELECT id, notif_code, title, description, category, module, record_id,
              action_label, action_url, is_important, is_read, dedupe_key, created_at
       FROM notifications
       ORDER BY is_important DESC, created_at DESC, id DESC
       LIMIT 200'
    );
    aurelia_json_response(200, ['success' => true, 'data' => $stmt->fetchAll()]);
  }

  // 2. CREATE / UPDATE / DELETE (POST)
  if ($method === 'POST') {
    $action   = trim((string)($_POST['action'] ?? 'create'));
    $code     = trim((string)($_POST['notif_code'] ?? ''));

    if ($action === 'mark_all_read') {
      $pdo->exec('UPDATE notifications SET is_read = 1');
      aurelia_json_response(200, ['success' => true, 'message' => 'All notifications marked read.']);
    }

    if ($action === 'clear_all') {
      $pdo->exec('DELETE FROM notifications');
      aurelia_json_response(200, ['success' => true, 'message' => 'All notifications cleared.']);
    }

    if ($action === 'mark_read') {
      $isRead = !empty($_POST['is_read']) && $_POST['is_read'] !== '0' && $_POST['is_read'] !== 'false' ? 1 : 0;
      if ($code === '') aurelia_json_response(400, ['success' => false, 'message' => 'notif_code required.']);
      $pdo->prepare('UPDATE notifications SET is_read = :r WHERE notif_code = :code')->execute([':r' => $isRead, ':code' => $code]);
      aurelia_json_response(200, ['success' => true, 'message' => 'Updated read state.']);
    }

    if ($action === 'toggle_important') {
      $isImp = !empty($_POST['is_important']) && $_POST['is_important'] !== '0' && $_POST['is_important'] !== 'false' ? 1 : 0;
      if ($code === '') aurelia_json_response(400, ['success' => false, 'message' => 'notif_code required.']);
      $pdo->prepare('UPDATE notifications SET is_important = :imp WHERE notif_code = :code')->execute([':imp' => $isImp, ':code' => $code]);
      aurelia_json_response(200, ['success' => true, 'message' => 'Updated important flag.']);
    }

    if ($action === 'delete') {
      if ($code === '') aurelia_json_response(400, ['success' => false, 'message' => 'notif_code required.']);
      $pdo->prepare('DELETE FROM notifications WHERE notif_code = :code')->execute([':code' => $code]);
      aurelia_json_response(200, ['success' => true, 'message' => 'Notification removed.']);
    }

    // CREATE NEW NOTIFICATION
    $title = trim((string)($_POST['title'] ?? ''));
    if ($title === '') {
      aurelia_json_response(422, ['success' => false, 'message' => 'Notification title is required.']);
    }
    if ($code === '') {
      $code = 'notif-' . time() . '-' . random_int(100, 999);
    }

    $stmt = $pdo->prepare(
      'INSERT IGNORE INTO notifications
        (notif_code, title, description, category, module, record_id, action_label, action_url, is_important, is_read, dedupe_key, created_at)
       VALUES
        (:notif_code, :title, :description, :category, :module, :record_id, :action_label, :action_url, :is_important, :is_read, :dedupe_key, :created_at)'
    );
    $stmt->execute([
      ':notif_code'   => $code,
      ':title'        => $title,
      ':description'  => trim((string)($_POST['description'] ?? '')) ?: null,
      ':category'     => trim((string)($_POST['category'] ?? 'System')) ?: 'System',
      ':module'       => trim((string)($_POST['module'] ?? 'System')) ?: null,
      ':record_id'    => trim((string)($_POST['record_id'] ?? '')) ?: null,
      ':action_label' => trim((string)($_POST['action_label'] ?? 'View Details')) ?: null,
      ':action_url'   => trim((string)($_POST['action_url'] ?? 'index.php#dashboard')) ?: null,
      ':is_important' => (!empty($_POST['is_important']) && $_POST['is_important'] !== '0' && $_POST['is_important'] !== 'false') ? 1 : 0,
      ':is_read'      => (!empty($_POST['is_read']) && $_POST['is_read'] !== '0' && $_POST['is_read'] !== 'false') ? 1 : 0,
      ':dedupe_key'   => trim((string)($_POST['dedupe_key'] ?? '')) ?: null,
      ':created_at'   => date('Y-m-d H:i:s'),
    ]);

    aurelia_json_response(201, ['success' => true, 'notif_code' => $code]);
  }

  aurelia_json_response(405, ['success' => false, 'message' => 'Method not allowed.']);
} catch (Throwable $e) {
  aurelia_json_response(500, ['success' => false, 'message' => $e->getMessage()]);
}