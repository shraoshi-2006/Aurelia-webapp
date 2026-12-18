<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

/**
 * Compute the next sequential unique HR code (e.g. HR-2026-01, HR-2026-02).
 */
function aurelia_hr_next_code(PDO $pdo, array $usedCodes = []): string
{
  $year = date('Y');
  $prefix = 'HR-' . $year . '-';
  $maxSeq = 0;

  if (empty($usedCodes)) {
    $rows = $pdo->query('SELECT emp_code FROM hr_documents')->fetchAll(PDO::FETCH_COLUMN);
    foreach ($rows as $c) {
      $codeStr = strtoupper(trim((string)$c));
      if ($codeStr !== '') {
        $usedCodes[$codeStr] = true;
      }
    }
  }

  foreach (array_keys($usedCodes) as $codeStr) {
    if (preg_match('/^' . preg_quote($prefix, '/') . '(\d+)$/i', $codeStr, $m)) {
      $num = (int)$m[1];
      if ($num > $maxSeq) {
        $maxSeq = $num;
      }
    }
  }

  $seq = $maxSeq + 1;
  do {
    $candidate = $prefix . str_pad((string)$seq, 2, '0', STR_PAD_LEFT);
    $seq++;
  } while (isset($usedCodes[strtoupper($candidate)]));

  return $candidate;
}

/**
 * Migrate any legacy EMP-/dept codes in hr_documents to unique HR-YYYY-XX IDs.
 */
function aurelia_hr_normalize_codes(PDO $pdo): void
{
  $rows = $pdo->query('SELECT id, emp_code FROM hr_documents ORDER BY id ASC')->fetchAll();
  $used = [];
  $needsUpdate = [];

  foreach ($rows as $r) {
    $id = (int)$r['id'];
    $code = strtoupper(trim((string)($r['emp_code'] ?? '')));
    if ($code !== '' && preg_match('/^HR-\d{4}-\d+$/', $code) && !isset($used[$code])) {
      $used[$code] = true;
    } else {
      $needsUpdate[] = ['id' => $id, 'old_code' => $code];
    }
  }

  if (empty($needsUpdate)) {
    return;
  }

  $upd = $pdo->prepare('UPDATE hr_documents SET emp_code = :emp_code WHERE id = :id');
  foreach ($needsUpdate as $item) {
    $newCode = '';
    if (preg_match('/^EMP-(\d{4})-(\d+)$/i', $item['old_code'], $m)) {
      $candidate = 'HR-' . $m[1] . '-' . str_pad((string)(int)$m[2], 2, '0', STR_PAD_LEFT);
      if (!isset($used[strtoupper($candidate)])) {
        $newCode = $candidate;
      }
    }
    if ($newCode === '') {
      $newCode = aurelia_hr_next_code($pdo, $used);
    }
    $used[strtoupper($newCode)] = true;
    $upd->execute([':emp_code' => $newCode, ':id' => $item['id']]);
  }
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
  $pdo = aurelia_get_db();
  aurelia_require_auth($pdo);

  // 1. FETCH ALL HR RECORDS (GET)
  if ($method === 'GET') {
    aurelia_hr_normalize_codes($pdo);
    $pdo->exec("UPDATE hr_documents SET format = 'PDF' WHERE format IS NULL OR UPPER(TRIM(format)) NOT IN ('PDF', 'DOCX')");
    $stmt = $pdo->query(
      'SELECT id, doc_code, staff_id, emp_code, emp_name, avatar, initials,
              department, dept_code, format, is_verified, title, body
       FROM hr_documents
       ORDER BY id DESC'
    );
    $rows = $stmt->fetchAll();
    foreach ($rows as &$row) {
      $fmt = strtoupper(trim((string)($row['format'] ?? '')));
      $row['format'] = ($fmt === 'DOCX') ? 'DOCX' : 'PDF';
    }
    unset($row);
    aurelia_json_response(200, [
      'success' => true,
      'data' => $rows,
    ]);
  }

  // 2. CREATE OR DELETE (POST)
  if ($method === 'POST') {
    $action = trim((string)($_POST['action'] ?? 'create'));

    // 2a. DELETE BY INT ID(S)
    if ($action === 'delete') {
      $idList = aurelia_parse_int_id_list($_POST['db_ids'] ?? ($_POST['ids'] ?? ''), (int)($_POST['id'] ?? 0));
      if (empty($idList)) {
        aurelia_json_response(400, ['success' => false, 'message' => 'Valid Document ID is required.']);
      }
      $deleted = aurelia_delete_by_int_ids($pdo, 'hr_documents', $idList);
      aurelia_json_response(200, ['success' => true, 'message' => 'HR document deleted.', 'deleted' => $deleted]);
    }

    // 2b. UPDATE HR NAME BY INT ID
    if ($action === 'update') {
      $id      = (int)($_POST['id'] ?? 0);
      $empName = trim((string)($_POST['emp_name'] ?? ''));

      if ($id <= 0 || $empName === '') {
        aurelia_json_response(400, ['success' => false, 'message' => 'Valid document ID and HR name are required.']);
      }
      $dupStmt = $pdo->prepare('SELECT id FROM hr_documents WHERE LOWER(TRIM(emp_name)) = LOWER(:emp_name) AND id != :id LIMIT 1');
      $dupStmt->execute([':emp_name' => $empName, ':id' => $id]);
      if ($dupStmt->fetchColumn() !== false) {
        aurelia_json_response(409, ['success' => false, 'message' => 'An HR record with this HR Name already exists. HR Name must be unique.']);
      }
      $stmt = $pdo->prepare(
        'UPDATE hr_documents SET emp_name = :emp_name WHERE id = :id'
      );
      $stmt->execute([
        ':emp_name' => $empName,
        ':id'       => $id,
      ]);
      aurelia_json_response(200, ['success' => true, 'message' => 'HR document updated.']);
    }
    // 2c. INSERT NEW HR DOCUMENT (Prepared SQL INSERT)
    $empName    = trim((string)($_POST['emp_name'] ?? ''));
    $department  = trim((string)($_POST['department'] ?? ''));
    $deptCode     = trim((string)($_POST['dept_code'] ?? ''));
    $format       = trim((string)($_POST['format'] ?? 'PDF'));
    $isverified      = trim((string)($_POST['is_verified'] ?? '1'));
    $title = trim((string)($_POST['title'] ?? ''));
    $body       = trim((string)($_POST['body'] ?? ''));
    $avatar       = trim((string)($_POST['avatar'] ?? ''));

    if ($deptCode === '' && $department !== '') {
  $deptCode = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $department), 0, 2) ?: 'HR');
} else {
  $deptCode = strtoupper($deptCode);
}
if ($empName === '' || $deptCode === '' || $department === '') {
  aurelia_json_response(422, ['success' => false, 'message' => 'HR name, department, and dept code required.']);
}

    // Enforce unique HR Name (independent of Employee List / staff table)
    $dupCheck = $pdo->prepare('SELECT id FROM hr_documents WHERE LOWER(TRIM(emp_name)) = LOWER(:emp_name) LIMIT 1');
    $dupCheck->execute([':emp_name' => $empName]);
    if ($dupCheck->fetchColumn() !== false) {
      aurelia_json_response(409, ['success' => false, 'message' => 'An HR record with this HR Name already exists. HR Name must be unique.']);
    }
    $format = $format !== '' ? strtoupper($format) : 'PDF';
    if (!in_array($format, ['PDF', 'DOCX'], true)) {
      aurelia_json_response(422, ['success' => false, 'message' => 'Only PDF and DOCX formats are allowed.']);
    }

    $vLower = strtolower($isverified);
    if ($vLower === 'rejected' || $vLower === 'reject' || $vLower === '2') {
      $isVerified = 2;
    } elseif ($vLower === 'pending' || $vLower === '0' || $vLower === 'false') {
      $isVerified = 0;
    } else {
      $isVerified = 1;
    }
    if ($title === '') $title = $department . ' Official Document';

    // Initials generate
    $parts = preg_split('/\s+/', $empName) ?: [];
    $initials = count($parts) >= 2
      ? strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1))
      : strtoupper(substr($empName, 0, 2));

    aurelia_hr_normalize_codes($pdo);
    $staffId = null;
    $empCode = aurelia_hr_next_code($pdo);
    $docCode = 'doc-' . strtolower($deptCode) . '-' . time() . '-' . random_int(10, 99);

    // Column avatar varchar(255) thakle base64 skip koro jate truncate error na ashe
    $avatarVal = ($avatar !== '' ) ? $avatar : null;

    $stmt = $pdo->prepare(
      'INSERT INTO hr_documents
        (doc_code, staff_id, emp_code, emp_name, avatar, initials, department, dept_code, format, is_verified, title, body)
       VALUES
        (:doc_code, :staff_id, :emp_code, :emp_name, :avatar, :initials, :department, :dept_code, :format, :is_verified, :title, :body)'
    );
    $stmt->execute([
      ':doc_code'    => $docCode,
      ':staff_id'    => $staffId,
      ':emp_code'    => $empCode,
      ':emp_name'    => $empName,
      ':avatar'      => $avatarVal,
      ':initials'    => $initials,
      ':department'  => $department,
      ':dept_code'   => $deptCode,
      ':format'      => $format,
      ':is_verified' => $isVerified,
      ':title'       => $title,
      ':body'        => $body !== '' ? $body : null,
    ]);

    aurelia_json_response(201, [
      'success' => true,
      'message' => 'HR document saved to MySQL.',
      'data' => ['id' => (int)$pdo->lastInsertId(), 'doc_code' => $docCode, 'emp_code' => $empCode],
    ]);
  }

  aurelia_json_response(405, ['success' => false, 'message' => 'Method not allowed.']);
} catch (PDOException $e) {
  if ((string)$e->getCode() === '23000') {
    aurelia_json_response(409, ['success' => false, 'message' => 'Document code already exists.']);
  }
  aurelia_json_response(500, ['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
} catch (Throwable $e) {
  aurelia_json_response(500, ['success' => false, 'message' => $e->getMessage()]);
}