## Verification run

- PHP syntax checks: passed for all PHP files.
- MySQL schema import: passed through XAMPP MySQL.
- Seed import: passed; 6 students, 1 administrator, 2 books, 13 copies, and 6 reservations present.
- Availability view: passed; Ways of Reading is 8 total/3 available and The Living Landscape is 5 total/0 available.
- Password verification: passed for the seeded administrator password.
- Duplicate active reservation constraint: passed; duplicate student/book insert was rejected.
- Double-booking constraint: passed; reuse of an active reserved copy was rejected.
- HTTP integration workflow: executed against local Apache/XAMPP using isolated temporary reservation records and cleaned up afterward.
  1. Student `2026-0087` logged in through the Student Portal page, which called `api/auth.php`.
  2. The authenticated page loaded books through `api/books.php` and availability through `api/availability.php`.
  3. The student created a reservation through `POST api/reservations.php` and received HTTP 201.
  4. The administrator API/session listed the new pending reservation.
  5. The administrator approved it through `PATCH api/reservations.php`; one available copy was assigned and changed to `Reserved`.
  6. The student retrieved the updated `Approved` status through `GET api/reservations.php`.
  7. Availability changed from 3 to 2 during approval, then returned to 3 after the temporary record and copy state were restored.
  8. A second temporary pending reservation was cancelled through `DELETE api/reservations.php`; the API returned HTTP 200 and the status became `Cancelled`.
- No-copy approval check: attempting to approve seeded reservation `RES-1041` for the book with zero available copies returned HTTP 409; the reservation stayed `Pending` and availability stayed at 0.
- Browser smoke tests: landing page, login pages, catalog, details, reservations, dashboard, books, inventory, and admin reservations returned HTTP 200 through local Apache.
- PHP syntax checks, database integrity checks, password verification, duplicate-reservation checks, and double-booking checks passed.
- Not executed: a full Postman GUI run and automated browser interaction suite; no automated test suite is included in this academic prototype.
