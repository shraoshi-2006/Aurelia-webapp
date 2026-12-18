<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
  $pdo = aurelia_get_db();
  aurelia_require_auth($pdo);

  // One-time safe sync: move Shraoshi Basak / Piyush Barua out of Employee roster (keep them strictly as HR)
  try {
    $pdo->prepare("UPDATE staff SET name = 'Ananya Sen', email = 'ananya.sen@aureliahotel.com' WHERE UPPER(emp_code) = 'EMP-2026-01' AND LOWER(TRIM(name)) = 'shraoshi basak'")->execute();
    $pdo->prepare("UPDATE staff SET name = 'Rohan Mehta', email = 'rohan.mehta@aureliahotel.com' WHERE UPPER(emp_code) = 'EMP-2026-02' AND LOWER(TRIM(name)) = 'piyush barua'")->execute();
  } catch (Throwable $e) {
    // Non-fatal
  }

  // 1. FETCH ALL staff (GET)
  if ($method === 'GET') {
    $stmt = $pdo->query(
      'SELECT id, emp_code, name, role, department, station, shift, status, leave_reason, phone, email, created_at
   FROM staff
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

    // 2a. DELETE BY INT ID(S) OR EMP CODE(S)
    if ($action === 'delete') {
      $idList = aurelia_parse_int_id_list($_POST['db_ids'] ?? ($_POST['ids'] ?? ''), (int)($_POST['id'] ?? 0));
      $deleted = aurelia_delete_by_int_ids($pdo, 'staff', $idList);

      $rawCodes = $_POST['codes'] ?? [];
      if (is_string($rawCodes) && trim($rawCodes) !== '') {
        $decoded = json_decode($rawCodes, true);
        $rawCodes = is_array($decoded) ? $decoded : array_map('trim', explode(',', $rawCodes));
      }
      if ($deleted === 0 && is_array($rawCodes)) {
        $codes = array_values(array_unique(array_filter(array_map(static function ($c): string {
          return strtoupper(trim((string)$c));
        }, $rawCodes), static function (string $c): bool {
          return $c !== '';
        })));
        if (!empty($codes)) {
          $ph = implode(', ', array_fill(0, count($codes), '?'));
          $stmt = $pdo->prepare("DELETE FROM staff WHERE emp_code IN ({$ph})");
          $stmt->execute($codes);
          $deleted += $stmt->rowCount();
        }
      }

      if (empty($idList) && empty($rawCodes)) {
        aurelia_json_response(400, ['success' => false, 'message' => 'Valid staff ID is required.']);
      }
      aurelia_json_response(200, ['success' => true, 'message' => 'Staff member deleted.', 'deleted' => $deleted]);
    }

    // 2b. INSERT NEW staff member (Prepared SQL INSERT)
    
     if ($action === 'update') {
      $id          = (int)($_POST['id'] ?? 0);
      $status      = trim((string)($_POST['status'] ?? 'On Duty'));
      $leaveReason = trim((string)($_POST['leave_reason'] ?? ''));

      if ($id <= 0) {
        aurelia_json_response(400, ['success' => false, 'message' => 'Valid staff ID is required.']);
      }
      $stmt = $pdo->prepare(
        'UPDATE staff SET status = :status, leave_reason = :leave_reason WHERE id = :id'
      );
      $stmt->execute([
        ':status'       => $status !== '' ? $status : 'On Duty',
        ':leave_reason' => ($status === 'On Leave' && $leaveReason !== '') ? $leaveReason : null,
        ':id'           => $id,
      ]);
      aurelia_json_response(200, ['success' => true, 'message' => 'Staff status updated.']);
    }
     // 2c. INSERT NEW STAFF (Prepared SQL INSERT)
    $empCode     = strtoupper(trim((string)($_POST['emp_code'] ?? '')));
    $name        = trim((string)($_POST['name'] ?? ''));
    $role        = trim((string)($_POST['role'] ?? ''));
    $department  = trim((string)($_POST['department'] ?? ''));
    $station     = trim((string)($_POST['station'] ?? ''));
    $shift       = trim((string)($_POST['shift'] ?? ''));
    $status      = trim((string)($_POST['status'] ?? 'On Duty'));
    $leaveReason = trim((string)($_POST['leave_reason'] ?? ''));
    $phone       = trim((string)($_POST['phone'] ?? ''));
    $email       = trim((string)($_POST['email'] ?? ''));

    if ($name === '' || $role === '' || $department === '') {
      aurelia_json_response(422, ['success' => false, 'message' => 'Name, role, and department are required.']);
    }
    if ($empCode === '') {
      $empCode = 'AUR-EMP-' . date('Y') . '-' . random_int(100, 999);
    }
    if ($status === '') $status = 'On Duty';

    $stmt = $pdo->prepare(
      'INSERT INTO staff (emp_code, name, role, department, station, shift, status, leave_reason, phone, email)
       VALUES (:emp_code, :name, :role, :department, :station, :shift, :status, :leave_reason, :phone, :email)'
    );
    $stmt->execute([
      ':emp_code'     => $empCode,
      ':name'         => $name,
      ':role'         => $role,
      ':department'   => $department,
      ':station'      => $station !== '' ? $station : null,
      ':shift'        => $shift !== '' ? $shift : null,
      ':status'       => $status,
      ':leave_reason' => ($status === 'On Leave' && $leaveReason !== '') ? $leaveReason : null,
      ':phone'        => $phone !== '' ? $phone : null,
      ':email'        => $email !== '' ? $email : null,
    ]);

    $newId = (int)$pdo->lastInsertId();
    aurelia_json_response(201, [
      'success' => true,
      'message' => 'Staff member onboarded successfully.',
      'data' => [
        'id'           => $newId,
        'emp_code'     => $empCode,
        'name'         => $name,
        'role'         => $role,
        'department'   => $department,
        'station'      => $station,
        'shift'        => $shift,
        'status'       => $status,
        'leave_reason' => $leaveReason !== '' ? $leaveReason : null,
        'phone'        => $phone,
        'email'        => $email,
      ],
    ]);
  }

  aurelia_json_response(405, ['success' => false, 'message' => 'Method not allowed.']);
} catch (PDOException $e) {
  if ((string)$e->getCode() === '23000') {
    aurelia_json_response(409, ['success' => false, 'message' => 'Employee code or record already exists.']);
  }
  aurelia_json_response(500, ['success' => false, 'message' => 'Database error occurred.']);
} catch (Throwable $e) {
  aurelia_json_response(500, ['success' => false, 'message' => $e->getMessage()]);
}