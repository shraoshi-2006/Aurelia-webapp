<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
  $pdo = aurelia_get_db();
  aurelia_require_auth($pdo);

  // 1. FETCH ALL departments (GET)
  if ($method === 'GET') {
    $stmt = $pdo->query(
      'SELECT id, code, name, head_name, location, staff_count, shift, description, status, created_at
       FROM departments
       ORDER BY id DESC'
    );
    aurelia_json_response(200, [
      'success' => true,
      'data' => $stmt->fetchAll(),
    ]);
  }

  // 2. CREATE OR DELETE (POST)
  if ($method === 'POST') {
    $action = trim((string)($_POST['action'] ?? 'create'));

    // 2a. DELETE BY INT ID
    if ($action === 'delete') {
      $id = (int)($_POST['id'] ?? 0);
      if ($id <= 0) {
        aurelia_json_response(400, ['success' => false, 'message' => 'Valid department ID is required.']);
      }
      $stmt = $pdo->prepare('DELETE FROM departments WHERE id = :id');
      $stmt->execute([':id' => $id]);
      aurelia_json_response(200, ['success' => true, 'message' => 'Department deleted.']);
    }

    // 2b. INSERT NEW DEPARTMENT (Prepared SQL INSERT)
    $name = trim((string)($_POST['name'] ?? ''));
    $code = strtoupper(trim((string)($_POST['code'] ?? '')));
    $headName = trim((string)($_POST['head_name'] ?? ''));
    $location = trim((string)($_POST['location'] ?? ''));
    $staffCount = max(0, (int)($_POST['staff_count'] ?? 0));
    $shift = trim((string)($_POST['shift'] ?? 'Morning & Evening (2 Shifts)'));
    $description = trim((string)($_POST['description'] ?? ''));
    $status = trim((string)($_POST['status'] ?? 'Active'));

    if ($name === '') {
      aurelia_json_response(422, ['success' => false, 'message' => 'Department name is required.']);
    }
    if ($code === '') {
      $code = 'DEPT-' . strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 3));
    }
    if ($headName === '') $headName = 'Assigned Supervisor';
    if ($location === '') $location = 'Main Complex';
    if ($description === '') $description = 'Operational hotel division.';
    if ($status === '') $status = 'Active';

    $stmt = $pdo->prepare(
      'INSERT INTO departments (code, name, head_name, location, staff_count, shift, description, status)
       VALUES (:code, :name, :head_name, :location, :staff_count, :shift, :description, :status)'
    );
    $stmt->execute([
      ':code' => $code,
      ':name' => $name,
      ':head_name' => $headName,
      ':location' => $location,
      ':staff_count' => $staffCount,
      ':shift' => $shift,
      ':description' => $description,
      ':status' => $status,
    ]);

    $newId = (int)$pdo->lastInsertId();
    aurelia_json_response(201, [
      'success' => true,
      'message' => 'Department created successfully.',
      'data' => [
        'id' => $newId,
        'code' => $code,
        'name' => $name,
        'head_name' => $headName,
        'location' => $location,
        'staff_count' => $staffCount,
        'shift' => $shift,
        'description' => $description,
        'status' => $status,
      ],
    ]);
  }

  aurelia_json_response(405, ['success' => false, 'message' => 'Method not allowed.']);
} catch (PDOException $e) {
  if ((string)$e->getCode() === '23000') {
    aurelia_json_response(409, ['success' => false, 'message' => 'Department name or code already exists.']);
  }
  aurelia_json_response(500, ['success' => false, 'message' => 'Database error occurred.']);
} catch (Throwable $e) {
  aurelia_json_response(500, ['success' => false, 'message' => $e->getMessage()]);
}