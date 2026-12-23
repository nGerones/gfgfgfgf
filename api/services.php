<?php
require_once '../db.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $limit = isset($_GET['limit']) ? min(50, max(1, (int)$_GET['limit'])) : 10;
    $offset = ($page - 1) * $limit;

    $category = isset($_GET['category']) ? trim($_GET['category']) : '';
    $min_price = isset($_GET['min_price']) ? (int)$_GET['min_price'] : 0;
    $max_price = isset($_GET['max_price']) ? (int)$_GET['max_price'] : 999999;

    $where = [];
    $params = [];

    if ($category !== '') {
        $where[] = "category = ?";
        $params[] = $category;
    }
    if ($min_price > 0) {
        $where[] = "price >= ?";
        $params[] = $min_price;
    }
    if ($max_price < 999999) {
        $where[] = "price <= ?";
        $params[] = $max_price;
    }

    $where_sql = $where ? "WHERE " . implode(" AND ", $where) : "";

    $stmt_count = $pdo->prepare("SELECT COUNT(*) FROM services $where_sql");
    $stmt_count->execute($params);
    $total = (int)$stmt_count->fetchColumn();

    $sql = "SELECT id, title, description, category, price, duration FROM services $where_sql ORDER BY id ASC LIMIT ? OFFSET ?";
    $stmt = $pdo->prepare($sql);

    $param_index = 1;
    foreach ($params as $p) {
        $stmt->bindValue($param_index++, $p);
    }
    $stmt->bindValue($param_index++, $limit, PDO::PARAM_INT);
    $stmt->bindValue($param_index++, $offset, PDO::PARAM_INT);

    $stmt->execute();
    $items = $stmt->fetchAll();

    echo json_encode([
        'page' => $page,
        'limit' => $limit,
        'total' => $total,
        'total_pages' => ceil($total / $limit),
        'items' => $items
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Ошибка сервера'], JSON_UNESCAPED_UNICODE);
}