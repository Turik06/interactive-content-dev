<?php

/**
 * Пункт 7 ТЗ: Облачное хранилище AWS S3 для статичных файлов
 * Пакет: league/flysystem-aws-s3-v3
 */

require_once __DIR__ . '/../vendor/autoload.php';

use Aws\S3\S3Client;
use League\Flysystem\AwsS3V3\AwsS3V3Adapter;
use League\Flysystem\Filesystem;

// Инициализация официального AWS S3 клиента
$s3Client = new S3Client([
    'credentials' => [
        'key'    => 'YOUR_AWS_ACCESS_KEY_ID',
        'secret' => 'YOUR_AWS_SECRET_ACCESS_KEY',
    ],
    'region'  => 'eu-central-1',
    'version' => 'latest',
]);

$bucketName = 'shop-static-assets-2026';

// Создание адаптера Flysystem для S3
$adapter = new AwsS3V3Adapter($s3Client, $bucketName, 'uploads');
$filesystem = new Filesystem($adapter);

// Загрузка статичного файла (изображения товара) в S3:
// $filesystem->write('products/phone_alpha_main.jpg', file_get_contents('/path/to/local/image.jpg'));

// Чтение или проверка существования файла
// $exists = $filesystem->fileExists('products/phone_alpha_main.jpg');

echo "Файловая система Flysystem с адаптером AWS S3 v3 успешно сконфигурирована.\n";
