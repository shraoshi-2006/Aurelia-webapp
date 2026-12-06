<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/db.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
  $pdo = aurelia_get_db();

  // 1. FETCH ATTENDANCE PUNCHES JOINED WITH STAFF (GET)
  if ($method === 'GET') {
    $stmt = $pdo->query(
      'SELECT a.id, a.emp_id, a.att_date, a.check_in, a.check_out, a.status, a.notes,
              s.emp_code, s.name AS emp_name, s.role, s.department, s.shift
       FROM attendance_records a
       JOIN staff s ON a.emp_id = s.id
       ORDER BY a.att_date DESC, a.id DESC'
    );
    aurelia_json_response(200, [
      'success' => true,
      'data' => $stmt->fetchAll(),
    ]);
  }

  // 2. LOG / UPDATE / DELETE PUNCH (POST)
  if ($method === 'POST') {
    $action = trim((string)($_POST['action'] ?? 'upsert'));

    // 2a. DELETE BY INT ID
    if ($action === 'delete') {
      $id = (int)($_POST['id'] ?? 0);
      if ($id <= 0) {
        aurelia_json_response(400, ['success' => false, 'message' => 'Valid attendance ID is required.']);
      }
      $stmt = $pdo->prepare('DELETE FROM attendance_records WHERE id = :id');
      $stmt->execute([':id' => $id]);
      aurelia_json_response(200, ['success' => true, 'message' => 'Attendance record deleted.']);
    }

    // 2b. INSERT OR UPDATE PUNCH (Prepared SQL INSERT ... ON DUPLICATE KEY UPDATE)
    $empId    = (int)($_POST['emp_id'] ?? 0);
    $attDate  = trim((string)($_POST['att_date'] ?? date('Y-m-d')));
    $checkIn  = trim((string)($_POST['check_in'] ?? ''));
    $checkOut = trim((string)($_POST['check_out'] ?? ''));
    $status   = trim((string)($_POST['status'] ?? 'Present'));
    $notes    = trim((string)($_POST['notes'] ?? ''));

    if ($empId <= 0 || $attDate === '') {
      aurelia_json_response(422, ['success' => false, 'message' => 'Valid employee and attendance date are required.']);
    }
    if ($status === '') $status = 'Present';

    $stmt = $pdo->prepare(
      'INSERT INTO attendance_records (emp_id, att_date, check_in, check_out, status, notes)
       VALUES (:emp_id, :att_date, :check_in, :check_out, :status, :notes)
       ON DUPLICATE KEY UPDATE
         check_in  = VALUES(check_in),
         check_out = VALUES(check_out),
         status    = VALUES(status),
         notes     = VALUES(notes)'
    );
    $stmt->execute([
      ':emp_id'    => $empId,
      ':att_date'  => $attDate,
      ':check_in'  => $checkIn !== '' ? $checkIn : null,
      ':check_out' => $checkOut !== '' ? $checkOut : null,
      ':status'    => $status,
      ':notes'     => $notes !== '' ? $notes : null,
    ]);

    aurelia_json_response(201, [
      'success' => true,
      'message' => 'Attendance punch saved to MySQL.',
    ]);
  }

  aurelia_json_response(405, ['success' => false, 'message' => 'Method not allowed.']);
} catch (PDOException $e) {
  aurelia_json_response(500, ['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
} catch (Throwable $e) {
  aurelia_json_response(500, ['success' => false, 'message' => $e->getMessage()]);
}