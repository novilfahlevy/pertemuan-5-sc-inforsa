<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "mading_ft_unmul";
$port = 3360;

$conn = new mysqli($host, $username, $password, $database, $port);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}