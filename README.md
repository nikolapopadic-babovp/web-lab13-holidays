![CI](https://github.com/nikolapopadic-babovp/web-lab13-holidays/actions/workflows/ci.yml/badge.svg)

# Public Holidays

**Live link:** https://web-lab13-holidays-production-ea4400cb.up.railway.app

Shows the public holidays of a country and the next one coming up. The page calls
`api/holidays.php`, and the PHP backend calls the [Nager.Date API](https://date.nager.at).

## Run locally

    composer install
    php -S localhost:8000 -t public
    vendor/bin/phpunit

## Endpoints

- `GET api/holidays.php?country=BA&year=2027`
- `GET api/health.php` (status and live commit)

## Red run (not deployed)

https://github.com/nikolapopadic-babovp/web-lab13-holidays/actions/runs/52986184025
