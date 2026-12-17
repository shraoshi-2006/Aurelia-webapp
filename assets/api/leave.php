<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

/**
 * Map human department names to Leave Assign filter keys.
 */
function aurelia_leave_dept_key(string $department): string
{
    $lower = strtolower(trim($department));
    if (strpos($lower, 'culinary') !== false || strpos($lower, 'kitchen') !== false) {
        return 'culinary';
    }
    if (strpos($lower, 'f&b') !== false || strpos($lower, 'food') !== false || strpos($lower, 'dining') !== false) {
        return 'fnb';
    }
    if (strpos($lower, 'housekeep') !== false) {
        return 'hk';
    }
    return 'front';
}

/**
 * Resolve default avatar path by employee name / code when not explicitly stored.
 */
function aurelia_leave_default_avatar(string $empName, string $empCode = ''): string
{
    $lower = strtolower(trim($empName));
    if (strpos($lower, 'shraoshi') !== false || strpos($lower, 'tanvi') !== false || strpos($lower, 'priya') !== false || strpos($lower, 'ananya') !== false) {
        return '../assets/img/avatar-female.png';
    }
    if (strtoupper($empCode) === 'EMP-2026-01') {
        return '../assets/img/avatar-female.png';
    }
    return '../assets/img/avatar-male.png';
}

/**
 * Read POST payload from $_POST or fallback JSON request body.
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
 * Determine bucket column prefix from leave type name.
 */
function aurelia_leave_bucket_key(string $leaveType): string
{
    $lower = strtolower($leaveType);
    if (strpos($lower, 'sick') !== false || strpos($lower, '(sl)') !== false) {
        return 'sl';
    }
    if (strpos($lower, 'earned') !== false || strpos($lower, 'privilege') !== false || strpos($lower, '(el)') !== false) {
        return 'el';
    }
    if (strpos($lower, 'comp') !== false || strpos($lower, '(co)') !== false) {
        return 'co';
    }
    return 'cl';
}

function aurelia_leave_table_columns(PDO $pdo, string $table): array
{
    $stmt = $pdo->query("SHOW COLUMNS FROM `{$table}`");
    $cols = [];
    foreach ($stmt->fetchAll() as $col) {
        $field = strtolower(trim((string) ($col['Field'] ?? '')));
        if ($field !== '') {
            $cols[$field] = true;
        }
    }
    return $cols;
}

function aurelia_derive_leave_category_code(string $name, int $id = 0): string
{
    if (preg_match('/\(([A-Za-z]{2,5})\)/', $name, $m)) {
        return 'LV-' . strtoupper($m[1]) . '-' . str_pad((string) max(1, $id), 2, '0', STR_PAD_LEFT);
    }
    $alpha = strtoupper(substr((string) preg_replace('/[^A-Za-z]/', '', $name), 0, 2) ?: 'CT');
    return 'LV-' . $alpha . '-' . str_pad((string) max(1, $id), 2, '0', STR_PAD_LEFT);
}

function aurelia_default_consecutive_limit(string $name): int
{
    $lower = strtolower($name);
    if (strpos($lower, 'sick') !== false || strpos($lower, '(sl)') !== false) {
        return 5;
    }
    if (strpos($lower, 'earned') !== false || strpos($lower, 'privilege') !== false || strpos($lower, '(el)') !== false) {
        return 10;
    }
    if (strpos($lower, 'comp') !== false || strpos($lower, '(co)') !== false) {
        return 2;
    }
    if (strpos($lower, 'casual') !== false || strpos($lower, '(cl)') !== false) {
        return 3;
    }
    return 5;
}

function aurelia_format_leave_category_row(array $row): array
{
    $id = (int) ($row['id'] ?? 0);
    $name = (string) ($row['name'] ?? '');
    $code = trim((string) ($row['code'] ?? ''));
    if ($code === '') {
        $code = aurelia_derive_leave_category_code($name, $id);
    }

    return [
        'id' => $id,
        'code' => $code,
        'name' => $name,
        'annual_quota' => (int) ($row['annual_quota'] ?? ($row['annual_days'] ?? 12)),
        'consecutive_limit' => (int) ($row['consecutive_limit'] ?? aurelia_default_consecutive_limit($name)),
        'status' => (string) ($row['status'] ?? 'Active'),
        'created_at' => (string) ($row['created_at'] ?? ''),
    ];
}

function aurelia_format_leave_record_row(array $row): array
{
    return [
        'id' => (int) ($row['id'] ?? 0),
        'req_code' => $row['req_code'] !== null ? (string) $row['req_code'] : null,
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

function aurelia_format_leave_allocation_row(array $row): array
{
    $clUsed = max(0, (int) ($row['cl_used'] ?? 0));
    $clQuota = max(0, (int) ($row['cl_quota'] ?? 0));
    $slUsed = max(0, (int) ($row['sl_used'] ?? 0));
    $slQuota = max(0, (int) ($row['sl_quota'] ?? 0));
    $elUsed = max(0, (int) ($row['el_used'] ?? 0));
    $elQuota = max(0, (int) ($row['el_quota'] ?? 0));
    $coDays = max(0, (int) ($row['co_days'] ?? 0));

    $totalAllocated = $clQuota + $slQuota + $elQuota + $coDays;
    $totalUsed = $clUsed + $slUsed + $elUsed;
    $totalBalance = max(0, $clQuota - $clUsed) + max(0, $slQuota - $slUsed) + max(0, $elQuota - $elUsed) + $coDays;

    return [
        'id' => (int) ($row['id'] ?? 0),
        'emp_code' => (string) ($row['emp_code'] ?? ''),
        'emp_name' => (string) ($row['emp_name'] ?? ''),
        'role' => (string) ($row['role'] ?? ''),
        'department' => (string) ($row['department'] ?? 'Front Office'),
        'dept_key' => (string) ($row['dept_key'] ?? aurelia_leave_dept_key((string) ($row['department'] ?? ''))),
        'avatar' => (string) ($row['avatar'] ?? aurelia_leave_default_avatar((string) ($row['emp_name'] ?? ''), (string) ($row['emp_code'] ?? ''))),
        'cl_used' => $clUsed,
        'cl_quota' => $clQuota,
        'sl_used' => $slUsed,
        'sl_quota' => $slQuota,
        'el_used' => $elUsed,
        'el_quota' => $elQuota,
        'co_days' => $coDays,
        'total_allocated' => $totalAllocated,
        'total_used' => $totalUsed,
        'total_balance' => $totalBalance,
        'synced_note' => (string) ($row['synced_note'] ?? ''),
        'updated_at' => (string) ($row['updated_at'] ?? ''),
    ];
}

function aurelia_format_leave_request_row(array $row): array
{
    $id = (int) ($row['id'] ?? 0);
    $empId = (int) ($row['emp_id'] ?? 0);
    $empName = (string) ($row['emp_name'] ?? '');
    $empCode = trim((string) ($row['emp_code'] ?? ($row['staff_emp_code'] ?? '')));
    if ($empCode === '' && $empId > 0) {
        $empCode = 'EMP-2026-' . str_pad((string) $empId, 2, '0', STR_PAD_LEFT);
    }

    $reqCode = trim((string) ($row['req_code'] ?? ''));
    if ($reqCode === '') {
        $reqCode = 'LR-' . date('Y') . '-' . str_pad((string) (87 + max(1, $id)), 3, '0', STR_PAD_LEFT);
    }

    $startDate = (string) ($row['start_date'] ?? '');
    $endDate = (string) ($row['end_date'] ?? '');
    $dateRange = trim((string) ($row['date_range'] ?? ''));
    if ($dateRange === '' && $startDate !== '') {
        $tsS = strtotime($startDate) ?: time();
        $tsE = strtotime($endDate !== '' ? $endDate : $startDate) ?: $tsS;
        $dateRange = date('d M', $tsS) . ' - ' . date('d M Y', $tsE);
    }

    $reason = (string) ($row['reason'] ?? '');
    $handoverNote = (string) ($row['handover_note'] ?? '');
    if ($handoverNote === '') {
        $handoverNote = $reason;
    }

    $statusLower = strtolower(trim((string) ($row['status'] ?? 'pending')));
    $emailDispatched = array_key_exists('email_dispatched', $row)
        ? ((int) $row['email_dispatched']) === 1
        : ($statusLower === 'approved');

    $department = trim((string) ($row['department'] ?? ($row['staff_department'] ?? '')));
    if ($department === '') {
        $department = 'Front Office';
    }

    $resolvedEmail = trim((string) ($row['email'] ?? ''));
    if ($resolvedEmail === '') {
        $resolvedEmail = trim((string) ($row['staff_email'] ?? ''));
    }

    return [
        'id' => $id,
        'emp_id' => $empId,
        'req_code' => $reqCode,
        'emp_code' => $empCode,
        'emp_name' => $empName,
        'role' => (string) ($row['role'] ?? ($row['staff_role'] ?? '')),
        'department' => $department,
        'station' => (string) ($row['station'] ?? ($row['staff_station'] ?? '')),
        'email' => $resolvedEmail,
        'avatar' => (string) ($row['avatar'] ?? aurelia_leave_default_avatar($empName, $empCode)),
        'leave_type' => (string) ($row['leave_type'] ?? 'Casual Leave (CL)'),
        'duration_days' => max(1, (int) ($row['duration_days'] ?? ($row['days'] ?? 1))),
        'date_range' => $dateRange,
        'start_date' => $startDate,
        'end_date' => $endDate,
        'reason' => $reason,
        'handover_note' => $handoverNote,
        'status' => $statusLower,
        'email_dispatched' => $emailDispatched,
        'created_at' => (string) ($row['created_at'] ?? ''),
        'updated_at' => (string) ($row['updated_at'] ?? ''),
    ];
}

/**
 * Ensure all leave tables exist and seed initial records only on initial table creation.
 */
function aurelia_ensure_leave_schema(PDO $pdo): void
{
    // 1. leave_categories
    $categoriesExists = (bool) $pdo->query("SHOW TABLES LIKE 'leave_categories'")->fetchColumn();
    if (!$categoriesExists) {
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
    }
    $catCount = (int) $pdo->query('SELECT COUNT(*) FROM leave_categories')->fetchColumn();
    if ($catCount === 0) {
        $catCols = aurelia_leave_table_columns($pdo, 'leave_categories');
        $defaultCats = [
            ['LV-CL-01', 'Casual Leave (CL)', 12, 3],
            ['LV-SL-02', 'Sick / Medical Leave (SL)', 10, 5],
            ['LV-EL-03', 'Earned / Privilege Leave (EL)', 15, 10],
            ['LV-CO-04', 'Compensatory Off (CO)', 6, 2],
        ];
        if (isset($catCols['code'], $catCols['annual_quota'], $catCols['consecutive_limit'])) {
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
        } else {
            $stmt = $pdo->prepare('
                INSERT IGNORE INTO leave_categories (name, annual_days, status)
                VALUES (:name, :annual_days, "Active")
            ');
            foreach ($defaultCats as [, $name, $quota]) {
                $stmt->execute([
                    ':name' => $name,
                    ':annual_days' => $quota,
                ]);
            }
        }
    }

    // 2. leave_records (Leave Category directory & audit log)
    $recordsExists = (bool) $pdo->query("SHOW TABLES LIKE 'leave_records'")->fetchColumn();
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS leave_records (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            req_code VARCHAR(32) NULL DEFAULT NULL,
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
    if ($recordsExists) {
        $colStmt = $pdo->query("SHOW COLUMNS FROM leave_records LIKE 'req_code'");
        if (!$colStmt->fetch()) {
            $pdo->exec("ALTER TABLE leave_records ADD COLUMN req_code VARCHAR(32) NULL DEFAULT NULL AFTER id");
        }
    }
    if (!$recordsExists) {
        $defaultRecords = [
            [null, 'EMP-2026-01', 'Ananya Sen', 'Main Reception Desk 01', 'Front Desk Supervisor', 'Front Office', 'Sick / Medical Leave (SL)', 'Seasonal viral fever', 3, 'On Leave', '../assets/img/avatar-female.png'],
            [null, 'EMP-2026-02', 'Rohan Mehta', 'Concierge Lounge', 'Senior Concierge', 'Front Office', 'Casual Leave (CL)', 'Family wedding function', 3, 'Approved', '../assets/img/avatar-male.png'],
        ];
        $recStmt = $pdo->prepare('
            INSERT INTO leave_records (
                req_code, emp_code, emp_name, station, role, department,
                category_name, leave_reason, duration_days, status, avatar
            ) VALUES (
                :req_code, :emp_code, :emp_name, :station, :role, :department,
                :category_name, :leave_reason, :duration_days, :status, :avatar
            )
        ');
        foreach ($defaultRecords as [$reqCode, $empCode, $empName, $station, $role, $dept, $catName, $reason, $days, $status, $avatar]) {
            $recStmt->execute([
                ':req_code' => $reqCode,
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

    // 3. leave_allocations (Leave Assign quota & utilization matrix)
    $allocExists = (bool) $pdo->query("SHOW TABLES LIKE 'leave_allocations'")->fetchColumn();
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS leave_allocations (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            emp_code VARCHAR(32) NOT NULL,
            emp_name VARCHAR(150) NOT NULL,
            role VARCHAR(120) NULL DEFAULT '',
            department VARCHAR(120) NULL DEFAULT 'Front Office',
            dept_key VARCHAR(32) NOT NULL DEFAULT 'front',
            avatar VARCHAR(150) NULL DEFAULT '../assets/img/avatar-male.png',
            cl_used INT UNSIGNED NOT NULL DEFAULT 0,
            cl_quota INT UNSIGNED NOT NULL DEFAULT 12,
            sl_used INT UNSIGNED NOT NULL DEFAULT 0,
            sl_quota INT UNSIGNED NOT NULL DEFAULT 8,
            el_used INT UNSIGNED NOT NULL DEFAULT 0,
            el_quota INT UNSIGNED NOT NULL DEFAULT 15,
            co_days INT UNSIGNED NOT NULL DEFAULT 2,
            synced_note VARCHAR(120) NULL DEFAULT '',
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uq_alloc_emp_code (emp_code)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    if (!$allocExists) {
        $defaultAllocations = [
            ['EMP-2026-01', 'Ananya Sen', 'Front Desk Supervisor', 'Front Office', 'front', '../assets/img/avatar-female.png', 2, 12, 0, 8, 5, 15, 2, ''],
            ['EMP-2026-02', 'Rohan Mehta', 'Senior Concierge', 'Front Office', 'front', '../assets/img/avatar-male.png', 3, 12, 1, 8, 4, 15, 2, ''],
        ];
        $allocStmt = $pdo->prepare('
            INSERT IGNORE INTO leave_allocations (
                emp_code, emp_name, role, department, dept_key, avatar,
                cl_used, cl_quota, sl_used, sl_quota, el_used, el_quota, co_days, synced_note
            ) VALUES (
                :emp_code, :emp_name, :role, :department, :dept_key, :avatar,
                :cl_used, :cl_quota, :sl_used, :sl_quota, :el_used, :el_quota, :co_days, :synced_note
            )
        ');
        foreach ($defaultAllocations as [$code, $name, $role, $dept, $dKey, $avatar, $clU, $clQ, $slU, $slQ, $elU, $elQ, $coD, $note]) {
            $allocStmt->execute([
                ':emp_code' => $code,
                ':emp_name' => $name,
                ':role' => $role,
                ':department' => $dept,
                ':dept_key' => $dKey,
                ':avatar' => $avatar,
                ':cl_used' => $clU,
                ':cl_quota' => $clQ,
                ':sl_used' => $slU,
                ':sl_quota' => $slQ,
                ':el_used' => $elU,
                ':el_quota' => $elQ,
                ':co_days' => $coD,
                ':synced_note' => $note,
            ]);
        }
    }

    // 4. leave_requests (Leave Requests & Approvals Queue)
    $requestsExists = (bool) $pdo->query("SHOW TABLES LIKE 'leave_requests'")->fetchColumn();
    if (!$requestsExists) {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS leave_requests (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                req_code VARCHAR(32) NOT NULL,
                emp_code VARCHAR(32) NOT NULL,
                emp_name VARCHAR(150) NOT NULL,
                role VARCHAR(120) NULL DEFAULT '',
                department VARCHAR(120) NULL DEFAULT 'Front Office',
                station VARCHAR(150) NULL DEFAULT '',
                email VARCHAR(150) NULL DEFAULT '',
                avatar VARCHAR(150) NULL DEFAULT '../assets/img/avatar-male.png',
                leave_type VARCHAR(120) NOT NULL,
                duration_days INT UNSIGNED NOT NULL DEFAULT 1,
                date_range VARCHAR(80) NOT NULL DEFAULT '',
                start_date VARCHAR(20) NULL DEFAULT '',
                end_date VARCHAR(20) NULL DEFAULT '',
                reason VARCHAR(255) NULL DEFAULT '',
                handover_note TEXT NULL,
                status VARCHAR(30) NOT NULL DEFAULT 'pending',
                email_dispatched TINYINT(1) NOT NULL DEFAULT 0,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                UNIQUE KEY uq_leave_req_code (req_code)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }
    $reqCount = (int) $pdo->query('SELECT COUNT(*) FROM leave_requests')->fetchColumn();
    if ($reqCount === 0) {
        $reqCols = aurelia_leave_table_columns($pdo, 'leave_requests');
        $defaultRequests = [
            [
                'LR-2026-089',
                'EMP-2026-01',
                'Ananya Sen',
                'Front Desk Supervisor',
                'Front Office',
                'Reception Desk 01',
                'ananya.sen@aureliahotel.com',
                '../assets/img/avatar-female.png',
                'Casual Leave (CL)',
                3,
                '08 Nov - 10 Nov 2026',
                '2026-11-08',
                '2026-11-10',
                'Family function; handover to Rohan Mehta.',
                'Family function; shift coverage handed over to Rohan Mehta. Reception Desk 01 handover completed with front office supervisor. All pending guest registration cards and cash floating balance audited and signed over.',
                'pending',
                0,
            ],
            [
                'LR-2026-088',
                'EMP-2026-02',
                'Rohan Mehta',
                'Senior Concierge',
                'Front Office',
                'Concierge Lounge',
                'rohan.mehta@aureliahotel.com',
                '../assets/img/avatar-male.png',
                'Earned Leave (EL)',
                5,
                '20 Nov - 24 Nov 2026',
                '2026-11-20',
                '2026-11-24',
                'Planned family vacation; duty delegated to Ananya Sen',
                'Planned family vacation; duty delegated to Ananya Sen',
                'approved',
                1,
            ],
        ];
        if (isset($reqCols['req_code'], $reqCols['emp_code'])) {
            $reqStmt = $pdo->prepare('
                INSERT IGNORE INTO leave_requests (
                    req_code, emp_code, emp_name, role, department, station, email, avatar,
                    leave_type, duration_days, date_range, start_date, end_date,
                    reason, handover_note, status, email_dispatched
                ) VALUES (
                    :req_code, :emp_code, :emp_name, :role, :department, :station, :email, :avatar,
                    :leave_type, :duration_days, :date_range, :start_date, :end_date,
                    :reason, :handover_note, :status, :email_dispatched
                )
            ');
            foreach ($defaultRequests as $seed) {
                $reqStmt->execute([
                    ':req_code' => $seed[0],
                    ':emp_code' => $seed[1],
                    ':emp_name' => $seed[2],
                    ':role' => $seed[3],
                    ':department' => $seed[4],
                    ':station' => $seed[5],
                    ':email' => $seed[6],
                    ':avatar' => $seed[7],
                    ':leave_type' => $seed[8],
                    ':duration_days' => $seed[9],
                    ':date_range' => $seed[10],
                    ':start_date' => $seed[11],
                    ':end_date' => $seed[12],
                    ':reason' => $seed[13],
                    ':handover_note' => $seed[14],
                    ':status' => $seed[15],
                    ':email_dispatched' => $seed[16],
                ]);
            }
        } elseif ((bool) $pdo->query("SHOW TABLES LIKE 'staff'")->fetchColumn()) {
            $staffLookup = $pdo->query('SELECT id, emp_code, name FROM staff ORDER BY id ASC')->fetchAll();
            if ($staffLookup !== []) {
                $fallbackStaffId = (int) $staffLookup[0]['id'];
                $reqStmt = $pdo->prepare('
                    INSERT INTO leave_requests (
                        emp_id, emp_name, leave_type, start_date, end_date, days, reason, status
                    ) VALUES (
                        :emp_id, :emp_name, :leave_type, :start_date, :end_date, :days, :reason, :status
                    )
                ');
                foreach (array_reverse($defaultRequests) as $seed) {
                    $matchedId = $fallbackStaffId;
                    foreach ($staffLookup as $sr) {
                        if (strcasecmp((string) ($sr['emp_code'] ?? ''), $seed[1]) === 0 || strcasecmp((string) ($sr['name'] ?? ''), $seed[2]) === 0) {
                            $matchedId = (int) $sr['id'];
                            break;
                        }
                    }
                    $reqStmt->execute([
                        ':emp_id' => $matchedId,
                        ':emp_name' => $seed[2],
                        ':leave_type' => $seed[8],
                        ':start_date' => $seed[11],
                        ':end_date' => $seed[12],
                        ':days' => $seed[9],
                        ':reason' => $seed[14],
                        ':status' => ucfirst($seed[15]),
                    ]);
                }
            }
        }
    }

    // One-time safe sync: replace Shraoshi Basak / Piyush Barua in employee leave tables
    try {
        $pdo->exec("UPDATE leave_records SET emp_name = 'Ananya Sen' WHERE UPPER(emp_code) = 'EMP-2026-01' AND LOWER(TRIM(emp_name)) = 'shraoshi basak'");
        $pdo->exec("UPDATE leave_records SET emp_name = 'Rohan Mehta' WHERE UPPER(emp_code) = 'EMP-2026-02' AND LOWER(TRIM(emp_name)) = 'piyush barua'");
        $pdo->exec("UPDATE leave_allocations SET emp_name = 'Ananya Sen' WHERE UPPER(emp_code) = 'EMP-2026-01' AND LOWER(TRIM(emp_name)) = 'shraoshi basak'");
        $pdo->exec("UPDATE leave_allocations SET emp_name = 'Rohan Mehta' WHERE UPPER(emp_code) = 'EMP-2026-02' AND LOWER(TRIM(emp_name)) = 'piyush barua'");
        $reqColsMig = aurelia_leave_table_columns($pdo, 'leave_requests');
        if (isset($reqColsMig['emp_name'])) {
            $pdo->exec("UPDATE leave_requests SET emp_name = 'Ananya Sen' WHERE LOWER(TRIM(emp_name)) = 'shraoshi basak'");
            $pdo->exec("UPDATE leave_requests SET emp_name = 'Rohan Mehta' WHERE LOWER(TRIM(emp_name)) = 'piyush barua'");
        }
        if (isset($reqColsMig['email'])) {
            $pdo->exec("UPDATE leave_requests SET email = 'ananya.sen@aureliahotel.com' WHERE LOWER(TRIM(email)) = 'shraoshibasak.9090@gmail.com'");
            $pdo->exec("UPDATE leave_requests SET email = 'rohan.mehta@aureliahotel.com' WHERE LOWER(TRIM(email)) = 'piyushbarua9@gmail.com'");
        }
        if (isset($reqColsMig['reason'])) {
            $pdo->exec("UPDATE leave_requests SET reason = REPLACE(REPLACE(reason, 'Piyush Barua', 'Rohan Mehta'), 'Shraoshi Basak', 'Ananya Sen') WHERE reason LIKE '%Piyush Barua%' OR reason LIKE '%Shraoshi Basak%'");
        }
        if (isset($reqColsMig['handover_note'])) {
            $pdo->exec("UPDATE leave_requests SET handover_note = REPLACE(REPLACE(handover_note, 'Piyush Barua', 'Rohan Mehta'), 'Shraoshi Basak', 'Ananya Sen') WHERE handover_note LIKE '%Piyush Barua%' OR handover_note LIKE '%Shraoshi Basak%'");
        }
    } catch (Throwable $e) {
        // Non-fatal on constrained schemas
    }
}

/**
 * Sync any staff rows created in hr.php into leave_allocations without overwriting existing quotas.
 */
function aurelia_sync_staff_allocations(PDO $pdo): array
{
    $staffRows = [];
    if ((bool) $pdo->query("SHOW TABLES LIKE 'staff'")->fetchColumn()) {
        $staffRows = $pdo->query('SELECT emp_code, name, role, department, station, status, phone, email FROM staff ORDER BY id ASC')->fetchAll();
        if ($staffRows !== []) {
            $ins = $pdo->prepare('
                INSERT IGNORE INTO leave_allocations (
                    emp_code, emp_name, role, department, dept_key, avatar,
                    cl_used, cl_quota, sl_used, sl_quota, el_used, el_quota, co_days, synced_note
                ) VALUES (
                    :emp_code, :emp_name, :role, :department, :dept_key, :avatar,
                    0, 12, 0, 8, 0, 15, 2, ""
                )
            ');
            foreach ($staffRows as $sr) {
                $code = strtoupper(trim((string) ($sr['emp_code'] ?? '')));
                $name = trim((string) ($sr['name'] ?? ''));
                $dept = trim((string) ($sr['department'] ?? 'Front Office')) ?: 'Front Office';
                if ($code === '' || $name === '') {
                    continue;
                }
                $ins->execute([
                    ':emp_code' => $code,
                    ':emp_name' => $name,
                    ':role' => trim((string) ($sr['role'] ?? 'Hotel Staff')),
                    ':department' => $dept,
                    ':dept_key' => aurelia_leave_dept_key($dept),
                    ':avatar' => aurelia_leave_default_avatar($name, $code),
                ]);
            }
        }
    }
    return $staffRows;
}

function aurelia_fetch_leave_categories(PDO $pdo): array
{
    $stmt = $pdo->query('SELECT * FROM leave_categories ORDER BY id ASC');
    return array_map('aurelia_format_leave_category_row', $stmt->fetchAll());
}

function aurelia_fetch_leave_records(PDO $pdo): array
{
    $stmt = $pdo->query('
        SELECT id, req_code, emp_code, emp_name, station, role, department,
               category_name, leave_reason, duration_days, status, avatar, created_at, updated_at
        FROM leave_records
        ORDER BY id ASC
    ');
    return array_map('aurelia_format_leave_record_row', $stmt->fetchAll());
}

function aurelia_fetch_leave_allocations(PDO $pdo): array
{
    $stmt = $pdo->query('SELECT * FROM leave_allocations ORDER BY id ASC');
    return array_map('aurelia_format_leave_allocation_row', $stmt->fetchAll());
}

function aurelia_fetch_leave_requests(PDO $pdo): array
{
    $reqCols = aurelia_leave_table_columns($pdo, 'leave_requests');
    $hasStaff = (bool) $pdo->query("SHOW TABLES LIKE 'staff'")->fetchColumn();
    if ($hasStaff && isset($reqCols['emp_id'])) {
        $stmt = $pdo->query('
            SELECT lr.*,
                   s.emp_code AS staff_emp_code,
                   s.role AS staff_role,
                   s.department AS staff_department,
                   s.station AS staff_station,
                   s.email AS staff_email
            FROM leave_requests lr
            LEFT JOIN staff s ON lr.emp_id = s.id
            ORDER BY lr.id DESC
        ');
    } else {
        $stmt = $pdo->query('SELECT * FROM leave_requests ORDER BY id DESC');
    }
    return array_map('aurelia_format_leave_request_row', $stmt->fetchAll());
}

function aurelia_find_leave_request_row(PDO $pdo, int $dbId, string $reqCode): ?array
{
    $all = aurelia_fetch_leave_requests($pdo);
    foreach ($all as $row) {
        if ($dbId > 0 && (int) ($row['id'] ?? 0) === $dbId) {
            return $row;
        }
        if ($reqCode !== '' && strcasecmp((string) ($row['req_code'] ?? ''), $reqCode) === 0) {
            return $row;
        }
    }
    return null;
}

function aurelia_compute_category_summary(array $records, array $categories, array $staffRows, array $allocations): array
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
            $onLeaveList[] = $deptShort !== '' ? ($rec['emp_name'] . ' (' . $deptShort . ')') : $rec['emp_name'];
        }
    }

    $onLeaveCount = count($onLeaveList);
    $headcount = max(count($staffRows), count($allocations), count($records));
    $staffOnDuty = max(0, $headcount - $onLeaveCount);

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

function aurelia_compute_assign_summary(array $allocations, array $records): array
{
    $totalAllocated = 0;
    $totalUtilized = 0;
    $totalBalance = 0;
    $deptCounts = ['all' => count($allocations), 'front' => 0, 'culinary' => 0, 'fnb' => 0, 'hk' => 0];

    foreach ($allocations as $al) {
        $totalAllocated += (int) $al['total_allocated'];
        $totalUtilized += (int) $al['total_used'];
        $totalBalance += (int) $al['total_balance'];
        $dk = $al['dept_key'] ?? 'front';
        if (isset($deptCounts[$dk])) {
            $deptCounts[$dk]++;
        }
    }

    $onLeaveCount = 0;
    foreach ($records as $r) {
        $st = strtolower(trim((string) ($r['status'] ?? '')));
        if ($st === 'on leave' || $st === 'onleave') {
            $onLeaveCount++;
        }
    }

    $utilPct = $totalAllocated > 0 ? round(($totalUtilized / $totalAllocated) * 100, 1) : 0.0;

    return [
        'staff_count' => count($allocations),
        'total_allocated' => $totalAllocated,
        'total_utilized' => $totalUtilized,
        'utilization_pct' => $utilPct,
        'total_balance' => $totalBalance,
        'on_leave_count' => $onLeaveCount,
        'dept_counts' => $deptCounts,
    ];
}

function aurelia_compute_request_summary(array $requests): array
{
    $counts = ['all' => count($requests), 'pending' => 0, 'approved' => 0, 'rejected' => 0];
    foreach ($requests as $req) {
        $st = strtolower(trim((string) ($req['status'] ?? 'pending')));
        if (isset($counts[$st])) {
            $counts[$st]++;
        }
    }
    return $counts;
}

function aurelia_next_leave_req_code(PDO $pdo): string
{
    $reqCols = aurelia_leave_table_columns($pdo, 'leave_requests');
    $maxSeq = 89;
    if (isset($reqCols['req_code'])) {
        $codes = $pdo->query('SELECT req_code FROM leave_requests')->fetchAll(PDO::FETCH_COLUMN);
        foreach ($codes as $code) {
            if (preg_match('/LR-\d{4}-(\d+)/i', (string) $code, $m)) {
                $n = (int) $m[1];
                if ($n > $maxSeq) {
                    $maxSeq = $n;
                }
            }
        }
        return 'LR-' . date('Y') . '-' . str_pad((string) ($maxSeq + 1), 3, '0', STR_PAD_LEFT);
    }
    $maxId = (int) $pdo->query('SELECT COALESCE(MAX(id), 0) FROM leave_requests')->fetchColumn();
    return 'LR-' . date('Y') . '-' . str_pad((string) max($maxSeq + 1, 87 + $maxId + 1), 3, '0', STR_PAD_LEFT);
}

try {
    $pdo = aurelia_get_db();
    aurelia_require_auth($pdo);
    aurelia_ensure_leave_schema($pdo);
    $staffRows = aurelia_sync_staff_allocations($pdo);

    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

    if ($method === 'GET') {
        $mode = strtolower(trim((string) ($_GET['mode'] ?? 'all')));
        $categories = aurelia_fetch_leave_categories($pdo);
        $records = aurelia_fetch_leave_records($pdo);
        $allocations = aurelia_fetch_leave_allocations($pdo);
        $requests = aurelia_fetch_leave_requests($pdo);

        $catSummary = aurelia_compute_category_summary($records, $categories, $staffRows, $allocations);
        $assignSummary = aurelia_compute_assign_summary($allocations, $records);
        $reqSummary = aurelia_compute_request_summary($requests);

        $employeesList = array_map(static function (array $al) use ($staffRows): array {
            $email = '';
            $station = '';
            foreach ($staffRows as $sr) {
                if (strtoupper((string) ($sr['emp_code'] ?? '')) === strtoupper($al['emp_code'])) {
                    $email = (string) ($sr['email'] ?? '');
                    $station = (string) ($sr['station'] ?? '');
                    break;
                }
            }
            if ($email === '' && $al['emp_code'] === 'EMP-2026-01') {
                $email = 'ananya.sen@aureliahotel.com';
                $station = 'Reception Desk 01';
            } elseif ($email === '' && $al['emp_code'] === 'EMP-2026-02') {
                $email = 'rohan.mehta@aureliahotel.com';
                $station = 'Concierge Lounge';
            }
            return [
                'emp_code' => $al['emp_code'],
                'name' => $al['emp_name'],
                'role' => $al['role'],
                'department' => $al['department'],
                'station' => $station,
                'email' => $email,
                'avatar' => $al['avatar'],
            ];
        }, $allocations);

        $primaryData = $records;
        if ($mode === 'assign') {
            $primaryData = $allocations;
        } elseif ($mode === 'request') {
            $primaryData = $requests;
        }

        aurelia_json_response(200, [
            'success' => true,
            'mode' => $mode,
            'data' => $primaryData,
            'categories' => $categories,
            'records' => $records,
            'summary' => $catSummary,
            'category_summary' => $catSummary,
            'allocations' => $allocations,
            'assign_summary' => $assignSummary,
            'requests' => $requests,
            'request_summary' => $reqSummary,
            'employees' => $employeesList,
        ]);
    }

    if ($method !== 'POST') {
        aurelia_json_response(405, [
            'success' => false,
            'message' => 'Method not allowed.',
        ]);
    }

    $input = aurelia_read_leave_payload();
    $action = strtolower(trim((string) ($input['action'] ?? '')));

    // 1. LEAVE CATEGORY: Add Policy Category
    if (in_array($action, ['add_category', 'create_category'], true)) {
        $code = strtoupper(trim((string) ($input['code'] ?? '')));
        $name = trim((string) ($input['name'] ?? ''));
        $annualQuota = max(0, (int) ($input['annual_quota'] ?? ($input['annualQuota'] ?? 10)));
        $consecutiveLimit = max(0, (int) ($input['consecutive_limit'] ?? ($input['consecutiveLimit'] ?? 5)));

        if ($name === '' || $code === '') {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'Category code and category name are required.',
            ]);
        }

        $catCols = aurelia_leave_table_columns($pdo, 'leave_categories');
        if (isset($catCols['code'], $catCols['annual_quota'], $catCols['consecutive_limit'])) {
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
        } else {
            $dupStmt = $pdo->prepare('SELECT id FROM leave_categories WHERE LOWER(name) = LOWER(:name) LIMIT 1');
            $dupStmt->execute([':name' => $name]);
            if ((int) $dupStmt->fetchColumn() > 0) {
                aurelia_json_response(409, [
                    'success' => false,
                    'message' => 'A leave category with that name already exists.',
                ]);
            }

            $stmt = $pdo->prepare('
                INSERT INTO leave_categories (name, annual_days, status)
                VALUES (:name, :annual_days, "Active")
            ');
            $stmt->execute([
                ':name' => $name,
                ':annual_days' => $annualQuota,
            ]);
        }

        $newId = (int) $pdo->lastInsertId();
        $fetchStmt = $pdo->prepare('SELECT * FROM leave_categories WHERE id = :id');
        $fetchStmt->execute([':id' => $newId]);
        $created = $fetchStmt->fetch();
        $formattedCreated = $created ? aurelia_format_leave_category_row($created) : null;
        if ($formattedCreated !== null && $code !== '') {
            $formattedCreated['code'] = $code;
        }

        aurelia_json_response(201, [
            'success' => true,
            'message' => 'Leave category saved to MySQL.',
            'data' => $formattedCreated,
            'categories' => aurelia_fetch_leave_categories($pdo),
        ]);
    }

    // 2. LEAVE ASSIGN: Adjust / Assign Employee Leave Quota
    if (in_array($action, ['assign_quota', 'adjust_quota', 'update_quota'], true)) {
        $empCode = strtoupper(trim((string) ($input['emp_code'] ?? ($input['empCode'] ?? ''))));
        $clQuota = max(0, (int) ($input['cl_quota'] ?? ($input['clQuota'] ?? 12)));
        $slQuota = max(0, (int) ($input['sl_quota'] ?? ($input['slQuota'] ?? 8)));
        $elQuota = max(0, (int) ($input['el_quota'] ?? ($input['elQuota'] ?? 15)));
        $coDays = max(0, (int) ($input['co_days'] ?? ($input['coDays'] ?? 2)));

        if ($empCode === '') {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'Employee code is required to adjust leave quota.',
            ]);
        }

        $findStmt = $pdo->prepare('SELECT id FROM leave_allocations WHERE emp_code = :emp_code LIMIT 1');
        $findStmt->execute([':emp_code' => $empCode]);
        $existingId = (int) $findStmt->fetchColumn();

        if ($existingId > 0) {
            $updStmt = $pdo->prepare('
                UPDATE leave_allocations
                SET cl_quota = :cl_quota,
                    sl_quota = :sl_quota,
                    el_quota = :el_quota,
                    co_days = :co_days
                WHERE id = :id
            ');
            $updStmt->execute([
                ':cl_quota' => $clQuota,
                ':sl_quota' => $slQuota,
                ':el_quota' => $elQuota,
                ':co_days' => $coDays,
                ':id' => $existingId,
            ]);
        } else {
            $empName = trim((string) ($input['emp_name'] ?? 'Hotel Staff'));
            $role = trim((string) ($input['role'] ?? 'Staff'));
            $dept = trim((string) ($input['department'] ?? 'Front Office')) ?: 'Front Office';
            $insStmt = $pdo->prepare('
                INSERT INTO leave_allocations (
                    emp_code, emp_name, role, department, dept_key, avatar,
                    cl_used, cl_quota, sl_used, sl_quota, el_used, el_quota, co_days, synced_note
                ) VALUES (
                    :emp_code, :emp_name, :role, :department, :dept_key, :avatar,
                    0, :cl_quota, 0, :sl_quota, 0, :el_quota, :co_days, ""
                )
            ');
            $insStmt->execute([
                ':emp_code' => $empCode,
                ':emp_name' => $empName,
                ':role' => $role,
                ':department' => $dept,
                ':dept_key' => aurelia_leave_dept_key($dept),
                ':avatar' => aurelia_leave_default_avatar($empName, $empCode),
                ':cl_quota' => $clQuota,
                ':sl_quota' => $slQuota,
                ':el_quota' => $elQuota,
                ':co_days' => $coDays,
            ]);
        }

        $allocations = aurelia_fetch_leave_allocations($pdo);
        $records = aurelia_fetch_leave_records($pdo);
        aurelia_json_response(200, [
            'success' => true,
            'message' => 'Staff leave quota updated in MySQL.',
            'allocations' => $allocations,
            'assign_summary' => aurelia_compute_assign_summary($allocations, $records),
        ]);
    }

    // 3. LEAVE REQUEST: Submit Application On Behalf
    if (in_array($action, ['apply_leave', 'create_request'], true)) {
        $empCode = strtoupper(trim((string) ($input['emp_code'] ?? ($input['empCode'] ?? ''))));
        $leaveType = trim((string) ($input['leave_type'] ?? ($input['leaveType'] ?? 'Casual Leave (CL)')));
        $startDate = trim((string) ($input['start_date'] ?? ($input['startDate'] ?? date('Y-m-d'))));
        $endDate = trim((string) ($input['end_date'] ?? ($input['endDate'] ?? $startDate)));
        $reason = trim((string) ($input['reason'] ?? 'Operational conference & personal leave'));
        if ($reason === '') {
            $reason = 'Operational leave request submitted by manager.';
        }

        if ($empCode === '' || $leaveType === '') {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'Employee and leave category are required.',
            ]);
        }

        $empName = trim((string) ($input['emp_name'] ?? ''));
        $role = trim((string) ($input['role'] ?? ''));
        $department = trim((string) ($input['department'] ?? ''));
        $station = trim((string) ($input['station'] ?? ''));
        $email = trim((string) ($input['email'] ?? ''));

        $allocStmt = $pdo->prepare('SELECT * FROM leave_allocations WHERE emp_code = :emp_code LIMIT 1');
        $allocStmt->execute([':emp_code' => $empCode]);
        $allocRow = $allocStmt->fetch();
        if ($allocRow) {
            if ($empName === '') {
                $empName = (string) $allocRow['emp_name'];
            }
            if ($role === '') {
                $role = (string) $allocRow['role'];
            }
            if ($department === '') {
                $department = (string) $allocRow['department'];
            }
        }

        foreach ($staffRows as $sr) {
            if (strtoupper((string) ($sr['emp_code'] ?? '')) === $empCode) {
                if ($empName === '') {
                    $empName = (string) ($sr['name'] ?? '');
                }
                if ($role === '') {
                    $role = (string) ($sr['role'] ?? '');
                }
                if ($department === '') {
                    $department = (string) ($sr['department'] ?? '');
                }
                if ($station === '') {
                    $station = (string) ($sr['station'] ?? '');
                }
                if ($email === '') {
                    $email = (string) ($sr['email'] ?? '');
                }
                break;
            }
        }

        if ($empName === '') {
            $empName = $empCode;
        }
        if ($department === '') {
            $department = 'Front Office';
        }
        if ($station === '') {
            $station = $department . ' Desk';
        }
        if ($email === '') {
            $email = $empCode === 'EMP-2026-01'
                ? 'ananya.sen@aureliahotel.com'
                : ($empCode === 'EMP-2026-02' ? 'rohan.mehta@aureliahotel.com' : 'staff@aureliahotel.com');
        }

        $tsStart = strtotime($startDate) ?: time();
        $tsEnd = strtotime($endDate) ?: $tsStart;
        if ($tsEnd < $tsStart) {
            [$tsStart, $tsEnd] = [$tsEnd, $tsStart];
            [$startDate, $endDate] = [$endDate, $startDate];
        }
        $durationDays = max(1, (int) floor(($tsEnd - $tsStart) / 86400) + 1);
        $dateRange = date('d M', $tsStart) . ' - ' . date('d M Y', $tsEnd);

        $reqCode = aurelia_next_leave_req_code($pdo);
        $avatar = aurelia_leave_default_avatar($empName, $empCode);

        $reqCols = aurelia_leave_table_columns($pdo, 'leave_requests');
        $staffEmpId = 0;
        if ((bool) $pdo->query("SHOW TABLES LIKE 'staff'")->fetchColumn()) {
            $stStmt = $pdo->prepare('SELECT id FROM staff WHERE UPPER(emp_code) = UPPER(:code) OR LOWER(name) = LOWER(:name) LIMIT 1');
            $stStmt->execute([':code' => $empCode, ':name' => $empName]);
            $staffEmpId = (int) $stStmt->fetchColumn();
            if ($staffEmpId <= 0) {
                $staffEmpId = (int) $pdo->query('SELECT id FROM staff ORDER BY id ASC LIMIT 1')->fetchColumn();
            }
        }

        if (isset($reqCols['req_code'], $reqCols['emp_code'])) {
            $insStmt = $pdo->prepare('
                INSERT INTO leave_requests (
                    req_code, emp_code, emp_name, role, department, station, email, avatar,
                    leave_type, duration_days, date_range, start_date, end_date,
                    reason, handover_note, status, email_dispatched
                ) VALUES (
                    :req_code, :emp_code, :emp_name, :role, :department, :station, :email, :avatar,
                    :leave_type, :duration_days, :date_range, :start_date, :end_date,
                    :reason, :handover_note, "pending", 0
                )
            ');
            $insStmt->execute([
                ':req_code' => $reqCode,
                ':emp_code' => $empCode,
                ':emp_name' => $empName,
                ':role' => $role,
                ':department' => $department,
                ':station' => $station,
                ':email' => $email,
                ':avatar' => $avatar,
                ':leave_type' => $leaveType,
                ':duration_days' => $durationDays,
                ':date_range' => $dateRange,
                ':start_date' => date('Y-m-d', $tsStart),
                ':end_date' => date('Y-m-d', $tsEnd),
                ':reason' => $reason,
                ':handover_note' => $reason,
            ]);
        } else {
            if ($staffEmpId <= 0) {
                aurelia_json_response(422, [
                    'success' => false,
                    'message' => 'No matching staff record found in MySQL.',
                ]);
            }
            $insStmt = $pdo->prepare('
                INSERT INTO leave_requests (
                    emp_id, emp_name, leave_type, start_date, end_date, days, reason, status
                ) VALUES (
                    :emp_id, :emp_name, :leave_type, :start_date, :end_date, :days, :reason, "Pending"
                )
            ');
            $insStmt->execute([
                ':emp_id' => $staffEmpId,
                ':emp_name' => $empName,
                ':leave_type' => $leaveType,
                ':start_date' => date('Y-m-d', $tsStart),
                ':end_date' => date('Y-m-d', $tsEnd),
                ':days' => $durationDays,
                ':reason' => $reason,
            ]);
        }

        $newId = (int) $pdo->lastInsertId();
        $created = aurelia_find_leave_request_row($pdo, $newId, '');
        $createdCode = $created ? (string) $created['req_code'] : $reqCode;

        $requests = aurelia_fetch_leave_requests($pdo);
        aurelia_json_response(201, [
            'success' => true,
            'message' => "Leave application {$createdCode} submitted to MySQL.",
            'data' => $created,
            'requests' => $requests,
            'request_summary' => aurelia_compute_request_summary($requests),
        ]);
    }

    // 4. LEAVE REQUEST: Approve & Sync to Leave Assign + Leave Category
    if ($action === 'approve_request') {
        $dbId = (int) ($input['id'] ?? 0);
        $reqCode = trim((string) ($input['req_code'] ?? ($input['reqCode'] ?? '')));

        $reqRow = aurelia_find_leave_request_row($pdo, $dbId, $reqCode);

        if (!$reqRow) {
            aurelia_json_response(404, [
                'success' => false,
                'message' => 'Leave request not found.',
            ]);
        }

        $prevStatus = strtolower(trim((string) ($reqRow['status'] ?? 'pending')));
        $targetId = (int) $reqRow['id'];
        $targetCode = (string) $reqRow['req_code'];
        $empCode = (string) $reqRow['emp_code'];
        $leaveType = (string) $reqRow['leave_type'];
        $days = max(1, (int) $reqRow['duration_days']);

        $reqCols = aurelia_leave_table_columns($pdo, 'leave_requests');
        if (isset($reqCols['email_dispatched'])) {
            $updReqStmt = $pdo->prepare('UPDATE leave_requests SET status = "approved", email_dispatched = 1 WHERE id = :id');
        } else {
            $updReqStmt = $pdo->prepare('UPDATE leave_requests SET status = "Approved" WHERE id = :id');
        }
        $updReqStmt->execute([':id' => $targetId]);

        $syncSummaryText = "{$leaveType}: synced in Leave Assign";

        if ($prevStatus !== 'approved') {
            $bucket = aurelia_leave_bucket_key($leaveType);
            $allocStmt = $pdo->prepare('SELECT * FROM leave_allocations WHERE emp_code = :emp_code LIMIT 1');
            $allocStmt->execute([':emp_code' => $empCode]);
            $allocRow = $allocStmt->fetch();

            if ($allocRow) {
                $shortRef = str_replace('LR-2026-', 'LR-', $targetCode);
                $note = "{$shortRef} Synced (+{$days})";

                if ($bucket === 'co') {
                    $newCo = max(0, (int) $allocRow['co_days'] - $days);
                    $pdo->prepare('UPDATE leave_allocations SET co_days = :val, synced_note = :note WHERE id = :id')
                        ->execute([':val' => $newCo, ':note' => $note, ':id' => (int) $allocRow['id']]);
                    $syncSummaryText = "Compensatory Off: {$allocRow['co_days']} -> {$newCo} days left";
                } else {
                    $usedCol = $bucket . '_used';
                    $quotaCol = $bucket . '_quota';
                    $oldUsed = (int) $allocRow[$usedCol];
                    $newUsed = $oldUsed + $days;
                    $rem = max(0, (int) $allocRow[$quotaCol] - $newUsed);
                    $pdo->prepare("UPDATE leave_allocations SET {$usedCol} = :val, synced_note = :note WHERE id = :id")
                        ->execute([':val' => $newUsed, ':note' => $note, ':id' => (int) $allocRow['id']]);
                    $syncSummaryText = "{$leaveType}: {$oldUsed} -> {$newUsed} used ({$rem} remaining in Leave Assign)";
                }
            }

            // Record approved entry inside leave_records for Leave Category view (if not already recorded)
            $chkRecStmt = $pdo->prepare('SELECT id FROM leave_records WHERE req_code = :req_code LIMIT 1');
            $chkRecStmt->execute([':req_code' => $targetCode]);
            if (!(int) $chkRecStmt->fetchColumn()) {
                $pdo->prepare('
                    INSERT INTO leave_records (
                        req_code, emp_code, emp_name, station, role, department,
                        category_name, leave_reason, duration_days, status, avatar
                    ) VALUES (
                        :req_code, :emp_code, :emp_name, :station, :role, :department,
                        :category_name, :leave_reason, :duration_days, "Approved", :avatar
                    )
                ')->execute([
                    ':req_code' => $targetCode,
                    ':emp_code' => $empCode,
                    ':emp_name' => (string) $reqRow['emp_name'],
                    ':station' => (string) $reqRow['station'],
                    ':role' => (string) $reqRow['role'],
                    ':department' => (string) $reqRow['department'],
                    ':category_name' => $leaveType,
                    ':leave_reason' => (string) $reqRow['reason'],
                    ':duration_days' => $days,
                    ':avatar' => (string) $reqRow['avatar'],
                ]);
            }
        }

        $updated = aurelia_find_leave_request_row($pdo, $targetId, '');

        $requests = aurelia_fetch_leave_requests($pdo);
        $allocations = aurelia_fetch_leave_allocations($pdo);
        $records = aurelia_fetch_leave_records($pdo);

        aurelia_json_response(200, [
            'success' => true,
            'message' => "Leave request {$targetCode} approved & synced across Leave Assign and Leave Category.",
            'sync_info' => $syncSummaryText,
            'data' => $updated,
            'requests' => $requests,
            'request_summary' => aurelia_compute_request_summary($requests),
            'allocations' => $allocations,
            'assign_summary' => aurelia_compute_assign_summary($allocations, $records),
        ]);
    }

    // 5. LEAVE REQUEST: Reject Request
    if ($action === 'reject_request') {
        $dbId = (int) ($input['id'] ?? 0);
        $reqCode = trim((string) ($input['req_code'] ?? ($input['reqCode'] ?? '')));

        $reqRow = aurelia_find_leave_request_row($pdo, $dbId, $reqCode);

        if (!$reqRow) {
            aurelia_json_response(404, [
                'success' => false,
                'message' => 'Leave request not found.',
            ]);
        }

        $targetId = (int) $reqRow['id'];
        $pdo->prepare('UPDATE leave_requests SET status = "Rejected" WHERE id = :id')->execute([':id' => $targetId]);

        $updated = aurelia_find_leave_request_row($pdo, $targetId, '');

        $requests = aurelia_fetch_leave_requests($pdo);
        aurelia_json_response(200, [
            'success' => true,
            'message' => 'Leave request declined.',
            'data' => $updated,
            'requests' => $requests,
            'request_summary' => aurelia_compute_request_summary($requests),
        ]);
    }

    // 6. EXTRA RECORD / DELETE HELPERS
    if ($action === 'create_record') {
        $empCode = strtoupper(trim((string) ($input['emp_code'] ?? '')));
        $empName = trim((string) ($input['emp_name'] ?? ''));
        $categoryName = trim((string) ($input['category_name'] ?? ''));
        if ($empCode === '' || $empName === '' || $categoryName === '') {
            aurelia_json_response(422, ['success' => false, 'message' => 'Employee code, name, and category are required.']);
        }
        $stmt = $pdo->prepare('
            INSERT INTO leave_records (emp_code, emp_name, station, role, department, category_name, leave_reason, duration_days, status, avatar)
            VALUES (:emp_code, :emp_name, :station, :role, :department, :category_name, :leave_reason, :duration_days, :status, :avatar)
        ');
        $stmt->execute([
            ':emp_code' => $empCode,
            ':emp_name' => $empName,
            ':station' => trim((string) ($input['station'] ?? '')),
            ':role' => trim((string) ($input['role'] ?? '')),
            ':department' => trim((string) ($input['department'] ?? 'Front Office')),
            ':category_name' => $categoryName,
            ':leave_reason' => trim((string) ($input['leave_reason'] ?? '')),
            ':duration_days' => max(1, (int) ($input['duration_days'] ?? 1)),
            ':status' => trim((string) ($input['status'] ?? 'Approved')) ?: 'Approved',
            ':avatar' => aurelia_leave_default_avatar($empName, $empCode),
        ]);
        aurelia_json_response(201, ['success' => true, 'message' => 'Leave record created.']);
    }

    if (in_array($action, ['delete_request', 'delete_category', 'delete_record'], true)) {
        $idList = aurelia_parse_int_id_list($input['db_ids'] ?? ($input['ids'] ?? ''), (int) ($input['id'] ?? 0));
        if (empty($idList)) {
            aurelia_json_response(422, ['success' => false, 'message' => 'Valid record ID is required.']);
        }
        $tableMap = [
            'delete_request' => 'leave_requests',
            'delete_category' => 'leave_categories',
            'delete_record' => 'leave_records',
        ];
        $tbl = $tableMap[$action];
        $deleted = aurelia_delete_by_int_ids($pdo, $tbl, $idList);
        if ($deleted === 0) {
            aurelia_json_response(404, ['success' => false, 'message' => 'Record not found.']);
        }
        aurelia_json_response(200, ['success' => true, 'message' => 'Record deleted successfully.', 'deleted' => $deleted]);
    }

    aurelia_json_response(400, [
        'success' => false,
        'message' => 'Unsupported action.',
    ]);
} catch (PDOException $e) {
    if ((string) $e->getCode() === '23000') {
        aurelia_json_response(409, [
            'success' => false,
            'message' => 'Duplicate leave record or category already exists.',
        ]);
    }
    aurelia_json_response(500, [
        'success' => false,
        'message' => 'Database error while processing leave request.',
    ]);
} catch (Throwable $e) {
    aurelia_json_response(500, [
        'success' => false,
        'message' => 'Unexpected server error while processing leave request.',
    ]);
}
