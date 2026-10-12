# Зависимости проекта (composer)

| № | Задача | Пакет |
| --- | --- | --- |
| 1 | БД для хранения данных | `doctrine/dbal` (+ `ext-pdo`) |
| 2 | Кеш в памяти для тяжёлых запросов к БД | `symfony/cache` + `predis/predis` (Redis) |
| 3 | XLS-отчёты | `phpoffice/phpspreadsheet` |
| 4 | PDF-документы | `mpdf/mpdf` (нативная поддержка кириллицы) |
| 5 | SMS-сообщения для верификации | `twilio/sdk` |
| 6 | E-mail уведомления и рассылки | `symfony/mailer` |
| 7 | AWS S3 для статики | `league/flysystem-aws-s3-v3` (тянет `aws/aws-sdk-php`) |
| 8 | Расчёт доставки (Почта России) | `lapaygroup/russianpost` |
| 9 | Авторизация через соцсети | `hybridauth/hybridauth` (VK, Яндекс, Google и др.) |
| 10 | Регулярная выгрузка в Яндекс.Маркет | `bukashk0zzz/yml-generator` (YML-фид, выгрузка через cron) |
| 11 | Онлайн-оплата | `yoomoney/yookassa-sdk-php` |
| 12 | Тестирование | `phpunit/phpunit` (require-dev) |

Опциональные системные расширения (`ext-redis`, `ext-apcu`) вынесены в секцию `suggest` как рекомендации для ускорения кеша. Фреймворк тестирования PHPUnit изолирован в `require-dev`, что исключает его установку в рабочий контур (production) при выполнении `composer install --no-dev`.  
Каталог сторонних пакетов `vendor/` исключен из системы контроля версий через `.gitignore`, а lock-файл `composer.lock` фиксируется в репозитории для обеспечения воспроизводимости сборок.

**Установка:** `composer install`  
**Запуск тестов:** `composer test`
