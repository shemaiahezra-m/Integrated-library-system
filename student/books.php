<?php
// Temporary catalog records; keep IDs and fields aligned with book-details.php.
// This array can later be populated from REST API responses.
$books = [
    ['id' => 1, 'title' => 'Ways of Reading', 'author' => 'Elena Reyes', 'category' => 'Literature & critical studies', 'total' => 8, 'available' => 3, 'cover' => 'reading'],
    ['id' => 2, 'title' => 'The Living Landscape', 'author' => 'Daniel Santos', 'category' => 'Environmental studies', 'total' => 5, 'available' => 0, 'cover' => 'landscape'],
];
$categories = array_values(array_unique(array_column($books, 'category')));
sort($categories);
function escapeCatalogText(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Browse and search the University Digital Library book catalog.">
    <title>Book catalog · Student Portal</title>
    <link href="../assets/css/student.css" rel="stylesheet">
    <script src="../assets/js/student.js" defer></script>
</head>
<body class="student-portal catalog-page">
    <a class="portal-skip-link" href="#catalog-main">Skip to catalog</a>
    <div class="portal-shell">
        <header class="portal-header">
            <svg class="portal-mark" width="36" height="36" viewBox="0 0 36 36" fill="none" aria-hidden="true"><path d="M5 8h9a6 6 0 0 1 6 6v15a9 9 0 0 0-6-2H5V8Z" stroke="currentColor" stroke-width="2"/><path d="M31 8h-5a6 6 0 0 0-6 6v15a9 9 0 0 1 6-2h5V8Z" stroke="currentColor" stroke-width="2"/></svg>
            <div class="portal-identity"><span class="portal-brand">Student Portal</span><span class="portal-context">University Digital Library</span></div>
        </header>
        <main id="catalog-main" class="catalog-main">
            <div class="catalog-heading">
                <h1>Book catalog</h1>
                <p class="catalog-preview">Mock collection · Illustrative covers</p>
            </div>
            <form id="catalog-filters" class="catalog-filters" role="search" aria-label="Search the book catalog">
                <div class="catalog-search-field">
                    <label class="form-label" for="catalog-search">Search by title or author</label>
                    <input class="form-control" id="catalog-search" type="search" placeholder="Enter a title or author" autocomplete="off" aria-controls="catalog-collection" disabled>
                </div>
                <div class="catalog-category-field">
                    <label class="form-label" for="catalog-category">Category</label>
                    <select class="form-control" id="catalog-category" aria-controls="catalog-collection" disabled>
                        <option value="">All categories</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= escapeCatalogText($category) ?>"><?= escapeCatalogText($category) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button class="portal-primary-button catalog-search-button" type="submit" disabled>Search</button>
            </form>
            <noscript><p class="reservation-note">Enable JavaScript to search and filter. All books are shown below.</p></noscript>
            <div class="catalog-results-bar">
                <p id="catalog-result-count" role="status" aria-live="polite" aria-atomic="true"><?= count($books) ?> books</p>
                <button id="catalog-clear" class="catalog-clear" type="button" hidden>Clear filters</button>
            </div>
            <ul id="catalog-collection" class="catalog-collection" aria-label="Books">
                <?php foreach ($books as $book): ?>
                    <li class="catalog-entry" data-title="<?= escapeCatalogText($book['title']) ?>" data-author="<?= escapeCatalogText($book['author']) ?>" data-category="<?= escapeCatalogText($book['category']) ?>">
                        <article aria-labelledby="catalog-title-<?= $book['id'] ?>">
                            <div class="catalog-cover-stage">
                                <div class="detail-cover detail-cover--<?= escapeCatalogText($book['cover']) ?>" role="img" aria-label="Illustrative cover of <?= escapeCatalogText($book['title']) ?>">
                                    <span class="detail-cover-title" aria-hidden="true"><?= escapeCatalogText($book['title']) ?></span>
                                    <span class="detail-cover-art" aria-hidden="true"></span>
                                    <span class="detail-cover-author" aria-hidden="true"><?= escapeCatalogText($book['author']) ?></span>
                                </div>
                            </div>
                            <div class="catalog-entry-info">
                                <h2 id="catalog-title-<?= $book['id'] ?>"><?= escapeCatalogText($book['title']) ?></h2>
                                <p class="catalog-author"><?= escapeCatalogText($book['author']) ?></p>
                                <p class="availability-status<?= $book['available'] === 0 ? ' availability-status--unavailable' : '' ?>"><span class="availability-dot" aria-hidden="true"></span><?= $book['available'] > 0 ? 'Available' : 'Currently unavailable' ?></p>
                                <p class="catalog-copy-count"><?= $book['available'] ?> of <?= $book['total'] ?> copies available</p>
                                <a class="catalog-details-link" href="book-details.php?id=<?= $book['id'] ?>" aria-label="View details for <?= escapeCatalogText($book['title']) ?>">View Details<svg width="20" height="18" viewBox="0 0 24 20" fill="none" aria-hidden="true"><path d="M3 10h17m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.5"/></svg></a>
                            </div>
                        </article>
                    </li>
                <?php endforeach; ?>
            </ul>
            <section id="catalog-empty" class="catalog-empty" aria-labelledby="catalog-empty-title" hidden>
                <h2 id="catalog-empty-title">No matching books.</h2>
                <p>Try another title or author, or clear your filters.</p>
            </section>
        </main>
    </div>
</body>
</html>
