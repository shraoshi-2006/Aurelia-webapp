<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$ALLOWED_STATUSES = ['Pending', 'Preparing', 'Served', 'Completed', 'Cancelled'];

/**
 * Decode JSON items list safely and compute normalized items + estimated total.
 *
 * @return array{items:array<int,array<string,mixed>>,est_total:float}
 */
function aurelia_parse_order_items($rawItems): array
{
  $decoded = is_array($rawItems)
    ? $rawItems
    : (json_decode((string)$rawItems, true) ?: []);

  if (!is_array($decoded)) {
    return ['items' => [], 'est_total' => 0.0];
  }

  $clean = [];
  $estTotal = 0.0;
  foreach ($decoded as $it) {
    if (!is_array($it)) continue;
    $name = trim((string)($it['name'] ?? ''));
    if ($name === '') continue;
    $id = trim((string)($it['id'] ?? ''));
    $price = round(max(0.0, (float)($it['price'] ?? 0)), 2);
    $qty = max(1, min(99, (int)($it['qty'] ?? 1)));
    $estTotal += $price * $qty;
    $clean[] = [
      'id'    => $id,
      'name'  => $name,
      'price' => $price,
      'qty'   => $qty,
    ];
  }

  return [
    'items'     => $clean,
    'est_total' => round($estTotal, 2),
  ];
}

/**
 * Format database row consistently for frontend consumption.
 */
function aurelia_format_order_row(array $row): array
{
  $decoded = json_decode((string)($row['items_json'] ?? '[]'), true);
  if (!is_array($decoded)) $decoded = [];

  $ts = trim((string)($row['order_timestamp'] ?? ($row['created_at'] ?? '')));
  if ($ts !== '' && strpos($ts, ' ') !== false && strpos($ts, 'T') === false) {
    $ts = str_replace(' ', 'T', $ts);
  }

  return [
    'id'              => (int)($row['id'] ?? 0),
    'order_number'    => (string)($row['order_number'] ?? ''),
    'customer_name'   => (string)($row['customer_name'] ?? ''),
    'customer_phone'  => (string)($row['customer_phone'] ?? ''),
    'table_room'      => (string)($row['table_room'] ?? ''),
    'status'          => (string)($row['status'] ?? 'Pending'),
    'order_timestamp' => $ts,
    'notes'           => (string)($row['notes'] ?? ''),
    'bill_number'     => ($row['bill_number'] !== null && $row['bill_number'] !== '') ? (string)$row['bill_number'] : null,
    'items'           => $decoded,
    'est_total'       => (float)($row['est_total'] ?? 0),
  ];
}

try {
  $pdo = aurelia_get_db();

  // Ensure orders table exists (auto-seed baseline orders only on initial table creation)
  $tableCheck = $pdo->query("SHOW TABLES LIKE 'orders'");
  $hadOrdersTable = $tableCheck && $tableCheck->fetchColumn() !== false;

  $pdo->exec(
    "CREATE TABLE IF NOT EXISTS orders (
      id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
      order_number VARCHAR(32) NOT NULL UNIQUE,
      customer_name VARCHAR(150) NOT NULL,
      customer_phone VARCHAR(20) NULL,
      table_room VARCHAR(64) NOT NULL,
      status VARCHAR(32) NOT NULL DEFAULT 'Pending',
      order_timestamp DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
      notes TEXT NULL,
      bill_number VARCHAR(32) NULL,
      items_json LONGTEXT NOT NULL,
      est_total DECIMAL(12,2) NOT NULL DEFAULT 0.00,
      created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
      updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
  );

  if (!$hadOrdersTable) {
    $seedOrders = [
      [
        'ORD-0089', 'Shraoshi Basak', '9874563210', 'Table 2', 'Pending', '2026-10-27 11:20:00',
        'Serve starters first, medium spice level', null,
        json_encode([
          ['id' => 'item-7',  'name' => 'Paneer Tikka Angara', 'price' => 240, 'qty' => 2],
          ['id' => 'item-13', 'name' => 'Garlic Naan',         'price' => 75,  'qty' => 3],
          ['id' => 'item-25', 'name' => 'Fresh Lime Soda',     'price' => 100, 'qty' => 2],
        ], JSON_UNESCAPED_UNICODE),
        905.00
      ],
      [
        'ORD-0088', 'Piyush Barua', '7894561230', 'Suite 402', 'Completed', '2026-10-27 11:05:00',
        'Extra raita on the side for room service', 'INV-2026-0141',
        json_encode([
          ['id' => 'item-18', 'name' => 'Mutton Gosht Biryani', 'price' => 23.50, 'qty' => 1],
          ['id' => 'item-9',  'name' => 'Hara Bhara Kabab',     'price' => 11.50, 'qty' => 1],
          ['id' => 'item-24', 'name' => 'Masala Chai Pot',      'price' => 3.50,  'qty' => 2],
        ], JSON_UNESCAPED_UNICODE),
        42.00
      ],
    ];
    $seedStmt = $pdo->prepare(
      'INSERT IGNORE INTO orders (order_number, customer_name, customer_phone, table_room, status, order_timestamp, notes, bill_number, items_json, est_total)
       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    foreach ($seedOrders as $row) {
      $seedStmt->execute($row);
    }
  }

  // 1. FETCH ALL ORDERS (GET)
  if ($method === 'GET') {
    $stmt = $pdo->query(
      'SELECT id, order_number, customer_name, customer_phone, table_room, status,
              order_timestamp, notes, bill_number, items_json, est_total, created_at
       FROM orders
       ORDER BY id DESC'
    );
    $rows = array_map('aurelia_format_order_row', $stmt->fetchAll());
    aurelia_json_response(200, [
      'success' => true,
      'data'    => $rows,
    ]);
  }

  // 2. CREATE / UPDATE STATUS / LINK BILL / DELETE (POST)
  if ($method === 'POST') {
    $action = trim((string)($_POST['action'] ?? 'create'));

    // 2a. DELETE ONE OR MULTIPLE ORDERS
    if ($action === 'delete') {
      $rawIds = $_POST['ids'] ?? '';
      $rawDbIds = $_POST['db_ids'] ?? '';
      $singleId = (int)($_POST['id'] ?? 0);
      $singleOrdNum = trim((string)($_POST['order_number'] ?? ''));

      $strIds = [];
      if (is_array($rawIds)) {
        $strIds = $rawIds;
      } elseif (is_string($rawIds) && trim($rawIds) !== '') {
        $decoded = json_decode($rawIds, true);
        $strIds = is_array($decoded) ? $decoded : explode(',', $rawIds);
      }

      $numIds = [];
      if (is_array($rawDbIds)) {
        $numIds = array_map('intval', $rawDbIds);
      } elseif (is_string($rawDbIds) && trim($rawDbIds) !== '') {
        $decodedDb = json_decode($rawDbIds, true);
        $numIds = is_array($decodedDb) ? array_map('intval', $decodedDb) : array_map('intval', explode(',', $rawDbIds));
      }

      if ($singleId > 0) $numIds[] = $singleId;
      if ($singleOrdNum !== '') $strIds[] = $singleOrdNum;

      $numIds = array_values(array_unique(array_filter($numIds, fn($v) => $v > 0)));
      $strIds = array_values(array_unique(array_filter(array_map('trim', array_map('strval', $strIds)), fn($v) => $v !== '')));

      if (empty($numIds) && empty($strIds)) {
        aurelia_json_response(400, ['success' => false, 'message' => 'Valid order ID is required for deletion.']);
      }

      $deleted = 0;
      if (!empty($numIds)) {
        $ph = implode(',', array_fill(0, count($numIds), '?'));
        $stmt = $pdo->prepare("DELETE FROM orders WHERE id IN ($ph)");
        $stmt->execute($numIds);
        $deleted += $stmt->rowCount();
      }
      if (!empty($strIds)) {
        $ph = implode(',', array_fill(0, count($strIds), '?'));
        $stmt = $pdo->prepare("DELETE FROM orders WHERE order_number IN ($ph)");
        $stmt->execute($strIds);
        $deleted += $stmt->rowCount();
      }

      aurelia_json_response(200, [
        'success' => true,
        'message' => 'Order record(s) deleted from MySQL.',
        'deleted' => $deleted,
      ]);
    }

    // 2b. UPDATE STATUS OR LINK BILL
    if ($action === 'update_status' || $action === 'link_bill') {
      $id = (int)($_POST['id'] ?? 0);
      $orderNumber = trim((string)($_POST['order_number'] ?? ''));
      $status = trim((string)($_POST['status'] ?? ($action === 'link_bill' ? 'Completed' : '')));
      $billNumber = trim((string)($_POST['bill_number'] ?? ''));

      if ($id <= 0 && $orderNumber === '') {
        aurelia_json_response(400, ['success' => false, 'message' => 'Order ID or order number is required.']);
      }
      if (!in_array($status, $ALLOWED_STATUSES, true)) {
        aurelia_json_response(422, ['success' => false, 'message' => 'Invalid order status value.']);
      }

      $where = $id > 0 ? 'id = :id' : 'order_number = :order_number';
      $params = [':status' => $status];
      if ($id > 0) $params[':id'] = $id;
      else $params[':order_number'] = $orderNumber;

      if ($action === 'link_bill' && $billNumber !== '') {
        $stmt = $pdo->prepare("UPDATE orders SET status = :status, bill_number = :bill_number WHERE $where");
        $params[':bill_number'] = $billNumber;
      } else {
        $stmt = $pdo->prepare("UPDATE orders SET status = :status WHERE $where");
      }
      $stmt->execute($params);

      aurelia_json_response(200, [
        'success' => true,
        'message' => $action === 'link_bill' ? 'Order completed and linked to invoice.' : 'Order status updated.',
      ]);
    }

    // 2c. INSERT NEW ORDER
    $customerName = trim((string)($_POST['customer_name'] ?? ''));
    $customerPhone = preg_replace('/[^0-9]/', '', (string)($_POST['customer_phone'] ?? ''));
    $customerPhone = substr($customerPhone, 0, 10);
    $tableRoom = trim((string)($_POST['table_room'] ?? ''));
    $notes = trim((string)($_POST['notes'] ?? ''));
    $status = trim((string)($_POST['status'] ?? 'Pending'));
    if (!in_array($status, $ALLOWED_STATUSES, true)) {
      $status = 'Pending';
    }

    $parsed = aurelia_parse_order_items($_POST['items'] ?? '[]');
    if ($customerName === '' || $tableRoom === '' || empty($parsed['items'])) {
      aurelia_json_response(422, ['success' => false, 'message' => 'Guest name, room/table, and at least one menu item are required.']);
    }

    $orderNumber = strtoupper(trim((string)($_POST['order_number'] ?? '')));
    if ($orderNumber === '') {
      $maxStmt = $pdo->query("SELECT order_number FROM orders");
      $maxNum = 89;
      foreach ($maxStmt->fetchAll() as $r) {
        if (preg_match('/ORD-(\d+)/', (string)($r['order_number'] ?? ''), $m)) {
          $n = (int)$m[1];
          if ($n > $maxNum) $maxNum = $n;
        }
      }
      $orderNumber = 'ORD-' . str_pad((string)($maxNum + 1), 4, '0', STR_PAD_LEFT);
    }

    $orderTimestamp = date('Y-m-d H:i:s');
    $itemsJson = json_encode($parsed['items'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    $stmt = $pdo->prepare(
      'INSERT INTO orders (order_number, customer_name, customer_phone, table_room, status, order_timestamp, notes, bill_number, items_json, est_total)
       VALUES (:order_number, :customer_name, :customer_phone, :table_room, :status, :order_timestamp, :notes, :bill_number, :items_json, :est_total)'
    );
    $stmt->execute([
      ':order_number'    => $orderNumber,
      ':customer_name'   => $customerName,
      ':customer_phone'  => $customerPhone !== '' ? $customerPhone : null,
      ':table_room'      => $tableRoom,
      ':status'          => $status,
      ':order_timestamp' => $orderTimestamp,
      ':notes'           => $notes !== '' ? $notes : null,
      ':bill_number'     => null,
      ':items_json'      => $itemsJson,
      ':est_total'       => $parsed['est_total'],
    ]);

    $newId = (int)$pdo->lastInsertId();
    aurelia_json_response(201, [
      'success' => true,
      'message' => "Order $orderNumber saved to MySQL.",
      'data' => [
        'id'              => $newId,
        'order_number'    => $orderNumber,
        'customer_name'   => $customerName,
        'customer_phone'  => $customerPhone,
        'table_room'      => $tableRoom,
        'status'          => $status,
        'order_timestamp' => str_replace(' ', 'T', $orderTimestamp),
        'notes'           => $notes,
        'bill_number'     => null,
        'items'           => $parsed['items'],
        'est_total'       => $parsed['est_total'],
      ],
    ]);
  }

  aurelia_json_response(405, ['success' => false, 'message' => 'Method not allowed.']);
} catch (PDOException $e) {
  if ((string)$e->getCode() === '23000') {
    aurelia_json_response(409, ['success' => false, 'message' => 'Order number already exists.']);
  }
  aurelia_json_response(500, ['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
} catch (Throwable $e) {
  aurelia_json_response(500, ['success' => false, 'message' => $e->getMessage()]);
}
