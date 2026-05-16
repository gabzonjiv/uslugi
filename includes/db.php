<?php
// Подключение к MySQL
$db_host = 'localhost';
$db_name = 'uslugi';
$db_user = 'root';
$db_pass = '';   // на XAMPP пустой пароль

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Ошибка подключения к БД: ' . $e->getMessage());
}
?>
