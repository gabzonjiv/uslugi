<?php
session_start();
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/login.php');
    exit;
}

$login    = trim($_POST['login']    ?? '');
$password = trim($_POST['password'] ?? '');

if (!$login || !$password) {
    header('Location: ../pages/login.php?error=Заполните все поля');
    exit;
}

// Ищем пользователя по логину и MD5 пароля (исправленный косяк!)
$stmt = $pdo->prepare('SELECT id, login, full_name, role FROM users WHERE login = ? AND password = MD5(?)');
$stmt->execute([$login, $password]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header('Location: ../pages/login.php?error=Неверный логин или пароль');
    exit;
}

// Сохраняем сессию
$_SESSION['user_id']   = $user['id'];
$_SESSION['login']     = $user['login'];
$_SESSION['full_name'] = $user['full_name'];
$_SESSION['role']      = $user['role'];

header('Location: ../pages/dashboard.php');
exit;
?>
