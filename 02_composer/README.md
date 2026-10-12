# Задание: Управление зависимостями в PHP (Composer)

Проект представляет собой синтез лучших решений из двух референсных репозиториев:
1. [asutenshi/interactive_content](https://github.com/asutenshi/interactive_content) (монолитный Laravel-стек и анализ конфликтов версий).
2. [Dest1n640/InteractiveScenarioToolkit](https://github.com/Dest1n640/InteractiveScenarioToolkit/tree/main/02_composer) (модульный PSR-компонентный стек, актуальный API Почты России и нативная поддержка кириллицы в PDF).

Проект закрывает **все 12 пунктов ТЗ** и снабжен практическими примерами использования библиотек, тестами и CLI-раннером.

---

## Архитектурные решения («Конфетка»)

1. **Доставка без банкротов:** В отличие от использования `PickPoint` (сервис закрылся и обанкротился в 2023 году) и сломанного `appwilio` (конфликт Guzzle 6), внедрен современный SDK **`lapaygroup/russianpost`**, поддерживающий актуальный тарификатор Почты России и PHP 8+.
2. **Кириллица в PDF из коробки:** Вместо `dompdf` (где русские буквы ломаются без предварительной установки шрифтов) выбран **`mpdf/mpdf`**, безупречно работающий с UTF-8 и русским языком.
3. **Единый OAuth для соцсетей:** Вместо установки 3 отдельных пакетов для Laravel Socialite используется **`hybridauth/hybridauth`**, поддерживающий ВКонтакте, Яндекс, Google и Telegram в едином интерфейсе.
4. **Кеш без C-расширений:** Связка **`symfony/cache` + `predis/predis`** обеспечивает работу Redis на чистом PHP в любом контейнере, а нативный драйвер `ext-redis` вынесен в секцию `suggest`.
5. **Две конфигурации:**
   - [`composer.json`](composer.json) — основной модульный PSR-стек.
   - [`composer.laravel.json`](composer.laravel.json) — альтернативная конфигурация на базе Laravel Framework.

---

## Структура проекта

```text
02_composer/
├── composer.json               # Основной набор зависимостей (PSR-компоненты)
├── composer.laravel.json       # Альтернативный набор (Laravel-стек)
├── explanatory_note.md         # Подробная пояснительная записка со сравнением
├── README.md                   # Руководство и описание проекта
├── demo.php                    # CLI-демонстрация проекта и проверка окружения
├── phpunit.xml                 # Конфигурация для запуска PHPUnit
├── .gitignore                  # Исключение каталога vendor/ и кеша
├── src/                        # Исходные сервисы приложения (PSR-4 App\)
│   ├── Cache/CacheService.php
│   ├── Database/DatabaseManager.php
│   └── Order/OrderService.php
├── examples/                   # Примеры использования библиотек из ТЗ
│   ├── 01_database.php         # Doctrine DBAL QueryBuilder
│   ├── 02_cache.php            # Symfony Cache + Redis
│   ├── 03_excel.php            # PhpSpreadsheet
│   ├── 04_pdf.php              # mPDF
│   ├── 05_sms.php              # Twilio SDK
│   ├── 06_mail.php             # Symfony Mailer
│   ├── 07_s3.php               # Flysystem AWS S3
│   ├── 08_delivery.php         # LapayGroup RussianPost
│   ├── 09_social_auth.php      # Hybridauth (VK, Yandex)
│   ├── 10_yandex_market.php    # Bukashk0zzz YML Generator
│   └── 11_payment.php          # YooKassa SDK (54-ФЗ)
└── tests/                      # Модульные тесты (PHPUnit)
    └── OrderServiceTest.php
```

---

## Проверка и запуск

1. **Проверка валидности обоих конфигурационных файлов:**
   ```bash
   composer validate --strict
   composer validate --strict composer.laravel.json
   ```

2. **Запуск CLI-демонстрации:**
   ```bash
   php demo.php
   ```

3. **Запуск тестов:**
   ```bash
   composer test
   ```
