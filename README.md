# Bananie

![Code Coverage](https://stinkiewinkie.nl/badges/bananie_php_code_coverage.svg)

Based on Lumen 8

## Requirements

* PHP >= 7.3

See also [project requirements](docs/REQUIREMENTS.md).

## Installation

```bash
composer install
cp .env.example .env
# Change DB credentials and other settings.
# Should have same LOCAL_KEY and APP_KEY as harrie-3 / Branie!
```

### Application requires HTTPS Client Certificate authentication

Example apache configuration.
```apacheconf
    SSLVerifyClient require
    SSLVerifyDepth 1
    SSLCACertificateFile /pat/to/cert.pem
    SSLOptions +StdEnvVars
```
## Testing

Please create a separate `.env.testing` for testing.

Run all the tests:

```bash
vendor/bin/phpunit
```

Run a test suite (for a list of available suites, see `/phpunit.xml`)

```bash
vendor/bin/phpunit --testsuite <suite_name>
```

Run a specific test file

```bash
vendor/bin/phpunit tests/<optional_folders>/TestFileName
```

Run a specific test case

```bash
vendor/bin/phpunit --filter <test_case_name>
```

Generate code coverage as HTML

```bash
vendor/bin/phpunit --coverage-html docs/coverage
```

This will create the code coverage docs in `docs/coverage/index.html`

## External sources

Word list:
* Dutch https://github.com/OpenTaal/opentaal-wordlist


## Sending notifications

Sending a notification to harry-3 can be done through artisan:

     php artisan notification:send user@example.org "test message"
     
This will let the user logged in on harry-3 see the notification.
