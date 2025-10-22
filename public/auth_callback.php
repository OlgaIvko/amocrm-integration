<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Application;

// Загрузка конфигурации
$config = require __DIR__ . '/../config/amocrm.php';

echo "<h1>Обработка авторизации amoCRM</h1>";

if (isset($_GET['code']) && isset($_GET['referer'])) {
    try {
        $app = new Application($config);
        $result = $app->getAuthService()->handleCallback($_GET['code'], $_GET['referer']);

        echo "<div style='background: #d4edda; padding: 20px; border-radius: 5px;'>";
        echo "<h2>✅ Авторизация успешна!</h2>";
        echo "<p><strong>Пользователь:</strong> " . $result['user']['name'] . "</p>";
        echo "<p><strong>Base Domain:</strong> " . $result['token']['base_domain'] . "</p>";
        echo "<p><strong>Access Token:</strong> " . substr($result['token']['access_token'], 0, 20) . "...</p>";
        echo "</div>";

        echo "<br>";
        echo "<a href='/' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Перейти в приложение</a>";
        echo "&nbsp;";
        echo "<a href='test_integration.php' style='padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px;'>Запустить тест</a>";
    } catch (Exception $e) {
        echo "<div style='background: #f8d7da; padding: 20px; border-radius: 5px;'>";
        echo "<h2>❌ Ошибка авторизации</h2>";
        echo "<p><strong>Ошибка:</strong> " . $e->getMessage() . "</p>";
        echo "</div>";
        echo "<br><a href='/' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Вернуться назад</a>";
    }
} else {
    echo "<div style='background: #fff3cd; padding: 20px; border-radius: 5px;'>";
    echo "<h2>⚠️ Недостаточно данных</h2>";
    echo "<p>Для авторизации необходимы параметры code и referer</p>";
    echo "<p><strong>Полученные GET параметры:</strong></p>";
    echo "<pre>";
    print_r($_GET);
    echo "</pre>";
    echo "</div>";
}
