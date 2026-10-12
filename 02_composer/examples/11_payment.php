<?php

/**
 * Пункт 11 ТЗ: Прием онлайн-оплаты от покупателей
 * Пакет: yoomoney/yookassa-sdk-php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use YooKassa\Client;

$client = new Client();
$client->setAuth('SHOP_ID_123456', 'live_secret_key_abcdef123456');

// Подготовка платежа в ЮKassa
$paymentData = [
    'amount' => [
        'value' => '3500.00',
        'currency' => 'RUB',
    ],
    'confirmation' => [
        'type' => 'redirect',
        'return_url' => 'https://shop.example.com/payment/success',
    ],
    'capture' => true,
    'description' => 'Оплата заказа № 2026-108 в интернет-магазине',
    'receipt' => [
        'customer' => [
            'email' => 'customer@example.com',
            'phone' => '+79991234567',
        ],
        'items' => [
            [
                'description' => 'Беспроводные наушники Beta',
                'quantity' => '1.00',
                'amount' => [
                    'value' => '3500.00',
                    'currency' => 'RUB',
                ],
                'vat_code' => 2, // НДС 20%
                'payment_mode' => 'full_payment',
                'payment_subject' => 'commodity',
            ],
        ],
    ],
];

$idempotenceKey = uniqid('', true);

// Создание платежа:
/*
$payment = $client->createPayment($paymentData, $idempotenceKey);
$confirmationUrl = $payment->getConfirmation()->getConfirmationUrl();
echo "Платеж создан. Ссылка на оплату: {$confirmationUrl}\n";
*/
echo "Клиент ЮKassa SDK инициализирован, параметры фискального чека 54-ФЗ настроены.\n";
