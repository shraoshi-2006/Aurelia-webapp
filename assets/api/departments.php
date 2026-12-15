<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

/**
 * Seed the 6 baseline hotel departments once when the DB starts empty.
 * Marks completion in app_settings so deleting rows in DB/UI stays deleted.
 */
function aurelia_ensure_default_departments(PDO $pdo): void
{
  $seedKey = 'aurelia_departments_seeded_v1';

  try {
    $chk = $pdo->prepare('SELECT setting_value FROM app_settings WHERE setting_key = :k LIMIT 1');
    $chk->execute([':k' => $seedKey]);
    if ($chk->fetchColumn() !== false) {
      return;
    }
  } catch (Throwable $e) {
    // Fall back safely if app_settings is unavailable
  }

  $existingCount = (int)$pdo->query('SELECT COUNT(*) FROM departments')->fetchColumn();
  if ($existingCount === 0) {
    // Inserted in reverse visual order so ORDER BY id DESC displays FO -> KIT -> FNB -> HK -> ENG -> SEC
    $defaults = [
      ['DEPT-SEC', 'Security & Operations', 'Shraoshi Basak', 'Surveillance Hub & Gates', 0, '24/7 Continuous (3 Shifts)', 'Perimeter surveillance, CCTV monitoring, access control, and fire safety systems.', 'Active'],
      ['DEPT-ENG', 'Engineering & Maintenance', 'Piyush Barua', 'Basements & Tech Core', 0, '24/7 Continuous (3 Shifts)', 'HVAC systems, electricals, plumbing, elevator maintenance, and safety compliance.', 'Active'],
      ['DEPT-HK', 'Housekeeping & Laundry', 'Piyush Barua', 'Floors 1-5 & Service Wing', 0, 'Morning & Evening (2 Shifts)', 'Guest room sanitization, linen management, floor maintenance, and laundry operations.', 'Active'],
      ['DEPT-FNB', 'Food & Beverage / Restaurant', 'Shraoshi Basak', 'Ground & Terrace Bar', 0, 'Morning & Evening (2 Shifts)', 'Table service, Aurelia Bar & Lounge, in-room dining, and banqueting.', 'Active'],
      ['DEPT-KIT', 'Culinary & Kitchen', 'Piyush Barua', 'Main Kitchen Level -1', 0, 'Morning & Evening (2 Shifts)', 'Fine dining preparation, banquets, buffet management, and culinary inventory.', 'Active'],
      ['DEPT-FO', 'Front Office & Concierge', 'Shraoshi Basak', 'Ground Floor Main Lobby', 2, '24/7 Continuous (3 Shifts)', 'Guest check-in/out, concierge, VIP arrivals, baggage handling, and reservations.', 'Active'],
    ];

    $ins = $pdo->prepare(
      'INSERT IGNORE INTO departments (code, name, head_name, location, staff_count, shift, description, status)
       VALUES (:code, :name, :head_name, :location, :staff_count, :shift, :description, :status)'
    );

    foreach ($defaults as [$code, $name, $headName, $location, $staffCount, $shift, $description, $status]) {
      $ins->execute([
        ':code' => $code,
        ':name' => $name,
        ':head_name' => $headName,
        ':location' => $location,
        ':staff_count' => $staffCount,
        ':shift' => $shift,
        ':description' => $description,
        ':status' => $status,
      ]);
    }
  }

  try {
    $mark = $pdo->prepare(
      'INSERT INTO app_settings (setting_key, setting_value)
       VALUES (:k, :v)
       ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
    );
    $mark->execute([':k' => $seedKey, ':v' => '1']);
  } catch (Throwable $e) {
    // Non-fatal if app_settings is unavailable
  }
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
  $pdo = aurelia_get_db();
  aurelia_require_auth($pdo);

  // Seed default hotel departments once if table is fresh and hasn't been seeded yet
  aurelia_ensure_default_departments($pdo);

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

    // 2a. DELETE BY INT ID(S) OR CODE(S)
    if ($action === 'delete') {
      $idList = aurelia_parse_int_id_list($_POST['db_ids'] ?? ($_POST['ids'] ?? ''), (int)($_POST['id'] ?? 0));
      $deletedCount = aurelia_delete_by_int_ids($pdo, 'departments', $idList);

      // Fallback: match by department code if no numeric DB IDs were deleted/supplied
      $rawCodes = $_POST['codes'] ?? [];
      if (is_string($rawCodes) && trim($rawCodes) !== '') {
        $decoded = json_decode($rawCodes, true);
        $rawCodes = is_array($decoded) ? $decoded : array_map('trim', explode(',', $rawCodes));
      }
      if ($deletedCount === 0 && is_array($rawCodes)) {
        $codes = array_values(array_unique(array_filter(array_map(static function ($c): string {
          return strtoupper(trim((string)$c));
        }, $rawCodes), static function (string $c): bool {
          return $c !== '' && strpos($c, 'DEPT-') === 0;
        })));
        if (!empty($codes)) {
          $ph = implode(', ', array_fill(0, count($codes), '?'));
          $stmt = $pdo->prepare("DELETE FROM departments WHERE code IN ({$ph})");
          $stmt->execute($codes);
          $deletedCount += $stmt->rowCount();
        }
      }

      if (empty($idList) && empty($rawCodes)) {
        aurelia_json_response(400, ['success' => false, 'message' => 'Valid department ID is required.']);
      }
      aurelia_json_response(200, ['success' => true, 'message' => 'Department deleted.', 'deleted' => $deletedCount]);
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