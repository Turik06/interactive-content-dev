# Задание: Собрать проект на Composer

Проект демонстрирует профессиональную организацию зависимостей интернет-магазина с использованием пакетного менеджера **Composer** в PHP.

## Структура каталога

```text
02_composer/
├── composer.json           # Описание проекта и 12 зависимостей
├── explanatory_note.md     # Подробная пояснительная записка
├── README.md               # Руководство и описание проекта
├── .gitignore              # Исключение vendor/ и временных файлов
├── phpunit.xml             # Конфигурация для запуска PHPUnit
├── src/                    # Исходные сервисы приложения (PSR-4 App\)
│   ├── Cache/
│   ├── Database/
│   └── Payment/
├── examples/               # Примеры использования библиотек из ТЗ
│   ├── 01_database.php
│   ├── 02_cache.php
│   ├── 03_excel.php
│   ├── 04_pdf.php
│   ├── 05_sms.php
│   ├── 06_mail.php
│   ├── 07_s3.php
│   ├── 08_delivery.php
│   ├── 09_social_auth.php
│   ├── 10_yandex_market.php
│   └── 11_payment.php
└── tests/                  # Модульные тесты (PHPUnit)
    └── OrderServiceTest.php
```

## Сводная таблица зависимостей (12 пунктов ТЗ)

| № | Пункт ТЗ | Пакет | Описание |
|---|----------|-------|----------|
| 1 | БД для хранения данных | `doctrine/dbal` (+ `ext-pdo`) | Query Builder, типизация, абстракция над СУБД |
| 2 | Кеш в памяти | `symfony/cache` + `predis/predis` | PSR-6 / PSR-16 кэширование (Redis / APCu) |
| 3 | XLS-отчеты | `phpoffice/phpspreadsheet` | Экспорт и стилизация отчетов в XLSX/XLS |
| 4 | PDF-документы | `mpdf/mpdf` | Генерация документов из HTML с нативной кириллицей |
| 5 | SMS для верификации | `twilio/sdk` | Отправка одноразовых кодов (OTP / 2FA) |
| 6 | E-mail и рассылки | `symfony/mailer` | Отправка писем, шаблоны, очереди и вложения |
| 7 | Облако AWS S3 | `league/flysystem-aws-s3-v3` | Абстракция хранения статики и изображений товаров |
| 8 | Служба доставки | `lapaygroup/russianpost` | Расчет тарифов и сроков доставки Почты России |
| 9 | Социальные сети (OAuth) | `hybridauth/hybridauth` | Авторизация через VK, Yandex, Google |
| 10 | Яндекс.Маркет | `bukashk0zzz/yml-generator` | Потоковая генерация YML-фида по расписанию |
| 11 | Онлайн-оплата | `yoomoney/yookassa-sdk-php` | Прием платежей ЮKassa (карты, СБП, 54-ФЗ) |
| 12 | Тестирование | `phpunit/phpunit` | Юнит-тестирование (в `require-dev`) |

## Установка и запуск

1. **Проверка валидности конфигурации:**
   ```bash
   composer validate --strict
   ```

2. **Установка зависимостей проекта:**
   ```bash
   composer install
   ```

3. **Запуск тестов:**
   ```bash
   composer test
   ```
