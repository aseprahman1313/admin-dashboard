<?php
session_start();
include '../config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    mysqli_query($conn, "DELETE FROM serah_terima WHERE id = $id");
}

header('Location: ../index.php?page=serah-terima&hapus=1');
exit;