<?php
require_once '../db.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed. Используйте POST'], JSON_UNESCAPED_UNICODE);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST;
}

$name = trim($input['client_name'] ?? '');
$phone = trim($input['client_phone'] ?? '');
$service_id = filter_var($input['service_id'] ?? null, FILTER_VALIDATE_INT);
$master_id = filter_var($input['master_id'] ?? null, FILTER_VALIDATE_INT);
$date = $input['booking_date'] ?? '';
$time = $input['booking_time'] ?? '';

$errors = [];

if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
    $errors[] = 'Имя должно быть от 2 до 100 символов';
}
if (!preg_match('/^[\d\+\-\s\(\)]{7,20}$/', $phone)) {
    $errors[] = 'Некорректный формат телефона';
}
if (!$service_id || $service_id < 1) $errors[] = 'Укажите услугу';
if (!$master_id || $master_id < 1) $errors[] = 'Укажите мастера';

if (!DateTime::createFromFormat('Y-m-d', $date)) {
    $errors[] = 'Некорректная дата';
} elseif (strtotime($date) < strtotime('today')) {
    $errors[] = 'Дата не может быть в прошлом';
}
if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $time)) {
    $errors[] = 'Некорректное время (формат ЧЧ:ММ)';
}

if ($errors) {
    http_response_code(422);
    echo json_encode(['errors' => $errors], JSON_UNESCAPED_UNICODE);
    exit;
}

$check = $pdo->prepare("SELECT COUNT(*) FROM services WHERE id = ?");
$check->execute([$service_id]);
if ($check->fetchColumn() == 0) {
    http_response_code(422);
    echo json_encode(['errors' => ['Услуга не найдена']], JSON_UNESCAPED_UNICODE);
    exit;
}

$check = $pdo->prepare("SELECT COUNT(*) FROM masters WHERE id = ?");
$check->execute([$master_id]);
if ($check->fetchColumn() == 0) {
    http_response_code(422);
    echo json_encode(['errors' => ['Мастер не найден']], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO bookings (client_name, client_phone, service_id, master_id, booking_date, booking_time) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $phone, $service_id, $master_id, $date, $time]);

    http_response_code(201);
    echo json_encode([
        'status' => 'success',
        'message' => 'Заявка успешно создана',
        'booking_id' => $pdo->lastInsertId()
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Ошибка при сохранении заявки'], JSON_UNESCAPED_UNICODE);
}