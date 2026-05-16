<?php
// Проверить — залогинен ли пользователь
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Если не залогинен — выгнать на логин
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../pages/login.php');
        exit;
    }
}

// Если не админ — выгнать на dashboard
function requireAdmin() {
    requireLogin();
    if ($_SESSION['role'] !== 'admin') {
        header('Location: ../pages/dashboard.php');
        exit;
    }
}

// Получить данные текущего пользователя из БД
function getCurrentUser($pdo) {
    if (!isLoggedIn()) return null;
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
