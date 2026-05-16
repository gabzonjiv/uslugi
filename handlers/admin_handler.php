<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/admin.php');
    exit;
}

$order_id = intval($_POST['order_id'] ?? 0);
$status   = trim($_POST['status']     ?? '');

if ($order_id <= 0) {
    header('Location: ../pages/admin.php?error=Неверный ID заявки');
    exit;
}

if (!in_array($status, ['new', 'in_progress', 'completed'])) {
    header('Location: ../pages/admin.php?error=Неверный статус');
    exit;
}

$stmt = $pdo->prepare('UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?');
if ($stmt->execute([$status, $order_id])) {
    header('Location: ../pages/admin.php?updated=1');
    exit;
} else {
    header('Location: ../pages/admin.php?error=Ошибка обновления статуса');
    exit;
}
?>
