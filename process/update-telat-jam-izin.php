<?php
session_start();
include '../config/database.php';

$id = $_POST['id'];
$tanggal = $_POST['tanggal'];
$nama_karyawan = $_POST['nama_karyawan'];
$jam_izin = $_POST['jam_izin'];
$keterangan = $_POST['keterangan'];

$query = "UPDATE telat_jam_izin SET
            tanggal='$tanggal',
            nama_karyawan='$nama_karyawan',
            jam_izin='$jam_izin',
            keterangan='$keterangan'
          WHERE id='$id'";

if (mysqli_query($conn, $query)) {
    header('Location: ../index.php?page=telat-jam-izin&update=1');
    exit;
} else {
    echo 'Gagal update data telat jam izin';
}