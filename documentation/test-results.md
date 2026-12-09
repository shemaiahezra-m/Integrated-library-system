## Verification run

- PHP syntax checks: passed for all PHP files.
- MySQL schema import: passed through XAMPP MySQL.
- Seed import: passed; 6 students, 1 administrator, 2 books, 13 copies, and 6 reservations present.
- Availability view: passed; Ways of Reading is 8 total/3 available and The Living Landscape is 5 total/0 available.
- Password verification: passed for the seeded administrator password.
- Duplicate active reservation constraint: passed; duplicate student/book insert was rejected.
- Double-booking constraint: passed; reuse of an active reserved copy was rejected.
- Browser smoke tests: landing page, student/admin login pages, catalog, details, reservations, dashboard, books, inventory, and admin reservations returned HTTP 200 through local Apache.
- API smoke tests: student login, admin login, student reservation listing, admin reservation listing, books, and availability returned successful JSON responses.
- Not executed: a full Postman GUI run and automated browser interaction suite; no automated test suite is included in this academic prototype.
