<?php

require './auth.php';

if (apakahAdminSudahLogin() == false) {
    header("Location: login.php");
    exit();
}

require '../database/koneksi.php';
require '../database/admin.php';

$slug = $_GET['slug'] ?? '';
hapusPengumuman($conn, $slug);
header("Location: index.php");