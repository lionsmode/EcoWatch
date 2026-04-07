<?php
require_once __DIR__ . '/db.php';

function h($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    $stmt = db()->prepare("SELECT id, username, email, full_name, phone, role, created_at FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

function redirect($url) {
    header("Location: " . SITE_URL . ltrim($url, '/'));
    exit();
}

function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['error'] = 'Пожалуйста, войдите в систему';
        redirect('auth/login.php');
    }
}

function requireGuest() {
    if (isLoggedIn()) {
        redirect('index.php');
    }
}

function getError() {
    if (isset($_SESSION['error'])) {
        $error = $_SESSION['error'];
        unset($_SESSION['error']);
        return $error;
    }
    return null;
}

function getSuccess() {
    if (isset($_SESSION['success'])) {
        $success = $_SESSION['success'];
        unset($_SESSION['success']);
        return $success;
    }
    return null;
}

function getContainersData() {
    return [
        ['id' => 1, 'location' => 'ул. Лермонтова, 15', 'lat' => 62.0195, 'lon' => 129.7125, 'fill_level' => 87, 'status' => 'danger'],
        ['id' => 2, 'location' => 'пр. Ленина, 42', 'lat' => 62.0335, 'lon' => 129.7350, 'fill_level' => 45, 'status' => 'warning'],
        ['id' => 3, 'location' => 'ул. Кирова, 8', 'lat' => 62.0250, 'lon' => 129.7180, 'fill_level' => 22, 'status' => 'normal'],
        ['id' => 4, 'location' => 'ул. Петра Алексеева, 3', 'lat' => 62.0450, 'lon' => 129.7450, 'fill_level' => 93, 'status' => 'danger'],
        ['id' => 5, 'location' => 'ул. Ярославского, 27', 'lat' => 62.0150, 'lon' => 129.7000, 'fill_level' => 58, 'status' => 'warning'],
        ['id' => 6, 'location' => 'мкр. Марха, ул. Лонгинова', 'lat' => 62.0780, 'lon' => 129.6700, 'fill_level' => 35, 'status' => 'normal'],
        ['id' => 7, 'location' => 'ул. Курашова, 56', 'lat' => 62.0400, 'lon' => 129.7550, 'fill_level' => 72, 'status' => 'warning'],
        ['id' => 8, 'location' => 'мкр. Сайсар, ул. Губина', 'lat' => 62.0580, 'lon' => 129.6900, 'fill_level' => 18, 'status' => 'normal'],
    ];
}

function getStats() {
    $containers = getContainersData();
    $total = count($containers);
    $danger = 0;
    $warning = 0;
    $normal = 0;
    foreach ($containers as $container) {
        if ($container['status'] === 'danger') $danger++;
        elseif ($container['status'] === 'warning') $warning++;
        else $normal++;
    }
    return ['total' => $total, 'danger' => $danger, 'warning' => $warning, 'normal' => $normal];
}
?>