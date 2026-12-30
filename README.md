# Fridge Check

[![CI](https://github.com/merjempobric36/web-lab13-shopping-list/actions/workflows/ci.yml/badge.svg)](https://github.com/merjempobric36/web-lab13-shopping-list/actions/workflows/ci.yml)

**Live:** https://web-lab13-shopping-list-production.up.railway.app

Search a dish, tick the ingredients you already have, and get the list of what you still need to buy.
Recipes come from [TheMealDB](https://www.themealdb.com/) through our own endpoint `api/recipes.php?dish=chicken`.

## Red run (not deployed)

https://github.com/merjempobric36/web-lab13-shopping-list/actions/runs/52775974474

## Run it locally

```bash
composer install
php -S localhost:8000 -t public      # open http://localhost:8000
vendor/bin/phpunit                   # the unit tests
```

## How it is deployed

- GitHub Actions (`.github/workflows/ci.yml`) runs the tests on every push to `main` and on every pull request.
- Railway builds the `Dockerfile` and deploys `main` only after the CI checks are green (*Wait for CI*).
- `/api/health.php` shows which commit is live.