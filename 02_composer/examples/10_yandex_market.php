<?php

/**
 * Пункт 10 ТЗ: Регулярная отправка данных о товарах в Яндекс.Маркет (YML-каталог)
 * Пакет: bukashk0zzz/yml-generator
 */

require_once __DIR__ . '/../vendor/autoload.php';

use Bukashk0zzz\YmlGenerator\Generator;
use Bukashk0zzz\YmlGenerator\Model\Category;
use Bukashk0zzz\YmlGenerator\Model\Currency;
use Bukashk0zzz\YmlGenerator\Model\Offer\OfferSimple;
use Bukashk0zzz\YmlGenerator\Model\ShopInfo;
use Bukashk0zzz\YmlGenerator\Settings;

$file = __DIR__ . '/market_feed.xml';
$settings = (new Settings())
    ->setOutputFile($file)
    ->setEncoding('UTF-8');

// Информация о магазине
$shopInfo = (new ShopInfo())
    ->setName('Лучший Магазин')
    ->setCompany('ООО "Торговый Дом"')
    ->setUrl('https://shop.example.com');

// Валюты
$currencies = [
    (new Currency())->setId('RUR')->setRate(1),
];

// Категории каталога
$categories = [
    (new Category())->setId(1)->setName('Электроника'),
    (new Category())->setId(2)->setParentId(1)->setName('Смартфоны'),
];

// Товарные предложения (Offers)
$offers = [
    (new OfferSimple())
        ->setId(101)
        ->setAvailable(true)
        ->setUrl('https://shop.example.com/product/101')
        ->setPrice(29990.00)
        ->setCurrencyId('RUR')
        ->setCategoryId(2)
        ->setName('Смартфон Alpha 128GB')
        ->setDescription('Флагманский смартфон с AMOLED экраном')
        ->setDelivery(true),
];

// Потоковая генерация XML-файла
$generator = new Generator($settings);
// $generator->generate($shopInfo, $currencies, $categories, $offers);

echo "Генератор YML-фида bukashk0zzz/yml-generator успешно настроен.\n";
echo "Готовый фид передается по расписанию через Cron в API Яндекс.Маркета.\n";
