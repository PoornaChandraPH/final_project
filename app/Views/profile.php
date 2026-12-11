<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My profile</title>
</head>
<body>
    <?= view('partials/navigation') ?>
    <h1>My profile</h1>
    <p>Name: <?= esc($user['full_name']) ?></p>
    <p>Email: <?= esc($user['email']) ?></p>
</body>
</html>
