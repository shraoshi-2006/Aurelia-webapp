<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

/**
 * Ensure attendance_records can store punches for both staff (emp_id) and HR (hr_id).
 */
function aurelia_ensure_attendance_hr_support(PDO $pdo): void
{
  static $checked = false;
  if ($checked) {
    return;
  }
  $checked = true;

  try {
    $cols = $pdo->query('SHOW COLUMNS FROM attendance_records')->fetchAll();
    $colMap = [];
    foreach ($cols as $c) {
      $colMap[strtolower((string)($c['Field'] ?? ''))] = $c;
    }

    if (isset($colMap['emp_id']) && strtoupper((string)($colMap['emp_id']['Null'] ?? 'NO')) !== 'YES') {
      $empType = trim((string)($colMap['emp_id']['Type'] ?? 'int(11)'));
      if ($empType === '') {
        $empType = 'INT';
      }
      $pdo->exec("ALTER TABLE attendance_records MODIFY COLUMN emp_id {$empType} NULL DEFAULT NULL");
    }

    if (!isset($colMap['hr_id'])) {
      $pdo->exec('ALTER TABLE attendance_records ADD COLUMN hr_id INT NULL DEFAULT NULL AFTER emp_id');
    }

    $idxRows = $pdo->query("SHOW INDEX FROM attendance_records WHERE Key_name = 'uq_att_hr_date'")->fetchAll();
    if (empty($idxRows)) {
      $pdo->exec('ALTER TABLE attendance_records ADD UNIQUE KEY uq_att_hr_date (hr_id, att_date)');
    }

    // One-time initial HR punch seed so HR Team appears alongside Employees in Attendance List
    if ((bool)$pdo->query("SHOW TABLES LIKE 'hr_documents'")->fetchColumn()) {
      $seeded = false;
      $hasSettings = (bool)$pdo->query("SHOW TABLES LIKE 'app_settings'")->fetchColumn();
      if ($hasSettings) {
        $chkSeed = $pdo->prepare("SELECT setting_value FROM app_settings WHERE setting_key = 'aurelia_hr_attendance_seeded_v1' LIMIT 1");
        $chkSeed->execute();
        $seeded = ($chkSeed->fetchColumn() === '1');
      }

      if (!$seeded) {
        $hrPunchCount = (int)$pdo->query('SELECT COUNT(*) FROM attendance_records WHERE hr_id IS NOT NULL')->fetchColumn();
        if ($hrPunchCount === 0) {
          $latestDate = (string)($pdo->query('SELECT MAX(att_date) FROM attendance_records')->fetchColumn() ?: date('Y-m-d'));
          if ($latestDate === '') {
            $latestDate = date('Y-m-d');
          }
          $hrIds = $pdo->query('SELECT id FROM hr_documents ORDER BY id ASC')->fetchAll(PDO::FETCH_COLUMN);
          $insHr = $pdo->prepare(
            'INSERT IGNORE INTO attendance_records (emp_id, hr_id, att_date, check_in, check_out, status, notes)
             VALUES (NULL, :hr_id, :att_date, :check_in, :check_out, :status, :notes)'
          );
          foreach ($hrIds as $hid) {
            $insHr->execute([
              ':hr_id'     => (int)$hid,
              ':att_date'  => $latestDate,
              ':check_in'  => '09:00:00',
              ':check_out' => '17:30:00',
              ':status'    => 'Present',
              ':notes'     => 'HR Administration daily roster punch',
            ]);
          }
        }
        if ($hasSettings) {
          $pdo->prepare(
            "INSERT INTO app_settings (setting_key, setting_value) VALUES ('aurelia_hr_attendance_seeded_v1', '1')
             ON DUPLICATE KEY UPDATE setting_value = '1'"
          )->execute();
        }
      }
    }
  } catch (Throwable $e) {
    // Non-fatal on constrained DB permissions
  }
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
  $pdo = aurelia_get_db();
  aurelia_require_auth($pdo);
  aurelia_ensure_attendance_hr_support($pdo);

  // Ensure staff defaults are cleanly separated from HR (Shraoshi/Piyush stay HR only)
  try {
    $pdo->prepare("UPDATE staff SET name = 'Ananya Sen', email = 'ananya.sen@aureliahotel.com' WHERE UPPER(emp_code) = 'EMP-2026-01' AND LOWER(TRIM(name)) = 'shraoshi basak'")->execute();
    $pdo->prepare("UPDATE staff SET name = 'Rohan Mehta', email = 'rohan.mehta@aureliahotel.com' WHERE UPPER(emp_code) = 'EMP-2026-02' AND LOWER(TRIM(name)) = 'piyush barua'")->execute();
  } catch (Throwable $e) {
    // Non-fatal
  }

  // 1. FETCH ATTENDANCE ROSTER / PUNCHES / MONTHLY REPORT (GET)
  if ($method === 'GET') {
    $mode = trim((string)($_GET['mode'] ?? 'list'));

    if ($mode === 'roster') {
      $roster = [];
      $staffRows = $pdo->query('SELECT id, emp_code, name, role, department, shift FROM staff ORDER BY id ASC')->fetchAll();
      foreach ($staffRows as $sr) {
        $sid = (int)$sr['id'];
        $roster[] = [
          'person_key'  => 'emp:' . $sid,
          'roster_type' => 'emp',
          'id'          => $sid,
          'emp_code'    => (string)($sr['emp_code'] ?? ''),
          'name'        => (string)($sr['name'] ?? ''),
          'role'        => (string)($sr['role'] ?? 'Staff'),
          'department'  => (string)($sr['department'] ?? 'Front Office'),
          'shift'       => (string)($sr['shift'] ?? 'Morning'),
        ];
      }
      if ((bool)$pdo->query("SHOW TABLES LIKE 'hr_documents'")->fetchColumn()) {
        $hrRows = $pdo->query('SELECT id, emp_code, emp_name, department FROM hr_documents ORDER BY id ASC')->fetchAll();
        foreach ($hrRows as $hr) {
          $hid = (int)$hr['id'];
          $roster[] = [
            'person_key'  => 'hr:' . $hid,
            'roster_type' => 'hr',
            'id'          => $hid,
            'emp_code'    => (string)($hr['emp_code'] ?? ('HR-2026-' . str_pad((string)$hid, 2, '0', STR_PAD_LEFT))),
            'name'        => (string)($hr['emp_name'] ?? ''),
            'role'        => 'HR Administration',
            'department'  => (string)($hr['department'] ?? 'Human Resources'),
            'shift'       => 'Morning (09:00 - 17:30)',
          ];
        }
      }
      aurelia_json_response(200, [
        'success' => true,
        'data'    => $roster,
      ]);
    }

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
          CONCAT('emp:', s.id) AS person_key,
          'emp' AS roster_type,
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
      $reportRows = $stmt->fetchAll();

      if ((bool)$pdo->query("SHOW TABLES LIKE 'hr_documents'")->fetchColumn()) {
        $hrSql = "
          SELECT
            CONCAT('hr:', h.id) AS person_key,
            'hr' AS roster_type,
            h.id AS emp_id,
            h.emp_code,
            h.emp_name,
            'HR Administration' AS role,
            h.department,
            'Morning (09:00 - 17:30)' AS shift,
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
          FROM hr_documents h
          LEFT JOIN attendance_records a
            ON a.hr_id = h.id{$dateJoinCond}
          GROUP BY h.id, h.emp_code, h.emp_name, h.department
          ORDER BY h.id ASC
        ";
        $hrStmt = $pdo->prepare($hrSql);
        $hrStmt->execute($params);
        $reportRows = array_merge($reportRows, $hrStmt->fetchAll());
      }

      aurelia_json_response(200, [
        'success' => true,
        'month' => $month !== '' ? $month : 'all',
        'data' => $reportRows,
      ]);
    }

    $stmt = $pdo->query(
      "SELECT a.id, a.emp_id, a.hr_id,
              CASE WHEN a.hr_id IS NOT NULL THEN CONCAT('hr:', a.hr_id) ELSE CONCAT('emp:', a.emp_id) END AS person_key,
              CASE WHEN a.hr_id IS NOT NULL THEN 'hr' ELSE 'emp' END AS roster_type,
              a.att_date, a.check_in, a.check_out, a.status, a.notes,
              COALESCE(h.emp_code, s.emp_code) AS emp_code,
              COALESCE(h.emp_name, s.name) AS emp_name,
              CASE WHEN a.hr_id IS NOT NULL THEN 'HR Administration' ELSE s.role END AS role,
              COALESCE(h.department, s.department) AS department,
              CASE WHEN a.hr_id IS NOT NULL THEN 'Morning (09:00 - 17:30)' ELSE s.shift END AS shift
       FROM attendance_records a
       LEFT JOIN staff s ON a.emp_id = s.id
       LEFT JOIN hr_documents h ON a.hr_id = h.id
       WHERE s.id IS NOT NULL OR h.id IS NOT NULL
       ORDER BY a.att_date DESC, a.id DESC"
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
    $rawPerson = trim((string)($_POST['emp_id'] ?? ($_POST['person_key'] ?? '')));
    $empId     = null;
    $hrId      = null;
    if (preg_match('/^hr:(\d+)$/i', $rawPerson, $m)) {
      $hrId = (int)$m[1];
    } elseif (preg_match('/^emp:(\d+)$/i', $rawPerson, $m)) {
      $empId = (int)$m[1];
    } elseif (ctype_digit($rawPerson) && (int)$rawPerson > 0) {
      $empId = (int)$rawPerson;
    }

    $attDate  = trim((string)($_POST['att_date'] ?? date('Y-m-d')));
    $checkIn  = trim((string)($_POST['check_in'] ?? ''));
    $checkOut = trim((string)($_POST['check_out'] ?? ''));
    $status   = trim((string)($_POST['status'] ?? 'Present'));
    $notes    = trim((string)($_POST['notes'] ?? ''));

    if (($empId === null || $empId <= 0) && ($hrId === null || $hrId <= 0)) {
      aurelia_json_response(422, ['success' => false, 'message' => 'Valid employee or HR member and attendance date are required.']);
    }
    if ($attDate === '') {
      aurelia_json_response(422, ['success' => false, 'message' => 'Valid attendance date is required.']);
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
      'INSERT INTO attendance_records (emp_id, hr_id, att_date, check_in, check_out, status, notes)
       VALUES (:emp_id, :hr_id, :att_date, :check_in, :check_out, :status, :notes)
       ON DUPLICATE KEY UPDATE
         check_in  = VALUES(check_in),
         check_out = VALUES(check_out),
         status    = VALUES(status),
         notes     = VALUES(notes)'
    );
    $stmt->execute([
      ':emp_id'    => $empId,
      ':hr_id'     => $hrId,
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