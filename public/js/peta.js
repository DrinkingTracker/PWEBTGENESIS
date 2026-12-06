// Peta Indonesia: tampilkan nama provinsi saat disorot,
// dan buka daftar lahan provinsi tersebut saat diklik.
document.querySelectorAll('.PetaIndonesia').forEach(function (peta) {
    const label = peta.querySelector('.PetaIndonesia-label');
    const bisaDiklik = peta.hasAttribute('data-bisa-diklik');

    peta.querySelectorAll('path[name]').forEach(function (provinsi) {
        provinsi.addEventListener('mouseenter', function () {
            label.textContent = provinsi.getAttribute('name');
            label.hidden = false;
        });

        provinsi.addEventListener('mouseleave', function () {
            label.hidden = true;
        });

        if (bisaDiklik) {
            provinsi.addEventListener('click', function () {
                const namaProvinsi = provinsi.getAttribute('name');
                window.location.href = peta.dataset.url + '?provinsi=' + encodeURIComponent(namaProvinsi);
            });
        }
    });
});
