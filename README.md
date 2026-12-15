# PHP + AJAX CRUD with DataTables

[![ci](https://github.com/amirhosseinkhosrojerdi/ajaxwithphp/actions/workflows/ci.yml/badge.svg)](https://github.com/amirhosseinkhosrojerdi/ajaxwithphp/actions/workflows/ci.yml)
![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777bb4)
![MariaDB](https://img.shields.io/badge/MariaDB-11-003545)

A single-page user manager: create, list, search, edit and delete users with
profile images, without page reloads. jQuery sends AJAX requests to small PHP
endpoints; **DataTables** runs in server-side mode, so paging, sorting and
search happen in SQL.

![Screenshot](docs/screenshot.png)

I first wrote this in 2021 to learn AJAX with PHP. In 2026 I revisited it and
fixed what I would not accept in a code review today:

| Before (2021) | Now |
|---|---|
| user input concatenated into SQL (`WHERE id = '$_POST[...]'`) | prepared statements everywhere, `ORDER BY` from a whitelist |
| file type taken from the file name; uploads could be any file | type detected from content (`finfo`), 2 MB limit, random file names, PHP disabled in `upload/` |
| data echoed into HTML unescaped (stored XSS) | `htmlspecialchars` on output, images built with jQuery, not HTML strings |
| DataTables "server-side" mode but the whole table was returned | real paging, ordering and search in SQL |
| credentials hard-coded in `db.php` | configuration from environment variables |
| plain-text responses | JSON with HTTP status codes (201, 404, 409, 422) and readable messages |
| manual setup | `docker compose up` with PHP 8.3 + MariaDB and seed data |

## Run it

```bash
docker compose up --build
# http://localhost:8080
```

## How it works

```
index.php  ── DataTables ──POST──► fetch.php         list (paging, search, order)
           ── form ───────POST──► insert.php        create / update (+ image upload)
           ── edit button ─POST──► fetch_update.php  one user as JSON
           ── delete button POST──► delete.php        delete user and image
                                     │
                                  function.php  validation, upload, helpers
                                  db.php        PDO connection (env config)
```

| Endpoint | Request | Response |
|---|---|---|
| `fetch.php` | DataTables parameters (`start`, `length`, `search[value]`, `order[0][…]`) | `{draw, recordsTotal, recordsFiltered, data}` |
| `insert.php` | multipart form: `firstname`, `lastname`, `email`, `age`, `userimage`, `operation=Add\|Edit`, `user_id` | `{message}` + 201 / 200 / 409 / 422 |
| `fetch_update.php` | `user_id` | user JSON or 404 |
| `delete.php` | `user_id` | `{message}` or 404 |

## Project layout

```
src/            PHP endpoints, page, CSS/JS assets
docker/         Dockerfile (php:8.3-apache) and schema.sql with seed rows
docs/           screenshot, notes on the AJAX call structure
```
