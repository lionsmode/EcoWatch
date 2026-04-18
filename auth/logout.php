<?php
// Простой выход без подключения к БД
session_start();

// Очищаем все переменные сессии
$_SESSION = array();

// Удаляем cookie сессии
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Удаляем cookie "запомнить меня"
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
}

// Уничтожаем сессию
session_destroy();

// Перенаправляем на главную
header("Location: ../index.php");
exit();
?>