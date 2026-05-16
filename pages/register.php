<?php
session_start();
$pageTitle = 'Регистрация';

// Если уже залогинен — на dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

include '../includes/header.php';
?>

<div class="container">
    <h1>Городской центр услуг</h1>
    <h2>Регистрация</h2>

    <?php if (isset($_GET['error'])): ?>
        <div class="msg error"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <form method="POST" action="../handlers/register_handler.php" id="registerForm">

        <label>Логин (латиница + цифры, мин. 6 символов)</label>
        <input type="text" name="login" id="login"
               placeholder="mylogin123" required>

        <label>Пароль (мин. 8 символов)</label>
        <input type="password" name="password" id="password"
               placeholder="Минимум 8 символов" required>

        <label>ФИО (только кириллица)</label>
        <input type="text" name="full_name" id="full_name"
               placeholder="Иванов Иван Иванович" required>

        <label>Телефон</label>
        <input type="tel" name="phone" id="phone"
               placeholder="+7(XXX)XXX-XX-XX" required>

        <label>Email</label>
        <input type="email" name="email" id="email"
               placeholder="example@mail.ru" required>

        <button type="submit">Зарегистрировать</button>
    </form>

    <p style="text-align:center; margin-top:16px;">
        Уже есть аккаунт? <a href="login.php">Войти</a>
    </p>
</div>

<?php include '../includes/footer.php'; ?>
