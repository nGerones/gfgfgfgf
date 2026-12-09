<?php
session_start();
require 'db.php';

// Проверка, что админ залогинен
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Обработка смены статуса
if (isset($_GET['complete_id'])) {
    $stmt = $pdo->prepare("UPDATE bookings SET status = 'обработана' WHERE id = ?");
    $stmt->execute([$_GET['complete_id']]);
    header("Location: admin.php");
    exit;
}

// Выход
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// Получаем все заявки
$stmt = $pdo->query("SELECT b.*, s.title as service_name, m.name as master_name 
                     FROM bookings b 
                     LEFT JOIN services s ON b.service_id = s.id 
                     LEFT JOIN masters m ON b.master_id = m.id 
                     ORDER BY b.created_at DESC");
$bookings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель</title>
    <style>
        body { background: #1a1512; color: #e8e0d5; font-family: Georgia, serif; padding: 40px; }
        h1 { color: #c9a961; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #241d18; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #3a2f24; }
        th { background: #13100d; color: #c9a961; }
        .status-new { color: #ffaa00; font-weight: bold; }
        .status-done { color: #4caf50; }
        a.btn { background: #c9a961; color: #1a1512; padding: 5px 10px; text-decoration: none; font-weight: bold; font-size: 14px; }
        a.logout { color: #ff4444; text-decoration: none; float: right; font-weight: bold; }
    </style>
</head>
<body>
    <a href="?logout=1" class="logout">Выйти</a>
    <h1>Заявки на запись</h1>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Клиент</th>
            <th>Услуга</th>
            <th>Мастер</th>
            <th>Дата/Время</th>
            <th>Статус</th>
            <th>Действие</th>
        </tr>
        <?php foreach ($bookings as $b): ?>
        <tr>
            <td><?php echo $b['id']; ?></td>
            <td><?php echo htmlspecialchars($b['client_name']); ?><br><small><?php echo htmlspecialchars($b['client_phone']); ?></small></td>
            <td><?php echo htmlspecialchars($b['service_name']); ?></td>
            <td><?php echo htmlspecialchars($b['master_name']); ?></td>
            <td><?php echo $b['booking_date'] . ' ' . $b['booking_time']; ?></td>
            <td class="<?php echo $b['status'] === 'новая' ? 'status-new' : 'status-done'; ?>">
                <?php echo $b['status']; ?>
            </td>
            <td>
                <?php if ($b['status'] === 'новая'): ?>
                    <a href="?complete_id=<?php echo $b['id']; ?>" class="btn">Обработать</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>