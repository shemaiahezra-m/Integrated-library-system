-- Integrated Library System
-- MySQL 8.x / MariaDB 10.4+ schema for XAMPP and phpMyAdmin.
-- Import this file before importing seed.sql.

CREATE DATABASE IF NOT EXISTS library_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE library_db;

CREATE TABLE IF NOT EXISTS students (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    student_id VARCHAR(20) NOT NULL,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_students_student_id (student_id),
    UNIQUE KEY uq_students_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_admins_username (username),
    UNIQUE KEY uq_admins_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS books (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(160) NOT NULL,
    isbn VARCHAR(32) NOT NULL,
    publisher VARCHAR(160) NOT NULL,
    publication_year SMALLINT UNSIGNED NOT NULL,
    category VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_books_isbn (isbn),
    CONSTRAINT chk_books_publication_year CHECK (publication_year BETWEEN 1 AND 9999)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS book_copies (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    book_id INT UNSIGNED NOT NULL,
    accession_number VARCHAR(40) NOT NULL,
    status ENUM('Available', 'Borrowed', 'Reserved', 'Unavailable') NOT NULL DEFAULT 'Available',
    acquired_at DATE NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_book_copies_accession (accession_number),
    UNIQUE KEY uq_book_copies_id_book (id, book_id),
    KEY idx_book_copies_book_status (book_id, status),
    CONSTRAINT fk_book_copies_book FOREIGN KEY (book_id) REFERENCES books (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reservations (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    reservation_code VARCHAR(20) NOT NULL,
    student_id INT UNSIGNED NOT NULL,
    book_id INT UNSIGNED NOT NULL,
    book_copy_id INT UNSIGNED NULL,
    requested_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Pending', 'Approved', 'Rejected', 'Cancelled') NOT NULL DEFAULT 'Pending',
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    active_student_book_key VARCHAR(180)
        GENERATED ALWAYS AS (
            CASE WHEN status IN ('Pending', 'Approved')
                THEN CONCAT(student_id, ':', book_id)
                ELSE NULL
            END
        ) STORED,
    active_copy_key INT UNSIGNED
        GENERATED ALWAYS AS (
            CASE WHEN status IN ('Pending', 'Approved') THEN book_copy_id ELSE NULL END
        ) STORED,
    PRIMARY KEY (id),
    UNIQUE KEY uq_reservations_code (reservation_code),
    UNIQUE KEY uq_reservations_active_student_book (active_student_book_key),
    UNIQUE KEY uq_reservations_active_copy (active_copy_key),
    KEY idx_reservations_student (student_id),
    KEY idx_reservations_book_status (book_id, status),
    CONSTRAINT fk_reservations_student FOREIGN KEY (student_id) REFERENCES students (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_reservations_book FOREIGN KEY (book_id) REFERENCES books (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_reservations_copy_book FOREIGN KEY (book_copy_id, book_id)
        REFERENCES book_copies (id, book_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Availability is derived from individual copies; no duplicated book counters are stored.
CREATE OR REPLACE VIEW book_availability AS
SELECT
    b.id AS book_id,
    b.title,
    COUNT(bc.id) AS total_copies,
    COALESCE(SUM(bc.status = 'Available'), 0) AS available_copies,
    COALESCE(SUM(bc.status = 'Borrowed'), 0) AS borrowed_copies,
    COALESCE(SUM(bc.status = 'Reserved'), 0) AS reserved_copies,
    COALESCE(SUM(bc.status = 'Unavailable'), 0) AS unavailable_copies
FROM books AS b
LEFT JOIN book_copies AS bc ON bc.book_id = b.id
GROUP BY b.id, b.title;
