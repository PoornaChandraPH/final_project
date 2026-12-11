<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>News archive</title>
</head>
<body>
    <?= view('partials/navigation') ?>
    <?php if ($message = session()->getFlashdata('message')): ?>
        <p><?= esc($message) ?></p>
    <?php endif; ?>
    <h1>News archive</h1>
    <h2>News archive</h2>
    <form action="<?= site_url('search') ?>" method="get">
        <label for="q">Search articles</label>
        <input id="q" name="q" type="search" required>
        <button type="submit">Search</button>
    </form>
    <?php if (session()->get('user_id')): ?>
        <p><a href="<?= site_url('articles/new') ?>">Add an article</a></p>
    <?php endif; ?>
    <?php foreach ($articles as $article): ?>
        <article>
            <h3><?= esc($article['title']) ?></h3>
            <p><?= esc($article['summary']) ?></p>
            <a href="<?= site_url('article/' . $article['slug']) ?>">View article</a>
            <?php if (session()->get('user_id')): ?>
                <a href="<?= site_url('articles/' . $article['id'] . '/edit') ?>">Edit</a>
                <form action="<?= site_url('articles/' . $article['id'] . '/delete') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit">Delete</button>
                </form>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
    <footer>
        <p>© <?= date('Y') ?></p>
    </footer>
</body>
</html>
