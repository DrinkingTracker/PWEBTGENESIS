// Pengaturan: satu modal dipakai untuk tambah dan ubah metode pembayaran
const modalMetode = document.getElementById('modal-metode');
const formMetode = document.getElementById('form-metode');

document.querySelector('[data-metode-baru]').addEventListener('click', function () {
    formMetode.reset();
    formMetode.action = formMetode.dataset.urlTambah;
    document.getElementById('metode-method').value = 'POST';
    document.getElementById('metode-judul').textContent = 'Tambah Metode Pembayaran';
    modalMetode.showModal();
});

document.querySelectorAll('[data-metode-ubah]').forEach(function (tombol) {
    tombol.addEventListener('click', function () {
        formMetode.action = tombol.dataset.metodeUbah;
        document.getElementById('metode-method').value = 'PUT';
        document.getElementById('metode-judul').textContent = 'Ubah ' + tombol.dataset.nama;

        document.getElementById('metode-nama').value = tombol.dataset.nama;
        document.getElementById('metode-tipe').value = tombol.dataset.tipe;
        document.getElementById('metode-nomor').value = tombol.dataset.nomor;
        document.getElementById('metode-atas-nama').value = tombol.dataset.atasNama;
        document.getElementById('metode-instruksi').value = tombol.dataset.instruksi;
        document.getElementById('metode-aktif').checked = tombol.hasAttribute('data-aktif');

        modalMetode.showModal();
    });
});
