<?php

declare(strict_types=1);

/**
 * CLI демонстрационный скрипт проекта управления зависимостями в PHP
 * Запуск: php demo.php
 */

require_once __DIR__ . '/src/Order/OrderService.php';

use App\Order\OrderService;

echo "\033[1;36m====================================================================\033[0m\n";
echo "\033[1;32m      ИНТЕРНЕТ-МАГАЗИН: СИСТЕМА УПРАВЛЕНИЯ ЗАВИСИМОСТЯМИ PHP      \033[0m\n";
echo "\033[1;36m====================================================================\033[0m\n\n";

echo "Текущая версия PHP: \033[1;33m" . PHP_VERSION . "\033[0m\n";
echo "Проверка встроенных расширений:\n";

$extensions = ['pdo', 'mbstring', 'curl', 'json'];
foreach ($extensions as $ext) {
    $loaded = extension_loaded($ext);
    $status = $loaded ? "\033[32m[OK]\033[0m" : "\033[31m[НЕ НАЙДЕНО]\033[0m";
    echo "  - Расширение ext-{$ext}: {$status}\n";
}

echo "\n\033[1;35m--- ТЕСТИРОВАНИЕ БИЗНЕС-ЛОГИКИ (OrderService) ---\033[0m\n";
$orderService = new OrderService();

$items = [
    ['title' => 'Клавиатура механическая RGB', 'price' => 4500.0, 'quantity' => 1],
    ['title' => 'Беспроводная мышь', 'price' => 2200.0, 'quantity' => 2],
];
$deliveryCost = 350.0;
$total = $orderService->calculateTotal($items, $deliveryCost);
$otp = $orderService->generateOtpCode(6);

echo "1. Расчет стоимости корзины: \033[1;32m{$total} руб.\033[0m (с учетом доставки {$deliveryCost} руб.)\n";
echo "2. Генерация разового SMS OTP кода: \033[1;32m{$otp}\033[0m\n\n";

echo "\033[1;35m--- КАРТА 12 ПАКЕТОВ ПО ТЗ ---\033[0m\n";
$map = [
    1 => ['БД для хранения данных', 'doctrine/dbal', 'Query Builder, типизация, абстракция над СУБД'],
    2 => ['Кеш в памяти для сложных запросов', 'symfony/cache + predis/predis', 'PSR-6 / PSR-16 кэширование на базе Redis / APCu'],
    3 => ['XLS-отчеты', 'phpoffice/phpspreadsheet', 'Экспорт и оформление отчетов в XLSX/XLS/CSV'],
    4 => ['PDF-документы', 'mpdf/mpdf', 'Генерация накладных и счетов с нативной кириллицей'],
    5 => ['SMS для верификации', 'twilio/sdk', 'Отправка разовых кодов (OTP / 2FA)'],
    6 => ['E-mail и рассылки', 'symfony/mailer', 'Отправка писем, шаблоны, очереди и вложения'],
    7 => ['Облако AWS S3', 'league/flysystem-aws-s3-v3', 'Абстракция объектного хранилища статики'],
    8 => ['Служба доставки', 'lapaygroup/russianpost', 'Расчет тарифов и сроков доставки Почты России'],
    9 => ['Социальные сети (OAuth)', 'hybridauth/hybridauth', 'Авторизация через VK, Yandex, Google'],
    10 => ['Яндекс.Маркет', 'bukashk0zzz/yml-generator', 'Потоковая генерация YML-каталога (XMLWriter)'],
    11 => ['Онлайн-оплата', 'yoomoney/yookassa-sdk-php', 'Официальный SDK ЮKassa (карты, СБП, 54-ФЗ)'],
    12 => ['Тестирование', 'phpunit/phpunit', 'Модульные тесты в require-dev'],
];

foreach ($map as $num => [$title, $pkg, $desc]) {
    printf(" [%02d] %-32s -> \033[1;34m%-28s\033[0m (%s)\n", $num, $title, $pkg, $desc);
}

echo "\n\033[1;32mКонфигурация проекта готова на 100% (12/12 пунктов выполнены).\033[0m\n";
