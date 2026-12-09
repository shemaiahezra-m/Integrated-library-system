<?php
// Independent browser-preview fixtures. No requests, authentication, or persistence.
$reservationData = [
    'books' => [
        ['id' => 1, 'title' => 'Ways of Reading', 'author' => 'Elena Reyes', 'isbn' => '9780000000019'],
        ['id' => 2, 'title' => 'The Living Landscape', 'author' => 'Daniel Santos', 'isbn' => '9780000000026'],
    ],
    'reservations' => [
        ['id' => 'RES-1042', 'studentName' => 'Mara Cruz', 'studentId' => '2026-0142', 'email' => 'mara.cruz@example.test', 'bookId' => 1, 'requestedAt' => '2026-12-10T10:15:00+08:00', 'status' => 'Pending'],
        ['id' => 'RES-1041', 'studentName' => 'Luis Garcia', 'studentId' => '2026-0087', 'email' => 'luis.garcia@example.test', 'bookId' => 2, 'requestedAt' => '2026-12-10T09:20:00+08:00', 'status' => 'Pending'],
        ['id' => 'RES-1040', 'studentName' => 'Ana Lim', 'studentId' => '2026-0120', 'email' => 'ana.lim@example.test', 'bookId' => 1, 'requestedAt' => '2026-12-09T14:30:00+08:00', 'status' => 'Approved'],
        ['id' => 'RES-1039', 'studentName' => 'Paolo Tan', 'studentId' => '2026-0053', 'email' => 'paolo.tan@example.test', 'bookId' => 2, 'requestedAt' => '2026-12-09T13:10:00+08:00', 'status' => 'Approved'],
        ['id' => 'RES-1038', 'studentName' => 'Bea Ramos', 'studentId' => '2026-0091', 'email' => 'bea.ramos@example.test', 'bookId' => 1, 'requestedAt' => '2026-12-08T11:45:00+08:00', 'status' => 'Rejected'],
        ['id' => 'RES-1037', 'studentName' => 'Nico Flores', 'studentId' => '2026-0076', 'email' => 'nico.flores@example.test', 'bookId' => 2, 'requestedAt' => '2026-12-08T08:30:00+08:00', 'status' => 'Cancelled'],
    ],
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reservations · Library Management System</title>
    <link href="../assets/css/library.css" rel="stylesheet">
    <script src="../assets/js/library.js" defer></script>
</head>
<body class="library-app admin-workspace reservation-management-page">
    <a class="admin-skip-link" href="#reservation-main">Skip to reservations</a>
    <div class="admin-layout">
        <aside class="admin-sidebar" aria-label="Library workspace">
            <div class="admin-system-identity">
                <svg width="34" height="34" viewBox="0 0 36 36" fill="none" aria-hidden="true"><path d="M5 8h9a6 6 0 0 1 6 6v15a9 9 0 0 0-6-2H5V8Z" stroke="currentColor" stroke-width="2"/><path d="M31 8h-5a6 6 0 0 0-6 6v15a9 9 0 0 1 6-2h5V8Z" stroke="currentColor" stroke-width="2"/></svg>
                <span>Library<br>Management System</span>
            </div>
            <nav class="admin-navigation" aria-label="Admin navigation">
                <a href="dashboard.php">Dashboard</a>
                <a href="books.php">Books</a>
                <a href="inventory.php">Inventory</a>
                <a href="reservations.php" aria-current="page">Reservations</a>
            </nav>
            <p class="admin-sidebar-note">Admin workspace</p>
        </aside>
        <main id="reservation-main" class="dashboard-main">
            <header class="dashboard-heading"><h1>Reservations</h1></header>
            <p class="management-preview-note">Mock requests · Changes reset on reload and do not update inventory or other preview pages.</p>
            <div id="reservation-feedback" class="admin-preview-status" role="status" aria-live="polite" aria-atomic="true" hidden></div>
            <section aria-label="Reservation overview"><dl id="reservation-metrics" class="dashboard-metrics"></dl></section>
            <form id="reservation-search-form" class="management-filters reservation-search-form" role="search" aria-label="Search reservations">
                <div class="library-field"><label for="reservation-search">Search student, student ID, book, or reservation ID</label><input id="reservation-search" type="search" placeholder="Search reservations" aria-controls="reservation-rows" disabled></div>
                <div class="library-field"><label for="reservation-status-filter">Reservation status</label><select id="reservation-status-filter" aria-controls="reservation-rows" disabled><option value="">All statuses</option><option>Pending</option><option>Approved</option><option>Rejected</option><option>Cancelled</option></select></div>
                <button id="reservation-clear" class="management-text-button" type="button" hidden>Clear filters</button>
            </form>
            <p id="reservation-result-count" class="dashboard-table-note" role="status" aria-live="polite"></p>
            <div id="reservation-table-wrap" class="admin-table-scroll" role="region" aria-label="Reservation requests" tabindex="0">
                <table class="admin-table reservation-management-table"><caption class="admin-visually-hidden">Reservation requests, newest first. All dates use Philippine time.</caption><thead><tr><th scope="col">Reservation ID</th><th scope="col">Student name / ID</th><th scope="col">Book title</th><th scope="col">Request date</th><th scope="col">Status</th><th scope="col">Actions</th></tr></thead><tbody id="reservation-rows"></tbody></table>
            </div>
            <section id="reservation-empty" class="management-empty" hidden><h2 id="reservation-empty-title">No reservations yet.</h2><p id="reservation-empty-message">Reservation requests will appear here.</p></section>
            <section id="reservation-detail-panel" class="reservation-detail-panel" aria-labelledby="reservation-detail-title" hidden>
                <div class="dashboard-section-heading"><h2 id="reservation-detail-title" tabindex="-1"></h2><button id="reservation-detail-close" class="management-text-button" type="button">Close details</button></div>
                <div id="reservation-detail-content"></div>
            </section>
            <noscript><p class="library-preview-note">Enable JavaScript to view and manage mock reservations.</p></noscript>
        </main>
    </div>
    <dialog id="reservation-confirm-dialog" class="management-dialog management-delete-dialog" aria-labelledby="reservation-confirm-title" aria-describedby="reservation-confirm-description">
        <h2 id="reservation-confirm-title"></h2>
        <p id="reservation-confirm-description"></p>
        <p id="reservation-confirm-error" class="library-field-error" role="alert" hidden></p>
        <div class="management-dialog-actions"><button id="reservation-confirm-cancel" class="management-secondary-button" type="button" autofocus>Cancel</button><button id="reservation-confirm-action" class="library-primary-button" type="button">Confirm</button></div>
    </dialog>
    <script id="reservation-mock-data" type="application/json"><?= json_encode($reservationData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?></script>
</body>
</html>
