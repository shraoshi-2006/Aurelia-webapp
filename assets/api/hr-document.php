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

/**
 * Ensure optional file_path column exists on hr_documents for uploaded device templates.
 */
function aurelia_hr_ensure_file_path_column(PDO $pdo): void
{
  static $checked = false;
  if ($checked) {
    return;
  }
  $checked = true;
  try {
    $col = $pdo->query("SHOW COLUMNS FROM hr_documents LIKE 'file_path'")->fetch();
    if (!$col) {
      $pdo->exec('ALTER TABLE hr_documents ADD COLUMN file_path VARCHAR(255) NULL DEFAULT NULL AFTER body');
    }
  } catch (Throwable $e) {
    // Ignore if already exists or ALTER not permitted; handled gracefully on queries
  }
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
  $pdo = aurelia_get_db();
  aurelia_require_auth($pdo);
  aurelia_hr_ensure_file_path_column($pdo);

  // 1. FETCH ALL HR RECORDS (GET)
  if ($method === 'GET') {
    aurelia_hr_normalize_codes($pdo);
    $pdo->exec("UPDATE hr_documents SET format = 'PDF' WHERE format IS NULL OR UPPER(TRIM(format)) NOT IN ('PDF', 'DOCX')");
    $stmt = $pdo->query(
      'SELECT id, doc_code, staff_id, emp_code, emp_name, avatar, initials,
              department, dept_code, format, is_verified, title, body, file_path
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
      $filesToUnlink = [];
      try {
        $placeholders = implode(',', array_fill(0, count($idList), '?'));
        $fileStmt = $pdo->prepare("SELECT file_path FROM hr_documents WHERE id IN ($placeholders)");
        $fileStmt->execute($idList);
        $filesToUnlink = $fileStmt->fetchAll(PDO::FETCH_COLUMN) ?: [];
      } catch (Throwable $e) {
        $filesToUnlink = [];
      }
      $deleted = aurelia_delete_by_int_ids($pdo, 'hr_documents', $idList);
      $uploadBaseDir = realpath(dirname(__DIR__) . '/uploads/hr-templates');
      if ($uploadBaseDir !== false) {
        foreach ($filesToUnlink as $relPath) {
          $relStr = trim((string)$relPath);
          if ($relStr !== '' && strpos($relStr, 'assets/uploads/hr-templates/') === 0) {
            $candidate = realpath(dirname(__DIR__, 2) . '/' . $relStr);
            if ($candidate !== false && strpos($candidate, $uploadBaseDir) === 0 && is_file($candidate)) {
              @unlink($candidate);
            }
          }
        }
      }
      aurelia_json_response(200, ['success' => true, 'message' => 'HR document deleted.', 'deleted' => $deleted]);
    }

    // 2a-upload. DIRECT DEVICE TEMPLATE UPLOAD (PDF / DOCX)
    if ($action === 'upload_template') {
      if (!isset($_FILES['template_file']) || !is_array($_FILES['template_file'])) {
        aurelia_json_response(400, ['success' => false, 'message' => 'Please choose a PDF or DOCX template file from your device.']);
      }
      $file = $_FILES['template_file'];
      $errCode = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
      if ($errCode !== UPLOAD_ERR_OK) {
        $errMsg = $errCode === UPLOAD_ERR_INI_SIZE || $errCode === UPLOAD_ERR_FORM_SIZE
          ? 'Uploaded file exceeds the server size limit.'
          : 'File upload failed (error code ' . $errCode . ').';
        aurelia_json_response(400, ['success' => false, 'message' => $errMsg]);
      }
      $maxBytes = 15 * 1024 * 1024;
      if ((int)($file['size'] ?? 0) <= 0 || (int)($file['size'] ?? 0) > $maxBytes) {
        aurelia_json_response(422, ['success' => false, 'message' => 'Template file must be between 1 byte and 15 MB.']);
      }

      $origName = basename((string)($file['name'] ?? 'template.pdf'));
      $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
      if (!in_array($ext, ['pdf', 'docx'], true)) {
        aurelia_json_response(422, ['success' => false, 'message' => 'Only PDF and DOCX template files are allowed.']);
      }

      $uploadDir = dirname(__DIR__) . '/uploads/hr-templates';
      if (!is_dir($uploadDir) && !@mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
        aurelia_json_response(500, ['success' => false, 'message' => 'Failed to prepare template upload directory.']);
      }
      $htaccessPath = $uploadDir . '/.htaccess';
      if (!is_file($htaccessPath)) {
        @file_put_contents($htaccessPath, "<FilesMatch \"\\.(php|phtml|php3|php4|php5|phar)$\">\n  Require all denied\n</FilesMatch>\n");
      }

      $storedName = 'tpl_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
      $destPath = $uploadDir . '/' . $storedName;
      if (!move_uploaded_file((string)$file['tmp_name'], $destPath)) {
        aurelia_json_response(500, ['success' => false, 'message' => 'Could not store uploaded template file on server.']);
      }

      $rawBase = pathinfo($origName, PATHINFO_FILENAME);
      $cleanBase = trim((string)preg_replace('/[_-]+/', ' ', (string)$rawBase));
      if ($cleanBase === '') {
        $cleanBase = 'Uploaded Template';
      }
      $displayName = function_exists('mb_substr') ? mb_substr($cleanBase, 0, 90) : substr($cleanBase, 0, 90);
      $suffix = 2;
      $baseCandidate = $displayName;
      $dupStmt = $pdo->prepare('SELECT id FROM hr_documents WHERE LOWER(TRIM(emp_name)) = LOWER(:emp_name) LIMIT 1');
      while (true) {
        $dupStmt->execute([':emp_name' => $displayName]);
        if ($dupStmt->fetchColumn() === false) {
          break;
        }
        $prefix = function_exists('mb_substr') ? mb_substr($baseCandidate, 0, 80) : substr($baseCandidate, 0, 80);
        $displayName = $prefix . ' (' . $suffix . ')';
        $suffix++;
      }

      $words = preg_split('/\s+/', $displayName) ?: [];
      $initials = count($words) >= 2
        ? strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1))
        : strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $displayName) ?: 'TP', 0, 2));

      aurelia_hr_normalize_codes($pdo);
      $empCode = aurelia_hr_next_code($pdo);
      $docCode = 'tpl-dev-' . time() . '-' . random_int(10, 99);
      $formatUpper = strtoupper($ext);
      $relFilePath = 'assets/uploads/hr-templates/' . $storedName;
      $safeOrigHtml = htmlspecialchars($origName, ENT_QUOTES, 'UTF-8');
      $bodyHtml = '<div class="space-y-3"><p class="font-bold text-slate-900">' . htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') . '</p><p class="text-xs text-slate-600">Uploaded Template File: <span class="font-mono font-semibold">' . $safeOrigHtml . '</span> (' . $formatUpper . ')</p></div>';

      $ins = $pdo->prepare(
        'INSERT INTO hr_documents
          (doc_code, staff_id, emp_code, emp_name, avatar, initials, department, dept_code, format, is_verified, title, body, file_path)
         VALUES
          (:doc_code, :staff_id, :emp_code, :emp_name, :avatar, :initials, :department, :dept_code, :format, :is_verified, :title, :body, :file_path)'
      );
      $ins->execute([
        ':doc_code'    => $docCode,
        ':staff_id'    => null,
        ':emp_code'    => $empCode,
        ':emp_name'    => $displayName,
        ':avatar'      => null,
        ':initials'    => $initials,
        ':department'  => 'Template',
        ':dept_code'   => 'TM',
        ':format'      => $formatUpper,
        ':is_verified' => 1,
        ':title'       => $origName,
        ':body'        => $bodyHtml,
        ':file_path'   => $relFilePath,
      ]);

      aurelia_json_response(201, [
        'success' => true,
        'message' => 'Template uploaded successfully.',
        'data' => [
          'id' => (int)$pdo->lastInsertId(),
          'doc_code' => $docCode,
          'emp_code' => $empCode,
          'emp_name' => $displayName,
          'file_path' => $relFilePath,
          'format' => $formatUpper,
        ],
      ]);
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