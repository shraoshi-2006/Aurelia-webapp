<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

/**
 * Check whether a table exists in the connected MySQL database.
 */
function aurelia_analytics_table_exists(PDO $pdo, string $tableName): bool
{
    $stmt = $pdo->prepare('SHOW TABLES LIKE :tbl');
    $stmt->execute([':tbl' => $tableName]);
    return (bool) $stmt->fetchColumn();
}

/**
 * Fetch relational line items grouped/aggregated across bill_items for the given bill IDs.
 *
 * @param array<int,int> $billIds
 * @return array<int,array{name:string,category:string,qty:int,revenue:float}>
 */
function aurelia_analytics_top_items(PDO $pdo, array $billIds): array
{
    $cleanIds = array_values(array_unique(array_filter(array_map('intval', $billIds), static fn(int $v): bool => $v > 0)));
    if ($cleanIds === [] || !aurelia_analytics_table_exists($pdo, 'bill_items')) {
        return [];
    }

    $placeholders = implode(', ', array_fill(0, count($cleanIds), '?'));
    $stmt = $pdo->prepare(
        "SELECT item_name, category, price, qty, subtotal
         FROM bill_items
         WHERE bill_id IN ({$placeholders})"
    );
    $stmt->execute($cleanIds);
    $itemRows = $stmt->fetchAll();

    $itemMap = [];
    foreach ($itemRows as $ir) {
        $name = trim((string) ($ir['item_name'] ?? ''));
        if ($name === '') {
            continue;
        }
        $category = trim((string) ($ir['category'] ?? 'Main Course')) ?: 'Main Course';
        $qty = max(1, (int) ($ir['qty'] ?? 1));
        $lineTotal = isset($ir['subtotal'])
            ? (float) $ir['subtotal']
            : ((float) ($ir['price'] ?? 0) * $qty);

        if (!isset($itemMap[$name])) {
            $itemMap[$name] = [
                'name' => $name,
                'category' => $category,
                'qty' => 0,
                'revenue' => 0.0,
            ];
        }
        $itemMap[$name]['qty'] += $qty;
        $itemMap[$name]['revenue'] = round($itemMap[$name]['revenue'] + $lineTotal, 2);
    }

    $topItems = array_values($itemMap);
    usort($topItems, static function (array $a, array $b): int {
        if ($b['qty'] !== $a['qty']) {
            return $b['qty'] <=> $a['qty'];
        }
        return $b['revenue'] <=> $a['revenue'];
    });

    return array_slice($topItems, 0, 5);
}

/**
 * Fetch order queue summary counts from orders table when available.
 *
 * @return array{total_orders:int,pending_orders:int,preparing_orders:int,completed_orders:int}
 */
function aurelia_analytics_orders_summary(PDO $pdo): array
{
    if (!aurelia_analytics_table_exists($pdo, 'orders')) {
        return [
            'total_orders' => 0,
            'pending_orders' => 0,
            'preparing_orders' => 0,
            'completed_orders' => 0,
        ];
    }

    $stmt = $pdo->query("
        SELECT
            COUNT(*) AS total_orders,
            SUM(CASE WHEN LOWER(status) = 'pending' THEN 1 ELSE 0 END) AS pending_orders,
            SUM(CASE WHEN LOWER(status) = 'preparing' THEN 1 ELSE 0 END) AS preparing_orders,
            SUM(CASE WHEN LOWER(status) = 'completed' THEN 1 ELSE 0 END) AS completed_orders
        FROM orders
    ");
    $row = $stmt->fetch();

    return [
        'total_orders' => (int) ($row['total_orders'] ?? 0),
        'pending_orders' => (int) ($row['pending_orders'] ?? 0),
        'preparing_orders' => (int) ($row['preparing_orders'] ?? 0),
        'completed_orders' => (int) ($row['completed_orders'] ?? 0),
    ];
}

try {
    $pdo = aurelia_get_db();
    aurelia_require_auth($pdo);
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

    if ($method !== 'GET') {
        aurelia_json_response(405, [
            'success' => false,
            'message' => 'Method not allowed.',
        ]);
    }

    $rawFrom = isset($_GET['from']) ? trim((string) $_GET['from']) : '';
    $rawTo = isset($_GET['to']) ? trim((string) $_GET['to']) : '';

    $fromDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawFrom) ? $rawFrom : '';
    $toDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawTo) ? $rawTo : '';

    if ($fromDate !== '' && $toDate !== '' && $fromDate > $toDate) {
        [$fromDate, $toDate] = [$toDate, $fromDate];
    }

    $totalTax = 0.0;
    $totalDiscounts = 0.0;
    $grossTotal = 0.0;
    $billCount = 0;
    $topItems = [];
    $paymentMap = [];

    if (aurelia_analytics_table_exists($pdo, 'bills')) {
        $where = [];
        $params = [];
        if ($fromDate !== '' && $toDate !== '') {
            $where[] = 'DATE(bill_date) >= :from_date AND DATE(bill_date) <= :to_date';
            $params[':from_date'] = $fromDate;
            $params[':to_date'] = $toDate;
        }

        $sql = 'SELECT id, bill_date, payment_method, status, tax_amount, discount_amount, subtotal, grand_total FROM bills';
        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY bill_date DESC, id DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $billRows = $stmt->fetchAll();

        $billCount = count($billRows);
        $billIds = [];

        foreach ($billRows as $row) {
            $bid = (int) ($row['id'] ?? 0);
            if ($bid > 0) {
                $billIds[] = $bid;
            }

            $taxAmt = (float) ($row['tax_amount'] ?? 0);
            $discAmt = (float) ($row['discount_amount'] ?? 0);
            $grandAmt = (float) ($row['grand_total'] ?? 0);

            $totalTax += $taxAmt;
            $totalDiscounts += $discAmt;
            $grossTotal += $grandAmt;

            $methodKey = trim((string) ($row['payment_method'] ?? 'Cash')) ?: 'Cash';
            if (!isset($paymentMap[$methodKey])) {
                $paymentMap[$methodKey] = ['count' => 0, 'total' => 0.0];
            }
            $paymentMap[$methodKey]['count']++;
            $paymentMap[$methodKey]['total'] = round($paymentMap[$methodKey]['total'] + $grandAmt, 2);
        }

        $topItems = aurelia_analytics_top_items($pdo, $billIds);
    }

    $avgBill = $billCount > 0 ? ($grossTotal / $billCount) : 0.0;
    $netRevenue = max(0.0, $grossTotal - $totalTax);

    aurelia_json_response(200, [
        'success' => true,
        'range' => [
            'from' => $fromDate,
            'to' => $toDate,
        ],
        'data' => [
            'total_tax' => round($totalTax, 2),
            'total_discounts' => round($totalDiscounts, 2),
            'avg_bill' => round($avgBill, 2),
            'net_revenue' => round($netRevenue, 2),
            'gross_total' => round($grossTotal, 2),
            'bill_count' => $billCount,
            'top_items' => $topItems,
            'payment_breakdown' => $paymentMap,
            'orders_summary' => aurelia_analytics_orders_summary($pdo),
        ],
    ]);
} catch (PDOException $e) {
    aurelia_json_response(500, [
        'success' => false,
        'message' => 'Database error while computing analytics report.',
    ]);
} catch (Throwable $e) {
    aurelia_json_response(500, [
        'success' => false,
        'message' => 'Unexpected server error while computing analytics report.',
    ]);
}
