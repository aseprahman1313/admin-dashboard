<?php
session_start();
include '../config/database.php';

$id = $_POST['id'];
$tanggal = $_POST['tanggal'];
$nama_karyawan = $_POST['nama_karyawan'];
$shift = $_POST['shift'];
$keterangan = $_POST['keterangan'];

$query = "UPDATE serah_terima SET
            tanggal='$tanggal',
            nama_karyawan='$nama_karyawan',
            shift='$shift',
            keterangan='$keterangan'
          WHERE id='$id'";

if (mysqli_query($conn, $query)) {
    header('Location: ../index.php?page=serah-terima&update=1');
    exit;
} else {
    echo 'Gagal update data serah terima';
}