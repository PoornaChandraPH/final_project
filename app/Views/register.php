<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Account</title>
</head>
<body>
    <?= view('partials/navigation') ?>
    <h1>Create Account</h1>
    <p>Create an account to log in.</p>

    <?php if ($errors): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="<?= site_url('register') ?>" method="post">
        <?= csrf_field() ?>
        <p>
            <label for="full_name">Full name</label><br>
            <input id="full_name" name="full_name" type="text" maxlength="100" required>
        </p>
        <p>
            <label for="email">Email</label><br>
            <input id="email" name="email" type="email" maxlength="150" autocomplete="email" required>
        </p>
        <p>
            <label for="password">Password (at least 8 characters)</label><br>
            <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>
        </p>
        <p>
            <label for="password_confirm">Confirm password</label><br>
            <input id="password_confirm" name="password_confirm" type="password" minlength="8" autocomplete="new-password" required>
        </p>
        <button type="submit">Create Account</button>
    </form>
</body>
</html>
