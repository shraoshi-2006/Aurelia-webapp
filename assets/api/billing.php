<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

/**
 * Normalize an ISO-8601 or date string to MySQL DATETIME (Y-m-d H:i:s).
 */
function aurelia_normalize_sql_datetime(string $raw): string
{
    $trimmed = trim($raw);
    if ($trimmed === '') {
        return date('Y-m-d H:i:s');
    }
    $ts = strtotime($trimmed);
    if ($ts === false) {
        return date('Y-m-d H:i:s');
    }
    return date('Y-m-d H:i:s', $ts);
}

/**
 * Decode JSON items array or return validated normalized array of line items.
 *
 * @return array<int,array{name:string,category:string,price:float,qty:int,subtotal:float}>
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
        $name = trim((string) ($item['name'] ?? ($item['item_name'] ?? '')));
        if ($name === '') {
            continue;
        }
        $price = round((float) ($item['price'] ?? 0), 2);
        $qty = max(1, (int) ($item['qty'] ?? 1));
        $subtotal = isset($item['subtotal'])
            ? round((float) $item['subtotal'], 2)
            : round($price * $qty, 2);

        $normalized[] = [
            'name' => $name,
            'category' => trim((string) ($item['category'] ?? 'Dining')) ?: 'Dining',
            'price' => $price,
            'qty' => $qty,
            'subtotal' => $subtotal,
        ];
    }

    return $normalized;
}

/**
 * Format a database row from bills + its relational bill_items into the frontend JSON shape.
 *
 * @param array<string,mixed> $row
 * @param array<int,array<string,mixed>> $items
 * @return array<string,mixed>
 */
function aurelia_format_bill_row(array $row, array $items = []): array
{
    $id = (int) ($row['id'] ?? 0);
    $billDate = trim((string) ($row['bill_date'] ?? ''));
    if ($billDate !== '' && strpos($billDate, ' ') !== false && strpos($billDate, 'T') === false) {
        $billDate = str_replace(' ', 'T', $billDate);
    }

    $linkedOrderDisplay = null;
    if (!empty($row['linked_order_number'])) {
        $linkedOrderDisplay = (string) $row['linked_order_number'];
    } elseif (!empty($row['linked_order_id'])) {
        $linkedOrderDisplay = (string) $row['linked_order_id'];
    }

    return [
        'id' => $id,
        'bill_code' => 'bill-' . $id,
        'bill_number' => (string) ($row['bill_number'] ?? ''),
        'bill_date' => $billDate,
        'customer_name' => (string) ($row['customer_name'] ?? ''),
        'customer_phone' => (string) ($row['customer_phone'] ?? ''),
        'customer_email' => (string) ($row['customer_email'] ?? ''),
        'customer_address' => (string) ($row['customer_address'] ?? ''),
        'table_room' => (string) ($row['table_room'] ?? ''),
        'payment_method' => (string) ($row['payment_method'] ?? 'Cash'),
        'status' => (string) ($row['status'] ?? 'Paid'),
        'email_sent' => false,
        'linked_order_id' => $linkedOrderDisplay,
        'tax_rate' => (float) ($row['tax_rate'] ?? 5),
        'discount_type' => (string) ($row['discount_type'] ?? 'flat'),
        'discount_val' => (float) ($row['discount_val'] ?? 0),
        'discount_amount' => (float) ($row['discount_amount'] ?? 0),
        'subtotal' => (float) ($row['subtotal'] ?? 0),
        'tax_amount' => (float) ($row['tax_amount'] ?? 0),
        'grand_total' => (float) ($row['grand_total'] ?? 0),
        'items' => $items,
    ];
}

/**
 * Generate the next unique INV-2026-XXXX invoice number from bills.
 */
function aurelia_next_bill_number(PDO $pdo): string
{
    $stmt = $pdo->query('SELECT bill_number FROM bills');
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

    return 'INV-' . date('Y') . '-' . str_pad((string) ($maxSeq + 1), 4, '0', STR_PAD_LEFT);
}

/**
 * Resolve an incoming order identifier (e.g. ORD-0088 or numeric id) to orders.id.
 */
function aurelia_resolve_order_db_id(PDO $pdo, string $rawLinked): ?int
{
    $trimmed = trim($rawLinked);
    if ($trimmed === '') {
        return null;
    }

    $numeric = ctype_digit($trimmed) ? (int) $trimmed : 0;
    $stmt = $pdo->prepare('SELECT id FROM orders WHERE order_number = :ord_num OR id = :oid LIMIT 1');
    $stmt->execute([
        ':ord_num' => $trimmed,
        ':oid' => $numeric,
    ]);
    $found = $stmt->fetchColumn();
    return ($found !== false && (int) $found > 0) ? (int) $found : null;
}

/**
 * Fetch relational bill_items grouped by bill_id.
 *
 * @param array<int,int> $billIds
 * @return array<int,array<int,array<string,mixed>>>
 */
function aurelia_fetch_items_for_bills(PDO $pdo, array $billIds): array
{
    $cleanIds = array_values(array_unique(array_filter(array_map('intval', $billIds), static fn(int $v): bool => $v > 0)));
    if ($cleanIds === []) {
        return [];
    }

    $placeholders = implode(', ', array_fill(0, count($cleanIds), '?'));
    $stmt = $pdo->prepare(
        "SELECT id, bill_id, item_name, category, price, qty, subtotal
         FROM bill_items
         WHERE bill_id IN ({$placeholders})
         ORDER BY id ASC"
    );
    $stmt->execute($cleanIds);

    $grouped = [];
    foreach ($stmt->fetchAll() as $ir) {
        $bid = (int) ($ir['bill_id'] ?? 0);
        if ($bid <= 0) {
            continue;
        }
        $grouped[$bid][] = [
            'name' => (string) ($ir['item_name'] ?? ''),
            'category' => (string) ($ir['category'] ?? 'Dining'),
            'price' => round((float) ($ir['price'] ?? 0), 2),
            'qty' => max(1, (int) ($ir['qty'] ?? 1)),
            'subtotal' => round((float) ($ir['subtotal'] ?? 0), 2),
        ];
    }

    return $grouped;
}

/**
 * Fetch a single formatted bill by numeric ID.
 */
function aurelia_fetch_single_bill(PDO $pdo, int $billId): ?array
{
    $stmt = $pdo->prepare(
        'SELECT b.id, b.bill_number, b.bill_date, b.customer_name, b.customer_phone,
                b.customer_email, b.customer_address, b.table_room, b.payment_method,
                b.status, b.linked_order_id, o.order_number AS linked_order_number,
                b.tax_rate, b.discount_type, b.discount_val, b.discount_amount,
                b.subtotal, b.tax_amount, b.grand_total
         FROM bills b
         LEFT JOIN orders o ON b.linked_order_id = o.id
         WHERE b.id = :id
         LIMIT 1'
    );
    $stmt->execute([':id' => $billId]);
    $row = $stmt->fetch();
    if (!$row) {
        return null;
    }

    $itemsByBill = aurelia_fetch_items_for_bills($pdo, [$billId]);
    return aurelia_format_bill_row($row, $itemsByBill[$billId] ?? []);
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
 * Locate existing bills DB ID by numeric id, synthesized bill-X code, or bill_number.
 */
function aurelia_find_bill_db_id(PDO $pdo, int $dbId, string $billCode = '', string $billNumber = ''): int
{
    if ($dbId > 0) {
        $stmt = $pdo->prepare('SELECT id FROM bills WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $dbId]);
        $found = (int) $stmt->fetchColumn();
        if ($found > 0) {
            return $found;
        }
    }

    if ($billCode !== '' && preg_match('/^bill-(\d+)$/i', $billCode, $m)) {
        $parsedId = (int) $m[1];
        if ($parsedId > 0) {
            $stmt = $pdo->prepare('SELECT id FROM bills WHERE id = :id LIMIT 1');
            $stmt->execute([':id' => $parsedId]);
            $found = (int) $stmt->fetchColumn();
            if ($found > 0) {
                return $found;
            }
        }
    }

    if ($billNumber !== '') {
        $stmt = $pdo->prepare('SELECT id FROM bills WHERE bill_number = :bill_number LIMIT 1');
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
    aurelia_require_auth($pdo);
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

    // 1. FETCH ALL BILLS WITH RELATIONAL bill_items (GET)
    if ($method === 'GET') {
        $where = [];
        $params = [];

        $search = isset($_GET['search']) ? trim((string) $_GET['search']) : '';
        if ($search !== '') {
            $like = '%' . $search . '%';
            $where[] = '(b.bill_number LIKE :q1 OR b.customer_name LIKE :q2 OR b.customer_phone LIKE :q3 OR b.status LIKE :q4)';
            $params[':q1'] = $like;
            $params[':q2'] = $like;
            $params[':q3'] = $like;
            $params[':q4'] = $like;
        }

        $payment = isset($_GET['payment']) ? trim((string) $_GET['payment']) : '';
        if ($payment !== '') {
            $where[] = 'b.payment_method = :payment';
            $params[':payment'] = $payment;
        }

        $status = isset($_GET['status']) ? trim((string) $_GET['status']) : '';
        if ($status !== '') {
            $where[] = 'b.status = :status';
            $params[':status'] = $status;
        }

        $sql = 'SELECT b.id, b.bill_number, b.bill_date, b.customer_name, b.customer_phone,
                       b.customer_email, b.customer_address, b.table_room, b.payment_method,
                       b.status, b.linked_order_id, o.order_number AS linked_order_number,
                       b.tax_rate, b.discount_type, b.discount_val, b.discount_amount,
                       b.subtotal, b.tax_amount, b.grand_total
                FROM bills b
                LEFT JOIN orders o ON b.linked_order_id = o.id';
        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY b.bill_date DESC, b.id DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $billRows = $stmt->fetchAll();

        $billIds = array_map(static fn(array $r): int => (int) ($r['id'] ?? 0), $billRows);
        $itemsByBill = aurelia_fetch_items_for_bills($pdo, $billIds);

        $formatted = array_map(static function (array $row) use ($itemsByBill): array {
            $bid = (int) ($row['id'] ?? 0);
            return aurelia_format_bill_row($row, $itemsByBill[$bid] ?? []);
        }, $billRows);

        aurelia_json_response(200, [
            'success' => true,
            'data' => $formatted,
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

    // 2. CREATE / SAVE DRAFT / UPDATE BILL & BILL ITEMS
    if (in_array($action, ['create', 'save_draft', 'update'], true)) {
        $dbId = (int) ($input['db_id'] ?? (is_numeric($input['id'] ?? null) ? $input['id'] : 0));
        $billCode = trim((string) ($input['bill_code'] ?? (!is_numeric($input['id'] ?? null) ? ($input['id'] ?? '') : '')));
        $draftId = trim((string) ($input['draft_id'] ?? ''));
        $billNumber = trim((string) ($input['bill_number'] ?? ($input['billNumber'] ?? '')));
        $billDateSql = aurelia_normalize_sql_datetime((string) ($input['bill_date'] ?? ($input['date'] ?? '')));
        $customerName = trim((string) ($input['customer_name'] ?? ($input['customerName'] ?? '')));
        $customerPhone = trim((string) ($input['customer_phone'] ?? ($input['customerPhone'] ?? '')));
        $customerEmail = trim((string) ($input['customer_email'] ?? ($input['customerEmail'] ?? '')));
        $customerAddress = trim((string) ($input['customer_address'] ?? ($input['customerAddress'] ?? '')));
        $tableRoom = trim((string) ($input['table_room'] ?? ($input['tableRoom'] ?? 'Counter 01')));
        if ($tableRoom === '') {
            $tableRoom = 'Counter 01';
        }
        $paymentMethod = trim((string) ($input['payment_method'] ?? ($input['paymentMethod'] ?? 'Cash')));
        if ($paymentMethod === '') {
            $paymentMethod = 'Cash';
        }
        $status = trim((string) ($input['status'] ?? ($action === 'save_draft' ? 'Draft' : 'Paid')));
        if ($status === '') {
            $status = $action === 'save_draft' ? 'Draft' : 'Paid';
        }
        $linkedOrderRaw = trim((string) ($input['linked_order_id'] ?? ($input['linkedOrderId'] ?? '')));
        $linkedOrderId = aurelia_resolve_order_db_id($pdo, $linkedOrderRaw);

        $taxRate = round((float) ($input['tax_rate'] ?? ($input['taxRate'] ?? 5)), 2);
        $discountType = trim((string) ($input['discount_type'] ?? ($input['discountType'] ?? 'flat'))) ?: 'flat';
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
            if ($billNumber === '') {
                $curStmt = $pdo->prepare('SELECT bill_number FROM bills WHERE id = :id LIMIT 1');
                $curStmt->execute([':id' => $existingId]);
                $billNumber = (string) ($curStmt->fetchColumn() ?: '');
            }
            if ($billNumber === '') {
                $billNumber = aurelia_next_bill_number($pdo);
            }

            $pdo->beginTransaction();
            try {
                $updStmt = $pdo->prepare('
                    UPDATE bills
                    SET bill_number = :bill_number,
                        bill_date = :bill_date,
                        customer_name = :customer_name,
                        customer_phone = :customer_phone,
                        customer_email = :customer_email,
                        customer_address = :customer_address,
                        table_room = :table_room,
                        payment_method = :payment_method,
                        status = :status,
                        linked_order_id = :linked_order_id,
                        tax_rate = :tax_rate,
                        discount_type = :discount_type,
                        discount_val = :discount_val,
                        discount_amount = :discount_amount,
                        subtotal = :subtotal,
                        tax_amount = :tax_amount,
                        grand_total = :grand_total
                    WHERE id = :id
                ');
                $updStmt->execute([
                    ':bill_number' => $billNumber,
                    ':bill_date' => $billDateSql,
                    ':customer_name' => $customerName,
                    ':customer_phone' => $customerPhone !== '' ? $customerPhone : null,
                    ':customer_email' => $customerEmail !== '' ? $customerEmail : null,
                    ':customer_address' => $customerAddress !== '' ? $customerAddress : null,
                    ':table_room' => $tableRoom,
                    ':payment_method' => $paymentMethod,
                    ':status' => $status,
                    ':linked_order_id' => $linkedOrderId,
                    ':tax_rate' => $taxRate,
                    ':discount_type' => $discountType,
                    ':discount_val' => $discountVal,
                    ':discount_amount' => $discountAmount,
                    ':subtotal' => $subtotal,
                    ':tax_amount' => $taxAmount,
                    ':grand_total' => $grandTotal,
                    ':id' => $existingId,
                ]);

                $pdo->prepare('DELETE FROM bill_items WHERE bill_id = :bill_id')->execute([':bill_id' => $existingId]);
                if ($items !== []) {
                    $itemStmt = $pdo->prepare('
                        INSERT INTO bill_items (bill_id, item_name, category, price, qty, subtotal)
                        VALUES (:bill_id, :item_name, :category, :price, :qty, :subtotal)
                    ');
                    foreach ($items as $it) {
                        $itemStmt->execute([
                            ':bill_id' => $existingId,
                            ':item_name' => $it['name'],
                            ':category' => $it['category'],
                            ':price' => $it['price'],
                            ':qty' => $it['qty'],
                            ':subtotal' => $it['subtotal'],
                        ]);
                    }
                }

                $pdo->commit();
            } catch (Throwable $txErr) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $txErr;
            }

            aurelia_json_response(200, [
                'success' => true,
                'message' => 'Invoice updated successfully.',
                'data' => aurelia_fetch_single_bill($pdo, $existingId),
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
            $dupStmt = $pdo->prepare('SELECT id FROM bills WHERE bill_number = :bill_number LIMIT 1');
            $dupStmt->execute([':bill_number' => $billNumber]);
            if ((int) $dupStmt->fetchColumn() > 0) {
                $billNumber = aurelia_next_bill_number($pdo);
            }
        }

        $pdo->beginTransaction();
        try {
            $insStmt = $pdo->prepare('
                INSERT INTO bills (
                    bill_number, bill_date, customer_name, customer_phone,
                    customer_email, customer_address, table_room, payment_method, status,
                    linked_order_id, tax_rate, discount_type, discount_val,
                    discount_amount, subtotal, tax_amount, grand_total
                ) VALUES (
                    :bill_number, :bill_date, :customer_name, :customer_phone,
                    :customer_email, :customer_address, :table_room, :payment_method, :status,
                    :linked_order_id, :tax_rate, :discount_type, :discount_val,
                    :discount_amount, :subtotal, :tax_amount, :grand_total
                )
            ');
            $insStmt->execute([
                ':bill_number' => $billNumber,
                ':bill_date' => $billDateSql,
                ':customer_name' => $customerName,
                ':customer_phone' => $customerPhone !== '' ? $customerPhone : null,
                ':customer_email' => $customerEmail !== '' ? $customerEmail : null,
                ':customer_address' => $customerAddress !== '' ? $customerAddress : null,
                ':table_room' => $tableRoom,
                ':payment_method' => $paymentMethod,
                ':status' => $status,
                ':linked_order_id' => $linkedOrderId,
                ':tax_rate' => $taxRate,
                ':discount_type' => $discountType,
                ':discount_val' => $discountVal,
                ':discount_amount' => $discountAmount,
                ':subtotal' => $subtotal,
                ':tax_amount' => $taxAmount,
                ':grand_total' => $grandTotal,
            ]);

            $newId = (int) $pdo->lastInsertId();
            if ($items !== []) {
                $itemStmt = $pdo->prepare('
                    INSERT INTO bill_items (bill_id, item_name, category, price, qty, subtotal)
                    VALUES (:bill_id, :item_name, :category, :price, :qty, :subtotal)
                ');
                foreach ($items as $it) {
                    $itemStmt->execute([
                        ':bill_id' => $newId,
                        ':item_name' => $it['name'],
                        ':category' => $it['category'],
                        ':price' => $it['price'],
                        ':qty' => $it['qty'],
                        ':subtotal' => $it['subtotal'],
                    ]);
                }
            }

            $pdo->commit();
        } catch (Throwable $txErr) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $txErr;
        }

        aurelia_json_response(201, [
            'success' => true,
            'message' => strcasecmp($status, 'Draft') === 0 ? 'Draft invoice saved successfully.' : 'Invoice saved successfully.',
            'data' => aurelia_fetch_single_bill($pdo, $newId),
        ]);
    }

    // 3. DELETE ONE OR MULTIPLE BILLS (bill_items cascade automatically)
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
        $billNumbers = [];
        foreach ($rawList as $token) {
            if (ctype_digit($token) && (int) $token > 0) {
                $numericIds[(int) $token] = (int) $token;
            } elseif (preg_match('/^bill-(\d+)$/i', $token, $m) && (int) $m[1] > 0) {
                $numericIds[(int) $m[1]] = (int) $m[1];
            } elseif ($token !== '') {
                $billNumbers[$token] = $token;
            }
        }

        if ($numericIds === [] && $billNumbers === []) {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'At least one invoice id or bill_number is required to delete.',
            ]);
        }

        $deletedCount = 0;

        if ($numericIds !== []) {
            $idList = array_values($numericIds);
            $placeholders = implode(', ', array_fill(0, count($idList), '?'));
            $delStmt = $pdo->prepare("DELETE FROM bills WHERE id IN ({$placeholders})");
            $delStmt->execute($idList);
            $deletedCount += $delStmt->rowCount();
        }

        if ($billNumbers !== []) {
            $numList = array_values($billNumbers);
            $placeholders = implode(', ', array_fill(0, count($numList), '?'));
            $delStmt = $pdo->prepare("DELETE FROM bills WHERE bill_number IN ({$placeholders})");
            $delStmt->execute($numList);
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
            'message' => 'Invoice number already exists.',
        ]);
    }

    aurelia_json_response(500, [
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage(),
    ]);
} catch (Throwable $e) {
    aurelia_json_response(500, [
        'success' => false,
        'message' => $e->getMessage(),
    ]);
}
