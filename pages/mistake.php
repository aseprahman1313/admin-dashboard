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

$whereSql = '';
if (count($where) > 0) {
    $whereSql = 'WHERE ' . implode(' AND ', $where);
}

$query = mysqli_query($conn, "SELECT * FROM mistake $whereSql ORDER BY id DESC");
?>

<div class="card">
    <?php if (isset($_GET['sukses'])) : ?>
        <div class="alert-success">Data mistake berhasil disimpan.</div>
    <?php endif; ?>

    <?php if (isset($_GET['update'])) : ?>
        <div class="alert-success">Data mistake berhasil diupdate.</div>
    <?php endif; ?>

    <?php if (isset($_GET['hapus'])) : ?>
        <div class="alert-danger">Data mistake berhasil dihapus.</div>
    <?php endif; ?>

    <div class="card" style="margin-bottom: 24px;">
    <div class="page-header">
        <div>
            <h3>Filter Rekapan Mistake</h3>
            <p class="section-subtitle">Cari data berdasarkan nama, tanggal, atau user input.</p>
        </div>
    </div>

    <form method="GET" action="index.php" class="filter-form">
        <input type="hidden" name="page" value="mistake">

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
            <a href="index.php?page=mistake" class="btn-reset-link">Reset</a>
        </div>
    </form>
</div>

    <div class="page-header">
        <div>
            <h3>Rekapan Mistake</h3>
            <p class="section-subtitle">Daftar data mistake yang sudah diinput.</p>
        </div>

        <button type="button" class="btn-add" onclick="openModal('modalMistake')">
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
                    <th>Jenis Mistake</th>
                    <th>Lampiran Screenshot</th>
                    <th>Diinput Oleh</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($query) > 0) : ?>
                    <?php $no = 1; while($row = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['tanggal']); ?></td>
                        <td><?= htmlspecialchars($row['nama_karyawan']); ?></td>
                        <td><span class="badge-soft"><?= htmlspecialchars($row['jenis_mistake']); ?></span></td>
                        <td>
                            <?php if (!empty($row['lampiran_screenshot'])) : ?>
                                <button
                                    type="button"
                                    class="btn-preview"
                                    onclick="showLampiranModal('<?= htmlspecialchars($row['lampiran_screenshot'], ENT_QUOTES); ?>')">
                                    Lihat Lampiran
                                </button>
                            <?php else : ?>
                                <span class="text-muted">Tidak ada</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row['input_by_nama']); ?></td>
                        <td>
                            <div class="action-buttons">
                                <button
                                    type="button"
                                    class="btn-edit"
                                    onclick="openEditMistake(
                                        '<?= $row['id']; ?>',
                                        '<?= $row['tanggal']; ?>',
                                        '<?= htmlspecialchars($row['nama_karyawan'], ENT_QUOTES); ?>',
                                        '<?= htmlspecialchars($row['jenis_mistake'], ENT_QUOTES); ?>',
                                        '<?= htmlspecialchars($row['lampiran_screenshot'], ENT_QUOTES); ?>'
                                    )">
                                    Edit
                                </button>

                                <a class="btn-delete-link" href="process/delete-mistake.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin hapus data ini?')">
    Hapus
</a>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                <?php else : ?>
                    <tr class="empty-row">
                        <td colspan="7">Belum ada data mistake.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="modalMistake" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Tambah Rekapan Mistake</h2>
            <button type="button" class="modal-close" onclick="closeModal('modalMistake')">&times;</button>
        </div>

        <form action="process/save-mistake.php" method="POST">
            <label>Tanggal</label>
            <input type="date" name="tanggal" required>

            <label>Nama Karyawan</label>
            <select name="nama_karyawan" required>
                <option value="">Pilih Nama Karyawan</option>
                <?php foreach ($daftar_karyawan as $nama) : ?>
                    <option value="<?= htmlspecialchars($nama); ?>"><?= htmlspecialchars($nama); ?></option>
                <?php endforeach; ?>
            </select>

            <label>Jenis Mistake</label>
            <input type="text" name="jenis_mistake" required>

            <label>Lampiran Screenshot (Link Share / Link Gambar)</label>
            <input type="url" name="lampiran_screenshot" placeholder="https://..." required>

            <div class="modal-actions">
                <button type="submit" class="btn-save">Simpan Data</button>
                <button type="button" class="btn-cancel" onclick="closeModal('modalMistake')">Tutup</button>
            </div>
        </form>
    </div>
</div>

<div id="modalEditMistake" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Rekapan Mistake</h2>
            <button type="button" class="modal-close" onclick="closeModal('modalEditMistake')">&times;</button>
        </div>

        <form action="process/update-mistake.php" method="POST">
            <input type="hidden" name="id" id="edit_id">

            <label>Tanggal</label>
            <input type="date" name="tanggal" id="edit_tanggal" required>

            <label>Nama Karyawan</label>
            <select name="nama_karyawan" id="edit_nama_karyawan" required>
                <option value="">Pilih Nama Karyawan</option>
                <?php foreach ($daftar_karyawan as $nama) : ?>
                    <option value="<?= htmlspecialchars($nama); ?>"><?= htmlspecialchars($nama); ?></option>
                <?php endforeach; ?>
            </select>

            <label>Jenis Mistake</label>
            <input type="text" name="jenis_mistake" id="edit_jenis_mistake" required>

            <label>Lampiran Screenshot (Link Share / Link Gambar)</label>
            <input type="url" name="lampiran_screenshot" id="edit_lampiran_screenshot" placeholder="https://..." required>

            <div class="modal-actions">
                <button type="submit" class="btn-save">Update Data</button>
                <button type="button" class="btn-cancel" onclick="closeModal('modalEditMistake')">Tutup</button>
            </div>
        </form>
    </div>
</div>

<div id="modalLampiranPreview" class="modal">
    <div class="modal-content modal-link-content">
        <div class="modal-header">
            <h2>Preview Lampiran</h2>
            <button type="button" class="modal-close" onclick="closeLampiranModal()">&times;</button>
        </div>

        <div class="lampiran-toolbar">
            <a id="lampiranOpenLink" href="#" target="_blank" class="btn-open-link">Buka Link</a>
        </div>

        <div id="lampiranImageWrap" class="image-preview-wrap" style="display:none;">
            <img id="lampiranImage" src="" alt="Preview Lampiran">
        </div>

        <div id="lampiranFrameWrap" class="lampiran-preview-wrap" style="display:none;">
            <iframe id="lampiranFrame" src="" frameborder="0"></iframe>
        </div>

        <p class="lampiran-note">
            Jika preview tidak tampil, klik tombol <strong>Buka Link</strong>.
        </p>
    </div>
</div>