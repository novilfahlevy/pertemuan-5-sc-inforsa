<?php

require './auth.php';

if (apakahAdminSudahLogin() == false) {
    header("Location: login.php");
    exit();
}

require '../database/koneksi.php';
require '../database/admin.php';

$error = null;

if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $tanggal = $_POST['tanggal'];
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];

    // Simpan data ke database
    $slug = strtolower(str_replace(' ', '-', $judul)) . '-' . time();
    $sql = "INSERT INTO pengumuman (judul, tanggal, kategori, deskripsi, slug) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $judul, $tanggal, $kategori, $deskripsi, $slug);

    if ($stmt->execute()) {
        header("Location: index.php");
    } else {
        $error = "Gagal menyimpan data: " . $conn->error;
    }
}

?>

<?php require './layouts/header.php'; ?>

<div class="admin-container">
    <header class="admin-header">
        <div>
            <h1>Halo, <?= $_SESSION['admin_username'] ?>..</h1>
            <p>Tambah data pengumuman untuk website mading.</p>
        </div>
        <div class="header-actions">
            <a href="index.php" class="btn-secondary">Kembali</a>
        </div>
    </header>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= $error; ?></div>
    <?php endif; ?>

    <form method="post" class="form-card">
        <label for="judul">Judul</label>
        <input type="text" id="judul" name="judul" required>

        <label for="tanggal">Tanggal</label>
        <input type="date" id="tanggal" name="tanggal" required>

        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori" required>
            <option value="akademik">Akademik</option>
            <option value="organisasi">Organisasi</option>
            <option value="event">Event</option>
        </select>

        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="6" required></textarea>

        <button type="submit" name="simpan" class="btn-primary">Simpan Data</button>
    </form>
</div>

<?php require './layouts/footer.php'; ?>