<?php

// Простая загрузка .env файла
$envPath = __DIR__ . '/../.env';
if (file_exists($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }

        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);

        if (!array_key_exists($name, $_ENV)) {
            $_ENV[$name] = $value;
        }
    }
}

return [
    'oauth' => [
        'client_id' => $_ENV['AMOCRM_CLIENT_ID'] ?? getenv('AMOCRM_CLIENT_ID'),
        'client_secret' => $_ENV['AMOCRM_CLIENT_SECRET'] ?? getenv('AMOCRM_CLIENT_SECRET'),
        'redirect_uri' => $_ENV['AMOCRM_REDIRECT_URI'] ?? getenv('AMOCRM_REDIRECT_URI'),
        'base_domain' => $_ENV['AMOCRM_BASE_DOMAIN'] ?? getenv('AMOCRM_BASE_DOMAIN'),
    ],
    'api' => [
        'base_uri' => 'https://%s.amocrm.ru/api/v4/',
        'timeout' => 30,
        'retry_attempts' => 3,
    ],
    'storage' => [
        'token_path' => __DIR__ . '/../storage/tokens/',
    ],
];
