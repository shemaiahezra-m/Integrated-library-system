# Architecture

```mermaid
flowchart LR
    Student[Student Portal PHP pages] -->|HTTP JSON| API[REST API]
    Admin[Library Management System PHP pages] -->|PDO| PDO[PDO MySQL]
    API -->|PDO| PDO
    PDO --> DB[(library_db)]
    DB --> Copies[book_copies]
    DB --> Reservations[reservations]
    DB --> Catalog[books and book_availability view]
```

The Student Portal does not query MySQL directly. Its server-side pages call `api/auth.php`, `api/books.php`, `api/availability.php`, and `api/reservations.php` over HTTP and decode JSON responses. The API and browser pages share the PHP session cookie for authentication. The administrator pages continue to use PDO directly because they are the management side of the existing system. Availability is derived from individual copy statuses. Approval locks and assigns an available copy before marking it `Reserved`.
