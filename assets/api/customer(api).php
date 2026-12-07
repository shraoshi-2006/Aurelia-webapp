<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

/**
 * Convert a database row from customers into the frontend JSON shape.
 */
function aurelia_format_customer_row(array $row): array
{
    return [
        'id' => (int) $row['id'],
        'customer_id' => (string) $row['customer_id'],
        'name' => (string) $row['name'],
        'phone' => (string) $row['phone'],
        'email' => (string) ($row['email'] ?? ''),
        'address' => (string) ($row['address'] ?? ''),
        'visits' => (int) ($row['visits'] ?? 0),
        'total_spend' => (float) ($row['total_spend'] ?? 0),
        'created_at' => (string) ($row['created_at'] ?? ''),
        'updated_at' => (string) ($row['updated_at'] ?? ''),
    ];
}

/**
 * Normalize a phone number string to up to 10 digits.
 */
function aurelia_clean_phone(string $phone): string
{
    $digits = preg_replace('/\D+/', '', $phone);
    if (!is_string($digits)) {
        return '';
    }
    return strlen($digits) > 10 ? substr($digits, -10) : $digits;
}

/**
 * Generate the next unique CUST-YYYY-XX code.
 */
function aurelia_next_customer_code(PDO $pdo): string
{
    $codes = $pdo->query('SELECT customer_id FROM customers')->fetchAll(PDO::FETCH_COLUMN);
    $maxNum = 0;

    foreach ($codes as $code) {
        if (preg_match('/(\d+)$/', (string) $code, $matches)) {
            $num = (int) $matches[1];
            if ($num > $maxNum) {
                $maxNum = $num;
            }
        }
    }

    $nextSeq = max($maxNum, count($codes)) + 1;
    return 'CUST-2026-' . str_pad((string) $nextSeq, 2, '0', STR_PAD_LEFT);
}

/**
 * Ensure the customers table exists and seed initial guests only on initial table creation.
 */
function aurelia_ensure_customers_schema(PDO $pdo): void
{
    $tableExists = (bool) $pdo->query("SHOW TABLES LIKE 'customers'")->fetchColumn();

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS customers (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            customer_id VARCHAR(32) NOT NULL,
            name VARCHAR(150) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            email VARCHAR(150) NULL DEFAULT '',
            address VARCHAR(255) NULL DEFAULT '',
            visits INT UNSIGNED NOT NULL DEFAULT 0,
            total_spend DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uq_customer_code (customer_id),
            KEY idx_customer_phone (phone)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    if (!$tableExists) {
        $seedGuests = [
            ['CUST-2026-01', 'Shraoshi Basak', '9874563210', 'shraoshibasak.9090@gmail.com', 'Koramangala 4th Block, Bengaluru', 12, 840.00],
            ['CUST-2026-02', 'Piyush Barua', '7894561230', 'piyushbarua9@gmail.com', 'Indiranagar 100ft Road, Bengaluru', 8, 520.00],
        ];

        $insertStmt = $pdo->prepare('
            INSERT IGNORE INTO customers (customer_id, name, phone, email, address, visits, total_spend)
            VALUES (:customer_id, :name, :phone, :email, :address, :visits, :total_spend)
        ');

        foreach ($seedGuests as [$code, $name, $phone, $email, $address, $visits, $totalSpend]) {
            $insertStmt->execute([
                ':customer_id' => $code,
                ':name' => $name,
                ':phone' => $phone,
                ':email' => $email,
                ':address' => $address,
                ':visits' => $visits,
                ':total_spend' => $totalSpend,
            ]);
        }
    }
}

/**
 * Parse a list of numeric/string identifiers from array, JSON string, or CSV.
 */
function aurelia_parse_customer_ids($rawValue): array
{
    if (is_array($rawValue)) {
        return array_values(array_filter(array_map(static function ($val): string {
            return trim((string) $val);
        }, $rawValue), static function (string $val): bool {
            return $val !== '';
        }));
    }

    if (is_string($rawValue)) {
        $trimmed = trim($rawValue);
        if ($trimmed === '') {
            return [];
        }
        if ($trimmed[0] === '[') {
            $decoded = json_decode($trimmed, true);
            if (is_array($decoded)) {
                return aurelia_parse_customer_ids($decoded);
            }
        }
        return array_values(array_filter(array_map('trim', explode(',', $trimmed)), static function (string $val): bool {
            return $val !== '';
        }));
    }

    return [];
}

/**
 * Read POST payload from $_POST or fallback JSON body.
 */
function aurelia_read_customer_payload(): array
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
 * Locate an existing customer row ID by numeric id, customer_id, or phone.
 */
function aurelia_find_customer_db_id(PDO $pdo, int $dbId, string $customerCode = '', string $phone = ''): int
{
    if ($dbId > 0) {
        $stmt = $pdo->prepare('SELECT id FROM customers WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $dbId]);
        $found = (int) $stmt->fetchColumn();
        if ($found > 0) {
            return $found;
        }
    }

    if ($customerCode !== '') {
        $stmt = $pdo->prepare('SELECT id FROM customers WHERE customer_id = :customer_id LIMIT 1');
        $stmt->execute([':customer_id' => $customerCode]);
        $found = (int) $stmt->fetchColumn();
        if ($found > 0) {
            return $found;
        }
    }

    if ($phone !== '') {
        $stmt = $pdo->prepare('SELECT id FROM customers WHERE phone = :phone LIMIT 1');
        $stmt->execute([':phone' => $phone]);
        $found = (int) $stmt->fetchColumn();
        if ($found > 0) {
            return $found;
        }
    }

    return 0;
}

try {
    $pdo = aurelia_get_db();
    aurelia_ensure_customers_schema($pdo);

    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

    if ($method === 'GET') {
        $search = isset($_GET['search']) ? trim((string) $_GET['search']) : '';
        if ($search !== '') {
            $like = '%' . $search . '%';
            $stmt = $pdo->prepare('
                SELECT id, customer_id, name, phone, email, address, visits, total_spend, created_at, updated_at
                FROM customers
                WHERE customer_id LIKE :q1 OR name LIKE :q2 OR phone LIKE :q3 OR email LIKE :q4
                ORDER BY id ASC
            ');
            $stmt->execute([
                ':q1' => $like,
                ':q2' => $like,
                ':q3' => $like,
                ':q4' => $like,
            ]);
        } else {
            $stmt = $pdo->query('
                SELECT id, customer_id, name, phone, email, address, visits, total_spend, created_at, updated_at
                FROM customers
                ORDER BY id ASC
            ');
        }

        $rows = $stmt->fetchAll();
        aurelia_json_response(200, [
            'success' => true,
            'data' => array_map('aurelia_format_customer_row', $rows),
        ]);
    }

    if ($method !== 'POST') {
        aurelia_json_response(405, [
            'success' => false,
            'message' => 'Method not allowed.',
        ]);
    }

    $input = aurelia_read_customer_payload();
    $action = strtolower(trim((string) ($input['action'] ?? 'create')));

    if ($action === 'create') {
        $name = trim((string) ($input['name'] ?? ''));
        $phone = aurelia_clean_phone((string) ($input['phone'] ?? ''));
        $email = trim((string) ($input['email'] ?? ''));
        $address = trim((string) ($input['address'] ?? ''));
        $visits = max(0, (int) ($input['visits'] ?? 0));
        $totalSpend = max(0.0, (float) ($input['total_spend'] ?? ($input['totalSpend'] ?? 0)));
        $customerCode = trim((string) ($input['customer_id'] ?? ''));

        if ($name === '' || !preg_match('/^\d{10}$/', $phone)) {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'Guest name and valid 10-digit phone number are required.',
            ]);
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'Please enter a valid email address.',
            ]);
        }

        if ($customerCode === '') {
            $customerCode = aurelia_next_customer_code($pdo);
        }

        $stmt = $pdo->prepare('
            INSERT INTO customers (customer_id, name, phone, email, address, visits, total_spend)
            VALUES (:customer_id, :name, :phone, :email, :address, :visits, :total_spend)
        ');
        $stmt->execute([
            ':customer_id' => $customerCode,
            ':name' => $name,
            ':phone' => $phone,
            ':email' => $email,
            ':address' => $address,
            ':visits' => $visits,
            ':total_spend' => $totalSpend,
        ]);

        $newId = (int) $pdo->lastInsertId();
        $fetchStmt = $pdo->prepare('
            SELECT id, customer_id, name, phone, email, address, visits, total_spend, created_at, updated_at
            FROM customers
            WHERE id = :id
        ');
        $fetchStmt->execute([':id' => $newId]);
        $created = $fetchStmt->fetch();

        aurelia_json_response(201, [
            'success' => true,
            'message' => 'Customer created successfully.',
            'data' => $created ? aurelia_format_customer_row($created) : null,
        ]);
    }

    if ($action === 'update') {
        $dbId = (int) ($input['db_id'] ?? (is_numeric($input['id'] ?? null) ? $input['id'] : 0));
        $customerCode = trim((string) ($input['customer_id'] ?? (!is_numeric($input['id'] ?? null) ? ($input['id'] ?? '') : '')));
        $name = trim((string) ($input['name'] ?? ''));
        $phone = aurelia_clean_phone((string) ($input['phone'] ?? ''));
        $email = trim((string) ($input['email'] ?? ''));
        $address = trim((string) ($input['address'] ?? ''));

        if ($dbId <= 0 && $customerCode === '') {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'Customer ID is required for update.',
            ]);
        }

        if ($name === '' || !preg_match('/^\d{10}$/', $phone)) {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'Guest name and valid 10-digit phone number are required.',
            ]);
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'Please enter a valid email address.',
            ]);
        }

        $existingId = aurelia_find_customer_db_id($pdo, $dbId, $customerCode);
        if ($existingId <= 0) {
            aurelia_json_response(404, [
                'success' => false,
                'message' => 'Customer not found.',
            ]);
        }

        $updStmt = $pdo->prepare('
            UPDATE customers
            SET name = :name,
                phone = :phone,
                email = :email,
                address = :address
            WHERE id = :id
        ');
        $updStmt->execute([
            ':name' => $name,
            ':phone' => $phone,
            ':email' => $email,
            ':address' => $address,
            ':id' => $existingId,
        ]);

        $fetchStmt = $pdo->prepare('
            SELECT id, customer_id, name, phone, email, address, visits, total_spend, created_at, updated_at
            FROM customers
            WHERE id = :id
        ');
        $fetchStmt->execute([':id' => $existingId]);
        $updated = $fetchStmt->fetch();

        aurelia_json_response(200, [
            'success' => true,
            'message' => 'Customer updated successfully.',
            'data' => $updated ? aurelia_format_customer_row($updated) : null,
        ]);
    }

    if ($action === 'record_visit') {
        $dbId = (int) ($input['db_id'] ?? (is_numeric($input['id'] ?? null) ? $input['id'] : 0));
        $customerCode = trim((string) ($input['customer_id'] ?? (!is_numeric($input['id'] ?? null) ? ($input['id'] ?? '') : '')));
        $phone = aurelia_clean_phone((string) ($input['phone'] ?? ''));
        $visitsDelta = max(0, (int) ($input['visits_delta'] ?? 1));
        $spendDelta = max(0.0, (float) ($input['spend_delta'] ?? 0));

        $existingId = aurelia_find_customer_db_id($pdo, $dbId, $customerCode, $phone);
        if ($existingId <= 0) {
            aurelia_json_response(404, [
                'success' => false,
                'message' => 'Customer not found.',
            ]);
        }

        $updStmt = $pdo->prepare('
            UPDATE customers
            SET visits = visits + :visits_delta,
                total_spend = total_spend + :spend_delta
            WHERE id = :id
        ');
        $updStmt->execute([
            ':visits_delta' => $visitsDelta,
            ':spend_delta' => $spendDelta,
            ':id' => $existingId,
        ]);

        $fetchStmt = $pdo->prepare('
            SELECT id, customer_id, name, phone, email, address, visits, total_spend, created_at, updated_at
            FROM customers
            WHERE id = :id
        ');
        $fetchStmt->execute([':id' => $existingId]);
        $updated = $fetchStmt->fetch();

        aurelia_json_response(200, [
            'success' => true,
            'message' => 'Customer visit and spend updated.',
            'data' => $updated ? aurelia_format_customer_row($updated) : null,
        ]);
    }

    if ($action === 'delete') {
        $rawList = array_merge(
            aurelia_parse_customer_ids($input['db_ids'] ?? null),
            aurelia_parse_customer_ids($input['ids'] ?? null),
            aurelia_parse_customer_ids($input['customer_ids'] ?? null)
        );

        foreach (['db_id', 'id', 'customer_id'] as $singleKey) {
            if (isset($input[$singleKey]) && trim((string) $input[$singleKey]) !== '') {
                $rawList[] = trim((string) $input[$singleKey]);
            }
        }

        $numericIds = [];
        $customerCodes = [];
        foreach ($rawList as $token) {
            if (ctype_digit($token) && (int) $token > 0) {
                $numericIds[(int) $token] = (int) $token;
            } elseif ($token !== '') {
                $customerCodes[$token] = $token;
            }
        }

        if ($numericIds === [] && $customerCodes === []) {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'At least one customer id or customer_id is required to delete.',
            ]);
        }

        $deletedCount = 0;

        if ($numericIds !== []) {
            $idList = array_values($numericIds);
            $placeholders = implode(', ', array_fill(0, count($idList), '?'));
            $delStmt = $pdo->prepare("DELETE FROM customers WHERE id IN ({$placeholders})");
            $delStmt->execute($idList);
            $deletedCount += $delStmt->rowCount();
        }

        if ($customerCodes !== []) {
            $codeList = array_values($customerCodes);
            $placeholders = implode(', ', array_fill(0, count($codeList), '?'));
            $delStmt = $pdo->prepare("DELETE FROM customers WHERE customer_id IN ({$placeholders})");
            $delStmt->execute($codeList);
            $deletedCount += $delStmt->rowCount();
        }

        if ($deletedCount === 0) {
            aurelia_json_response(404, [
                'success' => false,
                'message' => 'Customer record not found.',
            ]);
        }

        aurelia_json_response(200, [
            'success' => true,
            'message' => 'Customer record deleted successfully.',
            'deleted_count' => $deletedCount,
        ]);
    }

    aurelia_json_response(400, [
        'success' => false,
        'message' => 'Unsupported action.',
    ]);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        aurelia_json_response(409, [
            'success' => false,
            'message' => 'Customer record with that ID already exists.',
        ]);
    }

    aurelia_json_response(500, [
        'success' => false,
        'message' => 'Database error while processing customer request.',
    ]);
} catch (Throwable $e) {
    aurelia_json_response(500, [
        'success' => false,
        'message' => 'Unexpected server error while processing customer request.',
    ]);
}
