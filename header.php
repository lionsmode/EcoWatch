<?php require_once __DIR__ . '/includes/config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> — Мониторинг контейнеров</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    
    <script src="https://api-maps.yandex.ru/2.1/?apikey=<?php echo YANDEX_MAP_API_KEY; ?>&lang=ru_RU" type="text/javascript"></script>
</head>
<body>
    <div class="wrapper">
        <nav class="navbar">
            <div class="nav-container">
                <div class="logo">
                    <i class="fas fa-leaf"></i>
                    <span><?php echo SITE_NAME; ?></span>
                </div>
                <div class="nav-links">
                    <a href="index.php#home">Home</a>
                    <a href="#" id="mapNavBtn">Map</a>
                    <a href="index.php#features">Features</a>
                    
                    <?php if (isLoggedIn()): ?>
                        <div class="user-menu">
                            <span class="user-name">
                                <i class="fas fa-user-circle"></i> <?php echo h($_SESSION['username']); ?>
                            </span>
                            <div class="user-dropdown">
                                <a href="auth/profile.php"><i class="fas fa-user"></i> Профиль</a>
                                <a href="auth/logout.php"><i class="fas fa-sign-out-alt"></i> Выйти</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="auth/login.php" class="login-btn"><i class="fas fa-sign-in-alt"></i> Log in</a>
                        <a href="auth/register.php" class="register-btn">Sign up</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>