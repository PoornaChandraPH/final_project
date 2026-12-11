<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($article['id']) ? 'Edit article' : 'Add article' ?></title>
</head>
<body>
    <?= view('partials/navigation') ?>
    <h1><?= isset($article['id']) ? 'Edit article' : 'Add article' ?></h1>

    <?php if ($errors): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php
    $isEdit = isset($article['id']);
    $action = $isEdit ? site_url('articles/' . $article['id']) : site_url('articles');
    ?>
    <form action="<?= $action ?>" method="post">
        <?= csrf_field() ?>
        <p>
            <label for="title">Title</label><br>
            <input id="title" name="title" type="text" maxlength="180" value="<?= esc($article['title'] ?? '') ?>" required>
        </p>
        <p>
            <label for="summary">Summary</label><br>
            <textarea id="summary" name="summary" maxlength="2000" rows="3" required><?= esc($article['summary'] ?? '') ?></textarea>
        </p>
        <p>
            <label for="body">Article text</label><br>
            <textarea id="body" name="body" maxlength="10000" rows="8" required><?= esc($article['body'] ?? '') ?></textarea>
        </p>
        <button type="submit"><?= $isEdit ? 'Save changes' : 'Add article' ?></button>
    </form>
</body>
</html>
