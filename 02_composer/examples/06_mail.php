<?php

/**
 * Пункт 6 ТЗ: Отправка E-mail-уведомлений и рассылок для пользователей
 * Пакет: symfony/mailer
 */

require_once __DIR__ . '/../vendor/autoload.php';

use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Address;

// Настройка SMTP-транспорта
$dsn = 'smtp://user:secret@smtp.mailtrap.io:2525';
$transport = Transport::fromDsn($dsn);
$mailer = new Mailer($transport);

// Формирование HTML-письма с уведомлением
$email = (new Email())
    ->from(new Address('no-reply@shop.example.com', 'Интернет-Магазин'))
    ->to('customer@example.com')
    ->subject('Ваш заказ № 2026-108 успешно оплачен!')
    ->text("Здравствуйте! Ваш заказ передан на сборку на складе.")
    ->html('
        <h2>Благодарим за покупку!</h2>
        <p>Ваш заказ <strong>№ 2026-108</strong> успешно подтвержден и передан в службу доставки.</p>
        <p>Вы можете отслеживать статус заказа в личном кабинете.</p>
    ');

// $mailer->send($email);
echo "Компонент Symfony Mailer настроен и готов к отправке писем и рассылок.\n";
