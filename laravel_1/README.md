# Запуск проекта

Запуск сервера через Make:
```bash
make run
```

Либо стандартной командой Artisan (из папки `laravel_1`):
```bash
php artisan serve
```

Либо через Docker Compose (PHP-FPM + Nginx + MySQL):
```bash
docker compose up -d
```

Приложение доступно по адресу: [http://localhost:8000](http://localhost:8000).
