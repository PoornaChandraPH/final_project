<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
</head>
<body>
    <?= view('partials/navigation') ?>
    <h1>Login</h1>
    <p>Use your account to sign in.</p>

    <?php if ($message): ?>
        <p><?= esc($message) ?></p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p><?= esc($error) ?></p>
    <?php endif; ?>

    <form action="<?= site_url('login') ?>" method="post">
        <?= csrf_field() ?>
        <p>
            <label for="email">Email</label><br>
            <input id="email" name="email" type="email" autocomplete="username" required>
        </p>
        <p>
            <label for="password">Password</label><br>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
        </p>
        <button type="submit">Login</button>
    </form>

    <p>Demo login: <code>demo@example.com</code> / <code>Demo@123</code></p>
</body>
</html>
