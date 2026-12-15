<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
  $pdo = aurelia_get_db();
  aurelia_require_auth($pdo);

  // 1. FETCH ATTENDANCE PUNCHES OR MONTHLY REPORT (GET)
  if ($method === 'GET') {
    $mode = trim((string)($_GET['mode'] ?? 'list'));

    if ($mode === 'report') {
      $month = trim((string)($_GET['month'] ?? ''));
      $dateJoinCond = '';
      $params = [];
      if ($month !== '' && $month !== 'all' && preg_match('/^\d{4}-\d{2}$/', $month)) {
        $dateJoinCond = " AND DATE_FORMAT(a.att_date, '%Y-%m') = :month";
        $params[':month'] = $month;
      }

      $sql = "
        SELECT
          s.id AS emp_id,
          s.emp_code,
          s.name AS emp_name,
          s.role,
          s.department,
          s.shift,
          COUNT(a.id) AS logged_days,
          SUM(CASE WHEN a.status IN ('Present', 'Late', 'Half Day') THEN 1 ELSE 0 END) AS present_days,
          SUM(CASE WHEN a.status = 'Late' THEN 1 ELSE 0 END) AS late_days,
          SUM(CASE WHEN a.status = 'On Leave' THEN 1 ELSE 0 END) AS leave_days,
          SUM(CASE WHEN a.status = 'Absent' THEN 1 ELSE 0 END) AS absent_days,
          SUM(
            CASE
              WHEN a.check_in IS NOT NULL AND a.check_out IS NOT NULL THEN
                CASE
                  WHEN TIME_TO_SEC(a.check_out) >= TIME_TO_SEC(a.check_in)
                    THEN TIMESTAMPDIFF(MINUTE, a.check_in, a.check_out)
                  ELSE TIMESTAMPDIFF(MINUTE, a.check_in, a.check_out) + 1440
                END
              ELSE 0
            END
          ) AS total_minutes,
          SUM(
            CASE
              WHEN a.check_in IS NOT NULL AND a.check_out IS NOT NULL THEN
                GREATEST(0, (
                  CASE
                    WHEN TIME_TO_SEC(a.check_out) >= TIME_TO_SEC(a.check_in)
                      THEN TIMESTAMPDIFF(MINUTE, a.check_in, a.check_out)
                    ELSE TIMESTAMPDIFF(MINUTE, a.check_in, a.check_out) + 1440
                  END
                ) - 480)
              ELSE 0
            END
          ) AS overtime_minutes
        FROM staff s
        LEFT JOIN attendance_records a
          ON a.emp_id = s.id{$dateJoinCond}
        GROUP BY s.id, s.emp_code, s.name, s.role, s.department, s.shift
        ORDER BY s.id ASC
      ";
      $stmt = $pdo->prepare($sql);
      $stmt->execute($params);
      aurelia_json_response(200, [
        'success' => true,
        'month' => $month !== '' ? $month : 'all',
        'data' => $stmt->fetchAll(),
      ]);
    }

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

    // 2a. DELETE BY INT ID(S)
    if ($action === 'delete') {
      $idList = aurelia_parse_int_id_list($_POST['db_ids'] ?? ($_POST['ids'] ?? ''), (int)($_POST['id'] ?? 0));
      if (empty($idList)) {
        aurelia_json_response(400, ['success' => false, 'message' => 'Valid attendance ID is required.']);
      }
      $deleted = aurelia_delete_by_int_ids($pdo, 'attendance_records', $idList);
      aurelia_json_response(200, ['success' => true, 'message' => 'Attendance record deleted.', 'deleted' => $deleted]);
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
    if ($checkOut !== '' && $checkIn === '') {
      aurelia_json_response(422, ['success' => false, 'message' => 'Clock-In time is required when Clock-Out time is set.']);
    }
    if ($checkIn !== '' && $checkOut !== '') {
      if (!preg_match('/^(\d{2}):(\d{2})(?::\d{2})?$/', $checkIn, $inM) || !preg_match('/^(\d{2}):(\d{2})(?::\d{2})?$/', $checkOut, $outM)) {
        aurelia_json_response(422, ['success' => false, 'message' => 'Invalid Clock-In or Clock-Out time format.']);
      }
      $inMins  = ((int)$inM[1]) * 60 + (int)$inM[2];
      $outMins = ((int)$outM[1]) * 60 + (int)$outM[2];
      if ($outMins === $inMins) {
        aurelia_json_response(422, ['success' => false, 'message' => 'Clock-Out time cannot be the same as Clock-In time.']);
      }
      if ($outMins < $inMins) {
        $overnightMins = (24 * 60 - $inMins) + $outMins;
        if ($inMins < 18 * 60 || $overnightMins > 14 * 60) {
          aurelia_json_response(422, ['success' => false, 'message' => 'Clock-Out time cannot be earlier than Clock-In time (did you mean PM instead of AM?).']);
        }
      }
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