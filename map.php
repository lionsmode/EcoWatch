<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$containers = getContainersData();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Карта контейнеров | EcoWatch</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <script src="https://api-maps.yandex.ru/2.1/?apikey=<?php echo YANDEX_MAP_API_KEY; ?>&lang=ru_RU"></script>
    <style>
        body { background: #e8f0e6; margin: 0; }
        .navbar { background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 24px; font-weight: bold; color: #1a472a; }
        .logo i { color: #2d6a4f; margin-right: 8px; }
        .nav-links a { margin-left: 25px; text-decoration: none; color: #333; }
        .login-btn { background: #1a472a; color: white !important; padding: 8px 20px; border-radius: 40px; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        h1 { text-align: center; color: #1a472a; margin-top: 20px; }
        .search-box {
            background: white;
            border-radius: 50px;
            padding: 8px 15px;
            margin: 20px auto;
            max-width: 500px;
            display: flex;
            gap: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .search-box input {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 50px;
            outline: none;
            font-size: 16px;
        }
        .search-box button {
            background: #1a472a;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 50px;
            cursor: pointer;
        }
        .yandex-map-full {
            width: 100%;
            height: 500px;
            border-radius: 24px;
            margin-top: 20px;
        }
        .filters {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin: 20px 0;
            flex-wrap: wrap;
        }
        .filter-btn {
            padding: 8px 20px;
            border-radius: 30px;
            border: none;
            cursor: pointer;
            background: white;
            font-weight: 500;
        }
        .filter-btn.active { background: #1a472a; color: white; }
        .back-btn { text-align: center; margin: 30px 0; }
        .back-btn a { background: #1a472a; color: white; padding: 10px 25px; border-radius: 40px; text-decoration: none; }
        .footer { background: #0f1e12; color: #a0b5a8; padding: 30px; text-align: center; margin-top: 40px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo"><i class="fas fa-leaf"></i> EcoWatch</div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="map.php">Map</a>
            <a href="index.php#features">Features</a>
            <a href="auth/login.php" class="login-btn">Log in</a>
        </div>
    </nav>
    
    <div class="container">
        <h1><i class="fas fa-map-marked-alt"></i> Карта контейнеров — г. Якутск</h1>
        
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="🔍 Поиск по улице или адресу...">
            <button id="searchBtn"><i class="fas fa-search"></i> Найти</button>
        </div>
        
        <div class="filters">
            <button class="filter-btn active" data-filter="all">📌 Все</button>
            <button class="filter-btn" data-filter="danger">🔴 Требуют вывоза</button>
            <button class="filter-btn" data-filter="warning">🟠 Скоро переполнятся</button>
            <button class="filter-btn" data-filter="normal">🟢 В норме</button>
        </div>
        
        <div id="yandex-map-full" class="yandex-map-full"></div>
        
        <div class="back-btn">
            <a href="index.php">← Вернуться на главную</a>
        </div>
    </div>
    
    <div class="footer">
        <p>© 2026 EcoWatch. Все права защищены.</p>
    </div>
    
    <script>
        const containersData = <?php echo json_encode($containers); ?>;
        let map, currentFilter = 'all';
        
        function getMarkerColor(container) {
            if (container.status === 'danger' || container.fill_level >= 85) return '#dc2626';
            if (container.status === 'warning' || container.fill_level >= 60) return '#ff9f1c';
            return '#2d6a4f';
        }
        
        function createPlacemark(container) {
            return new ymaps.Placemark(
                [container.lat, container.lon],
                {
                    hintContent: `${container.location} — ${container.fill_level}%`,
                    balloonContent: `<b>📍 ${container.location}</b><br>📊 Заполненность: ${container.fill_level}%<br><br><button onclick="alert('✅ Сообщение отправлено!')" style="background:#1a472a;color:white;border:none;padding:8px 15px;border-radius:20px;cursor:pointer;">📢 Сообщить о проблеме</button>`
                },
                { preset: 'islands#circleIcon', iconColor: getMarkerColor(container), iconCaption: `${container.fill_level}%` }
            );
        }
        
        function updateMarkers() {
            map.geoObjects.removeAll();
            let filtered = currentFilter === 'all' ? containersData : containersData.filter(c => c.status === currentFilter);
            filtered.forEach(c => map.geoObjects.add(createPlacemark(c)));
        }
        
        function searchLocation() {
            let query = document.getElementById('searchInput').value.trim();
            if (!query) return;
            
            let found = containersData.filter(c => c.location.toLowerCase().includes(query.toLowerCase()));
            if (found.length > 0) {
                map.setCenter([found[0].lat, found[0].lon], 15);
                alert(`🔍 Найдено контейнеров: ${found.length}\n📍 ${found.map(c => c.location).join('\n📍 ')}`);
            } else {
                ymaps.geocode(query, { results: 1 }).then(res => {
                    let obj = res.geoObjects.get(0);
                    if (obj) {
                        map.setCenter(obj.geometry.getCoordinates(), 15);
                    } else {
                        alert('❌ Ничего не найдено. Попробуйте другой запрос.');
                    }
                });
            }
        }
        
        ymaps.ready(() => {
            map = new ymaps.Map("yandex-map-full", { 
                center: [62.0279, 129.7323], 
                zoom: 12, 
                controls: ['zoomControl', 'fullscreenControl'] 
            });
            updateMarkers();
            
            document.getElementById('searchBtn').onclick = searchLocation;
            document.getElementById('searchInput').onkeypress = e => { if (e.key === 'Enter') searchLocation(); };
            
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.onclick = () => {
                    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    currentFilter = btn.dataset.filter;
                    updateMarkers();
                };
            });
        });
    </script>
</body>
</html>