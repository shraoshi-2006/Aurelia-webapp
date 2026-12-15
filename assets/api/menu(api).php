<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

/**
 * Normalize boolean-like form/JSON values to 0 or 1.
 */
function aurelia_normalize_bool_flag($value, bool $default = true): int
{
    if ($value === null || $value === '') {
        return $default ? 1 : 0;
    }
    if (is_bool($value)) {
        return $value ? 1 : 0;
    }
    $normalized = strtolower(trim((string) $value));
    if (in_array($normalized, ['0', 'false', 'no', 'off', 'unavailable'], true)) {
        return 0;
    }
    if (in_array($normalized, ['1', 'true', 'yes', 'on', 'available'], true)) {
        return 1;
    }
    return $default ? 1 : 0;
}

/**
 * Convert a database row from menu_items into the frontend JSON shape.
 */
function aurelia_format_menu_row(array $row): array
{
    return [
        'id' => (int) $row['id'],
        'item_code' => (string) $row['item_code'],
        'name' => (string) $row['name'],
        'category_id' => isset($row['category_id']) && $row['category_id'] !== null ? (int) $row['category_id'] : null,
        'category' => (string) $row['category'],
        'price' => (float) $row['price'],
        'available' => ((int) $row['available']) === 1,
        'description' => (string) ($row['description'] ?? ''),
    ];
}

/**
 * Fetch ordered category names from menu_categories.
 */
function aurelia_fetch_menu_categories(PDO $pdo): array
{
    $stmt = $pdo->query('SELECT name FROM menu_categories ORDER BY id ASC');
    $rows = $stmt->fetchAll(PDO::FETCH_COLUMN);
    return array_values(array_filter(array_map('strval', $rows), static function (string $name): bool {
        return $name !== '';
    }));
}

/**
 * Fetch menu items ordered by insertion ID, with optional category/availability filters.
 */
function aurelia_fetch_menu_items(PDO $pdo, ?string $category = null, ?int $availableOnly = null): array
{
    $where = [];
    $params = [];

    if ($category !== null && $category !== '' && strcasecmp($category, 'All') !== 0) {
        $where[] = 'category = :category';
        $params[':category'] = $category;
    }
    if ($availableOnly !== null) {
        $where[] = 'available = :available';
        $params[':available'] = $availableOnly;
    }

    $sql = 'SELECT id, item_code, name, category_id, category, price, available, description FROM menu_items';
    if ($where !== []) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }
    $sql .= ' ORDER BY id ASC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    return array_map('aurelia_format_menu_row', $rows);
}

/**
 * Generate the next unique item_code (e.g., item-29) based on existing rows.
 */
function aurelia_next_menu_item_code(PDO $pdo): string
{
    $stmt = $pdo->query('SELECT item_code FROM menu_items');
    $codes = $stmt->fetchAll(PDO::FETCH_COLUMN);
    $maxNum = 0;

    foreach ($codes as $code) {
        if (preg_match('/^item-(\d+)$/', (string) $code, $matches)) {
            $num = (int) $matches[1];
            if ($num > $maxNum) {
                $maxNum = $num;
            }
        }
    }

    return 'item-' . ($maxNum + 1);
}

/**
 * Ensure menu_categories and menu_items tables exist, seeding baseline data only on initial creation.
 */
function aurelia_ensure_menu_schema(PDO $pdo): void
{
    $categoriesTableExists = (bool) $pdo->query("SHOW TABLES LIKE 'menu_categories'")->fetchColumn();

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS menu_categories (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_menu_category_name (name)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    if (!$categoriesTableExists) {
        $defaultCategories = [
            'Starters',
            'Main Course',
            'Breads',
            'Rice and Biryani',
            'Desserts',
            'Beverages',
            'Room Service',
        ];
        $insertCatStmt = $pdo->prepare('INSERT IGNORE INTO menu_categories (name) VALUES (:name)');
        foreach ($defaultCategories as $catName) {
            $insertCatStmt->execute([':name' => $catName]);
        }
    }

    $itemsTableExists = (bool) $pdo->query("SHOW TABLES LIKE 'menu_items'")->fetchColumn();

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS menu_items (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            item_code VARCHAR(32) NOT NULL,
            name VARCHAR(150) NOT NULL,
            category VARCHAR(100) NOT NULL,
            price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            available TINYINT(1) NOT NULL DEFAULT 1,
            description TEXT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uq_menu_item_code (item_code)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    if (!$itemsTableExists) {
        $defaultItems = [
            ['item-1', 'Paneer Butter Masala', 'Main Course', 280, 1, 'Fresh cottage cheese in rich tomato butter gravy'],
            ['item-2', 'Dal Makhani', 'Main Course', 220, 1, 'Slow-cooked black lentils with fresh cream'],
            ['item-3', 'Chicken Tikka Masala', 'Main Course', 320, 1, 'Charcoal-grilled chicken chunks in spiced gravy'],
            ['item-4', 'Mutton Rogan Josh', 'Main Course', 380, 1, 'Traditional Kashmiri aromatic slow-cooked lamb'],
            ['item-5', 'Kadai Paneer', 'Main Course', 270, 1, 'Bell peppers and cottage cheese with crushed spices'],
            ['item-6', 'Butter Chicken Grand Style', 'Main Course', 350, 1, 'Signature mild tandoori chicken simmered in makhani sauce'],
            ['item-7', 'Paneer Tikka Angara', 'Starters', 240, 1, 'Clay oven roasted spiced cottage cheese skewers'],
            ['item-8', 'Chicken 65 Hyderabadi', 'Starters', 260, 1, 'Crispy tempered fried chicken with curry leaves'],
            ['item-9', 'Hara Bhara Kabab', 'Starters', 190, 1, 'Spinach and green pea patties shallow fried'],
            ['item-10', 'Crispy Corn Pepper Salt', 'Starters', 200, 1, 'Golden fried sweet corn tossed with scallions'],
            ['item-11', 'Tandoori Chicken Half', 'Starters', 320, 0, 'Spiced yogurt marinated bone-in chicken'],
            ['item-12', 'Butter Naan', 'Breads', 55, 1, 'Tandoori leavened flatbread brushed with butter'],
            ['item-13', 'Garlic Naan', 'Breads', 75, 1, 'Leavened bread topped with minced roasted garlic'],
            ['item-14', 'Tandoori Roti', 'Breads', 35, 1, 'Whole wheat flatbread baked in clay oven'],
            ['item-15', 'Lachha Paratha', 'Breads', 65, 1, 'Multi-layered flaky whole wheat bread'],
            ['item-16', 'Hyderabadi Chicken Dum Biryani', 'Rice and Biryani', 280, 1, 'Fragrant basmati rice layered with spiced chicken and saffron'],
            ['item-17', 'Royal Veg Dum Biryani', 'Rice and Biryani', 220, 1, 'Assorted vegetables cooked on dum with aromatic herbs'],
            ['item-18', 'Mutton Gosht Biryani', 'Rice and Biryani', 380, 1, 'Tender lamb cuts infused with aged long-grain basmati'],
            ['item-19', 'Jeera Basmati Rice', 'Rice and Biryani', 160, 1, 'Cumin tempered steamed fragrant basmati rice'],
            ['item-20', 'Gulab Jamun with Rabri', 'Desserts', 140, 1, 'Warm milk dumplings soaked in cardamom sugar syrup'],
            ['item-21', 'Kesar Rasmalai (2 Pcs)', 'Desserts', 130, 1, 'Spongy cottage cheese patties in saffron clotted milk'],
            ['item-22', 'Shahi Matka Kulfi', 'Desserts', 150, 1, 'Traditional condensed milk ice cream with pistachios'],
            ['item-23', 'South Indian Filter Coffee', 'Beverages', 90, 1, 'Freshly brewed chicory coffee with frothy hot milk'],
            ['item-24', 'Masala Chai Pot', 'Beverages', 120, 1, 'Assam tea simmered with fresh ginger and green cardamom'],
            ['item-25', 'Fresh Lime Soda', 'Beverages', 100, 1, 'Chilled sparkling limeade with rock salt'],
            ['item-26', 'Mango Lassi', 'Beverages', 140, 1, 'Thick yogurt shake blended with Alphonso pulp'],
            ['item-27', 'Executive Club Sandwich', 'Room Service', 260, 1, 'Triple decker toast with grilled chicken, egg and cheese'],
            ['item-28', 'Continental Breakfast Tray', 'Room Service', 380, 1, 'Croissant, toast, preserves, fresh juice and coffee'],
        ];

        $insertItemStmt = $pdo->prepare('
            INSERT IGNORE INTO menu_items (item_code, name, category, price, available, description)
            VALUES (:item_code, :name, :category, :price, :available, :description)
        ');

        foreach ($defaultItems as [$itemCode, $name, $category, $price, $available, $description]) {
            $insertItemStmt->execute([
                ':item_code' => $itemCode,
                ':name' => $name,
                ':category' => $category,
                ':price' => $price,
                ':available' => $available,
                ':description' => $description,
            ]);
        }
    }
}

/**
 * Parse a list of string/int identifiers from array, JSON string, or comma-separated string.
 */
function aurelia_parse_identifier_list($rawValue): array
{
    if (is_array($rawValue)) {
        return array_values(array_filter(array_map(static function ($item): string {
            return trim((string) $item);
        }, $rawValue), static function (string $item): bool {
            return $item !== '';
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
                return aurelia_parse_identifier_list($decoded);
            }
        }
        return array_values(array_filter(array_map('trim', explode(',', $trimmed)), static function (string $item): bool {
            return $item !== '';
        }));
    }

    return [];
}

/**
 * Merge $_POST with JSON request body when Content-Type is application/json.
 */
function aurelia_read_post_payload(): array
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

try {
    $pdo = aurelia_get_db();
    aurelia_require_auth($pdo);
    aurelia_ensure_menu_schema($pdo);

    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

    if ($method === 'GET') {
        $category = isset($_GET['category']) ? trim((string) $_GET['category']) : null;
        $availableParam = isset($_GET['available']) && $_GET['available'] !== ''
            ? aurelia_normalize_bool_flag($_GET['available'], true)
            : null;

        aurelia_json_response(200, [
            'success' => true,
            'data' => aurelia_fetch_menu_items($pdo, $category, $availableParam),
            'categories' => aurelia_fetch_menu_categories($pdo),
        ]);
    }

    if ($method !== 'POST') {
        aurelia_json_response(405, [
            'success' => false,
            'message' => 'Method not allowed.',
        ]);
    }

    $input = aurelia_read_post_payload();
    $action = strtolower(trim((string) ($input['action'] ?? 'create')));

    if ($action === 'create') {
        $name = trim((string) ($input['name'] ?? ''));
        $category = trim((string) ($input['category'] ?? ''));
        $rawPrice = $input['price'] ?? null;
        $description = trim((string) ($input['description'] ?? ''));
        $available = aurelia_normalize_bool_flag($input['available'] ?? 1, true);
        $itemCode = trim((string) ($input['item_code'] ?? ''));

        if ($name === '' || $category === '' || $rawPrice === null || $rawPrice === '' || !is_numeric($rawPrice)) {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'Dish name, category, and numeric price are required.',
            ]);
        }

        $price = (float) $rawPrice;
        if ($price < 0) {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'Price must be zero or greater.',
            ]);
        }

        if ($itemCode === '') {
            $itemCode = aurelia_next_menu_item_code($pdo);
        }

        $pdo->prepare('INSERT IGNORE INTO menu_categories (name) VALUES (:name)')->execute([':name' => $category]);

        $catStmt = $pdo->prepare('SELECT id FROM menu_categories WHERE name = :name LIMIT 1');
        $catStmt->execute([':name' => $category]);
        $catId = $catStmt->fetchColumn();
        $categoryId = $catId !== false ? (int) $catId : null;

        $stmt = $pdo->prepare('
            INSERT INTO menu_items (item_code, name, category_id, category, price, available, description)
            VALUES (:item_code, :name, :category_id, :category, :price, :available, :description)
        ');
        $stmt->execute([
            ':item_code' => $itemCode,
            ':name' => $name,
            ':category_id' => $categoryId,
            ':category' => $category,
            ':price' => $price,
            ':available' => $available,
            ':description' => $description,
        ]);

        $newId = (int) $pdo->lastInsertId();
        $fetchStmt = $pdo->prepare('SELECT id, item_code, name, category_id, category, price, available, description FROM menu_items WHERE id = :id');
        $fetchStmt->execute([':id' => $newId]);
        $createdRow = $fetchStmt->fetch();

        aurelia_json_response(201, [
            'success' => true,
            'message' => 'Menu item created successfully.',
            'data' => $createdRow ? aurelia_format_menu_row($createdRow) : null,
            'categories' => aurelia_fetch_menu_categories($pdo),
        ]);
    }

    if ($action === 'update') {
        $dbId = (int) ($input['db_id'] ?? (is_numeric($input['id'] ?? null) ? $input['id'] : 0));
        $itemCode = trim((string) ($input['item_code'] ?? (!is_numeric($input['id'] ?? null) ? ($input['id'] ?? '') : '')));
        $name = trim((string) ($input['name'] ?? ''));
        $category = trim((string) ($input['category'] ?? ''));
        $rawPrice = $input['price'] ?? null;
        $description = trim((string) ($input['description'] ?? ''));
        $available = aurelia_normalize_bool_flag($input['available'] ?? 1, true);

        if ($dbId <= 0 && $itemCode === '') {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'Menu item ID or item_code is required for update.',
            ]);
        }

        if ($name === '' || $category === '' || $rawPrice === null || $rawPrice === '' || !is_numeric($rawPrice)) {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'Dish name, category, and numeric price are required.',
            ]);
        }

        $price = (float) $rawPrice;
        if ($price < 0) {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'Price must be zero or greater.',
            ]);
        }

        if ($dbId > 0) {
            $findStmt = $pdo->prepare('SELECT id FROM menu_items WHERE id = :id');
            $findStmt->execute([':id' => $dbId]);
        } else {
            $findStmt = $pdo->prepare('SELECT id FROM menu_items WHERE item_code = :item_code');
            $findStmt->execute([':item_code' => $itemCode]);
        }

        $existingId = (int) $findStmt->fetchColumn();
        if ($existingId <= 0) {
            aurelia_json_response(404, [
                'success' => false,
                'message' => 'Menu item not found.',
            ]);
        }

        $pdo->prepare('INSERT IGNORE INTO menu_categories (name) VALUES (:name)')->execute([':name' => $category]);

        $catStmt = $pdo->prepare('SELECT id FROM menu_categories WHERE name = :name LIMIT 1');
        $catStmt->execute([':name' => $category]);
        $catId = $catStmt->fetchColumn();
        $categoryId = $catId !== false ? (int) $catId : null;

        $updStmt = $pdo->prepare('
            UPDATE menu_items
            SET name = :name,
                category_id = :category_id,
                category = :category,
                price = :price,
                available = :available,
                description = :description
            WHERE id = :id
        ');
        $updStmt->execute([
            ':name' => $name,
            ':category_id' => $categoryId,
            ':category' => $category,
            ':price' => $price,
            ':available' => $available,
            ':description' => $description,
            ':id' => $existingId,
        ]);

        $fetchStmt = $pdo->prepare('SELECT id, item_code, name, category_id, category, price, available, description FROM menu_items WHERE id = :id');
        $fetchStmt->execute([':id' => $existingId]);
        $updatedRow = $fetchStmt->fetch();

        aurelia_json_response(200, [
            'success' => true,
            'message' => 'Menu item updated successfully.',
            'data' => $updatedRow ? aurelia_format_menu_row($updatedRow) : null,
            'categories' => aurelia_fetch_menu_categories($pdo),
        ]);
    }

    if ($action === 'delete') {
        $rawList = array_merge(
            aurelia_parse_identifier_list($input['db_ids'] ?? null),
            aurelia_parse_identifier_list($input['ids'] ?? null),
            aurelia_parse_identifier_list($input['item_codes'] ?? null)
        );

        foreach (['db_id', 'id', 'item_code'] as $singleKey) {
            if (isset($input[$singleKey]) && trim((string) $input[$singleKey]) !== '') {
                $rawList[] = trim((string) $input[$singleKey]);
            }
        }

        $numericIds = [];
        $itemCodes = [];
        foreach ($rawList as $token) {
            if (ctype_digit($token) && (int) $token > 0) {
                $numericIds[(int) $token] = (int) $token;
            } elseif ($token !== '') {
                $itemCodes[$token] = $token;
            }
        }

        if ($numericIds === [] && $itemCodes === []) {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'At least one menu item id or item_code is required to delete.',
            ]);
        }

        $deletedCount = 0;

        if ($numericIds !== []) {
            $idList = array_values($numericIds);
            $placeholders = implode(', ', array_fill(0, count($idList), '?'));
            $delStmt = $pdo->prepare("DELETE FROM menu_items WHERE id IN ({$placeholders})");
            $delStmt->execute($idList);
            $deletedCount += $delStmt->rowCount();
        }

        if ($itemCodes !== []) {
            $codeList = array_values($itemCodes);
            $placeholders = implode(', ', array_fill(0, count($codeList), '?'));
            $delStmt = $pdo->prepare("DELETE FROM menu_items WHERE item_code IN ({$placeholders})");
            $delStmt->execute($codeList);
            $deletedCount += $delStmt->rowCount();
        }

        if ($deletedCount === 0) {
            aurelia_json_response(404, [
                'success' => false,
                'message' => 'Menu item not found.',
            ]);
        }

        aurelia_json_response(200, [
            'success' => true,
            'message' => 'Menu item deleted successfully.',
            'deleted_count' => $deletedCount,
        ]);
    }

    if ($action === 'add_category') {
        $catName = trim((string) ($input['name'] ?? ($input['category'] ?? '')));
        if ($catName === '') {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'Category name is required.',
            ]);
        }

        $checkStmt = $pdo->prepare('SELECT id FROM menu_categories WHERE LOWER(name) = LOWER(:name) LIMIT 1');
        $checkStmt->execute([':name' => $catName]);
        if ((int) $checkStmt->fetchColumn() > 0) {
            aurelia_json_response(409, [
                'success' => false,
                'message' => 'Category already exists.',
            ]);
        }

        $insStmt = $pdo->prepare('INSERT INTO menu_categories (name) VALUES (:name)');
        $insStmt->execute([':name' => $catName]);

        aurelia_json_response(201, [
            'success' => true,
            'message' => 'Category created successfully.',
            'category' => $catName,
            'categories' => aurelia_fetch_menu_categories($pdo),
        ]);
    }

    if ($action === 'import_items') {
        $rawItems = $input['items'] ?? [];
        if (is_string($rawItems)) {
            $decoded = json_decode($rawItems, true);
            $rawItems = is_array($decoded) ? $decoded : [];
        }

        if (!is_array($rawItems) || $rawItems === []) {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'No valid menu items provided for import.',
            ]);
        }

        $nextNum = 0;
        $codeRows = $pdo->query('SELECT item_code FROM menu_items')->fetchAll(PDO::FETCH_COLUMN);
        foreach ($codeRows as $existingCode) {
            if (preg_match('/^item-(\d+)$/', (string) $existingCode, $m)) {
                $n = (int) $m[1];
                if ($n > $nextNum) {
                    $nextNum = $n;
                }
            }
        }

        $insertCatStmt = $pdo->prepare('INSERT IGNORE INTO menu_categories (name) VALUES (:name)');
        $findCatStmt = $pdo->prepare('SELECT id FROM menu_categories WHERE name = :name LIMIT 1');
        $findByCodeStmt = $pdo->prepare('SELECT id FROM menu_items WHERE item_code = :item_code LIMIT 1');
        $findByNameStmt = $pdo->prepare('SELECT id FROM menu_items WHERE LOWER(name) = LOWER(:name) AND LOWER(category) = LOWER(:category) LIMIT 1');
        $updStmt = $pdo->prepare('
            UPDATE menu_items
            SET name = :name,
                category_id = :category_id,
                category = :category,
                price = :price,
                available = :available,
                description = :description
            WHERE id = :id
        ');
        $insStmt = $pdo->prepare('
            INSERT INTO menu_items (item_code, name, category_id, category, price, available, description)
            VALUES (:item_code, :name, :category_id, :category, :price, :available, :description)
        ');

        $createdCount = 0;
        $updatedCount = 0;
        $skippedCount = 0;
        $catCache = [];

        $pdo->beginTransaction();
        try {
            foreach ($rawItems as $row) {
                if (!is_array($row)) {
                    $skippedCount++;
                    continue;
                }

                $name = trim((string) ($row['name'] ?? ''));
                $category = trim((string) ($row['category'] ?? ''));
                $rawPrice = $row['price'] ?? null;
                $description = trim((string) ($row['description'] ?? ''));
                $available = aurelia_normalize_bool_flag($row['available'] ?? 1, true);
                $itemCode = trim((string) ($row['item_code'] ?? ''));

                if ($name === '' || $category === '' || $rawPrice === null || $rawPrice === '' || !is_numeric($rawPrice)) {
                    $skippedCount++;
                    continue;
                }

                $price = round((float) $rawPrice, 2);
                if ($price < 0) {
                    $skippedCount++;
                    continue;
                }

                $catKey = strtolower($category);
                if (!array_key_exists($catKey, $catCache)) {
                    $insertCatStmt->execute([':name' => $category]);
                    $findCatStmt->execute([':name' => $category]);
                    $catId = $findCatStmt->fetchColumn();
                    $catCache[$catKey] = $catId !== false ? (int) $catId : null;
                }
                $categoryId = $catCache[$catKey];

                $existingId = 0;
                if ($itemCode !== '') {
                    $findByCodeStmt->execute([':item_code' => $itemCode]);
                    $existingId = (int) $findByCodeStmt->fetchColumn();
                }
                if ($existingId <= 0) {
                    $findByNameStmt->execute([':name' => $name, ':category' => $category]);
                    $existingId = (int) $findByNameStmt->fetchColumn();
                }

                if ($existingId > 0) {
                    $updStmt->execute([
                        ':name' => $name,
                        ':category_id' => $categoryId,
                        ':category' => $category,
                        ':price' => $price,
                        ':available' => $available,
                        ':description' => $description,
                        ':id' => $existingId,
                    ]);
                    $updatedCount++;
                } else {
                    if ($itemCode === '') {
                        $nextNum++;
                        $itemCode = 'item-' . $nextNum;
                    }
                    $insStmt->execute([
                        ':item_code' => $itemCode,
                        ':name' => $name,
                        ':category_id' => $categoryId,
                        ':category' => $category,
                        ':price' => $price,
                        ':available' => $available,
                        ':description' => $description,
                    ]);
                    $createdCount++;
                }
            }

            $pdo->commit();
        } catch (Throwable $txErr) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $txErr;
        }

        if ($createdCount === 0 && $updatedCount === 0) {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'No valid menu items could be imported from the CSV.',
            ]);
        }

        aurelia_json_response(200, [
            'success' => true,
            'message' => "Imported menu CSV ({$createdCount} added, {$updatedCount} updated).",
            'created_count' => $createdCount,
            'updated_count' => $updatedCount,
            'skipped_count' => $skippedCount,
            'data' => aurelia_fetch_menu_items($pdo),
            'categories' => aurelia_fetch_menu_categories($pdo),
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
            'message' => 'Duplicate menu item or category already exists.',
        ]);
    }

    aurelia_json_response(500, [
        'success' => false,
        'message' => 'Database error while processing menu request.',
    ]);
} catch (Throwable $e) {
    aurelia_json_response(500, [
        'success' => false,
        'message' => 'Unexpected server error while processing menu request.',
    ]);
}
