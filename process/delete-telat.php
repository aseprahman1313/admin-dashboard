<?php
session_start();
include '../config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    mysqli_query($conn, "DELETE FROM data_telat WHERE id = $id");
}

header('Location: ../index.php?page=telat&hapus=1');
exit;