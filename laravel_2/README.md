# Запуск проекта

Запуск через Docker:
```bash
docker compose up -d
```

Накатить миграции и тестовые данные:
```bash
php artisan migrate --seed
```

Либо запуск через Make или Artisan:
```bash
make run
# или
php artisan serve
```

Приложение доступно по адресу: [http://localhost:8000](http://localhost:8000).
