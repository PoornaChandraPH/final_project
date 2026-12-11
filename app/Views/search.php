<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search news</title>
</head>
<body>
    <?= view('partials/navigation') ?>
    <h1>Search news</h1>
    <form action="<?= site_url('search') ?>" method="get">
        <label for="q">Search articles</label>
        <input id="q" name="q" type="search" value="<?= esc($query) ?>" required>
        <button type="submit">Search</button>
    </form>

    <?php if ($query !== ''): ?>
        <h2>Results for “<?= esc($query) ?>”</h2>
        <?php if ($articles): ?>
            <?php foreach ($articles as $article): ?>
                <article>
                    <h3><?= esc($article['title']) ?></h3>
                    <p><?= esc($article['summary']) ?></p>
                    <a href="<?= site_url('article/' . $article['slug']) ?>">View article</a>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No articles matched your search.</p>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>
