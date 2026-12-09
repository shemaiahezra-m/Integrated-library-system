<?php
// Static presentation fixtures only. No sessions, database, or API calls.
$collection = [
    ['id' => 1, 'title' => 'Ways of Reading', 'total' => 8, 'available' => 3, 'reserved' => 1],
    ['id' => 2, 'title' => 'The Living Landscape', 'total' => 5, 'available' => 0, 'reserved' => 1],
];
$reservations = [
    ['id' => 'RES-1042', 'student' => 'Mara Cruz', 'student_id' => '2026-0142', 'book' => 'Ways of Reading', 'date' => '2026-12-10', 'status' => 'Pending'],
    ['id' => 'RES-1041', 'student' => 'Luis Garcia', 'student_id' => '2026-0087', 'book' => 'The Living Landscape', 'date' => '2026-12-10', 'status' => 'Pending'],
    ['id' => 'RES-1040', 'student' => 'Ana Lim', 'student_id' => '2026-0120', 'book' => 'Ways of Reading', 'date' => '2026-12-09', 'status' => 'Ready for pickup'],
    ['id' => 'RES-1039', 'student' => 'Paolo Tan', 'student_id' => '2026-0053', 'book' => 'The Living Landscape', 'date' => '2026-12-09', 'status' => 'Ready for pickup'],
];
$pending = count(array_filter($reservations, fn($reservation) => $reservation['status'] === 'Pending'));
$metrics = [
    'Total Books' => count($collection),
    'Total Physical Copies' => array_sum(array_column($collection, 'total')),
    'Available Copies' => array_sum(array_column($collection, 'available')),
    'Reserved Copies' => array_sum(array_column($collection, 'reserved')),
    'Pending Reservations' => $pending,
];
$activities = [
    ['time' => '2026-12-10T10:15:00+08:00', 'label' => 'Dec 10, 10:15 AM', 'title' => 'Reservation received', 'detail' => 'Mara Cruz requested Ways of Reading.'],
    ['time' => '2026-12-10T09:40:00+08:00', 'label' => 'Dec 10, 9:40 AM', 'title' => 'Copy returned', 'detail' => 'Ways of Reading · 3 copies now available.'],
    ['time' => '2026-12-09T15:20:00+08:00', 'label' => 'Dec 9, 3:20 PM', 'title' => 'Copy set aside', 'detail' => 'The Living Landscape · RES-1039 ready for pickup.'],
];
function escapeDashboardText(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Library management dashboard preview with mock collection and reservation data.">
    <title>Dashboard · Library Management System</title>
    <link href="../assets/css/library.css" rel="stylesheet">
    <script src="../assets/js/library.js" defer></script>
</head>
<body class="library-app admin-workspace">
    <a class="admin-skip-link" href="#dashboard-main">Skip to dashboard</a>
    <div class="admin-layout">
        <aside class="admin-sidebar" aria-label="Library workspace">
            <div class="admin-system-identity">
                <svg width="34" height="34" viewBox="0 0 36 36" fill="none" aria-hidden="true"><path d="M5 8h9a6 6 0 0 1 6 6v15a9 9 0 0 0-6-2H5V8Z" stroke="currentColor" stroke-width="2"/><path d="M31 8h-5a6 6 0 0 0-6 6v15a9 9 0 0 1 6-2h5V8Z" stroke="currentColor" stroke-width="2"/></svg>
                <span>Library<br>Management System</span>
            </div>
            <nav class="admin-navigation" aria-label="Admin navigation">
                <a href="dashboard.php" aria-current="page">Dashboard</a>
                <button type="button" data-admin-preview="Book management">Books <span>Coming next</span></button>
                <button type="button" data-admin-preview="Reservation management">Reservations <span>Coming next</span></button>
            </nav>
            <p class="admin-sidebar-note">Admin workspace</p>
        </aside>
        <main id="dashboard-main" class="dashboard-main">
            <header class="dashboard-heading">
                <h1>Dashboard</h1>
                <p>Mock data · December 10, 2026</p>
            </header>
            <div id="admin-preview-status" class="admin-preview-status" role="status" aria-live="polite" aria-atomic="true" hidden></div>
            <section aria-label="Library summary" id="collection-summary">
                <dl class="dashboard-metrics">
                    <?php foreach ($metrics as $label => $value): ?>
                        <div><dt><?= escapeDashboardText($label) ?></dt><dd><?= $value ?></dd></div>
                    <?php endforeach; ?>
                </dl>
            </section>
            <section class="dashboard-quick-actions" aria-labelledby="quick-actions-title">
                <h2 id="quick-actions-title">Quick Actions</h2>
                <div class="admin-action-list">
                    <a href="#recent-reservations" id="review-pending">Review pending <span><?= $pending ?></span></a>
                    <button type="button" data-admin-preview="Adding books">Add book</button>
                    <button type="button" data-admin-preview="Book management">Manage books</button>
                </div>
            </section>
            <div class="dashboard-content-grid">
                <section class="dashboard-reservations" id="recent-reservations" aria-labelledby="recent-reservations-title">
                    <div class="dashboard-section-heading">
                        <h2 id="recent-reservations-title">Recent Reservations</h2>
                        <div class="reservation-filter" hidden>
                            <label for="dashboard-reservation-filter">Status</label>
                            <select id="dashboard-reservation-filter" aria-controls="dashboard-reservation-rows"><option value="all">All statuses</option><option value="Pending">Pending</option><option value="Ready for pickup">Ready for pickup</option></select>
                        </div>
                    </div>
                    <div class="admin-table-scroll" role="region" aria-label="Recent reservations table" tabindex="0">
                        <table class="admin-table">
                            <caption class="admin-visually-hidden">Recent mock reservations, newest first. Dates use Philippine time.</caption>
                            <thead><tr><th scope="col">Student / Reference</th><th scope="col">Book</th><th scope="col">Requested</th><th scope="col">Status</th></tr></thead>
                            <tbody id="dashboard-reservation-rows">
                                <?php foreach ($reservations as $reservation): ?>
                                    <tr data-reservation-status="<?= escapeDashboardText($reservation['status']) ?>">
                                        <th scope="row"><?= escapeDashboardText($reservation['student']) ?><span class="admin-cell-detail"><?= escapeDashboardText($reservation['student_id']) ?> · <?= escapeDashboardText($reservation['id']) ?></span></th>
                                        <td><?= escapeDashboardText($reservation['book']) ?></td>
                                        <td><time datetime="<?= escapeDashboardText($reservation['date']) ?>"><?= date('M j', strtotime($reservation['date'])) ?></time></td>
                                        <td><span class="admin-reservation-status <?= $reservation['status'] === 'Pending' ? 'is-pending' : 'is-ready' ?>"><?= escapeDashboardText($reservation['status']) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <p id="dashboard-reservation-count" class="dashboard-table-note" role="status" aria-live="polite"><?= count($reservations) ?> reservations · Mock records</p>
                </section>
                <section class="dashboard-activity" aria-labelledby="activity-title">
                    <div class="dashboard-section-heading"><h2 id="activity-title">Recent Library Activity</h2></div>
                    <ol class="admin-activity-list">
                        <?php foreach ($activities as $activity): ?>
                            <li><time datetime="<?= escapeDashboardText($activity['time']) ?>"><?= escapeDashboardText($activity['label']) ?></time><h3><?= escapeDashboardText($activity['title']) ?></h3><p><?= escapeDashboardText($activity['detail']) ?></p></li>
                        <?php endforeach; ?>
                    </ol>
                </section>
            </div>
            <noscript><p class="dashboard-table-note">Enable JavaScript for status filtering and management previews. All mock records are shown.</p></noscript>
        </main>
    </div>
</body>
</html>
