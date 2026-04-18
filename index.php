<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$stats = getStats();
$containers = getContainersData();

require_once __DIR__ . '/header.php';
?>

<main class="main">
    <section id="home" class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-icon">
                    <i class="fas fa-recycle"></i>
                </div>
                <h1>Ecowatch — интеллектуальный мониторинг контейнеров в реальном времени</h1>
                <p>Система позволяет отслеживать заполненность мусорных контейнеров, своевременно сообщать о переполнении и оптимизировать вывоз отходов</p>
                <a href="map.php" class="btn-map">
                    <i class="fas fa-map-marker-alt"></i> Open map
                </a>
            </div>
        </div>
    </section>

    <section id="features" class="features">
        <div class="container">
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                    <h3>Monitoring</h3>
                    <p>Отслеживание заполненности в реальном времени</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-bell"></i></div>
                    <h3>Notifications</h3>
                    <p>Мгновенные оповещения о переполнении</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-chart-pie"></i></div>
                    <h3>Optimization</h3>
                    <p>Оптимизация маршрутов вывоза отходов</p>
                </div>
            </div>
        </div>
    </section>

    <section class="stats-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Текущая статистика</h2>
                <p class="section-subtitle">Состояние контейнеров в городе Якутск</p>
            </div>
            <div class="stats-grid">
                <div class="stat-card total">
                    <div class="stat-icon"><i class="fas fa-trash-alt"></i></div>
                    <div class="stat-number"><?php echo $stats['total']; ?></div>
                    <div class="stat-label">Всего контейнеров</div>
                </div>
                <div class="stat-card danger">
                    <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
                    <div class="stat-number"><?php echo $stats['danger']; ?></div>
                    <div class="stat-label">Требуют вывоза</div>
                </div>
                <div class="stat-card warning">
                    <div class="stat-icon"><i class="fas fa-clock"></i></div>
                    <div class="stat-number"><?php echo $stats['warning']; ?></div>
                    <div class="stat-label">Скоро переполнятся</div>
                </div>
                <div class="stat-card normal">
                    <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-number"><?php echo $stats['normal']; ?></div>
                    <div class="stat-label">В норме</div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>