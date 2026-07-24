.PHONY: help install run dev test lint clean docker-build docker-up docker-down

help:
	@echo "Ofijan Intelligence Engine Commands:"
	@echo "  make install     - Install Python dependencies"
	@echo "  make run         - Run FastAPI server"
	@echo "  make dev         - Run with hot reload"
	@echo "  make worker      - Start Celery worker"
	@echo "  make beat        - Start Celery beat scheduler"
	@echo "  make test        - Run tests"
	@echo "  make docker-build - Build Docker images"
	@echo "  make docker-up   - Start all Docker services"
	@echo "  make docker-down - Stop all Docker services"

install:
	pip install -r requirements.txt
	playwright install chromium

run:
	uvicorn app.main:app --host 0.0.0.0 --port 8000

dev:
	uvicorn app.main:app --host 0.0.0.0 --port 8000 --reload

worker:
	celery -A app.celery_app worker --loglevel=info --concurrency=4

beat:
	celery -A app.celery_app beat --loglevel=info

flower:
	celery -A app.celery_app flower --port=5555

test:
	pytest tests/ -v

docker-build:
	docker-compose -f docker/docker-compose.yml build

docker-up:
	docker-compose -f docker/docker-compose.yml up -d

docker-down:
	docker-compose -f docker/docker-compose.yml down

clean:
	find . -type d -name __pycache__ -exec rm -rf {} + 2>/dev/null || true
	find . -type f -name "*.pyc" -delete
	rm -rf .pytest_cache
