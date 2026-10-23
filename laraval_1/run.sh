#!/bin/bash
# Простой скрипт для запуска сервера Laravel
cd "$(dirname "$0")"

echo "Запуск Laravel сервера на http://localhost:8000 ..."
echo "Для остановки нажмите Ctrl+C"

podman run --rm -it -p 8000:8000 -v "$(pwd):/app:z" -w /app composer:latest php artisan serve --host=0.0.0.0 --port=8000
