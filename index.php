<?php

include 'database/koneksi.php';
include 'database/main.php';

// variabel
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : null;

if ($kategori) {
    $pengumuman = getPengumumanByKategori($conn, $kategori);
} else {
    $pengumuman = getPengumuman($conn);
}

?>

  <?php require 'layouts/header.php'; ?>

    <section style="text-align: center; margin-bottom: 50px;">
      <input type="text" style="padding: 10px; width: 60%;" id="input-pencarian">
    </section>

    <main>
      <?php foreach ($pengumuman as $item): ?>
        <article>
          <div class="badge">Terbaru</div>
          <h2><?php echo $item['judul']; ?></h2>
          <p class="tanggal">Diposting pada: <?php echo $item['tanggal']; ?></p>
          <p class="deskripsi">
            <?php echo $item['deskripsi']; ?>
          </p>
          <a href="pengumuman.php?slug=<?php echo $item['slug']; ?>" target="_blank"
            >Baca Selengkapnya</a>
        </article>
      <?php endforeach; ?>
    </main>

    <?php require 'layouts/footer.php'; ?>