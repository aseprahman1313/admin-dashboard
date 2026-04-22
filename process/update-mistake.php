<?php
session_start();
include '../config/database.php';

$id = $_POST['id'];
$tanggal = $_POST['tanggal'];
$nama_karyawan = $_POST['nama_karyawan'];
$jenis_mistake = $_POST['jenis_mistake'];
$lampiran_screenshot = $_POST['lampiran_screenshot'];

$query = "UPDATE mistake 
          SET tanggal='$tanggal',
              nama_karyawan='$nama_karyawan',
              jenis_mistake='$jenis_mistake',
              lampiran_screenshot='$lampiran_screenshot'
          WHERE id='$id'";

if (mysqli_query($conn, $query)) {
    header('Location: ../index.php?page=mistake&update=1');
    exit;
} else {
    echo 'Gagal update data mistake';
}