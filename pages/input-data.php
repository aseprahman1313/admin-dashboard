<div class="card">
    <h3>Form Input Data</h3>
    <br>

    <form action="process/save-data.php" method="POST">
        <div style="margin-bottom: 15px;">
            <label>Nama</label><br>
            <input type="text" name="nama" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Kategori</label><br>
            <select name="kategori" required>
                <option value="">Pilih Kategori</option>
                <option value="Pengajuan">Pengajuan</option>
                <option value="Stok">Stok</option>
                <option value="Absensi">Absensi</option>
                <option value="Laporan">Laporan</option>
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Tanggal</label><br>
            <input type="date" name="tanggal" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Status</label><br>
            <select name="status" required>
                <option value="Pending">Pending</option>
                <option value="Selesai">Selesai</option>
                <option value="Diproses">Diproses</option>
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Keterangan</label><br>
            <textarea name="keterangan" rows="5"></textarea>
        </div>

        <button type="submit">Simpan Data</button>
    </form>
</div>