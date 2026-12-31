# Currency Converter

Converts euros to dollars, pounds or francs. Data: Frankfurter API.

![CI](https://github.com/danisdragicevic/web-lab13-currency/actions/workflows/ci.yml/badge.svg)

Live link: web-lab13-currency-production-21c9ce57.up.railway.app

## Run it locally

```
composer install
php -S localhost:8000 -t public
php vendor/bin/phpunit
```
## How it is deployed

- GitHub Actions runs the tests on every push to main and on every pull request.
- Railway builds the Dockerfile and deploys main only after the tests are green (Wait for CI).
- /api/health.php shows which commit is live.

## Red run (not deployed)

Link: https://github.com/danisdragicevic/web-lab13-currency/actions/runs/52984134913
