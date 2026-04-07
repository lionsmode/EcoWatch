<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Заполните обязательные поля';
    } elseif (strlen($username) < 3 || strlen($username) > 50) {
        $error = 'Имя пользователя должно быть от 3 до 50 символов';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Некорректный email';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен быть минимум 6 символов';
    } elseif ($password !== $confirm_password) {
        $error = 'Пароли не совпадают';
    } else {
        $stmt = db()->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        
        if ($stmt->fetch()) {
            $error = 'Пользователь с таким именем или email уже существует';
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = db()->prepare("INSERT INTO users (username, email, password_hash, full_name, phone) VALUES (?, ?, ?, ?, ?)");
            $result = $stmt->execute([$username, $email, $password_hash, $full_name, $phone]);
            
            if ($result) {
                $success = 'Регистрация успешна! Теперь вы можете войти.';
                $_POST = [];
            } else {
                $error = 'Ошибка при регистрации';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация | EcoWatch</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="auth-style.css">
</head>
<body class="auth-page">
    <div class="auth-wrapper">
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-logo">
                    <div class="auth-logo-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h1>EcoWatch</h1>
                    <p>Присоединяйтесь к экологичному будущему</p>
                </div>
                
                <h2><i class="fas fa-user-plus"></i> Создать аккаунт</h2>
                
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo h($error); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo h($success); ?>
                    </div>
                    <div class="auth-links">
                        <a href="login.php"><i class="fas fa-sign-in-alt"></i> Перейти ко входу</a>
                    </div>
                <?php else: ?>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Имя пользователя *</label>
                            <input type="text" name="username" value="<?php echo h($_POST['username'] ?? ''); ?>" placeholder="Придумайте никнейм" required>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-envelope"></i> Email *</label>
                            <input type="email" name="email" value="<?php echo h($_POST['email'] ?? ''); ?>" placeholder="your@email.com" required>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Пароль *</label>
                            <input type="password" name="password" placeholder="Минимум 6 символов" required>
                            <small>Пароль должен содержать минимум 6 символов</small>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Подтверждение пароля *</label>
                            <input type="password" name="confirm_password" placeholder="Повторите пароль" required>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-user-circle"></i> Полное имя</label>
                            <input type="text" name="full_name" value="<?php echo h($_POST['full_name'] ?? ''); ?>" placeholder="Иван Иванов">
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-phone"></i> Телефон</label>
                            <input type="tel" name="phone" value="<?php echo h($_POST['phone'] ?? ''); ?>" placeholder="+7 (XXX) XXX-XX-XX">
                        </div>
                        
                        <button type="submit" class="btn-auth">
                            <i class="fas fa-user-plus"></i> Зарегистрироваться
                        </button>
                    </form>
                    
                    <div class="auth-links">
                        Уже есть аккаунт? <a href="login.php">Войти</a>
                    </div>
                <?php endif; ?>
                
                <a href="../index.php" class="back-to-home">
                    <i class="fas fa-arrow-left"></i> Вернуться на главную
                </a>
            </div>
        </div>
    </div>
</body>
</html>