# Currency Converter

Converts euros to dollars, pounds or francs. Data: Frankfurter API.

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


