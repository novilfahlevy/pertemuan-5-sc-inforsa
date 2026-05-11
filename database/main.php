<?php

function getPengumuman($conn)
{
    // Siapkan query SQL
    $sql = "SELECT * FROM pengumuman";
    $result = $conn->query($sql);
    $pengumuman = [];

    // Ngecek apakah datanya ada di database
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $pengumuman[] = [
                'judul' => $row['judul'],
                'slug' => $row['slug'],
                'tanggal' => $row['tanggal'],
                'deskripsi' => $row['deskripsi'],
                'belum_dibaca' => $row['belum_dibaca'],
                'kategori' => $row['kategori']
            ];
        }
    }

    return $pengumuman;
}

function getPengumumanByKategori($conn, $kategori)
{
    // Siapkan query SQL
    $sql = "SELECT * FROM pengumuman WHERE kategori = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $kategori);
    $stmt->execute();
    $result = $stmt->get_result();

    $pengumuman = [];

    // Ngecek apakah datanya ada di database
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $pengumuman[] = [
                'judul' => $row['judul'],
                'slug' => $row['slug'],
                'tanggal' => $row['tanggal'],
                'deskripsi' => $row['deskripsi'],
                'belum_dibaca' => $row['belum_dibaca'],
                'kategori' => $row['kategori']
            ];
        }
    }

    return $pengumuman;
}

function getPengumumanBySlug($conn, $slug)
{
    $sql = "SELECT * FROM pengumuman WHERE slug = ? LIMIT 1";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        return null;
    }

    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stmt->close();
        return [
            'judul' => $row['judul'],
            'slug' => $row['slug'],
            'tanggal' => $row['tanggal'],
            'deskripsi' => $row['deskripsi'],
            'belum_dibaca' => $row['belum_dibaca'],
            'kategori' => $row['kategori']
        ];
    }

    $stmt->close();
    return null;
}
