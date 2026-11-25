.PHONY: up down build logs shell create-laravel artisan migrate seed fresh model controller request resource composer npm test

up:
	docker compose up -d

down:
	docker compose down

build:
	docker compose up -d --build

logs:
	docker compose logs -f

shell:
	docker compose exec app bash

create-laravel:
	docker compose exec app composer create-project laravel/laravel .

artisan:
	docker compose exec app php artisan $(filter-out $@,$(MAKECMDGOALS))

migrate:
	docker compose exec app php artisan migrate

seed:
	docker compose exec app php artisan migrate --seed

fresh:
	docker compose exec app php artisan migrate:fresh --seed

model:
	docker compose exec app php artisan make:model $(filter-out $@,$(MAKECMDGOALS)) -mfs

controller:
	docker compose exec app php artisan make:controller $(filter-out $@,$(MAKECMDGOALS))Controller --api

request:
	docker compose exec app php artisan make:request $(filter-out $@,$(MAKECMDGOALS))Request

resource:
	docker compose exec app php artisan make:resource $(filter-out $@,$(MAKECMDGOALS))Resource

composer:
	docker compose exec app composer $(filter-out $@,$(MAKECMDGOALS))

npm:
	docker compose exec node npm $(filter-out $@,$(MAKECMDGOALS))

test:
	docker compose exec app php artisan test

%:
	@:
