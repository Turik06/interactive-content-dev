.PHONY: run test help

help:
	@echo "Доступные команды:"
	@echo "  make run  - Запустить локальный сервер Laravel (http://localhost:8000)"
	@echo "  make test - Запустить тесты проекта"

run:
	podman run --rm -it -p 8000:8000 -v "$$(pwd):/app:z" -w /app composer:latest php artisan serve --host=0.0.0.0 --port=8000

test:
	podman run --rm -v "$$(pwd):/app:z" -w /app composer:latest php artisan test
