<?php
session_start();
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/register.php');
    exit;
}

$login     = trim($_POST['login']     ?? '');
$password  = trim($_POST['password']  ?? '');
$full_name = trim($_POST['full_name'] ?? '');
$phone     = trim($_POST['phone']     ?? '');
$email     = trim($_POST['email']     ?? '');

// Проверка что всё заполнено
if (!$login || !$password || !$full_name || !$phone || !$email) {
    header('Location: ../pages/register.php?error=Заполните все поля');
    exit;
}

// Логин: только латиница и цифры, мин. 6
if (!preg_match('/^[a-zA-Z0-9]{6,}$/', $login)) {
    header('Location: ../pages/register.php?error=Логин: латиница и цифры, минимум 6 символов');
    exit;
}

// Пароль: мин. 8 символов
if (strlen($password) < 8) {
    header('Location: ../pages/register.php?error=Пароль: минимум 8 символов');
    exit;
}

// ФИО: только кириллица и пробелы
if (!preg_match('/^[а-яёА-ЯЁ\s]+$/u', $full_name)) {
    header('Location: ../pages/register.php?error=ФИО: только кириллица и пробелы');
    exit;
}

// Телефон: +7(XXX)XXX-XX-XX
if (!preg_match('/^\+7\(\d{3}\)\d{3}-\d{2}-\d{2}$/', $phone)) {
    header('Location: ../pages/register.php?error=Телефон: +7(XXX)XXX-XX-XX');
    exit;
}

// Email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../pages/register.php?error=Неверный формат email');
    exit;
}

// Проверка уникальности логина
$stmt = $pdo->prepare('SELECT id FROM users WHERE login = ?');
$stmt->execute([$login]);
if ($stmt->fetch()) {
    header('Location: ../pages/register.php?error=Логин уже занят');
    exit;
}

// Сохраняем — пароль через MD5 (исправленный косяк!)
$stmt = $pdo->prepare('INSERT INTO users (login, password, full_name, phone, email) VALUES (?, MD5(?), ?, ?, ?)');
if ($stmt->execute([$login, $password, $full_name, $phone, $email])) {
    header('Location: ../pages/login.php?registered=1');
    exit;
} else {
    header('Location: ../pages/register.php?error=Ошибка регистрации');
    exit;
}
?>
