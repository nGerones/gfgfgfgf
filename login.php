<?php
session_start();
require 'db.php';

if (isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE login = ?");
    $stmt->execute([$login]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin'] = $admin['id'];
        header("Location: admin.php");
        exit;
    } else {
        $error = "Неверный логин или пароль";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход в админку</title>
    <style>
        body { background: #1a1512; color: #e8e0d5; font-family: Georgia, serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: #241d18; padding: 40px; border: 1px solid #c9a961; width: 300px; text-align: center; }
        h2 { color: #c9a961; letter-spacing: 3px; }
        input { width: 100%; padding: 10px; margin: 10px 0; background: #1a1512; border: 1px solid #3a2f24; color: #fff; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #c9a961; color: #1a1512; border: none; font-weight: bold; cursor: pointer; margin-top: 10px; }
        .error { color: #ff4444; margin-bottom: 10px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>АДМИН</h2>
        <?php if ($error): ?><div class="error"><?php echo $error; ?></div><?php endif; ?>
        <form method="POST">
            <input type="text" name="login" placeholder="Логин" required>
            <input type="password" name="password" placeholder="Пароль" required>
            <button type="submit">Войти</button>
        </form>
    </div>
</body>
</html>