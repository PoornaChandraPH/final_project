<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($article['title']) ?></title>
</head>
<body>
    <?= view('partials/navigation') ?>
    <?php if ($message = session()->getFlashdata('message')): ?>
        <p><?= esc($message) ?></p>
    <?php endif; ?>
    <p><a href="<?= site_url('/') ?>">News archive</a></p>
    <article>
        <h1><?= esc($article['title']) ?></h1>
        <p><?= esc($article['summary']) ?></p>
        <p><?= esc($article['body']) ?></p>
    </article>
</body>
</html>
