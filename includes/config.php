<?php
define('SITE_NAME', 'EcoWatch');
define('SITE_URL', 'http://eco-watch.local/');

define('DB_HOST', 'localhost');
define('DB_NAME', 'ecowatch');
define('DB_USER', 'root');
define('DB_PASS', '');  

define('YANDEX_MAP_API_KEY', '20409e57-65cc-4026-95ec-6296109d139e');

define('YAKUTSK_CENTER_LAT', 62.0279);
define('YAKUTSK_CENTER_LON', 129.7323);

ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);

ini_set('display_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Asia/Yakutsk');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>