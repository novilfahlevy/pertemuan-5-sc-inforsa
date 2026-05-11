<?php

function getAkunAdmin($conn, $username) {
    $sql = "SELECT * FROM admin WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    } else {
        return null;
    }
}

function getPengumuman($conn) {
    $sql = "SELECT * FROM pengumuman ORDER BY tanggal DESC";
    $result = $conn->query($sql);

    $daftarPengumuman = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $daftarPengumuman[] = $row;
        }
    }
    return $daftarPengumuman;
}

function getPengumumanBySlug($conn, $slug) {
    $sql = "SELECT * FROM pengumuman WHERE slug = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    } else {
        return null;
    }
}

function updatePengumuman($conn, $slug, $judul, $tanggal, $kategori, $deskripsi) {
    $sql = "UPDATE pengumuman SET judul = ?, tanggal = ?, kategori = ?, deskripsi = ? WHERE slug = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $judul, $tanggal, $kategori, $deskripsi, $slug);
    return $stmt->execute();
}

function hapusPengumuman($conn, $slug) {
    $sql = "DELETE FROM pengumuman WHERE slug = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $slug);
    return $stmt->execute();
}