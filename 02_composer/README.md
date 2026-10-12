# Зависимости проекта (composer)

| № | Задача | Пакет |
| --- | --- | --- |
| 1 | БД для хранения данных | `doctrine/dbal` (+ `ext-pdo`) |
| 2 | Кеш в памяти для тяжёлых запросов к БД | `symfony/cache` + `predis/predis` (Redis) |
| 3 | XLS-отчёты | `phpoffice/phpspreadsheet` |
| 4 | PDF-документы | `mpdf/mpdf` (нормально работает с кириллицей) |
| 5 | SMS-сообщения для верификации | `twilio/sdk` |
| 6 | E-mail уведомления и рассылки | `symfony/mailer` |
| 7 | AWS S3 для статики | `league/flysystem-aws-s3-v3` (тянет `aws/aws-sdk-php`) |
| 8 | Расчёт доставки (Почта России) | `lapaygroup/russianpost` |
| 9 | Авторизация через соцсети | `hybridauth/hybridauth` (VK, Яндекс, Google и др.) |
| 10 | Регулярная выгрузка в Яндекс.Маркет | `bukashk0zzz/yml-generator` (YML-фид, выгрузка через cron) |
| 11 | Онлайн-оплата | `yoomoney/yookassa-sdk-php` |
| 12 | Тестирование | `phpunit/phpunit` (require-dev) |

Расширения `ext-redis` и `ext-apcu` не обязательны, поэтому закинул их в `suggest` (с ними кеш просто будет быстрее). PHPUnit убрал в `require-dev`, чтобы тестовые библиотеки не лезли на прод при обычной установке.  
Папку `vendor/` в гит не коммитим (добавил в `.gitignore`), а вот `composer.lock` оставляем, чтобы версии библиотек ни у кого случайно не разъехались.

**Установка:** `composer install`  
**Запуск тестов:** `composer test`
