# Мои заметки

Заметки на Vue и Bootstrap. Основная версия хранит заметки в браузере. Бонусная использует SQLite.

## Запуск

Команду запусти из корня проекта.

```bash
python3 -m http.server 8000 --bind 127.0.0.1 --directory js-app
```

Открой http://localhost:8000.

## Бонус

Нужны PHP 8.4.1 или новее с `pdo_sqlite` и Composer.

```bash
cd laravel_3
composer install
test -f .env || (cp .env.example .env && php artisan key:generate)
touch database/notes.sqlite
export DB_CONNECTION=sqlite DB_DATABASE="$PWD/database/notes.sqlite"
php artisan migrate
php artisan serve --port=8001 --no-reload
```

Открой http://localhost:8001/notes.
