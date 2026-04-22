<?php
session_start();
include '../config/database.php';

$tanggal = $_POST['tanggal'];
$nama_karyawan = $_POST['nama_karyawan'];
$shift = $_POST['shift'];
$keterangan = $_POST['keterangan'];
$input_by_user_id = $_SESSION['user_id'];
$input_by_nama = $_SESSION['nama_lengkap'];

$query = "INSERT INTO serah_terima (tanggal, nama_karyawan, shift, keterangan, input_by_user_id, input_by_nama)
          VALUES ('$tanggal', '$nama_karyawan', '$shift', '$keterangan', '$input_by_user_id', '$input_by_nama')";

if (mysqli_query($conn, $query)) {
    header('Location: ../index.php?page=serah-terima&sukses=1');
    exit;
} else {
    echo 'Gagal menyimpan data serah terima';
}