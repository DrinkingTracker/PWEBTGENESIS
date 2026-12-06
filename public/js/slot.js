// Kelola slot: klik slot untuk membuka form ubah status / hapus slot
const modalSlot = document.getElementById('modal-slot');

document.querySelectorAll('[data-slot-kode]').forEach(function (tombolSlot) {
    tombolSlot.addEventListener('click', function () {
        document.getElementById('slot-kode').textContent = tombolSlot.dataset.slotKode;
        document.getElementById('slot-status').value = tombolSlot.dataset.slotStatus;
        document.getElementById('slot-blok').value = tombolSlot.dataset.slotBlok;
        document.getElementById('form-ubah-slot').action = tombolSlot.dataset.urlUbah;
        document.getElementById('form-hapus-slot').action = tombolSlot.dataset.urlHapus;

        modalSlot.showModal();
    });
});
