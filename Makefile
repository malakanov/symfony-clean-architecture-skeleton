.PHONY        : help

help: ## Outputs this help screen
	@grep -E '(^[a-zA-Z0-9\./_-]+:.*?##.*$$)|(^##)' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}{printf "\033[32m%-30s\033[0m %s\n", $$1, $$2}' | sed -e 's/\[32m##/[33m/'

build: ## Builds the Docker images
	docker compose build --pull 

up: ## Start the docker containers in detached mode (no logs)
	docker compose up --detach

init: build up db-dev db-test create-admin create-admin-token ## Build and start the containers

down: ## Stop the docker containers and remove volumes
	docker compose down --remove-orphans

logs: ## Show live logs
	docker compose logs --tail=0 --follow

bash: ## Connect to the FrankenPHP container via bash
	docker compose exec php bash
	
clear-cache: ## Clear the cache
	docker compose exec php bin/console cache:clear

test: ## Start tests with phpunit, pass the parameter "c=" to add options to phpunit, example: make test c="--group e2e --stop-on-failure"
	docker compose exec -e APP_ENV=test php bin/console cache:clear --env=test
	docker compose exec php bin/phpunit

test-file: ## Start test file with phpunit, pass the the test file name, example: make test-file tests/Domain/ApiToken/RoleEnumCollectionTest.php
	docker compose exec php bin/phpunit --testdox $(filter-out $@,$(MAKECMDGOALS))

db-migrate: ## Execute a migration to a specified version or the latest available version.
	docker compose exec php bin/console doctrine:migrations:migrate --no-interaction

db-dev: ## Reset the dev database and update the schema
	docker compose exec -e APP_ENV=dev php bin/console doctrine:database:drop --force --if-exists
	docker compose exec -e APP_ENV=dev php bin/console doctrine:database:create
	docker compose exec -e APP_ENV=dev php bin/console doctrine:migrations:migrate --no-interaction

db-test: ## Reset the test database and update the schema
	docker compose exec -e APP_ENV=test php bin/console doctrine:database:drop --force --if-exists
	docker compose exec -e APP_ENV=test php bin/console doctrine:database:create
	docker compose exec -e APP_ENV=test php bin/console doctrine:migrations:migrate --no-interaction

create-admin: ## Create a user with the specified email and password
	docker compose exec php bin/console app:create-user admin@example.com secret ROLE_ADMIN

create-admin-token: ## Create an admin token
	docker compose exec php bin/console app:create-api-user-token admin bd6dc17000108214bc764948efaab6c1190c1b812012562681cd94e923c3a1d6

consume: ## Consume messages
	docker compose exec php bin/console messenger:consume async -vv

cs: ## Check PHP code style
	docker compose exec php vendor/bin/php-cs-fixer fix --dry-run --diff

cs-fix: ## Fix PHP code style
	docker compose exec php vendor/bin/php-cs-fixer fix

rector: ## Check code with Rector (dry-run)
	docker compose exec php vendor/bin/rector process --dry-run

rector-fix: ## Fix code with Rector
	docker compose exec php vendor/bin/rector process

stan: ## Run PHPStan static analysis
	docker compose exec php vendor/bin/phpstan analyse --configuration=phpstan.dist.neon --memory-limit=512M


deptrac: ## Run Deptrac architecture analysis
	docker compose exec php vendor/bin/deptrac analyse


deptrac-debug: ## Debug layer assignments
	docker compose exec php vendor/bin/deptrac debug:layer Domain
	docker compose exec php vendor/bin/deptrac debug:layer Application
	docker compose exec php vendor/bin/deptrac debug:layer Infrastructure
	docker compose exec php vendor/bin/deptrac debug:unassigned

mr:
	make rector-fix && make stan && make cs-fix && make deptrac
