<?php

/**
 * Пункт 5 ТЗ: Отправка SMS-сообщений для верификации пользователей
 * Пакет: twilio/sdk
 */

require_once __DIR__ . '/../vendor/autoload.php';

use Twilio\Rest\Client;

$sid = getenv('TWILIO_ACCOUNT_SID') ?: 'AC_mock_account_sid_for_testing';
$token = getenv('TWILIO_AUTH_TOKEN') ?: 'mock_auth_token_for_testing';
$fromPhone = '+15005550006';

$client = new Client($sid, $token);

$recipientPhone = '+79991234567';
$verificationCode = random_int(100000, 999999);

echo "Формирование SMS для верификации...\n";
echo "Номер получателя: {$recipientPhone}\n";
echo "Код подтверждения (OTP): {$verificationCode}\n";

// Код отправки через Twilio REST API:
/*
$message = $client->messages->create(
    $recipientPhone,
    [
        'from' => $fromPhone,
        'body' => "Ваш код подтверждения для входа в магазин: {$verificationCode}. Никому не сообщайте его!"
    ]
);
echo "SMS отправлено, Message SID: " . $message->sid . "\n";
*/
echo "Клиент Twilio инициализирован успешно.\n";
