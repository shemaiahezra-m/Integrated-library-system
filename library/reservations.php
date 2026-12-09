<?php
require_once __DIR__ . '/../config/auth.php'; requireAdmin(); $error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'status') {
    $status = $_POST['status'] ?? ''; $pdo = db();
    try {
        if (!in_array($status, ['Approved', 'Rejected'], true)) throw new RuntimeException('Invalid reservation status.');
        $pdo->beginTransaction(); $id = (int) ($_POST['id'] ?? 0);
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
        $pdo->commit(); flash('Reservation updated.'); redirect('reservations.php');
    } catch (Throwable $exception) { if ($pdo->inTransaction()) $pdo->rollBack(); $error = $exception->getMessage(); }
}
$filter = $_GET['status'] ?? ''; $sql = 'SELECT r.*,s.full_name,s.student_id,s.email,b.title,b.author FROM reservations r JOIN students s ON s.id=r.student_id JOIN books b ON b.id=r.book_id WHERE (:status_filter="" OR r.status=:status_value) ORDER BY r.requested_at DESC'; $statement=db()->prepare($sql); $statement->execute(['status_filter'=>$filter,'status_value'=>$filter]); $reservations=$statement->fetchAll(); $flash=takeFlash();
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Reservations · Library Management System</title><link href="../assets/css/library.css" rel="stylesheet"></head><body class="library-app admin-workspace reservation-management-page"><div class="admin-layout"><aside class="admin-sidebar"><div class="admin-system-identity">Library<br>Management System</div><nav class="admin-navigation"><a href="dashboard.php">Dashboard</a><a href="books.php">Books</a><a href="inventory.php">Inventory</a><a href="reservations.php" aria-current="page">Reservations</a><a href="logout.php">Logout</a></nav></aside><main class="dashboard-main"><header class="dashboard-heading"><h1>Reservations</h1></header><?php if($flash): ?><div class="admin-preview-status"><?= e($flash['message']) ?></div><?php endif; ?><?php if($error): ?><div class="admin-preview-status" role="alert"><?= e($error) ?></div><?php endif; ?><form class="management-filters" method="get"><div class="library-field"><label for="status">Reservation status</label><select id="status" name="status"><option value="">All statuses</option><?php foreach(['Pending','Approved','Rejected','Cancelled'] as $status): ?><option<?= $filter===$status?' selected':'' ?>><?= $status ?></option><?php endforeach; ?></select></div><button class="library-primary-button" type="submit">Filter</button></form><div class="admin-table-scroll"><table class="admin-table reservation-management-table"><thead><tr><th>Reference</th><th>Student</th><th>Book</th><th>Request date</th><th>Status</th><th>Actions</th></tr></thead><tbody><?php foreach($reservations as $reservation): ?><tr><th><?= e($reservation['reservation_code']) ?></th><td><?= e($reservation['full_name']) ?><span class="admin-cell-detail"><?= e($reservation['student_id']) ?></span></td><td><?= e($reservation['title']) ?></td><td><?= e(date('M j, Y g:i A',strtotime($reservation['requested_at']))) ?></td><td><?= e($reservation['status']) ?></td><td><?php if($reservation['status']==='Pending'): ?><form method="post" style="display:inline"><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= (int)$reservation['id'] ?>"><button class="library-primary-button" name="status" value="Approved" type="submit">Approve</button><button class="management-danger-button" name="status" value="Rejected" type="submit">Reject</button></form><?php else: ?>Processed<?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div></main></div></body></html>
