<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireAdmin(); // только для роли admin

$pageTitle = 'Панель администратора';

$stmt = $pdo->query('
    SELECT o.*, u.login, u.full_name, u.phone, u.email
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
');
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
    <h1>Панель администратора</h1>

    <div class="actions">
        <a href="dashboard.php" class="btn">← Мои заявки</a>
        <a href="logout.php" class="btn btn-gray">Выйти</a>
    </div>

    <?php if (isset($_GET['updated'])): ?>
        <div class="msg success">✓ Статус заявки обновлён!</div>
    <?php endif; ?>

    <h2>Все заявки (<?= count($orders) ?>)</h2>

    <?php if (count($orders) > 0): ?>
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>№</th>
                        <th>Пользователь</th>
                        <th>Контакты</th>
                        <th>Услуга</th>
                        <th>Дата</th>
                        <th>Оплата</th>
                        <th>Статус</th>
                        <th>Изменить статус</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?= $order['id'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($order['full_name']) ?></strong><br>
                                <small>@<?= htmlspecialchars($order['login']) ?></small>
                            </td>
                            <td>
                                <?= htmlspecialchars($order['phone']) ?><br>
                                <small><?= htmlspecialchars($order['email']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($order['service_name']) ?></td>
                            <td><?= date('d.m.Y', strtotime($order['service_date'])) ?></td>
                            <td><?= $order['pay_method'] === 'online' ? 'Онлайн' : 'В терминале' ?></td>
                            <td>
                                <span class="status-badge" style="background:<?= $statusColors[$order['status']] ?>">
                                    <?= $statusLabels[$order['status']] ?>
                                </span>
                            </td>
                            <td>
                                <!-- Форма смены статуса -->
                                <form method="POST" action="../handlers/admin_handler.php">
                                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                    <select name="status" style="margin-bottom:6px;width:100%;">
                                        <option value="new"         <?= $order['status']==='new'         ?'selected':'' ?>>Новая</option>
                                        <option value="in_progress" <?= $order['status']==='in_progress' ?'selected':'' ?>>В обработке</option>
                                        <option value="completed"   <?= $order['status']==='completed'   ?'selected':'' ?>>Готово</option>
                                    </select>
                                    <button type="submit" style="width:100%;padding:6px;font-size:12px;">Сохранить</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="empty">Заявок пока нет.</p>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
