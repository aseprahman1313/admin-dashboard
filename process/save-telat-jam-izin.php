<?php
session_start();
include '../config/database.php';

$tanggal = $_POST['tanggal'];
$nama_karyawan = $_POST['nama_karyawan'];
$jam_izin = $_POST['jam_izin'];
$keterangan = $_POST['keterangan'];
$input_by_user_id = $_SESSION['user_id'];
$input_by_nama = $_SESSION['nama_lengkap'];

$query = "INSERT INTO telat_jam_izin (tanggal, nama_karyawan, jam_izin, keterangan, input_by_user_id, input_by_nama)
          VALUES ('$tanggal', '$nama_karyawan', '$jam_izin', '$keterangan', '$input_by_user_id', '$input_by_nama')";

if (mysqli_query($conn, $query)) {
    header('Location: ../index.php?page=telat-jam-izin&sukses=1');
    exit;
} else {
    echo 'Gagal menyimpan data telat jam izin';
}