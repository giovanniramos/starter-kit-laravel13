.PHONY: up down build logs shell create-laravel artisan migrate seed fresh docs model controller request resource composer npm test lint fix check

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
	docker compose exec app php artisan ide-helper:models -W --reset

seed:
	docker compose exec app php artisan migrate --seed
	docker compose exec app php artisan ide-helper:models -W --reset

fresh:
	docker compose exec app php artisan migrate:fresh --seed
	docker compose exec app php artisan ide-helper:models -W --reset

docs:
	docker compose exec app php artisan ide-helper:generate
	docker compose exec app php artisan ide-helper:models -W --reset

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

lint:
	docker compose exec app composer lint

fix:
	docker compose exec app composer fix

check: lint test

%:
	@:
