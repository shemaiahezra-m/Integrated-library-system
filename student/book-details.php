<?php
// Temporary presentation data only. Replace this lookup with API data later.
$books = [
    1 => [
        'title' => 'Ways of Reading',
        'author' => 'Elena Reyes',
        'isbn' => '978-0-00-000001-9',
        'publisher' => 'Example University Press',
        'year' => 2024,
        'category' => 'Literature & critical studies',
        'description' => 'An introduction to reading literature with attention and curiosity. Through discussions of narrative, language, and context, this sample volume explores how readers build meaning and encounter perspectives beyond their own.',
        'total' => 8,
        'available' => 3,
        'cover' => 'reading',
    ],
    2 => [
        'title' => 'The Living Landscape',
        'author' => 'Daniel Santos',
        'isbn' => '978-0-00-000002-6',
        'publisher' => 'Example University Press',
        'year' => 2023,
        'category' => 'Environmental studies',
        'description' => 'A study of the relationships between communities and the environments they inhabit. This sample volume introduces ecological thinking through observations of landscapes, natural systems, and the everyday choices that shape them.',
        'total' => 5,
        'available' => 0,
        'cover' => 'landscape',
    ],
];

// A missing ID previews book 1; malformed and unknown IDs show a not-found state.
$rawId = $_GET['id'] ?? '1';
$id = is_string($rawId) ? filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) : false;
$book = $id !== false ? ($books[$id] ?? null) : null;
if ($book === null) {
    http_response_code(404);
}
function escapeBookText(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Book details in the University Digital Library student portal.">
    <title><?= $book ? escapeBookText($book['title']) : 'Book not found' ?> · Student Portal</title>
    <link href="../assets/css/student.css" rel="stylesheet">
    <script src="../assets/js/student.js" defer></script>
</head>
<body class="student-portal book-details-page">
    <a class="portal-skip-link" href="#book-main">Skip to book details</a>
    <div class="portal-shell">
        <header class="portal-header">
            <svg class="portal-mark" width="36" height="36" viewBox="0 0 36 36" fill="none" aria-hidden="true"><path d="M5 8h9a6 6 0 0 1 6 6v15a9 9 0 0 0-6-2H5V8Z" stroke="currentColor" stroke-width="2"/><path d="M31 8h-5a6 6 0 0 0-6 6v15a9 9 0 0 1 6-2h5V8Z" stroke="currentColor" stroke-width="2"/></svg>
            <div class="portal-identity"><span class="portal-brand">Student Portal</span><span class="portal-context">University Digital Library</span></div>
        </header>
        <main id="book-main" class="book-main">
            <nav aria-label="Catalog navigation">
                <a class="catalog-back" href="books.php"><svg width="20" height="18" viewBox="0 0 24 20" fill="none" aria-hidden="true"><path d="M21 10H4m6-6-6 6 6 6" stroke="currentColor" stroke-width="1.5"/></svg>Back to catalog</a>
            </nav>
            <?php if ($book): ?>
                <article class="book-detail-layout" aria-labelledby="book-title">
                    <figure class="book-cover-area">
                        <div class="detail-cover detail-cover--<?= escapeBookText($book['cover']) ?>" role="img" aria-label="Illustrative mock cover of <?= escapeBookText($book['title']) ?> by <?= escapeBookText($book['author']) ?>">
                            <span class="detail-cover-title" aria-hidden="true"><?= escapeBookText($book['title']) ?></span>
                            <span class="detail-cover-art" aria-hidden="true"></span>
                            <span class="detail-cover-author" aria-hidden="true"><?= escapeBookText($book['author']) ?></span>
                        </div>
                        <figcaption>Illustrative cover · Mock catalog data</figcaption>
                    </figure>
                    <div class="book-information">
                        <h1 id="book-title"><?= escapeBookText($book['title']) ?></h1>
                        <p class="book-author">by <?= escapeBookText($book['author']) ?></p>
                        <section class="book-reservation" aria-labelledby="availability-title">
                            <div class="availability-heading">
                                <h2 id="availability-title" class="availability-status<?= $book['available'] === 0 ? ' availability-status--unavailable' : '' ?>">
                                    <span class="availability-dot" aria-hidden="true"></span><?= $book['available'] > 0 ? 'Available to reserve' : 'Currently unavailable' ?>
                                </h2>
                                <p id="book-copy-count"><?= $book['available'] ?> of <?= $book['total'] ?> copies available</p>
                            </div>
                            <button id="reserve-book" class="portal-primary-button" type="button" data-book-id="<?= $id ?>" data-available="<?= $book['available'] ?>" aria-describedby="book-copy-count reservation-note" disabled>Reserve Book</button>
                            <p id="reservation-note" class="reservation-note"><?= $book['available'] > 0 ? 'Preview only. Reservations are not connected yet.' : 'All copies are currently in use. Reservations are unavailable.' ?></p>
                            <?php if ($book['available'] > 0): ?><noscript><p class="reservation-note">Enable JavaScript to try the reservation preview.</p></noscript><?php endif; ?>
                            <div id="reservation-status" class="reservation-status" role="status" aria-live="polite" aria-atomic="true" hidden></div>
                        </section>
                        <section class="book-about" aria-labelledby="about-book-title">
                            <h2 id="about-book-title">About this book</h2>
                            <p><?= escapeBookText($book['description']) ?></p>
                        </section>
                        <dl class="book-metadata">
                            <div><dt>ISBN</dt><dd><?= escapeBookText($book['isbn']) ?></dd></div>
                            <div><dt>Publisher</dt><dd><?= escapeBookText($book['publisher']) ?></dd></div>
                            <div><dt>Publication year</dt><dd><?= $book['year'] ?></dd></div>
                            <div><dt>Category</dt><dd><?= escapeBookText($book['category']) ?></dd></div>
                            <div><dt>Total copies</dt><dd><?= $book['total'] ?></dd></div>
                            <div><dt>Available copies</dt><dd><?= $book['available'] ?></dd></div>
                        </dl>
                    </div>
                </article>
            <?php else: ?>
                <section class="book-not-found" aria-labelledby="not-found-title">
                    <h1 id="not-found-title">Book not found.</h1>
                    <p>This book is not in the mock catalog. Check the book ID or return to the catalog.</p>
                </section>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
