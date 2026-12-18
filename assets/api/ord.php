<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$ALLOWED_STATUSES = ['Pending', 'Confirmed', 'Preparing', 'Ready', 'Served', 'Completed', 'Cancelled'];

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
 *
 * @param array<string,mixed> $row
 * @param array<int,array<string,mixed>> $items
 */
function aurelia_format_order_row(array $row, array $items = []): array
{
  $ts = trim((string)($row['order_timestamp'] ?? ''));
  if ($ts !== '' && strpos($ts, ' ') !== false && strpos($ts, 'T') === false) {
    $ts = str_replace(' ', 'T', $ts);
  }

  $estTotal = 0.0;
  foreach ($items as $it) {
    $estTotal += ((float)($it['price'] ?? 0)) * ((int)($it['qty'] ?? 1));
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
    'items'           => $items,
    'est_total'       => round($estTotal, 2),
  ];
}

/**
 * One-time safe sync: update legacy dollar-era order_items prices (< 40) to matching INR menu_items prices (>= 50).
 */
function aurelia_sync_order_items_inr(PDO $pdo): void
{
  static $done = false;
  if ($done) {
    return;
  }
  $done = true;

  try {
    $hasSettings = (bool)$pdo->query("SHOW TABLES LIKE 'app_settings'")->fetchColumn();
    if ($hasSettings) {
      $chk = $pdo->prepare("SELECT setting_value FROM app_settings WHERE setting_key = 'aurelia_order_items_inr_synced_v1' LIMIT 1");
      $chk->execute();
      if ($chk->fetchColumn() === '1') {
        return;
      }
    }

    if ((bool)$pdo->query("SHOW TABLES LIKE 'menu_items'")->fetchColumn()) {
      $pdo->exec(
        'UPDATE order_items oi
         JOIN menu_items mi
           ON (oi.menu_item_id = mi.id OR LOWER(TRIM(oi.item_name)) = LOWER(TRIM(mi.name)))
         SET oi.price = mi.price,
             oi.subtotal = ROUND(mi.price * GREATEST(1, oi.qty), 2)
         WHERE oi.price < 40 AND mi.price >= 50'
      );
    }

    if ($hasSettings) {
      $pdo->prepare(
        "INSERT INTO app_settings (setting_key, setting_value) VALUES ('aurelia_order_items_inr_synced_v1', '1')
         ON DUPLICATE KEY UPDATE setting_value = '1'"
      )->execute();
    }
  } catch (Throwable $e) {
    // Non-fatal on constrained DB schemas
  }
}

try {
  $pdo = aurelia_get_db();
  aurelia_require_auth($pdo);

  // 1. FETCH ALL ORDERS WITH RELATIONAL order_items (GET)
  if ($method === 'GET') {
    aurelia_sync_order_items_inr($pdo);
    $stmt = $pdo->query(
      'SELECT id, order_number, customer_name, customer_phone, table_room,
              status, order_timestamp, notes, bill_number
       FROM orders
       ORDER BY id DESC'
    );
    $orderRows = $stmt->fetchAll();

    $itemsByOrderId = [];
    if (!empty($orderRows)) {
      $itemStmt = $pdo->query(
        'SELECT oi.id, oi.order_id, oi.menu_item_id, oi.item_name, oi.price, oi.qty,
                mi.item_code
         FROM order_items oi
         LEFT JOIN menu_items mi ON oi.menu_item_id = mi.id
         ORDER BY oi.id ASC'
      );
      foreach ($itemStmt->fetchAll() as $ir) {
        $oid = (int)($ir['order_id'] ?? 0);
        if ($oid <= 0) continue;
        $codeOrId = !empty($ir['item_code'])
          ? (string)$ir['item_code']
          : (!empty($ir['menu_item_id']) ? (string)$ir['menu_item_id'] : ('oi-' . (int)$ir['id']));
        $itemsByOrderId[$oid][] = [
          'id'    => $codeOrId,
          'name'  => (string)($ir['item_name'] ?? ''),
          'price' => round((float)($ir['price'] ?? 0), 2),
          'qty'   => max(1, (int)($ir['qty'] ?? 1)),
        ];
      }
    }

    $rows = array_map(static function (array $row) use ($itemsByOrderId): array {
      $oid = (int)($row['id'] ?? 0);
      return aurelia_format_order_row($row, $itemsByOrderId[$oid] ?? []);
    }, $orderRows);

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

    $pdo->beginTransaction();
    try {
      $stmt = $pdo->prepare(
        'INSERT INTO orders (order_number, customer_name, customer_phone, table_room, status, order_timestamp, notes, bill_number)
         VALUES (:order_number, :customer_name, :customer_phone, :table_room, :status, :order_timestamp, :notes, :bill_number)'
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
      ]);

      $newId = (int)$pdo->lastInsertId();

      $findMenuStmt = $pdo->prepare(
        'SELECT id FROM menu_items WHERE item_code = :code OR id = :mid OR LOWER(name) = LOWER(:name) LIMIT 1'
      );
      $insertItemStmt = $pdo->prepare(
        'INSERT INTO order_items (order_id, menu_item_id, item_name, price, qty)
         VALUES (:order_id, :menu_item_id, :item_name, :price, :qty)'
      );

      foreach ($parsed['items'] as $it) {
        $rawItemId = (string)($it['id'] ?? '');
        $numericMid = ctype_digit($rawItemId) ? (int)$rawItemId : 0;
        $findMenuStmt->execute([
          ':code' => $rawItemId,
          ':mid'  => $numericMid,
          ':name' => (string)$it['name'],
        ]);
        $matchedMid = $findMenuStmt->fetchColumn();
        $menuItemId = ($matchedMid !== false && (int)$matchedMid > 0) ? (int)$matchedMid : null;

        $insertItemStmt->execute([
          ':order_id'     => $newId,
          ':menu_item_id' => $menuItemId,
          ':item_name'    => (string)$it['name'],
          ':price'        => (float)$it['price'],
          ':qty'          => (int)$it['qty'],
        ]);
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
