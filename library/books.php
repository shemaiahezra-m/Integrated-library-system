<?php
// Structured fixtures for the browser-only repository in library.js.
$books = [
    ['id' => 1, 'title' => 'Ways of Reading', 'author' => 'Elena Reyes', 'isbn' => '9780000000019', 'publisher' => 'Example University Press', 'year' => 2024, 'category' => 'Literature & critical studies', 'description' => 'An introduction to reading literature with attention and curiosity.', 'total' => 8, 'available' => 3, 'cover' => 'reading'],
    ['id' => 2, 'title' => 'The Living Landscape', 'author' => 'Daniel Santos', 'isbn' => '9780000000026', 'publisher' => 'Example University Press', 'year' => 2023, 'category' => 'Environmental studies', 'description' => 'A study of the relationships between communities and the environments they inhabit.', 'total' => 5, 'available' => 0, 'cover' => 'landscape'],
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Books · Library Management System</title>
    <link href="../assets/css/library.css" rel="stylesheet">
    <script src="../assets/js/library.js" defer></script>
</head>
<body class="library-app admin-workspace book-management-page">
    <a class="admin-skip-link" href="#book-management-main">Skip to book management</a>
    <div class="admin-layout">
        <aside class="admin-sidebar" aria-label="Library workspace">
            <div class="admin-system-identity">
                <svg width="34" height="34" viewBox="0 0 36 36" fill="none" aria-hidden="true"><path d="M5 8h9a6 6 0 0 1 6 6v15a9 9 0 0 0-6-2H5V8Z" stroke="currentColor" stroke-width="2"/><path d="M31 8h-5a6 6 0 0 0-6 6v15a9 9 0 0 1 6-2h5V8Z" stroke="currentColor" stroke-width="2"/></svg>
                <span>Library<br>Management System</span>
            </div>
            <nav class="admin-navigation" aria-label="Admin navigation">
                <a href="dashboard.php">Dashboard</a>
                <a href="books.php" aria-current="page">Books</a>
                <a href="inventory.php">Inventory</a>
                <button type="button" data-admin-preview="Reservation management">Reservations <span>Coming next</span></button>
            </nav>
            <p class="admin-sidebar-note">Admin workspace</p>
        </aside>
        <main id="book-management-main" class="dashboard-main">
            <header class="dashboard-heading">
                <h1>Books</h1>
                <button id="add-book" class="library-primary-button management-add" type="button" disabled>Add Book</button>
            </header>
            <p class="management-preview-note">Mock records · Changes stay on this page and reset on reload.</p>
            <div id="book-management-status" class="admin-preview-status" role="status" aria-live="polite" aria-atomic="true" hidden></div>
            <form id="management-filters" class="management-filters" role="search" aria-label="Search registered books">
                <div class="library-field"><label for="management-search">Search by title, author, or ISBN</label><input id="management-search" type="search" placeholder="Search books" aria-controls="management-book-rows" disabled></div>
                <div class="library-field"><label for="management-category">Category</label><select id="management-category" aria-controls="management-book-rows" disabled><option value="">All categories</option></select></div>
                <button id="management-clear" class="management-text-button" type="button" hidden>Clear filters</button>
            </form>
            <p id="management-result-count" class="dashboard-table-note" role="status" aria-live="polite"></p>
            <div id="management-table-wrap" class="admin-table-scroll" role="region" aria-label="Registered books table" tabindex="0">
                <table class="admin-table management-table">
                    <caption class="admin-visually-hidden">Registered mock books with copy availability and editing actions</caption>
                    <thead><tr><th scope="col">Book / Author</th><th scope="col">ISBN</th><th scope="col">Category / Year</th><th scope="col">Total copies</th><th scope="col">Available</th><th scope="col">Actions</th></tr></thead>
                    <tbody id="management-book-rows"></tbody>
                </table>
            </div>
            <section id="management-empty" class="management-empty" hidden><h2 id="management-empty-title">No books registered.</h2><p id="management-empty-message">Add a book to start your collection.</p></section>
            <noscript><p class="library-preview-note">Enable JavaScript to load and manage the mock collection.</p></noscript>
        </main>
    </div>
    <dialog id="book-editor" class="management-dialog" aria-labelledby="book-editor-title" aria-describedby="book-editor-note">
        <h2 id="book-editor-title">Add Book</h2>
        <p id="book-editor-note">All fields are required. New copies are available immediately in this preview.</p>
        <form id="book-editor-form" novalidate>
            <div class="management-form-grid">
                <div class="library-field"><label for="book-title">Book title</label><input id="book-title" type="text" maxlength="200" required aria-describedby="book-title-error"><p id="book-title-error" class="library-field-error" hidden></p></div>
                <div class="library-field"><label for="book-author">Author</label><input id="book-author" type="text" maxlength="160" required aria-describedby="book-author-error"><p id="book-author-error" class="library-field-error" hidden></p></div>
                <div class="library-field"><label for="book-isbn">ISBN</label><input id="book-isbn" type="text" maxlength="32" required aria-describedby="book-isbn-error"><p id="book-isbn-error" class="library-field-error" hidden></p></div>
                <div class="library-field"><label for="book-publisher">Publisher</label><input id="book-publisher" type="text" maxlength="160" required aria-describedby="book-publisher-error"><p id="book-publisher-error" class="library-field-error" hidden></p></div>
                <div class="library-field"><label for="book-year">Publication year</label><input id="book-year" type="number" min="1" max="9999" step="1" required aria-describedby="book-year-error"><p id="book-year-error" class="library-field-error" hidden></p></div>
                <div class="library-field"><label for="book-category">Category</label><input id="book-category" type="text" maxlength="100" required aria-describedby="book-category-error"><p id="book-category-error" class="library-field-error" hidden></p></div>
                <div class="library-field"><label for="book-total">Total physical copies</label><input id="book-total" type="number" min="0" max="1000000" step="1" required aria-describedby="book-total-error"><p id="book-total-error" class="library-field-error" hidden></p></div>
                <div class="library-field management-field-wide"><label for="book-description">Description</label><textarea id="book-description" rows="4" maxlength="5000" required aria-describedby="book-description-error"></textarea><p id="book-description-error" class="library-field-error" hidden></p></div>
            </div>
            <div class="management-dialog-actions"><button id="book-editor-cancel" class="management-secondary-button" type="button">Cancel</button><button class="library-primary-button" type="submit">Save Book</button></div>
        </form>
    </dialog>
    <dialog id="book-delete-dialog" class="management-dialog management-delete-dialog" aria-labelledby="book-delete-title" aria-describedby="book-delete-description">
        <h2 id="book-delete-title">Delete book?</h2>
        <p id="book-delete-description"></p>
        <div class="management-dialog-actions"><button id="book-delete-cancel" class="management-secondary-button" type="button" autofocus>Cancel</button><button id="book-delete-confirm" class="management-danger-button" type="button">Delete Book</button></div>
    </dialog>
    <script id="management-mock-data" type="application/json"><?= json_encode($books, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?></script>
</body>
</html>
