<?php
session_start();
$pageTitle = 'Вход';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

include '../includes/header.php';
?>

<div class="container">
    <h1>Городской центр услуг</h1>
    <h2>Вход в систему</h2>

    <?php if (isset($_GET['error'])): ?>
        <div class="msg error"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['registered'])): ?>
        <div class="msg success">Регистрация успешна! Войдите в систему.</div>
    <?php endif; ?>

    <form method="POST" action="../handlers/login_handler.php" id="loginForm">
        <label>Логин</label>
        <input type="text" name="login" id="login" placeholder="Ваш логин" required>

        <label>Пароль</label>
        <input type="password" name="password" id="password" placeholder="Ваш пароль" required>

        <button type="submit">Войти</button>
    </form>

    <p style="text-align:center; margin-top:16px;">
        Нет аккаунта? <a href="register.php">Зарегистрироваться</a>
    </p>
</div>

<?php include '../includes/footer.php'; ?>
