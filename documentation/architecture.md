# Architecture

```mermaid
flowchart LR
    Student[Student Portal] --> PHP[PHP pages and REST API]
    Admin[Library Management System] --> PHP
    PHP --> PDO[PDO MySQL]
    PDO --> DB[(library_db)]
    DB --> Copies[book_copies]
    DB --> Reservations[reservations]
    DB --> Catalog[books and book_availability view]
```

The student and administrator interfaces share the same MySQL database. Browser authentication uses PHP sessions; the JSON API uses the same session cookie. Availability is derived from individual copy statuses rather than duplicated counters.
