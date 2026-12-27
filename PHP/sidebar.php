<?php $base = rtrim($basePath ?? '/lab10_php_oop', '/'); ?>
<nav>
    <?php if (Auth::check()): ?>
        <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/dashboard/index">Dashboard</a>
        <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/artikel/index">Daftar Artikel</a>
        <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/artikel/tambah">Tambah Artikel</a>
        <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/auth/logout">Logout</a>
    <?php else: ?>
        <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/auth/login">Login</a>
        <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/auth/register">Registrasi</a>
    <?php endif; ?>
</nav>
