</div>
</div>

<script>
function openModal(id) {
    document.getElementById(id).style.display = 'flex';
}

function closeModal(id) {
    document.getElementById(id).style.display = 'none';
}

function openEditMistake(id, tanggal, namaKaryawan, jenisMistake, lampiranScreenshot) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_tanggal').value = tanggal;
    document.getElementById('edit_nama_karyawan').value = namaKaryawan;
    document.getElementById('edit_jenis_mistake').value = jenisMistake;
    document.getElementById('edit_lampiran_screenshot').value = lampiranScreenshot;
    openModal('modalEditMistake');
}

function isDirectImage(url) {
    return /\.(jpg|jpeg|png|gif|webp|bmp|svg)(\?.*)?$/i.test(url);
}

function showLampiranModal(url) {
    const imageWrap = document.getElementById('lampiranImageWrap');
    const imageEl = document.getElementById('lampiranImage');
    const frameWrap = document.getElementById('lampiranFrameWrap');
    const frameEl = document.getElementById('lampiranFrame');
    const openLink = document.getElementById('lampiranOpenLink');

    openLink.href = url;

    imageWrap.style.display = 'none';
    frameWrap.style.display = 'none';
    imageEl.src = '';
    frameEl.src = '';

    if (isDirectImage(url)) {
        imageEl.src = url;
        imageWrap.style.display = 'flex';
    } else {
        frameEl.src = url;
        frameWrap.style.display = 'block';
    }

    openModal('modalLampiranPreview');
}

function closeLampiranModal() {
    document.getElementById('lampiranImage').src = '';
    document.getElementById('lampiranFrame').src = '';
    closeModal('modalLampiranPreview');
}

function openEditTelat(id, tanggal, namaKaryawan, shiftKerja, hadirDiOffice, keterangan) {
    document.getElementById('edit_telat_id').value = id;
    document.getElementById('edit_telat_tanggal').value = tanggal;
    document.getElementById('edit_telat_nama_karyawan').value = namaKaryawan;
    document.getElementById('edit_telat_shift_kerja').value = shiftKerja;
    document.getElementById('edit_telat_hadir_di_office').value = hadirDiOffice.substring(0, 5);
    document.getElementById('edit_telat_keterangan').value = keterangan;
    openModal('modalEditTelat');
}

function openEditTelatIzin(id, tanggal, namaKaryawan, jamIzin, keterangan) {
    document.getElementById('edit_telat_izin_id').value = id;
    document.getElementById('edit_telat_izin_tanggal').value = tanggal;
    document.getElementById('edit_telat_izin_nama_karyawan').value = namaKaryawan;
    document.getElementById('edit_telat_izin_jam').value = jamIzin.substring(0, 5);
    document.getElementById('edit_telat_izin_keterangan').value = keterangan;
    openModal('modalEditTelatIzin');
}

function openEditSerahTerima(id, tanggal, namaKaryawan, shift, keterangan) {
    document.getElementById('edit_serah_id').value = id;
    document.getElementById('edit_serah_tanggal').value = tanggal;
    document.getElementById('edit_serah_nama_karyawan').value = namaKaryawan;
    document.getElementById('edit_serah_shift').value = shift;
    document.getElementById('edit_serah_keterangan').value = keterangan;
    openModal('modalEditSerahTerima');
}
window.addEventListener('click', function(event) {
    document.querySelectorAll('.modal').forEach(function(modal) {
        if (event.target === modal) {
            if (modal.id === 'modalLampiranPreview') {
                closeLampiranModal();
            } else {
                modal.style.display = 'none';
            }
        }
    });
});
</script>

</body>
</html>