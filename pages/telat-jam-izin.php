<?php
include 'config/database.php';
include 'includes/nama-karyawan.php';

$cari_nama = $_GET['cari_nama'] ?? '';
$tanggal = $_GET['tanggal'] ?? '';
$user_input = $_GET['user_input'] ?? '';

$where = [];

if (!empty($cari_nama)) {
    $where[] = "nama_karyawan LIKE '%" . mysqli_real_escape_string($conn, $cari_nama) . "%'";
}
if (!empty($tanggal)) {
    $where[] = "tanggal = '" . mysqli_real_escape_string($conn, $tanggal) . "'";
}
if (!empty($user_input)) {
    $where[] = "input_by_nama LIKE '%" . mysqli_real_escape_string($conn, $user_input) . "%'";
}

$whereSql = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';
$query = mysqli_query($conn, "SELECT * FROM telat_jam_izin $whereSql ORDER BY id DESC");
?>

<div class="card" style="margin-bottom: 24px;">
    <div class="page-header">
        <div>
            <h3>Filter Data Telat Jam Izin</h3>
            <p class="section-subtitle">Cari berdasarkan nama, tanggal, dan user input.</p>
        </div>
    </div>

    <form method="GET" action="index.php" class="filter-form">
        <input type="hidden" name="page" value="telat-jam-izin">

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
                <label>User Input</label>
                <input type="text" name="user_input" value="<?= htmlspecialchars($user_input); ?>" placeholder="Cari user input">
            </div>
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn-save">Cari Data</button>
            <a href="index.php?page=telat-jam-izin" class="btn-reset-link">Reset</a>
        </div>
    </form>
</div>

<div class="card">
    <?php if (isset($_GET['sukses'])) : ?>
        <div class="alert-success">Data telat jam izin berhasil disimpan.</div>
    <?php endif; ?>
    <?php if (isset($_GET['update'])) : ?>
        <div class="alert-success">Data telat jam izin berhasil diupdate.</div>
    <?php endif; ?>
    <?php if (isset($_GET['hapus'])) : ?>
        <div class="alert-danger">Data telat jam izin berhasil dihapus.</div>
    <?php endif; ?>

    <div class="page-header">
        <div>
            <h3>Data Telat Jam Izin</h3>
            <p class="section-subtitle">Daftar data telat jam izin yang sudah diinput.</p>
        </div>

        <button type="button" class="btn-add" onclick="openModal('modalTelatIzin')">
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
                    <th>Jam Izin</th>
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
                            <td><span class="badge-yellow"><?= htmlspecialchars(substr($row['jam_izin'], 0, 5)); ?></span></td>
                            <td><?= htmlspecialchars($row['keterangan']); ?></td>
                            <td><?= htmlspecialchars($row['input_by_nama']); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <button
                                        type="button"
                                        class="btn-edit"
                                        onclick="openEditTelatIzin(
                                            '<?= $row['id']; ?>',
                                            '<?= $row['tanggal']; ?>',
                                            '<?= htmlspecialchars($row['nama_karyawan'], ENT_QUOTES); ?>',
                                            '<?= $row['jam_izin']; ?>',
                                            '<?= htmlspecialchars($row['keterangan'], ENT_QUOTES); ?>'
                                        )">
                                        Edit
                                    </button>
                                    <a class="btn-delete-link" href="process/delete-telat-jam-izin.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin hapus data ini?')">
                                        Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr class="empty-row">
                        <td colspan="7">Belum ada data telat jam izin.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="modalTelatIzin" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Tambah Data Telat Jam Izin</h2>
            <button type="button" class="modal-close" onclick="closeModal('modalTelatIzin')">&times;</button>
        </div>

        <form action="process/save-telat-jam-izin.php" method="POST">
            <label>Tanggal</label>
            <input type="date" name="tanggal" required>

            <label>Nama Karyawan</label>
            <select name="nama_karyawan" required>
                <option value="">Pilih Nama Karyawan</option>
                <?php foreach ($daftar_karyawan as $nama) : ?>
                    <option value="<?= htmlspecialchars($nama); ?>"><?= htmlspecialchars($nama); ?></option>
                <?php endforeach; ?>
            </select>

            <label>Jam Izin</label>
            <input type="time" name="jam_izin" required>

            <label>Keterangan</label>
            <textarea name="keterangan" rows="4"></textarea>

            <div class="modal-actions">
                <button type="submit" class="btn-save">Simpan Data</button>
                <button type="button" class="btn-cancel" onclick="closeModal('modalTelatIzin')">Tutup</button>
            </div>
        </form>
    </div>
</div>

<div id="modalEditTelatIzin" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Data Telat Jam Izin</h2>
            <button type="button" class="modal-close" onclick="closeModal('modalEditTelatIzin')">&times;</button>
        </div>

        <form action="process/update-telat-jam-izin.php" method="POST">
            <input type="hidden" name="id" id="edit_telat_izin_id">

            <label>Tanggal</label>
            <input type="date" name="tanggal" id="edit_telat_izin_tanggal" required>

            <label>Nama Karyawan</label>
            <select name="nama_karyawan" id="edit_telat_izin_nama_karyawan" required>
                <option value="">Pilih Nama Karyawan</option>
                <?php foreach ($daftar_karyawan as $nama) : ?>
                    <option value="<?= htmlspecialchars($nama); ?>"><?= htmlspecialchars($nama); ?></option>
                <?php endforeach; ?>
            </select>

            <label>Jam Izin</label>
            <input type="time" name="jam_izin" id="edit_telat_izin_jam" required>

            <label>Keterangan</label>
            <textarea name="keterangan" id="edit_telat_izin_keterangan" rows="4"></textarea>

            <div class="modal-actions">
                <button type="submit" class="btn-save">Update Data</button>
                <button type="button" class="btn-cancel" onclick="closeModal('modalEditTelatIzin')">Tutup</button>
            </div>
        </form>
    </div>
</div>