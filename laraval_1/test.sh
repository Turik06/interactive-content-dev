#!/bin/bash
# Запуск тестов проекта
cd "$(dirname "$0")"

podman run --rm -v "$(pwd):/app:z" -w /app composer:latest php artisan test "$@"
