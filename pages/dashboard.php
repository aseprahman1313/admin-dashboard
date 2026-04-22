<?php
include 'config/database.php';

$tanggal_dari = $_GET['tanggal_dari'] ?? '';
$tanggal_sampai = $_GET['tanggal_sampai'] ?? '';

$whereMistake = "";
$whereTelat = "";
$whereIzin = "";
$whereSerah = "";

if (!empty($tanggal_dari) && !empty($tanggal_sampai)) {
    $whereMistake = "WHERE tanggal BETWEEN '$tanggal_dari' AND '$tanggal_sampai'";
    $whereTelat = "WHERE tanggal BETWEEN '$tanggal_dari' AND '$tanggal_sampai'";
    $whereIzin = "WHERE tanggal BETWEEN '$tanggal_dari' AND '$tanggal_sampai'";
    $whereSerah = "WHERE tanggal BETWEEN '$tanggal_dari' AND '$tanggal_sampai'";
}

$totalMistake = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM mistake $whereMistake"));
$totalTelat = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM data_telat $whereTelat"));
$totalTelatIzin = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM telat_jam_izin $whereIzin"));
$totalSerahTerima = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM serah_terima $whereSerah"));

$telatHariIni = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM data_telat WHERE tanggal = CURDATE()"));
$mistakeHariIni = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM mistake WHERE tanggal = CURDATE()"));

$dataTerbaru = mysqli_query($conn, "
    SELECT 'Mistake' AS jenis_data, tanggal, nama_karyawan, input_by_nama, created_at
    FROM mistake
    UNION ALL
    SELECT 'Telat' AS jenis_data, tanggal, nama_karyawan, input_by_nama, created_at
    FROM data_telat
    UNION ALL
    SELECT 'Telat Jam Izin' AS jenis_data, tanggal, nama_karyawan, input_by_nama, created_at
    FROM telat_jam_izin
    UNION ALL
    SELECT 'Serah Terima' AS jenis_data, tanggal, nama_karyawan, input_by_nama, created_at
    FROM serah_terima
    ORDER BY created_at DESC
    LIMIT 10
");
?>

<div class="hero-card welcome-card">
    <div>
        <span class="welcome-badge">WELCOME</span>
        <h2><?= htmlspecialchars($_SESSION['nama_lengkap']); ?></h2>
        <p>Ringkasan data operasional dan monitoring terbaru.</p>
    </div>
</div>

<div class="card" style="margin-bottom: 24px;">
    <div class="page-header">
        <div>
            <h3>Filter Tanggal Dashboard</h3>
            <p class="section-subtitle">Tampilkan ringkasan berdasarkan rentang tanggal.</p>
        </div>
    </div>

    <form method="GET" action="index.php" class="filter-form">
        <input type="hidden" name="page" value="dashboard">

        <div class="filter-grid">
            <div>
                <label>Tanggal Dari</label>
                <input type="date" name="tanggal_dari" value="<?= htmlspecialchars($tanggal_dari); ?>">
            </div>
            <div>
                <label>Tanggal Sampai</label>
                <input type="date" name="tanggal_sampai" value="<?= htmlspecialchars($tanggal_sampai); ?>">
            </div>
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn-save">Cari Data</button>
            <a href="index.php?page=dashboard" class="btn-reset-link">Reset</a>
        </div>
    </form>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">⚠️</div>
        <p>Total Mistake</p>
        <h3><?= $totalMistake; ?></h3>
    </div>
    <div class="stat-card">
        <div class="stat-icon">⏰</div>
        <p>Total Telat</p>
        <h3><?= $totalTelat; ?></h3>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🕒</div>
        <p>Total Telat Jam Izin</p>
        <h3><?= $totalTelatIzin; ?></h3>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🤝</div>
        <p>Total Serah Terima</p>
        <h3><?= $totalSerahTerima; ?></h3>
    </div>
</div>

<div class="stats-grid" style="margin-top: -6px;">
    <div class="stat-card">
        <div class="stat-icon">📅</div>
        <p>Mistake Hari Ini</p>
        <h3><?= $mistakeHariIni; ?></h3>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🚨</div>
        <p>Telat Hari Ini</p>
        <h3><?= $telatHariIni; ?></h3>
    </div>
</div>

<div class="card">
    <div class="page-header">
        <div>
            <h3>Data Terbaru</h3>
            <p class="section-subtitle">10 data terakhir dari semua menu.</p>
        </div>
    </div>

    <div class="table-wrap">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Jenis Data</th>
                    <th>Tanggal</th>
                    <th>Nama Karyawan</th>
                    <th>Diinput Oleh</th>
                    <th>Waktu Input</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($dataTerbaru) > 0) : ?>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($dataTerbaru)) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><span class="badge-soft"><?= htmlspecialchars($row['jenis_data']); ?></span></td>
                            <td><?= htmlspecialchars($row['tanggal']); ?></td>
                            <td><?= htmlspecialchars($row['nama_karyawan']); ?></td>
                            <td><?= htmlspecialchars($row['input_by_nama']); ?></td>
                            <td><?= htmlspecialchars($row['created_at']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr class="empty-row">
                        <td colspan="6">Belum ada data terbaru.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>