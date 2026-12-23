<?php
// отключаем вывод ошибок в браузер, пишем в лог
ini_set('display_errors', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php-error.log');

$host = '127.0.0.1';
$dbname = 'barbershop';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    http_response_code(500);

    // Если запрос к API — отдаём JSON, иначе — аккуратную HTML-заглушку
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    if (strpos($uri, '/api/') !== false) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Ошибка подключения к базе данных']);
    } else {
        echo "<h1 style='font-family:sans-serif;color:#fff;background:#222;padding:20px'>Сервис временно недоступен. Проверьте настройки БД.</h1>";
    }
    exit;
}