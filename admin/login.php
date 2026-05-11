<?php

require '../database/koneksi.php';
require '../database/admin.php';
require 'auth.php';

$error = null;

if (isset($_POST['submit-login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $akun = getAkunAdmin($conn, $username);
    
    if ($akun && $password == $akun['password']) {
        login($akun['id'], $akun['username']);
        header('Location: index.php');
    } else {
        $error = 'Username atau password salah.'; // Provide feedback on failure
    }
}

?>

<?php require './layouts/header.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card">
        <h1>Login Admin</h1>
        <p>Masuk untuk mengelola data pengumuman.</p>

        <?php if ($error): ?>
            <div class="alert alert-error"> <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?> </div>
        <?php endif; ?>

        <form method="post" class="form-grid">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" name="submit-login" class="btn-primary">Login</button>
        </form>

        <a href="../index.php" class="link-back">Kembali ke halaman publik</a>
    </div>
</div>

<?php require './layouts/footer.php'; ?>