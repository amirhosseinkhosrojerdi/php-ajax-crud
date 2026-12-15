# PHP AJAX CRUD

[![ci](https://github.com/amirhosseinkhosrojerdi/php-ajax-crud/actions/workflows/ci.yml/badge.svg)](https://github.com/amirhosseinkhosrojerdi/php-ajax-crud/actions/workflows/ci.yml)
![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4)
![MariaDB 12.3](https://img.shields.io/badge/MariaDB-12.3_LTS-003545)
![Bootstrap 5.3](https://img.shields.io/badge/Bootstrap-5.3-7952b3)
![DataTables 3](https://img.shields.io/badge/DataTables-3-0a6ebd)

A one-page user manager: list, search, sort, add, edit and delete users with a
profile image, **without reloading the page**. Plain PHP and PDO on the server,
`fetch()` in the browser, and DataTables in server-side mode, so paging,
sorting and search run in SQL.

No framework on purpose: the point is to see every step of an AJAX request.

![Screenshot](docs/screenshot.png)

New to AJAX? [docs/ajax-basics.md](docs/ajax-basics.md) explains the ideas
used here, from the old `$.ajax` call to `fetch()`, with the PHP side.

## Run it

```bash
docker compose up -d --build
# http://localhost:8080   (another port: APP_PORT=8090 docker compose up -d)
```

The database starts with 12 sample users.

## Project structure

```
public/                     the only folder the web server exposes
├── index.php               the page (HTML + CSRF token)
├── assets/app.js           every AJAX call, the table and the form
├── assets/app.css
└── api/users/
    ├── list.php            POST  JSON   DataTables server-side processing
    ├── show.php            GET   ?id=   one user, for the edit form
    ├── save.php            POST  form   create, or update when the form has an id
    └── delete.php          POST  JSON   delete user and image
src/                        PHP that is included, never requested directly
├── bootstrap.php           session, error handler, includes the rest
├── db.php                  PDO connection from environment variables
├── http.php                JSON responses, method check, CSRF
├── validation.php          validate_user()
├── uploads.php             image checks and storage
└── users.php               every SQL query on the users table
database/                   schema.sql and seed.sql, loaded by MariaDB on first start
docker/                     PHP 8.6 + Apache image, upload folder config
tests/Unit/                 PHPUnit tests for validation, uploads, escaping
tests/smoke.sh              end-to-end test with curl against the running stack
```

## One request, start to end

Saving the form:

1. `app.js` builds `new FormData(form)` (text fields and the image) and posts it
   to `api/users/save.php` with the CSRF token in an `X-CSRF-Token` header.
2. `save.php` checks the method and the token, validates the fields, checks the
   e-mail isn't taken, checks the image by its content and stores it under a
   random name.
3. It answers `201` / `200` with a message, or `422` with an error per field.
4. `app.js` shows a toast, or puts each error under its input, and reloads the
   current page of the table.

## Tests

```bash
composer install && vendor/bin/phpunit                  # unit tests, no database needed
docker compose up -d --build --wait && tests/smoke.sh   # the whole app over HTTP
```

CI runs the unit tests on PHP 8.4, 8.5 and 8.6, then starts the stack and runs
the smoke test.

## History

I wrote the first version in February 2021 while learning AJAX with jQuery
and PHP. In December 2026 I rebuilt it with what I know now:

| 2021 | 2026 |
|---|---|
| user input concatenated into SQL | prepared statements, `ORDER BY` from a whitelist |
| file type taken from the file name, any file could be uploaded | type from content (`finfo`), 2 MB limit, random names, no PHP in `uploads/` |
| data echoed into HTML (stored XSS) | escaped on output |
| "server-side" DataTables that returned the whole table | real paging, sorting and search in SQL |
| no CSRF protection | token in the page, checked on every change |
| credentials in `db.php`, PHP files mixed with CSS and JS in one folder | environment variables, `public/` web root, `src/` outside it |
| jQuery 3.5, Bootstrap 3.4, DataTables 1.10 | `fetch()`, Bootstrap 5.3, DataTables 3 (no jQuery) |
| plain-text answers, `alert()` | JSON with status codes, errors shown next to each field |
| manual setup | Docker (PHP 8.6, MariaDB 12.3 LTS), unit and end-to-end tests, CI |

## License

Copyright (c) 2021-2026 Amirhossein Khosrojerdi. All rights reserved.
The code is public so it can be read and learned from; it is not licensed for
reuse. See [LICENSE](LICENSE). Bootstrap and DataTables are loaded from a CDN
and are MIT licensed.
