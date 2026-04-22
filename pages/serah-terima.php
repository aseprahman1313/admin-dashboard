<?php
include 'config/database.php';
include 'includes/nama-karyawan.php';

$cari_nama = $_GET['cari_nama'] ?? '';
$tanggal = $_GET['tanggal'] ?? '';
$shift = $_GET['shift'] ?? '';
$user_input = $_GET['user_input'] ?? '';

$where = [];

if (!empty($cari_nama)) {
    $where[] = "nama_karyawan LIKE '%" . mysqli_real_escape_string($conn, $cari_nama) . "%'";
}
if (!empty($tanggal)) {
    $where[] = "tanggal = '" . mysqli_real_escape_string($conn, $tanggal) . "'";
}
if (!empty($shift)) {
    $where[] = "shift = '" . mysqli_real_escape_string($conn, $shift) . "'";
}
if (!empty($user_input)) {
    $where[] = "input_by_nama LIKE '%" . mysqli_real_escape_string($conn, $user_input) . "%'";
}

$whereSql = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';
$query = mysqli_query($conn, "SELECT * FROM serah_terima $whereSql ORDER BY id DESC");
?>

<div class="card" style="margin-bottom: 24px;">
    <div class="page-header">
        <div>
            <h3>Filter Serah Terima</h3>
            <p class="section-subtitle">Cari berdasarkan nama, tanggal, shift, dan user input.</p>
        </div>
    </div>

    <form method="GET" action="index.php" class="filter-form">
        <input type="hidden" name="page" value="serah-terima">

        <div class="filter-grid">
            <div>
                <label>Nama Karyawan</label>
                <input type="text" name="cari_nama" value="<?= htmlspecialchars($cari_nama); ?>" placeholder="Cari nama karyawan">
            </div>
            <div>
                <label>Tanggal</label>
                <input type="date" name="tanggal" value="<?= htmlspecialchars($tanggal); ?>">
            </div>
            <div>
                <label>Shift</label>
                <select name="shift">
                    <option value="">Semua Shift</option>
                    <option value="Pagi" <?= $shift == 'Pagi' ? 'selected' : ''; ?>>Pagi</option>
                    <option value="Siang" <?= $shift == 'Siang' ? 'selected' : ''; ?>>Siang</option>
                    <option value="Malam" <?= $shift == 'Malam' ? 'selected' : ''; ?>>Malam</option>
                </select>
            </div>
            <div>
                <label>User Input</label>
                <input type="text" name="user_input" value="<?= htmlspecialchars($user_input); ?>" placeholder="Cari user input">
            </div>
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn-save">Cari Data</button>
            <a href="index.php?page=serah-terima" class="btn-reset-link">Reset</a>
        </div>
    </form>
</div>

<div class="card">
    <?php if (isset($_GET['sukses'])) : ?>
        <div class="alert-success">Data serah terima berhasil disimpan.</div>
    <?php endif; ?>
    <?php if (isset($_GET['update'])) : ?>
        <div class="alert-success">Data serah terima berhasil diupdate.</div>
    <?php endif; ?>
    <?php if (isset($_GET['hapus'])) : ?>
        <div class="alert-danger">Data serah terima berhasil dihapus.</div>
    <?php endif; ?>

    <div class="page-header">
        <div>
            <h3>Serah Terima</h3>
            <p class="section-subtitle">Daftar data serah terima yang sudah diinput.</p>
        </div>

        <button type="button" class="btn-add" onclick="openModal('modalSerahTerima')">
            + Tambah Data
        </button>
    </div>

    <div class="table-wrap">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Karyawan</th>
                    <th>Shift</th>
                    <th>Keterangan</th>
                    <th>Diinput Oleh</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($query) > 0) : ?>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($query)) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['tanggal']); ?></td>
                            <td><?= htmlspecialchars($row['nama_karyawan']); ?></td>
                            <td><span class="badge-green"><?= htmlspecialchars($row['shift']); ?></span></td>
                            <td><?= htmlspecialchars($row['keterangan']); ?></td>
                            <td><?= htmlspecialchars($row['input_by_nama']); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <button
                                        type="button"
                                        class="btn-edit"
                                        onclick="openEditSerahTerima(
                                            '<?= $row['id']; ?>',
                                            '<?= $row['tanggal']; ?>',
                                            '<?= htmlspecialchars($row['nama_karyawan'], ENT_QUOTES); ?>',
                                            '<?= htmlspecialchars($row['shift'], ENT_QUOTES); ?>',
                                            '<?= htmlspecialchars($row['keterangan'], ENT_QUOTES); ?>'
                                        )">
                                        Edit
                                    </button>
                                    <a class="btn-delete-link" href="process/delete-serah-terima.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin hapus data ini?')">
                                        Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr class="empty-row">
                        <td colspan="7">Belum ada data serah terima.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="modalSerahTerima" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Tambah Serah Terima</h2>
            <button type="button" class="modal-close" onclick="closeModal('modalSerahTerima')">&times;</button>
        </div>

        <form action="process/save-serah-terima.php" method="POST">
            <label>Tanggal</label>
            <input type="date" name="tanggal" required>

            <label>Nama Karyawan</label>
            <select name="nama_karyawan" required>
                <option value="">Pilih Nama Karyawan</option>
                <?php foreach ($daftar_karyawan as $nama) : ?>
                    <option value="<?= htmlspecialchars($nama); ?>"><?= htmlspecialchars($nama); ?></option>
                <?php endforeach; ?>
            </select>

            <label>Shift</label>
            <select name="shift" required>
                <option value="">Pilih Shift</option>
                <option value="Pagi">Pagi</option>
                <option value="Siang">Siang</option>
                <option value="Malam">Malam</option>
            </select>

            <label>Keterangan</label>
            <textarea name="keterangan" rows="4"></textarea>

            <div class="modal-actions">
                <button type="submit" class="btn-save">Simpan Data</button>
                <button type="button" class="btn-cancel" onclick="closeModal('modalSerahTerima')">Tutup</button>
            </div>
        </form>
    </div>
</div>

<div id="modalEditSerahTerima" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Serah Terima</h2>
            <button type="button" class="modal-close" onclick="closeModal('modalEditSerahTerima')">&times;</button>
        </div>

        <form action="process/update-serah-terima.php" method="POST">
            <input type="hidden" name="id" id="edit_serah_id">

            <label>Tanggal</label>
            <input type="date" name="tanggal" id="edit_serah_tanggal" required>

            <label>Nama Karyawan</label>
            <select name="nama_karyawan" id="edit_serah_nama_karyawan" required>
                <option value="">Pilih Nama Karyawan</option>
                <?php foreach ($daftar_karyawan as $nama) : ?>
                    <option value="<?= htmlspecialchars($nama); ?>"><?= htmlspecialchars($nama); ?></option>
                <?php endforeach; ?>
            </select>

            <label>Shift</label>
            <select name="shift" id="edit_serah_shift" required>
                <option value="">Pilih Shift</option>
                <option value="Pagi">Pagi</option>
                <option value="Siang">Siang</option>
                <option value="Malam">Malam</option>
            </select>

            <label>Keterangan</label>
            <textarea name="keterangan" id="edit_serah_keterangan" rows="4"></textarea>

            <div class="modal-actions">
                <button type="submit" class="btn-save">Update Data</button>
                <button type="button" class="btn-cancel" onclick="closeModal('modalEditSerahTerima')">Tutup</button>
            </div>
        </form>
    </div>
</div>