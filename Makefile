.DEFAULT_GOAL := help
.PHONY: help test test-coverage test-coverage-open test-mutant phpmd phpmd-tests phpcs phpcs-fix phpstan quality dump

PHPUNIT   := vendor/bin/phpunit
PHPSTAN   := vendor/bin/phpstan
PHPMD     := vendor/bin/phpmd
PHPCS     := vendor/bin/phpcs
PHPCBF    := vendor/bin/phpcbf
INFECTION := vendor/bin/infection
COVERAGE  := build/coverage

help: ## Show this help
	@awk 'BEGIN {FS = ":.*?## "} /^[a-zA-Z_-]+:.*?## / {printf "  \033[36m%-20s\033[0m %s\n", $$1, $$2}' $(MAKEFILE_LIST)

test: ## Run unit tests
	$(PHPUNIT)

test-coverage: ## Run unit tests with HTML coverage report
	XDEBUG_MODE=coverage $(PHPUNIT) --coverage-html $(COVERAGE)
	@echo "Coverage report: $(COVERAGE)/index.html"

test-coverage-open: test-coverage ## Run coverage and open the report
	@FILE=$(COVERAGE)/index.html; \
	if grep -qi microsoft /proc/version 2>/dev/null; then \
		if command -v wslview >/dev/null 2>&1; then \
			wslview "$$FILE"; \
		elif command -v explorer.exe >/dev/null 2>&1; then \
			explorer.exe "$$(wslpath -w "$$FILE")" || true; \
		else \
			echo "No Windows opener found. Report at: $$FILE" >&2; \
		fi; \
	elif command -v xdg-open >/dev/null 2>&1; then \
		xdg-open "$$FILE"; \
	elif command -v open >/dev/null 2>&1; then \
		open "$$FILE"; \
	else \
		echo "No opener found. Report at: $$FILE" >&2; \
	fi

test-mutant: ## Run mutation tests (Infection)
	$(INFECTION)

phpmd: ## Run PHP Mess Detector on src
	$(PHPMD) src ansi phpmdRules.xml

phpmd-tests: ## Run PHP Mess Detector on tests
	$(PHPMD) tests ansi phpmdRulesTests.xml

phpcs: ## Run PHP Code Sniffer
	$(PHPCS) -s -p --cache=build/cache/phpcs_cache --no-colors src tests

phpcs-fix: ## Auto-fix style issues (phpcbf)
	$(PHPCBF) --cache=build/cache/phpcs_cache src tests

phpstan: ## Run PHPStan static analyzer
	XDEBUG_MODE=off $(PHPSTAN) analyze -c phpstan.neon

quality: phpmd phpcs phpstan ## Run all code-quality checks

dump: ## composer dump-autoload
	composer dump-autoload
