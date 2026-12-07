# AGENTS.md

Guide for AI agents working on this project.

## Project

Eris is a PHP library for property-based testing, integrating with PHPUnit.

## Repository Layout

- `src/` — library source code (PSR-4 namespace `Eris\`)
- `test/` — unit and end-to-end tests (shares the `Eris\` namespace)
- `examples/` — example test cases demonstrating library usage
- `docs/` — documentation source
- `.docker/` — Dockerfile used by `docker-compose.yml`
- `.agents/skills/` — agent skills (one folder per skill with a `SKILL.md`); `.claude/skills` is a symlink to it

## Requirements

- Docker

> **Prefer Docker over the host PHP installation.** All commands below should be run inside a Docker container to avoid dependency on the PHP version installed on the host machine.

## Starting a Docker Shell

Use `make` to spin up a shell inside a container for a specific PHP version:

```bash
make run-php-8.1   # PHP 8.1
make run-php-8.2   # PHP 8.2
make run-php-8.3   # PHP 8.3
make run-php-8.4   # PHP 8.4
make run-php-8.5   # PHP 8.5
make run-php-8.6   # PHP 8.6
```

The project root is mounted at `/usr/src/eris` inside the container. All subsequent commands should be run from that path.

## Setup

```bash
composer install
```

## Testing on a new PHP version

`composer.lock` is git-ignored and can get stale, so start from a clean install inside the container for that version:

```bash
rm -rf vendor composer.lock
make run-php-8.6        # then, inside the container:
composer install
vendor/bin/phpunit test
vendor/bin/phpstan --memory-limit=512M
```

Known limitations (the tools lag behind new PHP versions): on PHP 8.6, `php-cs-fixer` refuses to run unless `Config::setUnsupportedPhpVersionAllowed(true)` is set; run `composer cs` on PHP 8.5 instead. If the base image lacks an extension PHPUnit needs, fix it in `.docker/Dockerfile` (e.g. `mbstring` on `php:8.6-cli-alpine`).

## Running Tests

Run the full test suite:

```bash
vendor/bin/phpunit test
```

Or via Composer:

```bash
composer test
```

Run only a specific test suite (defined in `phpunit.xml`):

```bash
vendor/bin/phpunit --testsuite Full
vendor/bin/phpunit --testsuite Examples
vendor/bin/phpunit --testsuite EndToEnd
```

Run a single test file:

```bash
vendor/bin/phpunit test/SampleTest.php
```

## Static Analysis

```bash
composer static
```

This runs both PHPStan and Psalm, and requires PHP 8.2 or later.

Psalm requires a newer PHP than Eris does, so it is not in the `require-dev` of the project: it has its own `tools/psalm/composer.json`. Run it alone with `composer psalm`, which also installs it, and regenerate its baseline with `composer psalm-baseline`. Do not add it to the root `composer.json`, or `composer install` would fail on PHP 8.1.

The types that the generators declare are tested for both analysers: `test/Types/generators.php` for PHPStan and `test/Types/psalm.php` for Psalm. Keep the two files in step when adding a generator or changing its annotations.

## Code Style

```bash
composer cs
```

Runs `php-cs-fixer` to fix code style issues.

## Refactoring

```bash
composer rector
```

## Changelog

Update `CHANGELOG.md` (under `[Unreleased]`) for every non-trivial change that could affect the library users, e.g. new features, behaviour changes, fixes, and supported PHP/PHPUnit versions. Follow the existing format and reference the PR or issue number.

## Agent Skills

Skills live in `.agents/skills/`. Create each new skill as `.agents/skills/<skill-name>/SKILL.md`, with a frontmatter declaring `name` and `description`. Do not create skills directly in `.claude/skills`: it is a symlink to `.agents/skills`.

Available skills:

- `check-ci` — fetch and analyse the latest failed CI run on the current branch
- `read-issue` — fetch a GitHub issue with its comments and load it as context
