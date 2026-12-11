<nav>
    <a href="<?= site_url('/') ?>">News</a> |
    <a href="<?= site_url('about') ?>">About</a> |
    <?php if (session()->get('user_id')): ?>
        <a href="<?= site_url('profile') ?>">Profile</a> |
        <a href="<?= site_url('logout') ?>">Log out</a>
    <?php else: ?>
        <a href="<?= site_url('login') ?>">Login</a> |
        <a href="<?= site_url('register') ?>">Create Account</a>
    <?php endif; ?>
</nav>
<hr>
