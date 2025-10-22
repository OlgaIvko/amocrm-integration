<?php
// Включение отладки
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Application;

// Загрузка конфигурации
$config = require __DIR__ . '/../config/amocrm.php';

// Создание приложения
$app = new Application($config);

// Обработка OAuth callback
if (isset($_GET['code']) && isset($_GET['referer'])) {
    try {
        echo "<h1>🔗 Обработка авторизации amoCRM</h1>";
        echo "<p>Получен код авторизации...</p>";

        $result = $app->getAuthService()->handleCallback($_GET['code'], $_GET['referer']);

        echo "<div style='background: #d4edda; padding: 20px; border-radius: 5px; margin: 20px;'>";
        echo "<h2>✅ Авторизация успешна!</h2>";
        echo "<p><strong>Пользователь:</strong> " . $result['user']['name'] . "</p>";
        echo "<p><strong>Base Domain:</strong> " . $result['token']['base_domain'] . "</p>";
        echo "</div>";

        // Перенаправляем на главную страницу
        echo "<p>Через 3 секунды вы будете перенаправлены на главную страницу...</p>";
        echo "<p><a href='/' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Перейти сейчас</a></p>";

        header("Refresh: 3; URL=/");
        exit;
    } catch (Exception $e) {
        echo "<div style='background: #f8d7da; padding: 20px; border-radius: 5px; margin: 20px;'>";
        echo "<h2>❌ Ошибка авторизации</h2>";
        echo "<p><strong>Ошибка:</strong> " . $e->getMessage() . "</p>";
        echo "<p><strong>Файл:</strong> " . $e->getFile() . ":" . $e->getLine() . "</p>";

        if ($e->getPrevious()) {
            echo "<p><strong>Предыдущая ошибка:</strong> " . $e->getPrevious()->getMessage() . "</p>";
        }
        echo "</div>";
        echo "<p><a href='/' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Вернуться на главную</a></p>";
        exit;
    }
}

// Главная страница
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Интеграция с amoCRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">🔗 Интеграция с amoCRM</h1>

        <?php
        $isAuthenticated = $app->isAuthenticated();
        $authUrl = $app->getAuthService()->getAuthorizationUrl();
        ?>

        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-xl font-semibold mb-4">📊 Статус интеграции</h2>
            <?php if ($isAuthenticated): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    ✅ Авторизация выполнена
                </div>
                <p class="mb-4">Вы успешно авторизованы в amoCRM и можете создавать контакты и сделки.</p>
                <div class="space-y-2">
                    <a href="create.php" class="inline-block bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        🚀 Создать контакт и сделку
                    </a>
                    <a href="test_integration.php" class="inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded ml-2">
                        🧪 Запустить тест
                    </a>
                </div>
            <?php else: ?>
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
                    ⚠️ Требуется авторизация
                </div>
                <p class="mb-4">Для работы с интеграцией необходимо авторизоваться в amoCRM.</p>
                <a href="<?= htmlspecialchars($authUrl) ?>" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    🔐 Авторизоваться в amoCRM
                </a>
            <?php endif; ?>
        </div>

        <?php if ($isAuthenticated): ?>
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold mb-4">🛠 Ручное создание</h2>
                <form action="create.php" method="POST" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <h3 class="text-lg font-medium mb-2">👤 Данные контакта</h3>
                            <div class="space-y-2">
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Имя контакта *</label>
                                    <input type="text" name="contact_name" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        value="Тестовый Контакт <?= date('Y-m-d H:i:s') ?>">
                                </div>
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Email</label>
                                    <input type="email" name="contact_email"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        value="test@example.com">
                                </div>
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Телефон</label>
                                    <input type="tel" name="contact_phone"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        value="+79999999999">
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-medium mb-2">💼 Данные сделки</h3>
                            <div class="space-y-2">
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Название сделки *</label>
                                    <input type="text" name="lead_name" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        value="Тестовая Сделка <?= date('Y-m-d H:i:s') ?>">
                                </div>
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Сумма</label>
                                    <input type="number" name="lead_price"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        value="5000" min="0" step="100">
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-4 rounded">
                        🚀 Создать контакт и сделку
                    </button>
                </form>
            </div>
        <?php endif; ?>

        <!-- Отладочная информация -->
        <div class="bg-white rounded-lg shadow p-6 mt-6">
            <h2 class="text-xl font-semibold mb-4">🐛 Отладочная информация</h2>
            <div class="text-sm">
                <p><strong>GET параметры:</strong> <?php echo json_encode($_GET); ?></p>
                <p><strong>Статус аутентификации:</strong> <?php echo $isAuthenticated ? 'Да' : 'Нет'; ?></p>
                <p><strong>URL авторизации:</strong> <?php echo htmlspecialchars($authUrl); ?></p>
            </div>
        </div>
    </div>
</body>

</html>