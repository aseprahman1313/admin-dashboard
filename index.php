<?php
include 'auth/session.php';
$page = $_GET['page'] ?? 'dashboard';
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>
<?php include 'includes/topbar.php'; ?>

<?php
if ($page == 'dashboard') {
    include 'pages/dashboard.php';
} elseif ($page == 'mistake') {
    include 'pages/mistake.php';
} elseif ($page == 'telat') {
    include 'pages/telat.php';
} elseif ($page == 'telat-jam-izin') {
    include 'pages/telat-jam-izin.php';
} elseif ($page == 'serah-terima') {
    include 'pages/serah-terima.php';
}
?>

<?php include 'includes/footer.php'; ?>