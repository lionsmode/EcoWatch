<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$user = getCurrentUser();
$success = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    $stmt = db()->prepare("UPDATE users SET full_name = ?, phone = ? WHERE id = ?");
    if ($stmt->execute([$full_name, $phone, $_SESSION['user_id']])) {
        $success = 'Профиль успешно обновлён!';
        $user = getCurrentUser();
    } else {
        $error = 'Ошибка при обновлении профиля';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    $stmt = db()->prepare("SELECT password_hash FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user_data = $stmt->fetch();
    
    if (!password_verify($current_password, $user_data['password_hash'])) {
        $error = 'Неверный текущий пароль';
    } elseif (strlen($new_password) < 6) {
        $error = 'Новый пароль должен быть минимум 6 символов';
    } elseif ($new_password !== $confirm_password) {
        $error = 'Пароли не совпадают';
    } else {
        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = db()->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        if ($stmt->execute([$new_hash, $_SESSION['user_id']])) {
            $success = 'Пароль успешно изменён!';
        } else {
            $error = 'Ошибка при смене пароля';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет | EcoWatch</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="auth-style.css">
    <style>
        .profile-wrapper {
            min-height: 100vh;
            background: linear-gradient(135deg, #f5f7fb 0%, #e8edf2 100%);
            padding: 40px 20px;
        }
        
        .profile-grid {
            max-width: 1300px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 30px;
            animation: fadeInUp 0.5s ease;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .profile-sidebar-card {
            background: white;
            border-radius: 32px;
            padding: 32px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            position: sticky;
            top: 20px;
        }
        
        .profile-avatar {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #1a472a, #2d6a4f);
            border-radius: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 15px 30px rgba(26, 71, 42, 0.2);
        }
        
        .profile-avatar i {
            font-size: 3.5rem;
            color: white;
        }
        
        .profile-sidebar-card h3 {
            font-size: 1.3rem;
            color: #1a472a;
            margin-bottom: 5px;
        }
        
        .profile-role {
            display: inline-block;
            padding: 5px 15px;
            background: #e0f2e9;
            color: #2d6a4f;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
            margin: 12px 0;
        }
        
        .profile-stats {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 20px 0;
            padding: 15px 0;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1a472a;
        }
        
        .stat-label {
            font-size: 0.7rem;
            color: #64748b;
        }
        
        .profile-menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 20px;
        }
        
        .profile-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #475569;
            text-decoration: none;
            border-radius: 20px;
            transition: all 0.2s;
            font-weight: 500;
        }
        
        .profile-menu a i {
            width: 24px;
            color: #94a3b8;
        }
        
        .profile-menu a:hover {
            background: #f1f5f9;
            color: #1a472a;
        }
        
        .profile-menu a:hover i {
            color: #2d6a4f;
        }
        
        .profile-menu a.active {
            background: linear-gradient(135deg, #1a472a, #2d6a4f);
            color: white;
        }
        
        .profile-menu a.active i {
            color: white;
        }
        
        .profile-menu a.logout-btn {
            margin-top: 20px;
            border-top: 1px solid #e2e8f0;
            color: #dc2626;
        }
        
        .profile-menu a.logout-btn i {
            color: #dc2626;
        }

        .profile-content-card {
            background: white;
            border-radius: 32px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        
        .profile-tab {
            display: none;
        }
        
        .profile-tab.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .profile-tab h2 {
            font-size: 1.6rem;
            color: #1a472a;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .profile-tab h2 i {
            color: #ff9f1c;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }
        
        .info-field {
            background: #f8fafc;
            padding: 16px 20px;
            border-radius: 20px;
        }
        
        .info-field label {
            display: block;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            margin-bottom: 8px;
        }
        
        .info-field .value {
            font-size: 1rem;
            font-weight: 500;
            color: #1e2a3e;
        }
        
        .info-field .value i {
            margin-right: 8px;
            color: #2d6a4f;
        }
        
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1e2a3e;
        }
        
        .form-group label i {
            margin-right: 8px;
            color: #2d6a4f;
        }
        
        .form-group input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e2e8f0;
            border-radius: 20px;
            font-size: 0.95rem;
            transition: all 0.2s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #2d6a4f;
            box-shadow: 0 0 0 3px rgba(45,106,79,0.1);
        }
        
        .form-group input:disabled {
            background: #f1f5f9;
            color: #64748b;
        }
        
        .btn-save {
            background: linear-gradient(135deg, #1a472a, #2d6a4f);
            color: white;
            padding: 14px 32px;
            border: none;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(26, 71, 42, 0.3);
        }
        
        @media (max-width: 900px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }
            
            .profile-sidebar-card {
                position: static;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .profile-content-card {
                padding: 28px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="profile-wrapper">
        <div class="profile-grid">
    
            <div class="profile-sidebar-card">
                <div class="profile-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h3><?php echo h($user['username']); ?></h3>
                <span class="profile-role">
                    <i class="fas fa-shield-alt"></i> 
                    <?php echo $user['role'] === 'admin' ? 'Администратор' : 'Пользователь'; ?>
                </span>
                
                <div class="profile-stats">
                    <div class="stat-item">
                        <div class="stat-number"><?php echo date('d.m.Y', strtotime($user['created_at'])); ?></div>
                        <div class="stat-label">Дата регистрации</div>
                    </div>
                </div>
                
                <div class="profile-menu">
                    <a href="#" class="active" data-tab="info">
                        <i class="fas fa-user"></i> Личные данные
                    </a>
                    <a href="#" data-tab="password">
                        <i class="fas fa-key"></i> Смена пароля
                    </a>
                    <a href="../index.php">
                        <i class="fas fa-home"></i> На главную
                    </a>
                    <a href="logout.php" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Выйти
                    </a>
                </div>
            </div>
         
            <div class="profile-content-card">
                <?php if ($error): ?>
                    <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo h($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo h($success); ?></div>
                <?php endif; ?>
                
                <div id="tab-info" class="profile-tab active">
                    <h2><i class="fas fa-user"></i> Личные данные</h2>
                    
                    <div class="info-grid">
                        <div class="info-field">
                            <label><i class="fas fa-user"></i> Имя пользователя</label>
                            <div class="value"><?php echo h($user['username']); ?></div>
                        </div>
                        <div class="info-field">
                            <label><i class="fas fa-envelope"></i> Email</label>
                            <div class="value"><?php echo h($user['email']); ?></div>
                        </div>
                        <div class="info-field">
                            <label><i class="fas fa-user-circle"></i> Полное имя</label>
                            <div class="value"><?php echo h($user['full_name'] ?? 'Не указано'); ?></div>
                        </div>
                        <div class="info-field">
                            <label><i class="fas fa-phone"></i> Телефон</label>
                            <div class="value"><?php echo h($user['phone'] ?? 'Не указан'); ?></div>
                        </div>
                        <div class="info-field">
                            <label><i class="fas fa-calendar"></i> Дата регистрации</label>
                            <div class="value"><?php echo date('d.m.Y H:i', strtotime($user['created_at'])); ?></div>
                        </div>
                        <div class="info-field">
                            <label><i class="fas fa-shield-alt"></i> Роль</label>
                            <div class="value"><?php echo $user['role'] === 'admin' ? 'Администратор' : 'Пользователь'; ?></div>
                        </div>
                    </div>
                    
                    <form method="POST" action="" style="margin-top: 32px;">
                        <h3 style="margin-bottom: 20px; color: #1a472a;">Редактировать профиль</h3>
                        <div class="form-group">
                            <label><i class="fas fa-user-circle"></i> Полное имя</label>
                            <input type="text" name="full_name" value="<?php echo h($user['full_name'] ?? ''); ?>" placeholder="Введите ваше полное имя">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-phone"></i> Телефон</label>
                            <input type="tel" name="phone" value="<?php echo h($user['phone'] ?? ''); ?>" placeholder="+7 (XXX) XXX-XX-XX">
                        </div>
                        <button type="submit" name="update_profile" class="btn-save">
                            <i class="fas fa-save"></i> Сохранить изменения
                        </button>
                    </form>
                </div>
                
   
                <div id="tab-password" class="profile-tab">
                    <h2><i class="fas fa-key"></i> Смена пароля</h2>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Текущий пароль</label>
                            <input type="password" name="current_password" required placeholder="Введите текущий пароль">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Новый пароль</label>
                            <input type="password" name="new_password" required placeholder="Минимум 6 символов">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Подтверждение пароля</label>
                            <input type="password" name="confirm_password" required placeholder="Повторите новый пароль">
                        </div>
                        <button type="submit" name="change_password" class="btn-save">
                            <i class="fas fa-key"></i> Сменить пароль
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>

        document.querySelectorAll('.profile-menu a[data-tab]').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const tabId = link.getAttribute('data-tab');
                
                document.querySelectorAll('.profile-menu a').forEach(a => a.classList.remove('active'));
                document.querySelectorAll('.profile-tab').forEach(tab => tab.classList.remove('active'));
                
                link.classList.add('active');
                document.getElementById(`tab-${tabId}`).classList.add('active');
            });
        });
    </script>
</body>
</html>