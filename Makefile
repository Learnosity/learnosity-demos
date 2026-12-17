PHP=php
PORT=8080

# PHP version for lint and tests; they run in a php:<version>-cli container
# unless LRN_DEMOS_NO_DOCKER is set, in which case the local php is used
PHP_VERSION ?= 8.3
DOCKER := $(if $(LRN_DEMOS_NO_DOCKER),,$(shell command -v docker))
PHP_IMAGE = learnosity-demos-php:$(PHP_VERSION)
ifneq ($(DOCKER),)
RUN_PHP = $(DOCKER) run --rm -v "$(CURDIR)":/app -w /app $(PHP_IMAGE)
PHP_IMAGE_DEP = php-image
endif

.PHONY: php-image lint test test-xhr test-pages

all: run-php

php-image:
	$(DOCKER) build --build-arg PHP_VERSION=$(PHP_VERSION) -t $(PHP_IMAGE) docker/php-cli

test: test-xhr test-pages

test-xhr: $(PHP_IMAGE_DEP)
	# smoke test for the analytics xhr proxy (no network needed)
	$(RUN_PHP) bash tests/smoke/xhr_smoke_test.sh

test-pages: $(PHP_IMAGE_DEP)
	# smoke test that every demo page loads without PHP errors or deprecations (no network needed)
	$(RUN_PHP) bash tests/smoke/pages_smoke_test.sh

lint: $(PHP_IMAGE_DEP)
	# check for php syntax errors
	$(RUN_PHP) sh -c "find src www -type f -name '*.php' -print0 | xargs -0 -n1 php -l"

all: run-composer
	@echo "Environment ready; you can now start the demos with"
	@echo "	   make run-php"

get-composer: composer.phar
composer.phar:
	${PHP} get-composer.php

run-composer: composer.phar
	./composer.phar --no-interaction install

run-php: run-composer
	php -S localhost:${PORT} --docroot www

run-vagrant:
	vagrant up

stop-vagrant:
	vagrant halt

update-assets:
	npm install
	./node_modules/.bin/gulp

clean:
	rm -rf vendor/
	rm -f composer.phar
	rm -rf node_modules
	$(if $(DOCKER),-$(DOCKER) image rm $(PHP_IMAGE))

devbuild: run-composer
prodbuild: run-composer
build-clean: clean
