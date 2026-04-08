# nl-covid19-registration-internal-api

This project consists of the communication layer (as a HTTP API) between the 
[nl-covid19-registration-web](https://github.com/minvws/nl-covid19-registration-web) and backend services 
like the [nl-covid19-registration-viep](https://github.com/minvws/nl-covid19-registration-viep) 
and the [nl-covid19-registration-backoffice](https://github.com/minvws/nl-covid19-registration-backoffice).


## Requirements

* PHP >= 7.3

See also [project requirements](docs/REQUIREMENTS.md).

## Installation

```bash
composer install
cp .env.example .env
# Change DB credentials and other settings.
# Should have same DATABASE_AT_REST_KEY and APP_KEY as nl-covid19-registration-web!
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
If you want to use the provided test db, [click here](#test-db).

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

## Test DB

You can use the provided test database by using:
```
docker-compose up
```

The connection information is:
```
DB_CONNECTION=pgsql
DB_HOST=localhost
DB_PORT=5433
DB_DATABASE=test_db
DB_USERNAME=test
DB_PASSWORD=test
```

## External sources

Word list:
* Dutch https://github.com/OpenTaal/opentaal-wordlist


## Sending notifications

Sending a notification to nl-covid19-registration-web can be done through artisan:

     php artisan notification:send user@example.org '{"message": "test message"}'
     
This will let the user logged in on nl-covid19-registration-web see the notification.

## License

The source code is released under the [EUPL license](./LICENSES/EUPL-1.2.txt).
The documentation is released under the [CC0 license](./LICENSES/CC0-1.0.txt).

This repository follows the [REUSE Specfication v3.3](https://reuse.software/spec/).
Please see [REUSE.toml](./REUSE.toml) and the individual `*.license` files for copyright and license information.
