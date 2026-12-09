<?php
// The including page supplies 'catalog' (also book details) or 'reservations'.
$studentNavActive = $studentNavActive ?? 'catalog';
?>
<header class="student-navbar" data-student-navbar>
    <a class="student-navbar-brand" href="books.php" aria-label="Library Portal — Book Catalog">
        <svg width="34" height="34" viewBox="0 0 36 36" fill="none" aria-hidden="true"><path d="M5 8h9a6 6 0 0 1 6 6v15a9 9 0 0 0-6-2H5V8Z" stroke="currentColor" stroke-width="1.7"/><path d="M31 8h-5a6 6 0 0 0-6 6v15a9 9 0 0 1 6-2h5V8Z" stroke="currentColor" stroke-width="1.7"/></svg>
        <span>Library Portal</span>
    </a>
    <button class="student-navbar-toggle" type="button" aria-expanded="false" aria-controls="student-navbar-links" hidden>
        <span>Menu</span><svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.5"/></svg>
    </button>
    <nav id="student-navbar-links" class="student-navbar-links" aria-label="Student Portal navigation">
        <a class="student-navbar-link" href="books.php"<?= $studentNavActive === 'catalog' ? ' aria-current="page"' : '' ?>>Book Catalog</a>
        <a class="student-navbar-link" href="reservations.php"<?= $studentNavActive === 'reservations' ? ' aria-current="page"' : '' ?>>My Reservations</a>
        <details class="student-account-dropdown">
            <summary>Student Account<svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m4 6 4 4 4-4" stroke="currentColor" stroke-width="1.5"/></svg></summary>
            <div class="student-account-options">
                <a href="logout.php">Logout</a>
            </div>
        </details>
    </nav>
</header>
