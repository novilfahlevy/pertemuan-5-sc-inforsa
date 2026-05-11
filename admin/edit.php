<?php

require './auth.php';

if (apakahAdminSudahLogin() == false) {
    header("Location: login.php");
    exit();
}

require '../database/koneksi.php';
require '../database/admin.php';

// Ambil slug dari URL
$slug = $_GET['slug'] ?? null;

$pengumuman = getPengumumanBySlug($conn, $slug);

// Jika pengumuman tidak ada, redirect ke halaman index
if (!$pengumuman) {
    header('Location: index.php');
    exit();
}

$error = null;

if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $tanggal = $_POST['tanggal'];
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];
    
    $updateSukses = updatePengumuman($conn, $slug, $judul, $tanggal, $kategori, $deskripsi);
    
    if ($updateSukses) {
        header("Location: index.php");
    } else {
        $error = "Gagal memperbarui data: " . $conn->error;
    }
}

?>

<?php require './layouts/header.php'; ?>

<div class="admin-container">
    <header class="admin-header">
        <div>
            <h1>Halo, <?= $_SESSION['admin_username'] ?>..</h1>
            <p>Edit data pengumuman untuk website mading.</p>
        </div>
        <div class="header-actions">
            <a href="index.php" class="btn-secondary">Kembali</a>
        </div>
    </header>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>

    <form method="post" class="form-card">
        <label for="judul">Judul</label>
        <input type="text" id="judul" name="judul" value="<?= $pengumuman['judul'] ?>" required>

        <label for="tanggal">Tanggal</label>
        <input type="date" id="tanggal" name="tanggal" value="<?= date('Y-m-d', strtotime($pengumuman['tanggal'])) ?>" required>

        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori" required>
            <option value="akademik" <?= $pengumuman['kategori'] === 'akademik' ? 'selected' : '' ?>>Akademik</option>
            <option value="organisasi" <?= $pengumuman['kategori'] === 'organisasi' ? 'selected' : '' ?>>Organisasi</option>
            <option value="event" <?= $pengumuman['kategori'] === 'event' ? 'selected' : '' ?>>Event</option>
        </select>

        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="6" required><?= $pengumuman['deskripsi'] ?></textarea>

        <button type="submit" name="simpan" class="btn-primary">Update Data</button>
    </form>
</div>

<?php require './layouts/footer.php'; ?>