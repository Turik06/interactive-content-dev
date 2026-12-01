# Запуск проекта

Запуск через Docker:
```bash
docker compose up -d
```

Миграции и тестовые данные:
```bash
php artisan migrate --seed
```

Локальный запуск:
```bash
php artisan serve
```

Планировщик автопубликации:
```bash
php artisan schedule:work
# или вручную
php artisan posts:publish
```

Приложение доступно по адресу: [http://localhost:8000](http://localhost:8000).
