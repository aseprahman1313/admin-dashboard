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
    $where[] = "shift_kerja = '" . mysqli_real_escape_string($conn, $shift) . "'";
}

if (!empty($user_input)) {
    $where[] = "input_by_nama LIKE '%" . mysqli_real_escape_string($conn, $user_input) . "%'";
}

$whereSql = '';
if (count($where) > 0) {
    $whereSql = 'WHERE ' . implode(' AND ', $where);
}

$query = mysqli_query($conn, "SELECT * FROM data_telat $whereSql ORDER BY id DESC");
?>

<div class="card">
    <?php if (isset($_GET['sukses'])) : ?>
        <div class="alert-success">Data telat berhasil disimpan.</div>
    <?php endif; ?>

    <?php if (isset($_GET['update'])) : ?>
        <div class="alert-success">Data telat berhasil diupdate.</div>
    <?php endif; ?>

    <?php if (isset($_GET['hapus'])) : ?>
        <div class="alert-danger">Data telat berhasil dihapus.</div>
    <?php endif; ?>

    <div class="card" style="margin-bottom: 24px;">
    <div class="page-header">
        <div>
            <h3>Filter Data Telat</h3>
            <p class="section-subtitle">Cari berdasarkan nama, tanggal, shift, dan user input.</p>
        </div>
    </div>

    <form method="GET" action="index.php" class="filter-form">
        <input type="hidden" name="page" value="telat">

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
                <label>Shift Kerja</label>
                <select name="shift">
                    <option value="">Semua Shift</option>
                    <option value="07:45:00" <?= $shift == '07:45:00' ? 'selected' : ''; ?>>07:45</option>
                    <option value="09:45:00" <?= $shift == '09:45:00' ? 'selected' : ''; ?>>09:45</option>
                    <option value="10:45:00" <?= $shift == '10:45:00' ? 'selected' : ''; ?>>10:45</option>
                    <option value="11:45:00" <?= $shift == '11:45:00' ? 'selected' : ''; ?>>11:45</option>
                    <option value="13:45:00" <?= $shift == '13:45:00' ? 'selected' : ''; ?>>13:45</option>
                    <option value="15:45:00" <?= $shift == '15:45:00' ? 'selected' : ''; ?>>15:45</option>
                    <option value="17:45:00" <?= $shift == '17:45:00' ? 'selected' : ''; ?>>17:45</option>
                    <option value="19:45:00" <?= $shift == '19:45:00' ? 'selected' : ''; ?>>19:45</option>
                    <option value="21:45:00" <?= $shift == '21:45:00' ? 'selected' : ''; ?>>21:45</option>
                </select>
            </div>

            <div>
                <label>User Input</label>
                <input type="text" name="user_input" value="<?= htmlspecialchars($user_input); ?>" placeholder="Cari user input">
            </div>
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn-save">Cari Data</button>
            <a href="index.php?page=telat" class="btn-reset-link">Reset</a>
        </div>
    </form>
</div>
    <div class="page-header">
        <div>
            <h3>Data Telat</h3>
            <p class="section-subtitle">Daftar data telat yang sudah diinput.</p>
        </div>

        <button type="button" class="btn-add" onclick="openModal('modalTelat')">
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
                    <th>Shift Kerja</th>
                    <th>Hadir di Office</th>
                    <th>Total Telat</th>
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
                            <td><span class="badge-soft"><?= htmlspecialchars(substr($row['shift_kerja'], 0, 5)); ?></span></td>
                            <td><span class="badge-soft"><?= htmlspecialchars(substr($row['hadir_di_office'], 0, 5)); ?></span></td>
                            <td><?= htmlspecialchars($row['total_telat']); ?></td>
                            <td><?= htmlspecialchars($row['keterangan']); ?></td>
                            <td><?= htmlspecialchars($row['input_by_nama']); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <button
                                        type="button"
                                        class="btn-edit"
                                        onclick="openEditTelat(
                                            '<?= $row['id']; ?>',
                                            '<?= $row['tanggal']; ?>',
                                            '<?= htmlspecialchars($row['nama_karyawan'], ENT_QUOTES); ?>',
                                            '<?= $row['shift_kerja']; ?>',
                                            '<?= $row['hadir_di_office']; ?>',
                                            '<?= htmlspecialchars($row['keterangan'], ENT_QUOTES); ?>'
                                        )">
                                        Edit
                                    </button>

                                    <a class="btn-delete-link"
                                       href="process/delete-telat.php?id=<?= $row['id']; ?>"
                                       onclick="return confirm('Yakin ingin hapus data ini?')">
                                        Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr class="empty-row">
                        <td colspan="9">Belum ada data telat.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="modalTelat" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Tambah Data Telat</h2>
            <button type="button" class="modal-close" onclick="closeModal('modalTelat')">&times;</button>
        </div>

        <form action="process/save-telat.php" method="POST">
            <label>Tanggal</label>
            <input type="date" name="tanggal" required>

            <label>Nama Karyawan</label>
            <select name="nama_karyawan" required>
                <option value="">Pilih Nama Karyawan</option>
                <?php foreach ($daftar_karyawan as $nama) : ?>
                    <option value="<?= htmlspecialchars($nama); ?>"><?= htmlspecialchars($nama); ?></option>
                <?php endforeach; ?>
            </select>

            <label>Shift Kerja</label>
            <select name="shift_kerja" required>
                <option value="">Pilih Shift Kerja</option>
                <option value="07:45:00">07:45</option>
                <option value="09:45:00">09:45</option>
                <option value="10:45:00">10:45</option>
                <option value="11:45:00">11:45</option>
                <option value="13:45:00">13:45</option>
                <option value="15:45:00">15:45</option>
                <option value="17:45:00">17:45</option>
                <option value="19:45:00">19:45</option>
                <option value="21:45:00">21:45</option>
            </select>

            <label>Hadir di Office</label>
            <input type="time" name="hadir_di_office" required>

            <label>Keterangan</label>
            <textarea name="keterangan" rows="4"></textarea>

            <div class="modal-actions">
                <button type="submit" class="btn-save">Simpan Data</button>
                <button type="button" class="btn-cancel" onclick="closeModal('modalTelat')">Tutup</button>
            </div>
        </form>
    </div>
</div>

<div id="modalEditTelat" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Data Telat</h2>
            <button type="button" class="modal-close" onclick="closeModal('modalEditTelat')">&times;</button>
        </div>

        <form action="process/update-telat.php" method="POST">
            <input type="hidden" name="id" id="edit_telat_id">

            <label>Tanggal</label>
            <input type="date" name="tanggal" id="edit_telat_tanggal" required>

            <label>Nama Karyawan</label>
            <select name="nama_karyawan" id="edit_telat_nama_karyawan" required>
                <option value="">Pilih Nama Karyawan</option>
                <?php foreach ($daftar_karyawan as $nama) : ?>
                    <option value="<?= htmlspecialchars($nama); ?>"><?= htmlspecialchars($nama); ?></option>
                <?php endforeach; ?>
            </select>

            <label>Shift Kerja</label>
            <select name="shift_kerja" id="edit_telat_shift_kerja" required>
                <option value="">Pilih Shift Kerja</option>
                <option value="07:45:00">07:45</option>
                <option value="09:45:00">09:45</option>
                <option value="10:45:00">10:45</option>
                <option value="11:45:00">11:45</option>
                <option value="13:45:00">13:45</option>
                <option value="15:45:00">15:45</option>
                <option value="17:45:00">17:45</option>
                <option value="19:45:00">19:45</option>
                <option value="21:45:00">21:45</option>
            </select>

            <label>Hadir di Office</label>
            <input type="time" name="hadir_di_office" id="edit_telat_hadir_di_office" required>

            <label>Keterangan</label>
            <textarea name="keterangan" id="edit_telat_keterangan" rows="4"></textarea>

            <div class="modal-actions">
                <button type="submit" class="btn-save">Update Data</button>
                <button type="button" class="btn-cancel" onclick="closeModal('modalEditTelat')">Tutup</button>
            </div>
        </form>
    </div>
</div>