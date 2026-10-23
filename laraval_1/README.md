# Домашнее задание: Laravel: Начало

* **Дисциплина:** Технологии создания и отладки сценариев интерактивного контента
* **Преподаватель:** Шабалин
* **Тема:** Создание основы веб-приложения на фреймворке Laravel

---

## Описание выполненной работы

В проекте выполнены все пункты технического задания:

1. **Создание проекта:**
   * Проект развернут на фреймворке Laravel через Composer в директории `laraval_1`.

2. **Базовые настройки:**
   * Сгенерирован секретный ключ шифрования `APP_KEY`.
   * Установлен часовой пояс: `'timezone' => 'Europe/Moscow'`.
   * Настроена русская локализация: `'locale' => 'ru'`, `'fallback_locale' => 'ru'`.
   * Режим отладки включен: `APP_DEBUG=true`.

3. **Маршруты (Routing):**
   * Все маршруты зарегистрированы в файле `routes/web.php`:
     * `GET /` — Главная страница (`home`).
     * `GET /about` — Страница «О проекте» (`about`).
     * `GET /feedback` — Страница с формой обратной связи (`feedback.create`).
     * `POST /feedback` — Обработка данных формы, валидация и сохранение (`feedback.store`).
     * `GET /feedback/list` — Страница со сводной таблицей сохраненных записей (`feedback.index`).

4. **Контроллеры:**
   * `app/Http/Controllers/PageController.php`: отображение информационных страниц (`home`, `about`).
   * `app/Http/Controllers/FeedbackController.php`:
     * `create()` — вывод формы;
     * `store(Request $request)` — валидация полей, генерация уникального имени файла и сохранение в формате JSON, редирект с flash-сообщением;
     * `index()` — чтение всех JSON-файлов из директории хранения и передача массива в представление.

5. **Представления (Views) и Blade-шаблоны:**
   * `resources/views/layouts/app.blade.php` — единый базовый лейаут с подключением CSS.
   * `resources/views/partials/header.blade.php` — вставка шапки с логотипом и активным меню навигации.
   * `resources/views/partials/footer.blade.php` — вставка подвала страницы.
   * `resources/views/home.blade.php` и `about.blade.php` — расширения базового лейаута (`@extends`, `@section`).
   * Простые, понятные и аккуратные стили оформления в `public/css/style.css`.

6. **Форма, валидация и сохранение в JSON:**
   * Форма защищена директивой `@csrf`.
   * Серверная валидация обязательных полей (`name`, `email`, `topic`, `message`) с понятными русскоязычными сообщениями об ошибках.
   * Вывод ошибок валидации как под конкретными полями (`@error`), так и общим списком.
   * Сохранение каждой отправки в отдельный файл с уникальным именем (например, `feedback_20261023_091500_653abc123.json`) в хранилище `storage/app/private/feedback/`.
   * После сохранения выполняется редирект с flash-сообщением (`session('success')`).

7. **Таблица сохраненных данных:**
   * Страница `GET /feedback/list` (`resources/views/feedback/index.blade.php`) считывает все сохраненные JSON-файлы и отображает записи в виде понятной таблицы.
   * Предусмотрено аккуратное сообщение, если записей еще нет.

---

## Структура ключевых файлов проекта

```text
laraval_1/
├── app/Http/Controllers/
│   ├── PageController.php          # Контроллер статических страниц
│   └── FeedbackController.php      # Контроллер формы и вывода JSON-данных
├── config/
│   └── app.php                     # Настройки timezone, locale, debug
├── public/css/
│   └── style.css                   # Базовые стили приложения
├── resources/views/
│   ├── layouts/
│   │   └── app.blade.php           # Базовый макет
│   ├── partials/
│   │   ├── header.blade.php        # Вставка хедера (логотип + меню)
│   │   └── footer.blade.php        # Вставка футера
│   ├── home.blade.php              # Главная страница
│   ├── about.blade.php             # Страница «О проекте»
│   └── feedback/
│       ├── create.blade.php        # Страница с формой обратной связи
│       └── index.blade.php         # Страница со сводной таблицей записей
├── routes/
│   └── web.php                     # Регистрация GET и POST маршрутов
├── tests/Feature/
│   └── HomeworkRoutesTest.php      # Автоматические тесты функционала
├── .env                            # Конфигурация окружения
└── README.md                       # Описание задания
```

---

## Запуск приложения

### Вариант 1. Локально через PHP
```bash
cd laraval_1
php artisan serve
```
Приложение станет доступно по адресу: [http://localhost:8000](http://localhost:8000).

### Вариант 2. Через Podman / Docker
```bash
podman run --rm -it -p 8000:8000 -v $(pwd):/app:z -w /app composer:latest php artisan serve --host=0.0.0.0 --port=8000
```

---

## Запуск тестов

Для проверки работоспособности всех роутов, валидации и сохранения JSON выполните:
```bash
php artisan test
```
Все 8 тестов (22 проверки) успешно проходят.
