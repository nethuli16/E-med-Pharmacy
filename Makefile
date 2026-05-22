SHELL := /bin/bash
PHP ?= php
HOST ?= localhost
PORT ?= 8000

.PHONY: help setup serve lint up down restart logs shell db-shell clean

help:
	@echo "MediTrust Pharmacy - available commands"
	@echo "  make setup      Create .env from .env.example if missing"
	@echo "  make serve      Run locally with PHP built-in server at http://$(HOST):$(PORT)"
	@echo "  make lint       Check PHP syntax"
	@echo "  make up         Start Docker containers"
	@echo "  make down       Stop Docker containers"
	@echo "  make restart    Restart Docker containers"
	@echo "  make logs       Follow application logs"
	@echo "  make shell      Open shell inside app container"
	@echo "  make db-shell   Open MariaDB shell inside db container"

setup:
	@if [ ! -f .env ]; then cp .env.example .env; echo "Created .env"; else echo ".env already exists"; fi

serve: setup
	$(PHP) -S $(HOST):$(PORT) -t public

lint:
	@find public -name "*.php" -print0 | xargs -0 -n1 $(PHP) -l

up:
	docker compose up --build -d

down:
	docker compose down

restart: down up

logs:
	docker compose logs -f app

shell:
	docker compose exec app bash

db-shell:
	docker compose exec db mariadb -u emed_user -pemed_password e_med

clean:
	@find public/uploads -type f ! -name ".gitkeep" -delete || true
	@find public/admin/uploads -type f ! -name ".gitkeep" -delete || true
