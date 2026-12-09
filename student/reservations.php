<?php
// A single mock student account. No authentication, API requests, or persistence.
$accountData = [
    'studentId' => '2026-0142',
    'books' => [
        ['id' => 1, 'title' => 'Ways of Reading', 'author' => 'Elena Reyes', 'isbn' => '9780000000019', 'category' => 'Literature & critical studies', 'cover' => 'reading'],
        ['id' => 2, 'title' => 'The Living Landscape', 'author' => 'Daniel Santos', 'isbn' => '9780000000026', 'category' => 'Environmental studies', 'cover' => 'landscape'],
    ],
    'reservations' => [
        ['id' => 'RES-1042', 'studentId' => '2026-0142', 'bookId' => 1, 'requestedAt' => '2026-12-10T10:15:00+08:00', 'status' => 'Pending'],
        ['id' => 'RES-1036', 'studentId' => '2026-0142', 'bookId' => 2, 'requestedAt' => '2026-12-09T09:00:00+08:00', 'status' => 'Pending'],
        ['id' => 'RES-1024', 'studentId' => '2026-0142', 'bookId' => 1, 'requestedAt' => '2026-12-07T14:20:00+08:00', 'status' => 'Approved'],
        ['id' => 'RES-1017', 'studentId' => '2026-0142', 'bookId' => 2, 'requestedAt' => '2026-12-05T11:30:00+08:00', 'status' => 'Rejected'],
        ['id' => 'RES-1008', 'studentId' => '2026-0142', 'bookId' => 1, 'requestedAt' => '2026-12-03T08:45:00+08:00', 'status' => 'Cancelled'],
    ],
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Reservations · Student Portal</title>
    <link href="../assets/css/student.css" rel="stylesheet">
    <script src="../assets/js/student.js" defer></script>
</head>
<body class="student-portal student-reservations-page">
    <a class="portal-skip-link" href="#my-reservations-main">Skip to my reservations</a>
    <div class="portal-shell">
        <header class="portal-header">
            <svg class="portal-mark" width="36" height="36" viewBox="0 0 36 36" fill="none" aria-hidden="true"><path d="M5 8h9a6 6 0 0 1 6 6v15a9 9 0 0 0-6-2H5V8Z" stroke="currentColor" stroke-width="2"/><path d="M31 8h-5a6 6 0 0 0-6 6v15a9 9 0 0 1 6-2h5V8Z" stroke="currentColor" stroke-width="2"/></svg>
            <div class="portal-identity"><span class="portal-brand">Student Portal</span><span class="portal-context">University Digital Library</span></div>
            <nav class="student-account-nav" aria-label="Student navigation"><a href="books.php">Book catalog</a><a href="reservations.php" aria-current="page">My Reservations</a></nav>
        </header>
        <main id="my-reservations-main" class="catalog-main">
            <div class="catalog-heading"><h1>My Reservations</h1></div>
            <p class="my-reservations-preview">Mock account · Changes reset on reload and do not update other preview pages.</p>
            <div id="my-reservation-feedback" class="reservation-status" role="status" aria-live="polite" aria-atomic="true" hidden></div>
            <section aria-label="My reservation summary"><dl id="my-reservation-summary" class="my-reservation-summary"></dl></section>
            <form id="my-reservation-filters" class="my-reservation-filters" role="search" aria-label="Search my reservations">
                <div><label for="my-reservation-search" class="form-label">Search book, author, or reservation ID</label><input id="my-reservation-search" type="search" class="form-control" placeholder="Search reservations" aria-controls="my-reservation-list" disabled></div>
                <div><label for="my-reservation-filter-status" class="form-label">Status</label><select id="my-reservation-filter-status" class="form-control" aria-controls="my-reservation-list" disabled><option value="">All statuses</option><option>Pending</option><option>Approved</option><option>Rejected</option><option>Cancelled</option></select></div>
            </form>
            <div class="catalog-results-bar"><p id="my-reservation-count" role="status" aria-live="polite"></p><button id="my-reservation-clear" class="catalog-clear" type="button" hidden>Clear filters</button></div>
            <ul id="my-reservation-list" class="my-reservation-list" aria-label="My reservation requests"></ul>
            <section id="my-reservation-empty" class="catalog-empty" hidden><h2 id="my-reservation-empty-title">No reservations yet.</h2><p id="my-reservation-empty-message">Your book requests will appear here.</p><a class="catalog-details-link" href="books.php">Browse the catalog</a></section>
            <section id="my-reservation-detail" class="my-reservation-detail" aria-labelledby="my-reservation-detail-title" hidden>
                <div class="my-reservation-detail-heading"><h2 id="my-reservation-detail-title" tabindex="-1"></h2><button id="my-reservation-detail-close" class="catalog-clear" type="button">Close details</button></div>
                <div id="my-reservation-detail-content"></div>
            </section>
            <noscript><p class="reservation-note">Enable JavaScript to view and manage your mock reservations.</p></noscript>
        </main>
    </div>
    <dialog id="my-reservation-cancel-dialog" class="student-confirm-dialog" aria-labelledby="my-reservation-cancel-title" aria-describedby="my-reservation-cancel-description">
        <h2 id="my-reservation-cancel-title">Cancel reservation?</h2>
        <p id="my-reservation-cancel-description"></p>
        <p id="my-reservation-cancel-error" class="field-error" role="alert" hidden></p>
        <div class="student-confirm-actions"><button id="my-reservation-keep" type="button" class="student-secondary-button" autofocus>Keep reservation</button><button id="my-reservation-confirm" type="button" class="student-danger-button">Cancel Reservation</button></div>
    </dialog>
    <script id="my-reservation-data" type="application/json"><?= json_encode($accountData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?></script>
</body>
</html>
