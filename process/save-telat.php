<?php
session_start();
include '../config/database.php';

$tanggal = $_POST['tanggal'];
$nama_karyawan = $_POST['nama_karyawan'];
$shift_kerja = $_POST['shift_kerja'];
$hadir_di_office = $_POST['hadir_di_office'];
$keterangan = $_POST['keterangan'];
$input_by_user_id = $_SESSION['user_id'];
$input_by_nama = $_SESSION['nama_lengkap'];

$shiftTimestamp = strtotime($shift_kerja);
$hadirTimestamp = strtotime($hadir_di_office);

if ($hadirTimestamp > $shiftTimestamp) {
    $selisihMenit = floor(($hadirTimestamp - $shiftTimestamp) / 60);

    $jam = floor($selisihMenit / 60);
    $menit = $selisihMenit % 60;

    if ($jam > 0 && $menit > 0) {
        $total_telat = "Telat {$jam} jam {$menit} menit";
    } elseif ($jam > 0) {
        $total_telat = "Telat {$jam} jam";
    } else {
        $total_telat = "Telat {$menit} menit";
    }
} else {
    $total_telat = "Tidak telat";
}

$query = "INSERT INTO data_telat 
    (tanggal, nama_karyawan, shift_kerja, hadir_di_office, total_telat, keterangan, input_by_user_id, input_by_nama)
    VALUES 
    ('$tanggal', '$nama_karyawan', '$shift_kerja', '$hadir_di_office', '$total_telat', '$keterangan', '$input_by_user_id', '$input_by_nama')";

if (mysqli_query($conn, $query)) {
    header('Location: ../index.php?page=telat&sukses=1');
    exit;
} else {
    echo 'Gagal menyimpan data telat';
}