<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
  $pdo = aurelia_get_db();
  aurelia_require_auth($pdo);

  // 1. FETCH ALL holidays (GET)
  if ($method === 'GET') {
    $stmt = $pdo->query(
      'SELECT id, name, holiday_date, type, description
       FROM holidays
       ORDER BY holiday_date ASC'
    );
    aurelia_json_response(200, [
      'success' => true,
      'data' => $stmt->fetchAll(),
    ]);
  }

  // 2. CREATE OR DELETE (POST)
  if ($method === 'POST') {
    $action = trim((string)($_POST['action'] ?? 'create'));

    // 2a. DELETE BY INT ID(S)
    if ($action === 'delete') {
      $idList = aurelia_parse_int_id_list($_POST['db_ids'] ?? ($_POST['ids'] ?? ''), (int)($_POST['id'] ?? 0));
      if (empty($idList)) {
        aurelia_json_response(400, ['success' => false, 'message' => 'Valid holiday ID is required.']);
      }
      $deleted = aurelia_delete_by_int_ids($pdo, 'holidays', $idList);
      aurelia_json_response(200, ['success' => true, 'message' => 'Holiday deleted.', 'deleted' => $deleted]);
    }

    // 2b. INSERT NEW DEPARTMENT (Prepared SQL INSERT)
    
    $name        = trim((string)($_POST['name'] ?? ''));
    $holidayDate = trim((string)($_POST['holiday_date'] ?? ''));
    $type        = trim((string)($_POST['type'] ?? 'Public Holiday'));
    $description = trim((string)($_POST['description'] ?? ''));

    if ($name === '' || $holidayDate === '') {
      aurelia_json_response(422, ['success' => false, 'message' => 'Holiday name and date (YYYY-MM-DD) are required.']);
    }
    if ($type === '') $type = 'Public Holiday';

    $stmt = $pdo->prepare(
      'INSERT INTO holidays (name, holiday_date, type, description)
       VALUES (:name, :holiday_date, :type, :description)'
    );
    $stmt->execute([
      ':name'         => $name,
      ':holiday_date' => $holidayDate,
      ':type'         => $type,
      ':description'  => $description !== '' ? $description : null,
    ]);

    $newId = (int)$pdo->lastInsertId();
    aurelia_json_response(201, [
      'success' => true,
      'message' => 'Holiday added successfully.',
      'data' => [
        'id'           => $newId,
        'name'         => $name,
        'holiday_date' => $holidayDate,
        'type'         => $type,
        'description'  => $description !== '' ? $description : null,
      ],
    ]);
  }

  aurelia_json_response(405, ['success' => false, 'message' => 'Method not allowed.']);
} catch (Throwable $e) {
  aurelia_json_response(500, ['success' => false, 'message' => 'Database error occurred.']);
}