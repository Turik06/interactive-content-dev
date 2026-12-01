.PHONY: run

run:
	podman run --rm -it -p 8000:8000 -v "$$(pwd):/app:z" -w /app composer:latest php artisan serve --host=0.0.0.0 --port=8000
