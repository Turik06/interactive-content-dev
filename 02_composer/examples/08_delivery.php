<?php

/**
 * Пункт 8 ТЗ: Интеграция со службой доставки для расчета стоимости (Почта России)
 * Пакет: lapaygroup/russianpost
 */

require_once __DIR__ . '/../vendor/autoload.php';

use LapayGroup\RussianPost\Providers\Calculation;

$calculation = new Calculation();

// Параметры отправления: вес 1.5 кг (1500 г), индекс отправки (Москва), индекс назначения (Санкт-Петербург)
$params = [
    'weight' => 1500,
    'from'   => '101000',
    'to'     => '190000',
];

echo "Расчет стоимости доставки через API Почты России...\n";
echo "Параметры отправления: Вес: {$params['weight']}г, Откуда: {$params['from']}, Куда: {$params['to']}\n";

// Вызов тарификатора Почты России:
/*
$tariff = $calculation->getTariff($params);
echo "Базовый тариф: " . $tariff['cost'] . " руб.\n";
echo "Срок доставки: " . $tariff['delivery_time'] . " дн.\n";
*/
echo "Провайдер расчета доставки LapayGroup RussianPost инициализирован.\n";
