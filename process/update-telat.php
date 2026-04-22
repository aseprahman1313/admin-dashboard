<?php
session_start();
include '../config/database.php';

$id = $_POST['id'];
$tanggal = $_POST['tanggal'];
$nama_karyawan = $_POST['nama_karyawan'];
$shift_kerja = $_POST['shift_kerja'];
$hadir_di_office = $_POST['hadir_di_office'];
$keterangan = $_POST['keterangan'];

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

$query = "UPDATE data_telat SET
            tanggal='$tanggal',
            nama_karyawan='$nama_karyawan',
            shift_kerja='$shift_kerja',
            hadir_di_office='$hadir_di_office',
            total_telat='$total_telat',
            keterangan='$keterangan'
          WHERE id='$id'";

if (mysqli_query($conn, $query)) {
    header('Location: ../index.php?page=telat&update=1');
    exit;
} else {
    echo 'Gagal update data telat';
}