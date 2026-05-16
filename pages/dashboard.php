<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireLogin();

$pageTitle = 'Мои заявки';
$user = getCurrentUser($pdo);

// Заявки текущего пользователя
$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$statusLabels = [
    'new'         => 'Новая',
    'in_progress' => 'В обработке',
    'completed'   => 'Готово',
];
$statusColors = [
    'new'         => '#e3f2fd',
    'in_progress' => '#fff3e0',
    'completed'   => '#e8f5e9',
];

include '../includes/header.php';
?>

<div class="container">
    <h1>Городской центр услуг</h1>

    <!-- Информация о пользователе -->
    <div class="user-info">
        <strong><?= htmlspecialchars($user['full_name']) ?></strong> |
        <?= htmlspecialchars($user['email']) ?> |
        <?= htmlspecialchars($user['phone']) ?>
    </div>

    <!-- Кнопки -->
    <div class="actions">
        <a href="new_order.php" class="btn">+ Новая заявка</a>
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="admin.php" class="btn btn-orange">Панель администратора</a>
        <?php endif; ?>
        <a href="logout.php" class="btn btn-gray">Выйти</a>
    </div>

    <?php if (isset($_GET['order_created'])): ?>
        <div class="msg success">✓ Заявка успешно создана!</div>
    <?php endif; ?>

    <h2>Мои заявки (<?= count($orders) ?>)</h2>

    <?php if (count($orders) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>№</th>
                    <th>Услуга</th>
                    <th>Дата</th>
                    <th>Оплата</th>
                    <th>Статус</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= $order['id'] ?></td>
                        <td><?= htmlspecialchars($order['service_name']) ?></td>
                        <td><?= date('d.m.Y', strtotime($order['service_date'])) ?></td>
                        <td><?= $order['pay_method'] === 'online' ? 'Онлайн' : 'В терминале' ?></td>
                        <td>
                            <span class="status-badge" style="background:<?= $statusColors[$order['status']] ?>">
                                <?= $statusLabels[$order['status']] ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="empty">У вас пока нет заявок.</p>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
