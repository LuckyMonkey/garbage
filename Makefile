SHELL := /bin/sh

.PHONY: up down logs ps health build

up:
	docker compose up --build -d

down:
	docker compose down

logs:
	docker compose logs -f --tail=100

ps:
	docker compose ps

build:
	docker compose build

health:
	sh ./scripts/healthcheck.sh
