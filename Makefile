CONTAINER_NAME=php-fpm

.PHONY: build
build:
	docker-compose build

.PHONY: up
up:
	docker-compose up -d

.PHONY: down
down:
	docker-compose down

.PHONY: ps
ps:
	docker-compose ps

.PHONY: bash
bash:
	docker-compose exec -it $(CONTAINER_NAME) bash

.PHONY: migrate
migrate:
	docker compose exec $(CONTAINER_NAME) php artisan migrate

rabbitmq-consume:
	docker compose exec -it $(CONTAINER_NAME) php artisan rabbitmq:consume

.PHONY: restart
restart:
	docker-compose down && docker-compose build && docker-compose up -d
