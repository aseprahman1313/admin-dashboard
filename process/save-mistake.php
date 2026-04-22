<?php
session_start();
include '../config/database.php';

$tanggal = $_POST['tanggal'];
$nama_karyawan = $_POST['nama_karyawan'];
$jenis_mistake = $_POST['jenis_mistake'];
$lampiran_screenshot = $_POST['lampiran_screenshot'];
$input_by_user_id = $_SESSION['user_id'];
$input_by_nama = $_SESSION['nama_lengkap'];

$query = "INSERT INTO mistake (tanggal, nama_karyawan, jenis_mistake, lampiran_screenshot, input_by_user_id, input_by_nama)
          VALUES ('$tanggal', '$nama_karyawan', '$jenis_mistake', '$lampiran_screenshot', '$input_by_user_id', '$input_by_nama')";

if (mysqli_query($conn, $query)) {
    header('Location: ../index.php?page=mistake&sukses=1');
    exit;
} else {
    echo 'Gagal menyimpan data mistake';
}