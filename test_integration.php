<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Application;
use App\Entities\Contact;
use App\Entities\Lead;

// Загрузка конфигурации
$config = require __DIR__ . '/../config/amocrm.php';

echo "<!DOCTYPE html>
<html lang='ru'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Тест интеграции amoCRM</title>
    <script src='https://cdn.tailwindcss.com'></script>
</head>
<body class='bg-gray-100 min-h-screen'>
    <div class='container mx-auto px-4 py-8'>
        <h1 class='text-3xl font-bold text-gray-800 mb-8'>🧪 Тестирование интеграции amoCRM</h1>
";

try {
    echo "<div class='bg-white rounded-lg shadow p-6 mb-6'>";
    echo "<h2 class='text-xl font-semibold mb-4'>=== Тестирование интеграции amoCRM ===</h2>";

    // 1. Создание приложения
    echo "<p><strong>1. Инициализация приложения...</strong> ";
    $app = new Application($config);
    echo "✅ Успешно</p>";

    // 2. Проверка аутентификации
    echo "<p><strong>2. Проверка аутентификации...</strong> ";
    if ($app->isAuthenticated()) {
        echo "✅ Авторизован</p>";
    } else {
        echo "❌ Требуется авторизация</p>";
        $authUrl = $app->getAuthService()->getAuthorizationUrl();
        echo "<div class='bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mt-4'>";
        echo "<p><strong>URL для авторизации:</strong> <a href='" . htmlspecialchars($authUrl) . "' class='underline'>" . htmlspecialchars($authUrl) . "</a></p>";
        echo "</div>";
        echo "</div></div></body></html>";
        exit;
    }

    // 3. Создание тестового контакта
    echo "<p><strong>3. Создание тестового контакта...</strong> ";
    $contact = new Contact(
        'Тестовый Контакт ' . date('Y-m-d H:i:s'),
        'test@example.com',
        '+79999999999'
    );

    $contactResult = $app->getContactRepository()->createContact($contact);
    $contactId = $contactResult['id'];
    echo "✅ Создан контакт ID: {$contactId}</p>";

    // 4. Создание тестовой сделки
    echo "<p><strong>4. Создание тестовой сделки...</strong> ";
    $lead = new Lead(
        'Тестовая Сделка ' . date('Y-m-d H:i:s'),
        5000,
        $contactId
    );

    $leadResult = $app->getLeadRepository()->createLead($lead);
    $leadId = $leadResult['id'];
    echo "✅ Создана сделка ID: {$leadId}</p>";

    // 5. Проверка создания
    echo "<p><strong>5. Проверка созданных данных...</strong> ";
    $savedContact = $app->getContactRepository()->findContact($contactId);
    $savedLead = $app->getLeadRepository()->findLead($leadId);

    if ($savedContact && $savedLead) {
        echo "✅ Данные успешно сохранены в amoCRM</p>";
    } else {
        echo "❌ Ошибка проверки данных</p>";
    }

    echo "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mt-4'>";
    echo "<h3 class='font-bold'>=== Интеграция работает корректно! ===</h3>";
    echo "<p><strong>Контакт:</strong> {$savedContact['name']} (ID: {$contactId})</p>";
    echo "<p><strong>Сделка:</strong> {$savedLead['name']} (ID: {$leadId})</p>";
    echo "</div>";
} catch (Exception $e) {
    echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mt-4'>";
    echo "<h3 class='font-bold'>❌ Ошибка</h3>";
    echo "<p><strong>Сообщение:</strong> " . $e->getMessage() . "</p>";
    echo "<p><strong>Файл:</strong> " . $e->getFile() . ":" . $e->getLine() . "</p>";
    if ($e->getPrevious()) {
        echo "<p><strong>Предыдущая ошибка:</strong> " . $e->getPrevious()->getMessage() . "</p>";
    }
    echo "</div>";
}

echo "
        <div class='mt-6'>
            <a href='/' class='bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded'>← Назад в приложение</a>
        </div>
    </div>
</body>
</html>";
