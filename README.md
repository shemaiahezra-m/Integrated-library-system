# Integrated Student Portal and Library Management System

A project for student access to library books and reservations, with library staff tools for catalog and inventory management.

This repository is a small academic prototype for Machine Experiment No. 8. The Student Portal communicates with the PHP REST API over HTTP and JSON; the Library Management System uses the same database and reservation workflow.

## XAMPP and phpMyAdmin setup

1. Start Apache and MySQL in the XAMPP Control Panel.
2. Open `http://localhost/phpmyadmin`.
3. Select the **Import** tab, choose `database/schema.sql`, and click **Import**. The script creates `library_db` and all five tables.
4. Select the new `library_db` database, choose the **Import** tab again, select `database/seed.sql`, and click **Import**.
5. In `config/database.php`, leave the defaults for a standard XAMPP installation (`127.0.0.1`, port `3306`, user `root`, and an empty password), or set the `LIBRARY_DB_HOST`, `LIBRARY_DB_PORT`, `LIBRARY_DB_NAME`, `LIBRARY_DB_USER`, and `LIBRARY_DB_PASSWORD` environment variables.

The connection uses PDO with the MySQL driver, exception mode, native prepared statements, and UTF-8 (`utf8mb4`). Student pages use a session-aware cURL client to call the REST endpoints and forward the PHP session cookie.

Ensure PHP cURL is enabled in XAMPP (`C:\xampp\php\php.ini`, `extension=curl`) because the Student Portal performs its API calls server-side over HTTP.

## Demo credentials

All seeded accounts use the password `password`.

- Student: `2026-0142` or `mara.cruz@example.test`
- Administrator: `admin` or `admin@example.test`

The hashes in `database/seed.sql` were generated for PHP `password_hash('password', PASSWORD_DEFAULT)`. Change these credentials before using the prototype beyond classroom testing.

## Verify the import

In phpMyAdmin's SQL tab, run:

```sql
USE library_db;
SHOW TABLES;
SELECT * FROM book_availability;
SELECT reservation_code, status FROM reservations ORDER BY requested_at DESC;
```

`book_availability` derives totals from `book_copies`; it should show 8 total/3 available for *Ways of Reading* and 5 total/0 available for *The Living Landscape*.

## Implemented routes and API

- `/` — landing page.
- `/student/login.php`, `/student/books.php`, `/student/book-details.php`, `/student/reservations.php` — student portal.
- `/library/login.php`, `/library/dashboard.php`, `/library/books.php`, `/library/inventory.php`, `/library/reservations.php` — administrator workspace.
- `/api/auth.php` — session login, logout, and current-session operations.
- `/api/books.php` — catalog listing and individual book lookup.
- `/api/availability.php` — copy-derived availability.
- `/api/reservations.php` — student reservation creation/list/cancellation and administrator processing.

Import `documentation/postman_collection.json` into Postman for the API requests. The architecture diagram is in `documentation/architecture.md`.

The reservation API uses `GET` to retrieve reservations, `POST` to create a student reservation, `DELETE` to cancel a student's pending reservation, and `PATCH` or `PUT` for administrator approval or rejection. Approval transactionally assigns an available physical copy and marks it `Reserved`.

## Folder overview

- `student/` — Student login, book browsing, reservations, and logout files.
- `library/` — Library staff login, dashboard, books, reservations, and logout files.
- `api/` — Authentication, books, availability, and reservations endpoints.
- `config/` — PDO database and session authentication helpers.
- `assets/css/`, `assets/js/`, `assets/images/` — Stylesheets, scripts, and images.
- `database/` — MySQL/MariaDB schema and seed data.
- `documentation/` — Architecture diagram, Postman collection, and test results.
- `index.php` — Application landing page.
