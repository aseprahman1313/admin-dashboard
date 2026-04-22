<?php
include '../config/database.php';

$nama       = $_POST['nama'];
$kategori   = $_POST['kategori'];
$tanggal    = $_POST['tanggal'];
$status     = $_POST['status'];
$keterangan = $_POST['keterangan'];

$query = "INSERT INTO data_input (nama, kategori, tanggal, status, keterangan)
          VALUES ('$nama', '$kategori', '$tanggal', '$status', '$keterangan')";

if (mysqli_query($conn, $query)) {
    header('Location: ../index.php?page=input-data');
} else {
    echo "Gagal menyimpan data";
}