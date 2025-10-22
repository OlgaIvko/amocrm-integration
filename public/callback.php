<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Application;

$config = require __DIR__ . '/../config/amocrm.php';

if (isset($_GET['code']) && isset($_GET['referer'])) {
    try {
        $app = new Application($config);
        $result = $app->getAuthService()->handleCallback($_GET['code'], $_GET['referer']);

        echo "✅ Авторизация успешна! Закройте это окно и вернитесь в приложение.";
        echo "<script>setTimeout(() => window.close(), 3000);</script>";
    } catch (Exception $e) {
        echo "❌ Ошибка: " . $e->getMessage();
    }
} else {
    echo "⚠️ Не получены параметры code и referer";
}
