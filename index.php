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
                <button id="openMapBtn" class="btn-map">
                    <i class="fas fa-map-marker-alt"></i> Open map
                </button>
            </div>
        </div>
    </section>

    <section id="mapSection" class="map-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-map"></i> Карта контейнеров — г. Якутск
                </h2>
                <p class="section-subtitle">Нажмите на метку, чтобы увидеть детали</p>
            </div>
            <div id="yandex-map" class="yandex-map"></div>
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
                    <p>Оптимизация маршрутов вывода отходов</p>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
    const containersData = <?php echo json_encode($containers); ?>;
    const yakutskCenter = [<?php echo YAKUTSK_CENTER_LAT; ?>, <?php echo YAKUTSK_CENTER_LON; ?>];
    
    let map = null;
    let markers = [];
    
    function getMarkerColor(fillLevel, status) {
        if (status === 'danger' || fillLevel >= 85) return '#dc2626';
        if (status === 'warning' || fillLevel >= 60) return '#ff9f1c';
        return '#2d6a4f';
    }
    
    function getStatusIcon(status, fillLevel) {
        if (status === 'danger' || fillLevel >= 85) {
            return '<i class="fas fa-bell" style="color:#dc2626"></i>';
        } else if (status === 'warning' || fillLevel >= 60) {
            return '<i class="fas fa-clock" style="color:#ff9f1c"></i>';
        } else {
            return '<i class="fas fa-check-circle" style="color:#2d6a4f"></i>';
        }
    }
    
    function getBalloonContent(container) {
        let statusText = '';
        let statusClass = '';
        
        if (container.status === 'danger' || container.fill_level >= 85) {
            statusText = '⚠️ Требует срочного вывоза!';
            statusClass = 'status-danger';
        } else if (container.status === 'warning' || container.fill_level >= 60) {
            statusText = '⏰ Скоро переполнится';
            statusClass = 'status-warning';
        } else {
            statusText = '✅ В норме';
            statusClass = 'status-normal';
        }
        
        return `
            <div class="custom-balloon">
                <div class="balloon-header">
                    <i class="fas fa-trash-alt"></i>
                    <strong>Контейнер #${container.id}</strong>
                </div>
                <div class="balloon-location">
                    <i class="fas fa-location-dot"></i> ${container.location}
                </div>
                <div class="balloon-fill">
                    <span>Заполненность:</span>
                    <div class="balloon-progress">
                        <div class="balloon-progress-fill" style="width: ${container.fill_level}%; background: ${getMarkerColor(container.fill_level, container.status)}">
                            <span>${container.fill_level}%</span>
                        </div>
                    </div>
                </div>
                <div class="balloon-status ${statusClass}">
                    ${getStatusIcon(container.status, container.fill_level)} ${statusText}
                </div>
                <button class="balloon-report-btn" onclick="reportContainer('${container.location}', ${container.id})">
                    <i class="fas fa-flag"></i> Сообщить о проблеме
                </button>
            </div>
        `;
    }
    
    function reportContainer(location, id) {
        alert(`✅ Сообщение отправлено!\nКонтейнер по адресу: ${location}\nСпециалисты выехали на проверку.`);
    }

    function initMap() {
        if (map) return;
        
        map = new ymaps.Map("yandex-map", {
            center: yakutskCenter,
            zoom: 12,
            controls: ['zoomControl', 'fullscreenControl', 'typeSelector', 'geolocationControl']
        });
        
        const searchControl = new ymaps.control.SearchControl({
            options: {
                provider: 'yandex#search',
                noPlacemark: true,
                float: 'right'
            }
        });
        map.controls.add(searchControl);
        containersData.forEach(container => {
            const markerColor = getMarkerColor(container.fill_level, container.status);
            
            const placemark = new ymaps.Placemark(
                [container.lat, container.lon],
                {
                    hintContent: `${container.location} — ${container.fill_level}%`,
                    balloonContent: getBalloonContent(container)
                },
                {
                    preset: 'islands#circleIcon',
                    iconColor: markerColor,
                    balloonMaxWidth: 300,
                    iconCaption: `${container.fill_level}%`
                }
            );
            
            map.geoObjects.add(placemark);
            markers.push(placemark);
        });
        
    }
    
    function showMap() {
        const mapSection = document.getElementById('mapSection');
        if (!mapSection) return;
        
        mapSection.style.display = 'block';
        
        mapSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        
        if (typeof ymaps !== 'undefined') {
            ymaps.ready(function() {
                initMap();
            });
        } else {
            console.error('Яндекс карты не загрузились');
        }
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        const openBtn = document.getElementById('openMapBtn');
        const mapNavBtn = document.getElementById('mapNavBtn');
        
        if (openBtn) {
            openBtn.addEventListener('click', function(e) {
                e.preventDefault();
                showMap();
            });
        }
        
        if (mapNavBtn) {
            mapNavBtn.addEventListener('click', function(e) {
                e.preventDefault();
                showMap();
            });
        }
        
    });
</script>

<?php require_once __DIR__ . '/footer.php'; ?>