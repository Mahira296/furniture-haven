<?php
// Update credentials as per your MySQL setup
$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_NAME = getenv('DB_NAME') ?: 'shopmate_db';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';

function get_db_connection(): mysqli {
    global $DB_HOST, $DB_NAME, $DB_USER, $DB_PASS;
    $mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    if ($mysqli->connect_errno) {
        http_response_code(500);
        die('Failed to connect to MySQL: ' . $mysqli->connect_error);
    }
    $mysqli->set_charset('utf8mb4');
    return $mysqli;
}

function find_user_by_credentials(mysqli $db, string $username, string $password): ?array {
    $stmt = $db->prepare('SELECT id, username, full_name FROM users WHERE username = ? AND password = ? LIMIT 1');
    $stmt->bind_param('ss', $username, $password);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();
    $stmt->close();
    return $user ?: null;
}

function create_user(mysqli $db, string $full_name, string $username, string $email, string $phone, string $password): bool {
    $stmt = $db->prepare('INSERT INTO users (full_name, username, email, phone, password) VALUES (?, ?, ?, ?, ?)');
    $stmt->bind_param('sssss', $full_name, $username, $email, $phone, $password);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function get_categories(mysqli $db): array {
    $res = $db->query('SELECT DISTINCT category FROM products ORDER BY category');
    $categories = [];
    while ($row = $res->fetch_assoc()) { $categories[] = $row['category']; }
    return $categories;
}

function get_products_by_category(mysqli $db, string $category): array {
    $stmt = $db->prepare('SELECT * FROM products WHERE category = ? ORDER BY name');
    $stmt->bind_param('s', $category);
    $stmt->execute();
    $res = $stmt->get_result();
    $rows = $res->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
}

function get_product_by_id(mysqli $db, int $product_id): ?array {
    $stmt = $db->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->bind_param('i', $product_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}

function add_to_cart(mysqli $db, int $user_id, int $product_id, int $quantity): bool {
    // Upsert-like behavior: if same product exists in cart, increase quantity
    $stmt = $db->prepare('SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?');
    $stmt->bind_param('ii', $user_id, $product_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $existing = $res->fetch_assoc();
    $stmt->close();

    if ($existing) {
        $newQty = $existing['quantity'] + $quantity;
        $stmt2 = $db->prepare('UPDATE cart SET quantity = ? WHERE id = ?');
        $stmt2->bind_param('ii', $newQty, $existing['id']);
        $ok = $stmt2->execute();
        $stmt2->close();
        return $ok;
    } else {
        $stmt3 = $db->prepare('INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)');
        $stmt3->bind_param('iii', $user_id, $product_id, $quantity);
        $ok = $stmt3->execute();
        $stmt3->close();
        return $ok;
    }
}

function get_cart_items(mysqli $db, int $user_id): array {
    $stmt = $db->prepare('SELECT c.product_id, c.quantity, p.name, p.price FROM cart c JOIN products p ON p.id = c.product_id WHERE c.user_id = ?');
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $rows = $res->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
}

function clear_cart(mysqli $db, int $user_id): void {
    $stmt = $db->prepare('DELETE FROM cart WHERE user_id = ?');
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $stmt->close();
}

function place_order(mysqli $db, int $user_id): bool {
    $items = get_cart_items($db, $user_id);
    if (empty($items)) return false;
    $db->begin_transaction();
    try {
        $total = 0.0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        $stmtOrder = $db->prepare('INSERT INTO orders (user_id, total_amount) VALUES (?, ?)');
        $stmtOrder->bind_param('id', $user_id, $total);
        $stmtOrder->execute();
        $order_id = $stmtOrder->insert_id;
        $stmtOrder->close();

        $stmtItem = $db->prepare('INSERT INTO order_items (order_id, product_id, quantity, price_each) VALUES (?, ?, ?, ?)');
        foreach ($items as $item) {
            $pid = (int)$item['product_id'];
            $qty = (int)$item['quantity'];
            $price = (float)$item['price'];
            $stmtItem->bind_param('iiid', $order_id, $pid, $qty, $price);
            $stmtItem->execute();
            // decrement stock
            $stmtStock = $db->prepare('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?');
            $stmtStock->bind_param('iii', $qty, $pid, $qty);
            $stmtStock->execute();
            if ($stmtStock->affected_rows === 0) { throw new Exception('Insufficient stock'); }
            $stmtStock->close();
        }
        $stmtItem->close();
        clear_cart($db, $user_id);
        $db->commit();
        return true;
    } catch (Throwable $e) {
        $db->rollback();
        return false;
    }
}
