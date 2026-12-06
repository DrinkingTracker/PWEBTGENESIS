// Form donasi: tombol +/- jumlah pohon, hitung total, dan tampilkan instruksi metode pembayaran
const inputJumlah = document.getElementById('jumlah-pohon');

function formatRupiah(angka) {
    return 'Rp' + angka.toLocaleString('id-ID');
}

function hitungTotal() {
    let jumlah = parseInt(inputJumlah.value);

    if (isNaN(jumlah) || jumlah < 1) {
        jumlah = 1;
    }

    if (jumlah > 100) {
        jumlah = 100;
    }

    const total = jumlah * parseInt(inputJumlah.dataset.harga);

    document.getElementById('total-donasi').textContent = formatRupiah(total);
    document.querySelectorAll('[data-total-teks]').forEach(function (teks) {
        teks.textContent = formatRupiah(total);
    });
}

if (inputJumlah) {
    document.querySelectorAll('[data-ubah-jumlah]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            let jumlahBaru = parseInt(inputJumlah.value) + parseInt(tombol.dataset.ubahJumlah);

            if (jumlahBaru < 1) {
                jumlahBaru = 1;
            }

            if (jumlahBaru > 100) {
                jumlahBaru = 100;
            }

            inputJumlah.value = jumlahBaru;
            hitungTotal();
        });
    });

    inputJumlah.addEventListener('input', hitungTotal);
    hitungTotal();
}

// hanya instruksi milik metode yang dipilih yang ditampilkan
function tampilkanInstruksi() {
    const metodeDipilih = document.querySelector('input[name="metode_pembayaran_id"]:checked');

    document.querySelectorAll('[data-instruksi]').forEach(function (kotak) {
        if (metodeDipilih && kotak.dataset.instruksi === metodeDipilih.value) {
            kotak.hidden = false;
        } else {
            kotak.hidden = true;
        }
    });
}

document.querySelectorAll('input[name="metode_pembayaran_id"]').forEach(function (radio) {
    radio.addEventListener('change', tampilkanInstruksi);
});
tampilkanInstruksi();

// tampilkan nama file yang dipilih pada kotak unggah
document.querySelectorAll('[data-nama-file]').forEach(function (inputFile) {
    inputFile.addEventListener('change', function () {
        if (inputFile.files.length > 0) {
            document.getElementById(inputFile.dataset.namaFile).textContent = inputFile.files[0].name;
        }
    });
});
