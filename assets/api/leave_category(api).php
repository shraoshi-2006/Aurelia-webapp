<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

/**
 * Format a row from leave_categories into clean JSON.
 */
function aurelia_format_leave_category_row(array $row): array
{
    return [
        'id' => (int) ($row['id'] ?? 0),
        'code' => (string) ($row['code'] ?? ''),
        'name' => (string) ($row['name'] ?? ''),
        'annual_quota' => (int) ($row['annual_quota'] ?? 0),
        'consecutive_limit' => (int) ($row['consecutive_limit'] ?? 0),
        'created_at' => (string) ($row['created_at'] ?? ''),
    ];
}

/**
 * Format a row from leave_records into clean JSON.
 */
function aurelia_format_leave_record_row(array $row): array
{
    return [
        'id' => (int) ($row['id'] ?? 0),
        'emp_code' => (string) ($row['emp_code'] ?? ''),
        'emp_name' => (string) ($row['emp_name'] ?? ''),
        'station' => (string) ($row['station'] ?? ''),
        'role' => (string) ($row['role'] ?? ''),
        'department' => (string) ($row['department'] ?? ''),
        'category_name' => (string) ($row['category_name'] ?? ''),
        'leave_reason' => (string) ($row['leave_reason'] ?? ''),
        'duration_days' => max(0, (int) ($row['duration_days'] ?? 0)),
        'status' => (string) ($row['status'] ?? 'Pending'),
        'avatar' => (string) ($row['avatar'] ?? '../assets/img/avatar-male.png'),
        'created_at' => (string) ($row['created_at'] ?? ''),
        'updated_at' => (string) ($row['updated_at'] ?? ''),
    ];
}

/**
 * Ensure leave_categories and leave_records tables exist and seed initial records only when created.
 */
function aurelia_ensure_leave_category_schema(PDO $pdo): void
{
    $categoriesExists = (bool) $pdo->query("SHOW TABLES LIKE 'leave_categories'")->fetchColumn();

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS leave_categories (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            code VARCHAR(32) NOT NULL,
            name VARCHAR(120) NOT NULL,
            annual_quota INT UNSIGNED NOT NULL DEFAULT 10,
            consecutive_limit INT UNSIGNED NOT NULL DEFAULT 5,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_leave_cat_code (code),
            UNIQUE KEY uq_leave_cat_name (name)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    if (!$categoriesExists) {
        $defaultCats = [
            ['LV-CL-01', 'Casual Leave (CL)', 12, 3],
            ['LV-SL-02', 'Sick / Medical Leave (SL)', 10, 5],
            ['LV-EL-03', 'Earned / Privilege Leave (EL)', 15, 10],
            ['LV-CO-04', 'Compensatory Off (CO)', 6, 2],
        ];
        $stmt = $pdo->prepare('
            INSERT IGNORE INTO leave_categories (code, name, annual_quota, consecutive_limit)
            VALUES (:code, :name, :annual_quota, :consecutive_limit)
        ');
        foreach ($defaultCats as [$code, $name, $quota, $limit]) {
            $stmt->execute([
                ':code' => $code,
                ':name' => $name,
                ':annual_quota' => $quota,
                ':consecutive_limit' => $limit,
            ]);
        }
    }

    $recordsExists = (bool) $pdo->query("SHOW TABLES LIKE 'leave_records'")->fetchColumn();

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS leave_records (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            emp_code VARCHAR(32) NOT NULL,
            emp_name VARCHAR(150) NOT NULL,
            station VARCHAR(150) NULL DEFAULT '',
            role VARCHAR(120) NULL DEFAULT '',
            department VARCHAR(120) NULL DEFAULT '',
            category_name VARCHAR(120) NOT NULL,
            leave_reason VARCHAR(255) NULL DEFAULT '',
            duration_days INT UNSIGNED NOT NULL DEFAULT 1,
            status VARCHAR(40) NOT NULL DEFAULT 'Pending',
            avatar VARCHAR(150) NULL DEFAULT '../assets/img/avatar-male.png',
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    if (!$recordsExists) {
        $defaultRecords = [
            [
                'EMP-2026-01',
                'Shraoshi Basak',
                'Main Reception Desk 01',
                'Front Desk Supervisor',
                'Front Office',
                'Sick / Medical Leave (SL)',
                'Seasonal viral fever',
                3,
                'On Leave',
                '../assets/img/avatar-female.png',
            ],
            [
                'EMP-2026-02',
                'Piyush Barua',
                'Concierge Lounge',
                'Senior Concierge',
                'Front Office',
                'Casual Leave (CL)',
                'Family wedding function',
                3,
                'Approved',
                '../assets/img/avatar-male.png',
            ],
        ];
        $recStmt = $pdo->prepare('
            INSERT INTO leave_records (
                emp_code, emp_name, station, role, department,
                category_name, leave_reason, duration_days, status, avatar
            ) VALUES (
                :emp_code, :emp_name, :station, :role, :department,
                :category_name, :leave_reason, :duration_days, :status, :avatar
            )
        ');
        foreach ($defaultRecords as [$empCode, $empName, $station, $role, $dept, $catName, $reason, $days, $status, $avatar]) {
            $recStmt->execute([
                ':emp_code' => $empCode,
                ':emp_name' => $empName,
                ':station' => $station,
                ':role' => $role,
                ':department' => $dept,
                ':category_name' => $catName,
                ':leave_reason' => $reason,
                ':duration_days' => $days,
                ':status' => $status,
                ':avatar' => $avatar,
            ]);
        }
    }
}

/**
 * Fetch all ordered leave categories.
 */
function aurelia_fetch_leave_categories(PDO $pdo): array
{
    $stmt = $pdo->query('SELECT id, code, name, annual_quota, consecutive_limit, created_at FROM leave_categories ORDER BY id ASC');
    return array_map('aurelia_format_leave_category_row', $stmt->fetchAll());
}

/**
 * Read POST payload from $_POST or fallback JSON body.
 */
function aurelia_read_leave_payload(): array
{
    $payload = $_POST;
    if ($payload === []) {
        $rawBody = file_get_contents('php://input');
        if (is_string($rawBody) && trim($rawBody) !== '') {
            $decoded = json_decode($rawBody, true);
            if (is_array($decoded)) {
                $payload = $decoded;
            }
        }
    }
    return $payload;
}

/**
 * Build live summary metrics across categories, leave records, and staff table (when present).
 */
function aurelia_compute_leave_summary(PDO $pdo, array $records, array $categories): array
{
    $categoryCounts = [];
    foreach ($categories as $cat) {
        $categoryCounts[$cat['name']] = 0;
    }

    $onLeaveList = [];
    $totalDays = 0;
    $activeCategoriesSet = [];

    foreach ($records as $rec) {
        $cat = (string) ($rec['category_name'] ?? '');
        if ($cat !== '') {
            $categoryCounts[$cat] = ($categoryCounts[$cat] ?? 0) + 1;
            $activeCategoriesSet[$cat] = true;
        }
        $totalDays += (int) ($rec['duration_days'] ?? 0);

        $stLower = strtolower(trim((string) ($rec['status'] ?? '')));
        if ($stLower === 'on leave' || $stLower === 'onleave') {
            $deptShort = trim((string) ($rec['department'] ?? ''));
            $label = $deptShort !== '' ? ($rec['emp_name'] . ' (' . $deptShort . ')') : $rec['emp_name'];
            $onLeaveList[] = $label;
        }
    }

    $staffTotal = 0;
    if ((bool) $pdo->query("SHOW TABLES LIKE 'staff'")->fetchColumn()) {
        $staffTotal = (int) $pdo->query('SELECT COUNT(*) FROM staff')->fetchColumn();
    }

    $onLeaveCount = count($onLeaveList);
    $baseHeadcount = max($staffTotal, count($records));
    $staffOnDuty = max(0, $baseHeadcount - $onLeaveCount);

    return [
        'total_records' => count($records),
        'staff_on_duty' => $staffOnDuty,
        'on_leave_count' => $onLeaveCount,
        'on_leave_label' => $onLeaveList !== [] ? implode(', ', $onLeaveList) : 'No staff currently on leave',
        'total_days' => $totalDays,
        'categories_used_count' => count($activeCategoriesSet),
        'category_counts' => $categoryCounts,
    ];
}

try {
    $pdo = aurelia_get_db();
    aurelia_ensure_leave_category_schema($pdo);

    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

    if ($method === 'GET') {
        $categories = aurelia_fetch_leave_categories($pdo);
        $recStmt = $pdo->query('
            SELECT id, emp_code, emp_name, station, role, department,
                   category_name, leave_reason, duration_days, status, avatar, created_at, updated_at
            FROM leave_records
            ORDER BY id ASC
        ');
        $allRecords = array_map('aurelia_format_leave_record_row', $recStmt->fetchAll());
        $summary = aurelia_compute_leave_summary($pdo, $allRecords, $categories);

        $filterCat = isset($_GET['category']) ? trim((string) $_GET['category']) : '';
        $search = isset($_GET['search']) ? trim((string) $_GET['search']) : '';

        $filteredRecords = $allRecords;
        if ($filterCat !== '' && strcasecmp($filterCat, 'all') !== 0) {
            if (strcasecmp($filterCat, 'onleave') === 0) {
                $filteredRecords = array_values(array_filter($filteredRecords, static function (array $r): bool {
                    $st = strtolower(trim($r['status']));
                    return $st === 'on leave' || $st === 'onleave';
                }));
            } else {
                $filteredRecords = array_values(array_filter($filteredRecords, static function (array $r) use ($filterCat): bool {
                    return strcasecmp($r['category_name'], $filterCat) === 0;
                }));
            }
        }

        if ($search !== '') {
            $q = strtolower($search);
            $filteredRecords = array_values(array_filter($filteredRecords, static function (array $r) use ($q): bool {
                $haystack = strtolower(
                    $r['emp_code'] . ' ' . $r['emp_name'] . ' ' . $r['role'] . ' ' .
                    $r['department'] . ' ' . $r['category_name'] . ' ' . $r['leave_reason'] . ' ' . $r['status']
                );
                return strpos($haystack, $q) !== false;
            }));
        }

        aurelia_json_response(200, [
            'success' => true,
            'categories' => $categories,
            'data' => $filteredRecords,
            'summary' => $summary,
        ]);
    }

    if ($method !== 'POST') {
        aurelia_json_response(405, [
            'success' => false,
            'message' => 'Method not allowed.',
        ]);
    }

    $input = aurelia_read_leave_payload();
    $action = strtolower(trim((string) ($input['action'] ?? 'add_category')));

    if (in_array($action, ['add_category', 'create_category', 'create'], true)) {
        $code = strtoupper(trim((string) ($input['code'] ?? '')));
        $name = trim((string) ($input['name'] ?? ''));
        $annualQuota = max(0, (int) ($input['annual_quota'] ?? ($input['annualQuota'] ?? 10)));
        $consecutiveLimit = max(0, (int) ($input['consecutive_limit'] ?? ($input['consecutiveLimit'] ?? 5)));

        if ($code === '' || $name === '') {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'Category code and category name are required.',
            ]);
        }

        $dupStmt = $pdo->prepare('SELECT id FROM leave_categories WHERE UPPER(code) = UPPER(:code) OR LOWER(name) = LOWER(:name) LIMIT 1');
        $dupStmt->execute([':code' => $code, ':name' => $name]);
        if ((int) $dupStmt->fetchColumn() > 0) {
            aurelia_json_response(409, [
                'success' => false,
                'message' => 'A leave category with that code or name already exists.',
            ]);
        }

        $stmt = $pdo->prepare('
            INSERT INTO leave_categories (code, name, annual_quota, consecutive_limit)
            VALUES (:code, :name, :annual_quota, :consecutive_limit)
        ');
        $stmt->execute([
            ':code' => $code,
            ':name' => $name,
            ':annual_quota' => $annualQuota,
            ':consecutive_limit' => $consecutiveLimit,
        ]);

        $newId = (int) $pdo->lastInsertId();
        $fetchStmt = $pdo->prepare('SELECT id, code, name, annual_quota, consecutive_limit, created_at FROM leave_categories WHERE id = :id');
        $fetchStmt->execute([':id' => $newId]);
        $created = $fetchStmt->fetch();

        aurelia_json_response(201, [
            'success' => true,
            'message' => 'Leave category saved to MySQL.',
            'data' => $created ? aurelia_format_leave_category_row($created) : null,
            'categories' => aurelia_fetch_leave_categories($pdo),
        ]);
    }

    if ($action === 'create_record') {
        $empCode = strtoupper(trim((string) ($input['emp_code'] ?? '')));
        $empName = trim((string) ($input['emp_name'] ?? ''));
        $station = trim((string) ($input['station'] ?? ''));
        $role = trim((string) ($input['role'] ?? ''));
        $department = trim((string) ($input['department'] ?? 'Front Office'));
        $categoryName = trim((string) ($input['category_name'] ?? ''));
        $leaveReason = trim((string) ($input['leave_reason'] ?? ''));
        $durationDays = max(1, (int) ($input['duration_days'] ?? 1));
        $status = trim((string) ($input['status'] ?? 'Pending')) ?: 'Pending';
        $avatar = trim((string) ($input['avatar'] ?? '../assets/img/avatar-male.png')) ?: '../assets/img/avatar-male.png';

        if ($empCode === '' || $empName === '' || $categoryName === '') {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'Employee code, employee name, and leave category are required.',
            ]);
        }

        $stmt = $pdo->prepare('
            INSERT INTO leave_records (
                emp_code, emp_name, station, role, department,
                category_name, leave_reason, duration_days, status, avatar
            ) VALUES (
                :emp_code, :emp_name, :station, :role, :department,
                :category_name, :leave_reason, :duration_days, :status, :avatar
            )
        ');
        $stmt->execute([
            ':emp_code' => $empCode,
            ':emp_name' => $empName,
            ':station' => $station,
            ':role' => $role,
            ':department' => $department,
            ':category_name' => $categoryName,
            ':leave_reason' => $leaveReason,
            ':duration_days' => $durationDays,
            ':status' => $status,
            ':avatar' => $avatar,
        ]);

        $newId = (int) $pdo->lastInsertId();
        $fetchStmt = $pdo->prepare('SELECT * FROM leave_records WHERE id = :id');
        $fetchStmt->execute([':id' => $newId]);
        $created = $fetchStmt->fetch();

        aurelia_json_response(201, [
            'success' => true,
            'message' => 'Leave record created successfully.',
            'data' => $created ? aurelia_format_leave_record_row($created) : null,
        ]);
    }

    if ($action === 'update_status' || $action === 'update_record') {
        $id = (int) ($input['id'] ?? 0);
        $status = trim((string) ($input['status'] ?? ''));
        if ($id <= 0 || $status === '') {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'Valid record ID and status are required.',
            ]);
        }

        $updStmt = $pdo->prepare('UPDATE leave_records SET status = :status WHERE id = :id');
        $updStmt->execute([':status' => $status, ':id' => $id]);
        if ($updStmt->rowCount() === 0) {
            aurelia_json_response(404, [
                'success' => false,
                'message' => 'Leave record not found.',
            ]);
        }

        aurelia_json_response(200, [
            'success' => true,
            'message' => 'Leave record status updated.',
        ]);
    }

    if ($action === 'delete_category') {
        $id = (int) ($input['id'] ?? 0);
        if ($id <= 0) {
            aurelia_json_response(422, ['success' => false, 'message' => 'Valid category ID is required.']);
        }
        $delStmt = $pdo->prepare('DELETE FROM leave_categories WHERE id = :id');
        $delStmt->execute([':id' => $id]);
        if ($delStmt->rowCount() === 0) {
            aurelia_json_response(404, ['success' => false, 'message' => 'Leave category not found.']);
        }
        aurelia_json_response(200, [
            'success' => true,
            'message' => 'Leave category deleted.',
            'categories' => aurelia_fetch_leave_categories($pdo),
        ]);
    }

    if ($action === 'delete_record' || $action === 'delete') {
        $id = (int) ($input['id'] ?? 0);
        if ($id <= 0) {
            aurelia_json_response(422, ['success' => false, 'message' => 'Valid leave record ID is required.']);
        }
        $delStmt = $pdo->prepare('DELETE FROM leave_records WHERE id = :id');
        $delStmt->execute([':id' => $id]);
        if ($delStmt->rowCount() === 0) {
            aurelia_json_response(404, ['success' => false, 'message' => 'Leave record not found.']);
        }
        aurelia_json_response(200, ['success' => true, 'message' => 'Leave record deleted.']);
    }

    aurelia_json_response(400, [
        'success' => false,
        'message' => 'Unsupported action.',
    ]);
} catch (PDOException $e) {
    if ((string) $e->getCode() === '23000') {
        aurelia_json_response(409, [
            'success' => false,
            'message' => 'Leave category already exists.',
        ]);
    }

    aurelia_json_response(500, [
        'success' => false,
        'message' => 'Database error while processing leave category request.',
    ]);
} catch (Throwable $e) {
    aurelia_json_response(500, [
        'success' => false,
        'message' => 'Unexpected server error while processing leave category request.',
    ]);
}
