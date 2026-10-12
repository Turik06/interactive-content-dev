<?php

/**
 * Пункт 9 ТЗ: Интеграция с социальными сетями для авторизации пользователей
 * Пакет: hybridauth/hybridauth
 */

require_once __DIR__ . '/../vendor/autoload.php';

use Hybridauth\Hybridauth;

$config = [
    'callback' => 'https://shop.example.com/auth/callback',
    'providers' => [
        'Vkontakte' => [
            'enabled' => true,
            'keys'    => ['id' => 'VK_APP_ID', 'secret' => 'VK_APP_SECRET'],
            'scope'   => 'email',
        ],
        'Yandex' => [
            'enabled' => true,
            'keys'    => ['id' => 'YANDEX_CLIENT_ID', 'secret' => 'YANDEX_CLIENT_SECRET'],
        ],
        'Google' => [
            'enabled' => true,
            'keys'    => ['id' => 'GOOGLE_CLIENT_ID', 'secret' => 'GOOGLE_CLIENT_SECRET'],
        ],
    ],
];

$hybridauth = new Hybridauth($config);

echo "Настройка социальной авторизации (Hybridauth):\n";
echo "Доступные адаптеры: " . implode(', ', array_keys($config['providers'])) . "\n";

// Получение адаптера провайдера и перенаправление на страницу входа:
/*
$adapter = $hybridauth->authenticate('Vkontakte');
$userProfile = $adapter->getUserProfile();
echo "Авторизован пользователь: " . $userProfile->displayName . " (Email: " . $userProfile->email . ")\n";
$adapter->disconnect();
*/
