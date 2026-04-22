<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'dashboard_app';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}