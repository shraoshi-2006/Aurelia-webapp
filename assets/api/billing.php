<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

/**
 * Normalize boolean-like values to 0 or 1.
 */
function aurelia_bill_bool_flag($value, int $default = 0): int
{
    if ($value === null || $value === '') {
        return $default;
    }
    if (is_bool($value)) {
        return $value ? 1 : 0;
    }
    $normalized = strtolower(trim((string) $value));
    if (in_array($normalized, ['1', 'true', 'yes', 'on'], true)) {
        return 1;
    }
    if (in_array($normalized, ['0', 'false', 'no', 'off'], true)) {
        return 0;
    }
    return $default;
}

/**
 * Decode JSON items array or return validated normalized array of line items.
 */
function aurelia_decode_bill_items($rawItems): array
{
    $decoded = is_array($rawItems)
        ? $rawItems
        : json_decode((string) ($rawItems ?? '[]'), true);

    if (!is_array($decoded)) {
        return [];
    }

    $normalized = [];
    foreach ($decoded as $item) {
        if (!is_array($item)) {
            continue;
        }
        $name = trim((string) ($item['name'] ?? ''));
        if ($name === '') {
            continue;
        }
        $price = round((float) ($item['price'] ?? 0), 2);
        $qty = max(1, (int) ($item['qty'] ?? 1));
        $subtotal = isset($item['subtotal'])
            ? round((float) $item['subtotal'], 2)
            : round($price * $qty, 2);

        $entry = [
            'name' => $name,
            'category' => trim((string) ($item['category'] ?? 'Dining')),
            'price' => $price,
            'qty' => $qty,
            'subtotal' => $subtotal,
        ];
        if (!empty($item['id'])) {
            $entry['id'] = (string) $item['id'];
        }
        $normalized[] = $entry;
    }

    return $normalized;
}

/**
 * Convert a database row from billing into the frontend JSON shape.
 */
function aurelia_format_bill_row(array $row): array
{
    return [
        'id' => (int) $row['id'],
        'bill_code' => (string) $row['bill_code'],
        'bill_number' => (string) $row['bill_number'],
        'bill_date' => (string) $row['bill_date'],
        'customer_name' => (string) $row['customer_name'],
        'customer_phone' => (string) ($row['customer_phone'] ?? ''),
        'customer_email' => (string) ($row['customer_email'] ?? ''),
        'customer_address' => (string) ($row['customer_address'] ?? ''),
        'table_room' => (string) ($row['table_room'] ?? ''),
        'payment_method' => (string) ($row['payment_method'] ?? 'UPI'),
        'status' => (string) ($row['status'] ?? 'Paid'),
        'email_sent' => ((int) ($row['email_sent'] ?? 0)) === 1,
        'linked_order_id' => $row['linked_order_id'] !== null && $row['linked_order_id'] !== ''
            ? (string) $row['linked_order_id']
            : null,
        'tax_rate' => (float) ($row['tax_rate'] ?? 5),
        'discount_type' => (string) ($row['discount_type'] ?? 'flat'),
        'discount_val' => (float) ($row['discount_val'] ?? 0),
        'discount_amount' => (float) ($row['discount_amount'] ?? 0),
        'subtotal' => (float) ($row['subtotal'] ?? 0),
        'tax_amount' => (float) ($row['tax_amount'] ?? 0),
        'grand_total' => (float) ($row['grand_total'] ?? 0),
        'items' => aurelia_decode_bill_items($row['items_json'] ?? '[]'),
        'created_at' => (string) ($row['created_at'] ?? ''),
        'updated_at' => (string) ($row['updated_at'] ?? ''),
    ];
}

/**
 * Generate the next unique INV-2026-XXXX invoice number.
 */
function aurelia_next_bill_number(PDO $pdo): string
{
    $stmt = $pdo->query('SELECT bill_number FROM billing');
    $numbers = $stmt->fetchAll(PDO::FETCH_COLUMN);
    $maxSeq = 142;

    foreach ($numbers as $num) {
        if (preg_match('/INV-\d{4}-(\d+)/i', (string) $num, $matches)) {
            $seq = (int) $matches[1];
            if ($seq > $maxSeq) {
                $maxSeq = $seq;
            }
        }
    }

    return 'INV-2026-' . str_pad((string) ($maxSeq + 1), 4, '0', STR_PAD_LEFT);
}

/**
 * Ensure the billing table exists and seed baseline invoices only on initial creation.
 */
function aurelia_ensure_billing_schema(PDO $pdo): void
{
    $tableExists = (bool) $pdo->query("SHOW TABLES LIKE 'billing'")->fetchColumn();

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS billing (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            bill_code VARCHAR(48) NOT NULL,
            bill_number VARCHAR(32) NOT NULL,
            bill_date VARCHAR(40) NOT NULL,
            customer_name VARCHAR(150) NOT NULL,
            customer_phone VARCHAR(30) NULL DEFAULT '',
            customer_email VARCHAR(150) NULL DEFAULT '',
            customer_address VARCHAR(255) NULL DEFAULT '',
            table_room VARCHAR(100) NULL DEFAULT '',
            payment_method VARCHAR(40) NOT NULL DEFAULT 'UPI',
            status VARCHAR(30) NOT NULL DEFAULT 'Paid',
            email_sent TINYINT(1) NOT NULL DEFAULT 0,
            linked_order_id VARCHAR(64) NULL DEFAULT NULL,
            tax_rate DECIMAL(6,2) NOT NULL DEFAULT 5.00,
            discount_type VARCHAR(20) NOT NULL DEFAULT 'flat',
            discount_val DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            discount_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            subtotal DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            tax_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            grand_total DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            items_json LONGTEXT NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uq_billing_code (bill_code),
            UNIQUE KEY uq_billing_number (bill_number)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    if (!$tableExists) {
        $seedBills = [
            [
                'bill_code' => 'bill-142',
                'bill_number' => 'INV-2026-0142',
                'bill_date' => '2026-10-27T10:10:00',
                'customer_name' => 'Shraoshi Basak',
                'customer_phone' => '9874563210',
                'customer_email' => 'shraoshibasak.9090@gmail.com',
                'customer_address' => 'Koramangala 4th Block, Bengaluru',
                'table_room' => 'Presidential Suite 501',
                'payment_method' => 'UPI',
                'status' => 'Paid',
                'email_sent' => 0,
                'linked_order_id' => null,
                'tax_rate' => 5.00,
                'discount_type' => 'flat',
                'discount_val' => 0.00,
                'discount_amount' => 0.00,
                'subtotal' => 34000.00,
                'tax_amount' => 1700.00,
                'grand_total' => 35700.00,
                'items_json' => json_encode([
                    ['name' => 'Presidential Suite Luxury Stay (2 Nights)', 'category' => 'Room Service', 'price' => 15000.00, 'qty' => 2, 'subtotal' => 30000.00],
                    ['name' => 'In-Suite Candlelight Dining Experience', 'category' => 'Main Course', 'price' => 4000.00, 'qty' => 1, 'subtotal' => 4000.00],
                ], JSON_UNESCAPED_UNICODE),
            ],
            [
                'bill_code' => 'bill-141',
                'bill_number' => 'INV-2026-0141',
                'bill_date' => '2026-10-27T09:15:00',
                'customer_name' => 'Piyush Barua',
                'customer_phone' => '7894561230',
                'customer_email' => 'piyushbarua9@gmail.com',
                'customer_address' => 'Indiranagar 100ft Road, Bengaluru',
                'table_room' => 'Deluxe Room 204',
                'payment_method' => 'Card',
                'status' => 'Paid',
                'email_sent' => 0,
                'linked_order_id' => 'ORD-0088',
                'tax_rate' => 5.00,
                'discount_type' => 'flat',
                'discount_val' => 0.00,
                'discount_amount' => 0.00,
                'subtotal' => 27095.24,
                'tax_amount' => 1354.76,
                'grand_total' => 28450.00,
                'items_json' => json_encode([
                    ['name' => 'Deluxe Garden View Room (3 Nights)', 'category' => 'Room Service', 'price' => 7500.00, 'qty' => 3, 'subtotal' => 22500.00],
                    ['name' => 'Aurelia Ayurvedic Spa Therapy & Hydro', 'category' => 'Beverages', 'price' => 4595.24, 'qty' => 1, 'subtotal' => 4595.24],
                ], JSON_UNESCAPED_UNICODE),
            ],
        ];

        $insertStmt = $pdo->prepare('
            INSERT IGNORE INTO billing (
                bill_code, bill_number, bill_date, customer_name, customer_phone,
                customer_email, customer_address, table_room, payment_method, status,
                email_sent, linked_order_id, tax_rate, discount_type, discount_val,
                discount_amount, subtotal, tax_amount, grand_total, items_json
            ) VALUES (
                :bill_code, :bill_number, :bill_date, :customer_name, :customer_phone,
                :customer_email, :customer_address, :table_room, :payment_method, :status,
                :email_sent, :linked_order_id, :tax_rate, :discount_type, :discount_val,
                :discount_amount, :subtotal, :tax_amount, :grand_total, :items_json
            )
        ');

        foreach ($seedBills as $seed) {
            $insertStmt->execute([
                ':bill_code' => $seed['bill_code'],
                ':bill_number' => $seed['bill_number'],
                ':bill_date' => $seed['bill_date'],
                ':customer_name' => $seed['customer_name'],
                ':customer_phone' => $seed['customer_phone'],
                ':customer_email' => $seed['customer_email'],
                ':customer_address' => $seed['customer_address'],
                ':table_room' => $seed['table_room'],
                ':payment_method' => $seed['payment_method'],
                ':status' => $seed['status'],
                ':email_sent' => $seed['email_sent'],
                ':linked_order_id' => $seed['linked_order_id'],
                ':tax_rate' => $seed['tax_rate'],
                ':discount_type' => $seed['discount_type'],
                ':discount_val' => $seed['discount_val'],
                ':discount_amount' => $seed['discount_amount'],
                ':subtotal' => $seed['subtotal'],
                ':tax_amount' => $seed['tax_amount'],
                ':grand_total' => $seed['grand_total'],
                ':items_json' => $seed['items_json'],
            ]);
        }
    }
}

/**
 * Parse arrays, JSON arrays, or CSV identifier lists.
 */
function aurelia_parse_bill_ids($rawValue): array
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
                return aurelia_parse_bill_ids($decoded);
            }
        }
        return array_values(array_filter(array_map('trim', explode(',', $trimmed)), static function (string $val): bool {
            return $val !== '';
        }));
    }

    return [];
}

/**
 * Read POST payload from $_POST or fallback JSON request body.
 */
function aurelia_read_bill_payload(): array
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
 * Locate existing billing record DB ID by numeric id, bill_code, or bill_number.
 */
function aurelia_find_bill_db_id(PDO $pdo, int $dbId, string $billCode = '', string $billNumber = ''): int
{
    if ($dbId > 0) {
        $stmt = $pdo->prepare('SELECT id FROM billing WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $dbId]);
        $found = (int) $stmt->fetchColumn();
        if ($found > 0) {
            return $found;
        }
    }

    if ($billCode !== '') {
        $stmt = $pdo->prepare('SELECT id FROM billing WHERE bill_code = :bill_code LIMIT 1');
        $stmt->execute([':bill_code' => $billCode]);
        $found = (int) $stmt->fetchColumn();
        if ($found > 0) {
            return $found;
        }
    }

    if ($billNumber !== '') {
        $stmt = $pdo->prepare('SELECT id FROM billing WHERE bill_number = :bill_number LIMIT 1');
        $stmt->execute([':bill_number' => $billNumber]);
        $found = (int) $stmt->fetchColumn();
        if ($found > 0) {
            return $found;
        }
    }

    return 0;
}

try {
    $pdo = aurelia_get_db();
    aurelia_ensure_billing_schema($pdo);

    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

    if ($method === 'GET') {
        $where = [];
        $params = [];

        $search = isset($_GET['search']) ? trim((string) $_GET['search']) : '';
        if ($search !== '') {
            $like = '%' . $search . '%';
            $where[] = '(bill_number LIKE :q1 OR customer_name LIKE :q2 OR customer_phone LIKE :q3 OR status LIKE :q4)';
            $params[':q1'] = $like;
            $params[':q2'] = $like;
            $params[':q3'] = $like;
            $params[':q4'] = $like;
        }

        $payment = isset($_GET['payment']) ? trim((string) $_GET['payment']) : '';
        if ($payment !== '') {
            $where[] = 'payment_method = :payment';
            $params[':payment'] = $payment;
        }

        $status = isset($_GET['status']) ? trim((string) $_GET['status']) : '';
        if ($status !== '') {
            $where[] = 'status = :status';
            $params[':status'] = $status;
        }

        $sql = 'SELECT * FROM billing';
        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY bill_date DESC, id DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        aurelia_json_response(200, [
            'success' => true,
            'data' => array_map('aurelia_format_bill_row', $rows),
        ]);
    }

    if ($method !== 'POST') {
        aurelia_json_response(405, [
            'success' => false,
            'message' => 'Method not allowed.',
        ]);
    }

    $input = aurelia_read_bill_payload();
    $action = strtolower(trim((string) ($input['action'] ?? 'create')));

    if (in_array($action, ['create', 'save_draft', 'update'], true)) {
        $dbId = (int) ($input['db_id'] ?? (is_numeric($input['id'] ?? null) ? $input['id'] : 0));
        $billCode = trim((string) ($input['bill_code'] ?? (!is_numeric($input['id'] ?? null) ? ($input['id'] ?? '') : '')));
        $draftId = trim((string) ($input['draft_id'] ?? ''));
        $billNumber = trim((string) ($input['bill_number'] ?? ($input['billNumber'] ?? '')));
        $billDate = trim((string) ($input['bill_date'] ?? ($input['date'] ?? date('c'))));
        $customerName = trim((string) ($input['customer_name'] ?? ($input['customerName'] ?? '')));
        $customerPhone = trim((string) ($input['customer_phone'] ?? ($input['customerPhone'] ?? '')));
        $customerEmail = trim((string) ($input['customer_email'] ?? ($input['customerEmail'] ?? '')));
        $customerAddress = trim((string) ($input['customer_address'] ?? ($input['customerAddress'] ?? '')));
        $tableRoom = trim((string) ($input['table_room'] ?? ($input['tableRoom'] ?? 'Counter 01')));
        $paymentMethod = trim((string) ($input['payment_method'] ?? ($input['paymentMethod'] ?? 'UPI')));
        $status = trim((string) ($input['status'] ?? ($action === 'save_draft' ? 'Draft' : 'Paid')));
        $emailSent = aurelia_bill_bool_flag($input['email_sent'] ?? ($input['emailSent'] ?? 0), 0);
        $linkedOrderRaw = trim((string) ($input['linked_order_id'] ?? ($input['linkedOrderId'] ?? '')));
        $linkedOrderId = $linkedOrderRaw !== '' ? $linkedOrderRaw : null;

        $taxRate = round((float) ($input['tax_rate'] ?? ($input['taxRate'] ?? 5)), 2);
        $discountType = trim((string) ($input['discount_type'] ?? ($input['discountType'] ?? 'flat')));
        $discountVal = round((float) ($input['discount_val'] ?? ($input['discountVal'] ?? 0)), 2);
        $discountAmount = round((float) ($input['discount_amount'] ?? ($input['discountAmount'] ?? 0)), 2);
        $subtotal = round((float) ($input['subtotal'] ?? 0), 2);
        $taxAmount = round((float) ($input['tax_amount'] ?? ($input['taxAmount'] ?? 0)), 2);
        $grandTotal = round((float) ($input['grand_total'] ?? ($input['grandTotal'] ?? 0)), 2);

        $items = aurelia_decode_bill_items($input['items'] ?? ($input['items_json'] ?? '[]'));

        if ($action === 'save_draft' && $customerName === '') {
            $customerName = 'Draft Guest';
        }

        if ($customerName === '') {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'Customer name is required.',
            ]);
        }

        if (strcasecmp($status, 'Draft') !== 0 && $items === []) {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'At least one billing item is required.',
            ]);
        }

        if ($subtotal <= 0 && $items !== []) {
            foreach ($items as $it) {
                $subtotal += (float) $it['subtotal'];
            }
            $subtotal = round($subtotal, 2);
        }
        if ($grandTotal <= 0 && ($subtotal > 0 || $taxAmount > 0)) {
            $grandTotal = round(max(0, $subtotal - $discountAmount) + $taxAmount, 2);
        }

        $lookupCode = $draftId !== '' ? $draftId : $billCode;
        $existingId = aurelia_find_bill_db_id($pdo, $dbId, $lookupCode, $action === 'update' ? $billNumber : '');

        if ($existingId > 0) {
            if ($billCode === '') {
                $curStmt = $pdo->prepare('SELECT bill_code, bill_number FROM billing WHERE id = :id');
                $curStmt->execute([':id' => $existingId]);
                $cur = $curStmt->fetch();
                $billCode = $cur ? (string) $cur['bill_code'] : ('bill-' . $existingId);
                if ($billNumber === '' && $cur) {
                    $billNumber = (string) $cur['bill_number'];
                }
            }
            if ($billNumber === '') {
                $billNumber = aurelia_next_bill_number($pdo);
            }
            if (strcasecmp($status, 'Draft') !== 0 && stripos($billCode, 'bill-draft-') === 0) {
                $billCode = 'bill-' . time();
            }

            $updStmt = $pdo->prepare('
                UPDATE billing
                SET bill_code = :bill_code,
                    bill_number = :bill_number,
                    bill_date = :bill_date,
                    customer_name = :customer_name,
                    customer_phone = :customer_phone,
                    customer_email = :customer_email,
                    customer_address = :customer_address,
                    table_room = :table_room,
                    payment_method = :payment_method,
                    status = :status,
                    email_sent = :email_sent,
                    linked_order_id = :linked_order_id,
                    tax_rate = :tax_rate,
                    discount_type = :discount_type,
                    discount_val = :discount_val,
                    discount_amount = :discount_amount,
                    subtotal = :subtotal,
                    tax_amount = :tax_amount,
                    grand_total = :grand_total,
                    items_json = :items_json
                WHERE id = :id
            ');
            $updStmt->execute([
                ':bill_code' => $billCode,
                ':bill_number' => $billNumber,
                ':bill_date' => $billDate,
                ':customer_name' => $customerName,
                ':customer_phone' => $customerPhone,
                ':customer_email' => $customerEmail,
                ':customer_address' => $customerAddress,
                ':table_room' => $tableRoom,
                ':payment_method' => $paymentMethod,
                ':status' => $status,
                ':email_sent' => $emailSent,
                ':linked_order_id' => $linkedOrderId,
                ':tax_rate' => $taxRate,
                ':discount_type' => $discountType,
                ':discount_val' => $discountVal,
                ':discount_amount' => $discountAmount,
                ':subtotal' => $subtotal,
                ':tax_amount' => $taxAmount,
                ':grand_total' => $grandTotal,
                ':items_json' => json_encode($items, JSON_UNESCAPED_UNICODE),
                ':id' => $existingId,
            ]);

            $fetchStmt = $pdo->prepare('SELECT * FROM billing WHERE id = :id');
            $fetchStmt->execute([':id' => $existingId]);
            $savedRow = $fetchStmt->fetch();

            aurelia_json_response(200, [
                'success' => true,
                'message' => 'Invoice updated successfully.',
                'data' => $savedRow ? aurelia_format_bill_row($savedRow) : null,
            ]);
        }

        if ($action === 'update') {
            aurelia_json_response(404, [
                'success' => false,
                'message' => 'Invoice not found.',
            ]);
        }

        if ($billNumber === '') {
            $billNumber = aurelia_next_bill_number($pdo);
        } else {
            $dupStmt = $pdo->prepare('SELECT id FROM billing WHERE bill_number = :bill_number LIMIT 1');
            $dupStmt->execute([':bill_number' => $billNumber]);
            if ((int) $dupStmt->fetchColumn() > 0) {
                $billNumber = aurelia_next_bill_number($pdo);
            }
        }

        if ($billCode === '') {
            $prefix = strcasecmp($status, 'Draft') === 0 ? 'bill-draft-' : 'bill-';
            $billCode = $prefix . time() . '-' . random_int(100, 999);
        }

        $insStmt = $pdo->prepare('
            INSERT INTO billing (
                bill_code, bill_number, bill_date, customer_name, customer_phone,
                customer_email, customer_address, table_room, payment_method, status,
                email_sent, linked_order_id, tax_rate, discount_type, discount_val,
                discount_amount, subtotal, tax_amount, grand_total, items_json
            ) VALUES (
                :bill_code, :bill_number, :bill_date, :customer_name, :customer_phone,
                :customer_email, :customer_address, :table_room, :payment_method, :status,
                :email_sent, :linked_order_id, :tax_rate, :discount_type, :discount_val,
                :discount_amount, :subtotal, :tax_amount, :grand_total, :items_json
            )
        ');
        $insStmt->execute([
            ':bill_code' => $billCode,
            ':bill_number' => $billNumber,
            ':bill_date' => $billDate,
            ':customer_name' => $customerName,
            ':customer_phone' => $customerPhone,
            ':customer_email' => $customerEmail,
            ':customer_address' => $customerAddress,
            ':table_room' => $tableRoom,
            ':payment_method' => $paymentMethod,
            ':status' => $status,
            ':email_sent' => $emailSent,
            ':linked_order_id' => $linkedOrderId,
            ':tax_rate' => $taxRate,
            ':discount_type' => $discountType,
            ':discount_val' => $discountVal,
            ':discount_amount' => $discountAmount,
            ':subtotal' => $subtotal,
            ':tax_amount' => $taxAmount,
            ':grand_total' => $grandTotal,
            ':items_json' => json_encode($items, JSON_UNESCAPED_UNICODE),
        ]);

        $newId = (int) $pdo->lastInsertId();
        $fetchStmt = $pdo->prepare('SELECT * FROM billing WHERE id = :id');
        $fetchStmt->execute([':id' => $newId]);
        $createdRow = $fetchStmt->fetch();

        aurelia_json_response(201, [
            'success' => true,
            'message' => strcasecmp($status, 'Draft') === 0 ? 'Draft invoice saved successfully.' : 'Invoice saved successfully.',
            'data' => $createdRow ? aurelia_format_bill_row($createdRow) : null,
        ]);
    }

    if ($action === 'delete') {
        $rawList = array_merge(
            aurelia_parse_bill_ids($input['db_ids'] ?? null),
            aurelia_parse_bill_ids($input['ids'] ?? null),
            aurelia_parse_bill_ids($input['bill_codes'] ?? null),
            aurelia_parse_bill_ids($input['bill_numbers'] ?? null)
        );

        foreach (['db_id', 'id', 'bill_code', 'bill_number'] as $singleKey) {
            if (isset($input[$singleKey]) && trim((string) $input[$singleKey]) !== '') {
                $rawList[] = trim((string) $input[$singleKey]);
            }
        }

        $numericIds = [];
        $stringKeys = [];
        foreach ($rawList as $token) {
            if (ctype_digit($token) && (int) $token > 0) {
                $numericIds[(int) $token] = (int) $token;
            } elseif ($token !== '') {
                $stringKeys[$token] = $token;
            }
        }

        if ($numericIds === [] && $stringKeys === []) {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'At least one invoice id, bill_code, or bill_number is required to delete.',
            ]);
        }

        $deletedCount = 0;

        if ($numericIds !== []) {
            $idList = array_values($numericIds);
            $placeholders = implode(', ', array_fill(0, count($idList), '?'));
            $delStmt = $pdo->prepare("DELETE FROM billing WHERE id IN ({$placeholders})");
            $delStmt->execute($idList);
            $deletedCount += $delStmt->rowCount();
        }

        if ($stringKeys !== []) {
            $keyList = array_values($stringKeys);
            $placeholders = implode(', ', array_fill(0, count($keyList), '?'));
            $delStmt = $pdo->prepare("DELETE FROM billing WHERE bill_code IN ({$placeholders}) OR bill_number IN ({$placeholders})");
            $delStmt->execute(array_merge($keyList, $keyList));
            $deletedCount += $delStmt->rowCount();
        }

        if ($deletedCount === 0) {
            aurelia_json_response(404, [
                'success' => false,
                'message' => 'Invoice not found.',
            ]);
        }

        aurelia_json_response(200, [
            'success' => true,
            'message' => 'Invoice deleted successfully.',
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
            'message' => 'Invoice number or bill code already exists.',
        ]);
    }

    aurelia_json_response(500, [
        'success' => false,
        'message' => 'Database error while processing billing request.',
    ]);
} catch (Throwable $e) {
    aurelia_json_response(500, [
        'success' => false,
        'message' => 'Unexpected server error while processing billing request.',
    ]);
}
