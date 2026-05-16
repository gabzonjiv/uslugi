<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/new_order.php');
    exit;
}

$service_name = trim($_POST['service_name'] ?? '');
$service_date = trim($_POST['service_date'] ?? '');
$pay_method   = trim($_POST['pay_method']   ?? '');
$user_id      = $_SESSION['user_id'];

// Проверка заполненности
if (!$service_name || !$service_date || !$pay_method) {
    header('Location: ../pages/new_order.php?error=Заполните все поля');
    exit;
}

// Только разрешённые услуги
$allowed_services = ['Замена паспорта', 'Справка о несудимости', 'Выписка из ЕГРН'];
if (!in_array($service_name, $allowed_services)) {
    header('Location: ../pages/new_order.php?error=Недопустимая услуга');
    exit;
}

// Только разрешённые способы оплаты
if (!in_array($pay_method, ['online', 'terminal'])) {
    header('Location: ../pages/new_order.php?error=Неверный способ оплаты');
    exit;
}

// Дата не в прошлом
$today    = new DateTime('today');
$selected = new DateTime($service_date);
if ($selected < $today) {
    header('Location: ../pages/new_order.php?error=Дата не может быть в прошлом');
    exit;
}

// Сохраняем заявку
$stmt = $pdo->prepare("INSERT INTO orders (user_id, service_name, service_date, pay_method) VALUES (?, ?, ?, ?)");
if ($stmt->execute([$user_id, $service_name, $service_date, $pay_method])) {
    header('Location: ../pages/dashboard.php?order_created=1');
    exit;
} else {
    header('Location: ../pages/new_order.php?error=Ошибка создания заявки');
    exit;
}
?>
