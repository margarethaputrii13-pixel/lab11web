<?php
$db = $db ?? ($GLOBALS['db'] ?? null);
$base = $basePath ?? rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $user = $db ? $db->findUserByEmail($email) : null;
    if ($user !== null && password_verify($password, $user['password_hash'])) {
        Auth::login($user);
        header('Location: ' . $base . '/dashboard/index');
        exit;
    }

    $error = 'Email atau password salah.';
}
?>
<h2>Login</h2>
<?php if ($error !== ''): ?>
    <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<form method="post">
    <label>Email</label><br>
    <input type="email" name="email" required><br><br>
    <label>Password</label><br>
    <input type="password" name="password" required><br><br>
    <button type="submit">Masuk</button>
</form>
<p><a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/auth/register">Belum punya akun? Register</a></p>