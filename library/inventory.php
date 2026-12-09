<?php
// Separate book records and physical-copy fixtures; counts are derived in the browser.
$inventory = [
    'books' => [
        ['id' => 1, 'title' => 'Ways of Reading', 'isbn' => '9780000000019'],
        ['id' => 2, 'title' => 'The Living Landscape', 'isbn' => '9780000000026'],
    ],
    'copies' => [],
];
$statuses = [1 => ['Available', 'Available', 'Available', 'Borrowed', 'Borrowed', 'Borrowed', 'Reserved', 'Unavailable'], 2 => ['Borrowed', 'Borrowed', 'Borrowed', 'Reserved', 'Unavailable']];
$accession = 1;
foreach ($statuses as $bookId => $bookStatuses) {
    foreach ($bookStatuses as $status) {
        $inventory['copies'][] = ['id' => $accession++, 'bookId' => $bookId, 'status' => $status];
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventory · Library Management System</title>
    <link href="../assets/css/library.css" rel="stylesheet">
    <script src="../assets/js/library.js" defer></script>
</head>
<body class="library-app admin-workspace inventory-page">
    <a class="admin-skip-link" href="#inventory-main">Skip to inventory</a>
    <div class="admin-layout">
        <aside class="admin-sidebar" aria-label="Library workspace">
            <div class="admin-system-identity">
                <svg width="34" height="34" viewBox="0 0 36 36" fill="none" aria-hidden="true"><path d="M5 8h9a6 6 0 0 1 6 6v15a9 9 0 0 0-6-2H5V8Z" stroke="currentColor" stroke-width="2"/><path d="M31 8h-5a6 6 0 0 0-6 6v15a9 9 0 0 1 6-2h5V8Z" stroke="currentColor" stroke-width="2"/></svg>
                <span>Library<br>Management System</span>
            </div>
            <nav class="admin-navigation" aria-label="Admin navigation">
                <a href="dashboard.php">Dashboard</a>
                <a href="books.php">Books</a>
                <a href="inventory.php" aria-current="page">Inventory</a>
                <button type="button" data-admin-preview="Reservation management">Reservations <span>Coming next</span></button>
            </nav>
            <p class="admin-sidebar-note">Admin workspace</p>
        </aside>
        <main id="inventory-main" class="dashboard-main">
            <header class="dashboard-heading"><h1>Inventory</h1><button id="inventory-add" class="library-primary-button management-add" type="button" disabled>Add physical copies</button></header>
            <p class="management-preview-note">Mock inventory · Changes reset on reload and do not update other preview pages.</p>
            <div id="inventory-feedback" class="admin-preview-status" role="status" aria-live="polite" aria-atomic="true" hidden></div>
            <section aria-label="Physical copy overview"><dl id="inventory-metrics" class="dashboard-metrics"></dl></section>
            <form id="inventory-filters" class="management-filters inventory-filters" role="search" aria-label="Search inventory">
                <div class="library-field"><label for="inventory-search">Search by title or ISBN</label><input id="inventory-search" type="search" aria-controls="inventory-rows" placeholder="Search inventory" disabled></div>
                <div class="library-field"><label for="inventory-filter-status">Copy status</label><select id="inventory-filter-status" aria-controls="inventory-rows" disabled><option value="">All statuses</option><option>Available</option><option>Borrowed</option><option>Reserved</option><option>Unavailable</option></select></div>
                <button id="inventory-clear" class="management-text-button" type="button" hidden>Clear filters</button>
            </form>
            <p id="inventory-count" class="dashboard-table-note" role="status" aria-live="polite"></p>
            <div id="inventory-table-wrap" class="admin-table-scroll" role="region" aria-label="Inventory by book" tabindex="0">
                <table class="admin-table inventory-table"><caption class="admin-visually-hidden">Counts of individual physical copies, grouped by book. Status filters show books with at least one matching copy; counts always show every copy.</caption><thead><tr><th scope="col">Book title / ISBN</th><th scope="col">Total copies</th><th scope="col">Available</th><th scope="col">Borrowed</th><th scope="col">Reserved</th><th scope="col">Unavailable</th><th scope="col">Actions</th></tr></thead><tbody id="inventory-rows"></tbody></table>
            </div>
            <section id="inventory-empty" class="management-empty" hidden><h2>No matching books.</h2><p>Try another title or ISBN, or clear your filters.</p></section>
            <section id="inventory-copy-panel" class="inventory-copy-panel" aria-labelledby="inventory-copy-heading" hidden>
                <div class="dashboard-section-heading"><div><h2 id="inventory-copy-heading" tabindex="-1"></h2><p id="inventory-copy-summary" class="dashboard-table-note"></p></div><button id="inventory-copy-close" class="management-text-button" type="button">Close copies</button></div>
                <p class="inventory-copy-note">Available copies can be marked unavailable and restored. Borrowed and reserved copies are locked until handled through circulation.</p>
                <div class="admin-table-scroll" role="region" aria-label="Individual physical copies" tabindex="0"><table class="admin-table inventory-copy-table"><caption class="admin-visually-hidden">Individual copy accession numbers and status actions</caption><thead><tr><th scope="col">Accession number</th><th scope="col">Current status</th><th scope="col">Update status</th><th scope="col">Action</th></tr></thead><tbody id="inventory-copy-rows"></tbody></table></div>
                <p id="inventory-copies-empty" class="dashboard-table-note" hidden>No physical copies yet. Add copies to this book to begin.</p>
            </section>
            <noscript><p class="library-preview-note">Enable JavaScript to view and manage mock inventory.</p></noscript>
        </main>
    </div>
    <dialog id="inventory-add-dialog" class="management-dialog management-delete-dialog" aria-labelledby="inventory-add-title">
        <h2 id="inventory-add-title">Add physical copies</h2>
        <p>Each copy receives a unique accession number.</p>
        <form id="inventory-add-form" novalidate>
            <div class="library-field"><label for="inventory-add-book">Book</label><select id="inventory-add-book" required aria-describedby="inventory-add-error"></select></div>
            <div class="library-field"><label for="inventory-add-quantity">Number of copies</label><input id="inventory-add-quantity" type="number" min="1" max="100" step="1" value="1" required aria-describedby="inventory-add-error"></div>
            <div class="library-field"><label for="inventory-add-status">Initial status</label><select id="inventory-add-status" aria-describedby="inventory-add-error"><option>Available</option><option>Unavailable</option></select></div>
            <p id="inventory-add-error" class="library-field-error" role="alert" hidden></p>
            <div class="management-dialog-actions"><button id="inventory-add-cancel" class="management-secondary-button" type="button">Cancel</button><button class="library-primary-button" type="submit">Add copies</button></div>
        </form>
    </dialog>
    <script id="inventory-mock-data" type="application/json"><?= json_encode($inventory, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?></script>
</body>
</html>
