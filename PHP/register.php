<?php
$db = $db ?? ($GLOBALS['db'] ?? null);
$base = $basePath ?? rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nama === '' || $email === '' || $password === '') {
        $error = 'Semua field wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (!$db) {
        $error = 'Koneksi database belum tersedia.';
    } elseif ($db->findUserByEmail($email) !== null) {
        $error = 'Email sudah terdaftar.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        if ($db->registerUser($nama, $email, $hash)) {
            $success = 'Registrasi berhasil. Silakan login.';
        } else {
            $error = 'Registrasi gagal disimpan.';
        }
    }
}
?>
<h2>Register</h2>
<?php if ($error !== ''): ?>
    <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<?php if ($success !== ''): ?>
    <p><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<form method="post">
    <label>Nama</label><br>
    <input type="text" name="nama" required><br><br>
    <label>Email</label><br>
    <input type="email" name="email" required><br><br>
    <label>Password</label><br>
    <input type="password" name="password" required><br><br>
    <button type="submit">Daftar</button>
</form>
<p><a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/auth/login">Sudah punya akun? Login</a></p>