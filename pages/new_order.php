<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireLogin();

$pageTitle = 'Запись на услугу';

$services = [
    'Замена паспорта',
    'Справка о несудимости',
    'Выписка из ЕГРН',
];

include '../includes/header.php';
?>

<div class="container">
    <h1>Городской центр услуг</h1>
    <h2>Запись на услугу</h2>

    <?php if (isset($_GET['error'])): ?>
        <div class="msg error"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <form method="POST" action="../handlers/order_handler.php">

        <label>Услуга</label>
        <select name="service_name" required>
            <option value="">-- Выберите услугу --</option>
            <?php foreach ($services as $s): ?>
                <option value="<?= htmlspecialchars($s) ?>"><?= htmlspecialchars($s) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Дата оказания услуги</label>
        <input type="date" name="service_date" required
               min="<?= date('Y-m-d') ?>">

        <label>Способ оплаты</label>
        <select name="pay_method" required>
            <option value="">-- Выберите способ --</option>
            <option value="online">Онлайн</option>
            <option value="terminal">В терминале</option>
        </select>

        <button type="submit">Отправить заявку</button>
    </form>

    <p style="text-align:center; margin-top:16px;">
        <a href="dashboard.php">← Вернуться к моим заявкам</a>
    </p>
</div>

<?php include '../includes/footer.php'; ?>
