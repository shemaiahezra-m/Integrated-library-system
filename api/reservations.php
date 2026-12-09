<?php
require_once __DIR__ . '/../config/auth.php';
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    if (currentAdmin()) {
        $statement = db()->query('SELECT r.*, s.student_id, s.full_name, b.title FROM reservations r JOIN students s ON s.id = r.student_id JOIN books b ON b.id = r.book_id ORDER BY r.requested_at DESC');
    } else {
        $student = requireApiStudent();
        $statement = db()->prepare('SELECT r.*, b.title, b.author, b.isbn FROM reservations r JOIN books b ON b.id = r.book_id WHERE r.student_id = :student ORDER BY r.requested_at DESC');
        $statement->execute(['student' => $student['id']]);
    }
    jsonResponse(['data' => $statement->fetchAll()]);
}

$data = array_merge($_POST, requestJson());
if ($method === 'POST') {
    $student = requireApiStudent();
    $book = (int) ($data['book_id'] ?? 0);
    $available = db()->prepare('SELECT available_copies FROM book_availability WHERE book_id = :book');
    $available->execute(['book' => $book]);
    if ((int) $available->fetchColumn() < 1) jsonResponse(['error' => 'No available copies.'], 409);
    try {
        $insert = db()->prepare("INSERT INTO reservations (reservation_code, student_id, book_id, status) VALUES (:code, :student, :book, 'Pending')");
        $insert->execute(['code' => 'RES-' . random_int(100000, 999999), 'student' => $student['id'], 'book' => $book]);
        jsonResponse(['message' => 'Reservation created.', 'id' => (int) db()->lastInsertId()], 201);
    } catch (PDOException $exception) {
        if (($exception->errorInfo[1] ?? 0) === 1062) jsonResponse(['error' => 'An active reservation already exists for this student and book.'], 409);
        jsonResponse(['error' => 'Reservation failed.'], 500);
    }
}

if ($method === 'PATCH' || $method === 'PUT') {
    requireApiAdmin();
    $id = (int) ($data['id'] ?? 0); $status = $data['status'] ?? '';
    if (!in_array($status, ['Approved', 'Rejected'], true)) jsonResponse(['error' => 'Status must be Approved or Rejected.'], 422);
    $pdo = db(); $pdo->beginTransaction();
    try {
        if ($status === 'Approved') {
            $reservation = $pdo->prepare("SELECT book_id FROM reservations WHERE id = :id AND status = 'Pending' FOR UPDATE");
            $reservation->execute(['id' => $id]); $bookId = $reservation->fetchColumn();
            if (!$bookId) throw new RuntimeException('Only pending reservations can be processed.');
            $copy = $pdo->prepare("SELECT id FROM book_copies WHERE book_id = :book AND status = 'Available' ORDER BY id LIMIT 1 FOR UPDATE");
            $copy->execute(['book' => $bookId]); $copyId = $copy->fetchColumn();
            if (!$copyId) throw new RuntimeException('No available copy can be reserved.');
            $pdo->prepare("UPDATE book_copies SET status = 'Reserved' WHERE id = :id")->execute(['id' => $copyId]);
            $pdo->prepare("UPDATE reservations SET status = 'Approved', book_copy_id = :copy WHERE id = :id")->execute(['copy' => $copyId, 'id' => $id]);
        } else {
            $update = $pdo->prepare("UPDATE reservations SET status = 'Rejected' WHERE id = :id AND status = 'Pending'");
            $update->execute(['id' => $id]); if (!$update->rowCount()) throw new RuntimeException('Only pending reservations can be processed.');
        }
        $pdo->commit(); jsonResponse(['message' => 'Reservation updated.']);
    } catch (Throwable $exception) { if ($pdo->inTransaction()) $pdo->rollBack(); jsonResponse(['error' => $exception->getMessage()], 409); }
}

if ($method === 'DELETE') {
    $student = requireApiStudent(); $id = (int) ($_GET['id'] ?? 0);
    $update = db()->prepare("UPDATE reservations SET status = 'Cancelled' WHERE id = :id AND student_id = :student AND status = 'Pending'");
    $update->execute(['id' => $id, 'student' => $student['id']]);
    if (!$update->rowCount()) jsonResponse(['error' => 'Only your pending reservations can be cancelled.'], 409);
    jsonResponse(['message' => 'Reservation cancelled.']);
}
jsonResponse(['error' => 'Method not allowed.'], 405);
