-- Demo data for library_db. The password for every demo account is: password
USE library_db;

INSERT INTO students (student_id, full_name, email, password_hash) VALUES
('2026-0142', 'Mara Cruz', 'mara.cruz@example.test', '$2y$10$f08Mc41wtP/9OI1umoMVMOBZlmJzQQxJ.YwYAFh.9inKQGR1PnbCC'),
('2026-0087', 'Luis Garcia', 'luis.garcia@example.test', '$2y$10$f08Mc41wtP/9OI1umoMVMOBZlmJzQQxJ.YwYAFh.9inKQGR1PnbCC'),
('2026-0120', 'Ana Lim', 'ana.lim@example.test', '$2y$10$f08Mc41wtP/9OI1umoMVMOBZlmJzQQxJ.YwYAFh.9inKQGR1PnbCC'),
('2026-0053', 'Paolo Tan', 'paolo.tan@example.test', '$2y$10$f08Mc41wtP/9OI1umoMVMOBZlmJzQQxJ.YwYAFh.9inKQGR1PnbCC'),
('2026-0091', 'Bea Ramos', 'bea.ramos@example.test', '$2y$10$f08Mc41wtP/9OI1umoMVMOBZlmJzQQxJ.YwYAFh.9inKQGR1PnbCC'),
('2026-0076', 'Nico Flores', 'nico.flores@example.test', '$2y$10$f08Mc41wtP/9OI1umoMVMOBZlmJzQQxJ.YwYAFh.9inKQGR1PnbCC')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name), password_hash = VALUES(password_hash);

INSERT INTO admins (username, full_name, email, password_hash) VALUES
('admin', 'Library Administrator', 'admin@example.test', '$2y$10$f08Mc41wtP/9OI1umoMVMOBZlmJzQQxJ.YwYAFh.9inKQGR1PnbCC')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name), password_hash = VALUES(password_hash);

INSERT INTO books (id, title, author, isbn, publisher, publication_year, category, description) VALUES
(1, 'Ways of Reading', 'Elena Reyes', '9780000000019', 'Example University Press', 2024, 'Literature & critical studies', 'An introduction to reading literature with attention and curiosity.'),
(2, 'The Living Landscape', 'Daniel Santos', '9780000000026', 'Example University Press', 2023, 'Environmental studies', 'A study of the relationships between communities and the environments they inhabit.')
ON DUPLICATE KEY UPDATE title = VALUES(title), author = VALUES(author), isbn = VALUES(isbn), publisher = VALUES(publisher), publication_year = VALUES(publication_year), category = VALUES(category), description = VALUES(description);

INSERT INTO book_copies (id, book_id, accession_number, status, acquired_at) VALUES
(1, 1, 'WR-001', 'Available', '2026-01-10'),
(2, 1, 'WR-002', 'Available', '2026-01-10'),
(3, 1, 'WR-003', 'Available', '2026-01-10'),
(4, 1, 'WR-004', 'Borrowed', '2026-01-10'),
(5, 1, 'WR-005', 'Borrowed', '2026-01-10'),
(6, 1, 'WR-006', 'Borrowed', '2026-01-10'),
(7, 1, 'WR-007', 'Reserved', '2026-01-10'),
(8, 1, 'WR-008', 'Unavailable', '2026-01-10'),
(9, 2, 'LL-001', 'Borrowed', '2026-01-10'),
(10, 2, 'LL-002', 'Borrowed', '2026-01-10'),
(11, 2, 'LL-003', 'Borrowed', '2026-01-10'),
(12, 2, 'LL-004', 'Reserved', '2026-01-10'),
(13, 2, 'LL-005', 'Unavailable', '2026-01-10')
ON DUPLICATE KEY UPDATE book_id = VALUES(book_id), accession_number = VALUES(accession_number), status = VALUES(status), acquired_at = VALUES(acquired_at);

INSERT INTO reservations (reservation_code, student_id, book_id, book_copy_id, requested_at, status)
SELECT 'RES-1042', id, 1, NULL, '2026-12-10 10:15:00', 'Pending' FROM students WHERE student_id = '2026-0142'
ON DUPLICATE KEY UPDATE requested_at = VALUES(requested_at), status = VALUES(status);
INSERT INTO reservations (reservation_code, student_id, book_id, book_copy_id, requested_at, status)
SELECT 'RES-1041', id, 2, NULL, '2026-12-10 09:20:00', 'Pending' FROM students WHERE student_id = '2026-0087'
ON DUPLICATE KEY UPDATE requested_at = VALUES(requested_at), status = VALUES(status);
INSERT INTO reservations (reservation_code, student_id, book_id, book_copy_id, requested_at, status)
SELECT 'RES-1040', id, 1, 7, '2026-12-09 14:30:00', 'Approved' FROM students WHERE student_id = '2026-0120'
ON DUPLICATE KEY UPDATE requested_at = VALUES(requested_at), status = VALUES(status), book_copy_id = VALUES(book_copy_id);
INSERT INTO reservations (reservation_code, student_id, book_id, book_copy_id, requested_at, status)
SELECT 'RES-1039', id, 2, 12, '2026-12-09 13:10:00', 'Approved' FROM students WHERE student_id = '2026-0053'
ON DUPLICATE KEY UPDATE requested_at = VALUES(requested_at), status = VALUES(status), book_copy_id = VALUES(book_copy_id);
INSERT INTO reservations (reservation_code, student_id, book_id, requested_at, status)
SELECT 'RES-1038', id, 1, '2026-12-08 11:45:00', 'Rejected' FROM students WHERE student_id = '2026-0091'
ON DUPLICATE KEY UPDATE requested_at = VALUES(requested_at), status = VALUES(status), book_copy_id = NULL;
INSERT INTO reservations (reservation_code, student_id, book_id, requested_at, status)
SELECT 'RES-1037', id, 2, '2026-12-08 08:30:00', 'Cancelled' FROM students WHERE student_id = '2026-0076'
ON DUPLICATE KEY UPDATE requested_at = VALUES(requested_at), status = VALUES(status), book_copy_id = NULL;
