.PHONY: run-php-8.1
run-php-8.1:
	docker compose run --remove-orphans php-8.1 sh

.PHONY: run-php-8.2
run-php-8.2:
	docker compose run --remove-orphans php-8.2 sh

.PHONY: run-php-8.3
run-php-8.3:
	docker compose run --remove-orphans php-8.3 sh

.PHONY: run-php-8.4
run-php-8.4:
	docker compose run --remove-orphans php-8.4 sh

.PHONY: run-php-8.5
run-php-8.5:
	docker compose run --remove-orphans php-8.5 sh

.PHONY: run-php-8.6
run-php-8.6:
	docker compose run --remove-orphans php-8.6 sh
