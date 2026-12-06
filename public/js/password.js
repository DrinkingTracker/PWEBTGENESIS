// Tombol mata untuk menampilkan / menyembunyikan password
document.querySelectorAll('[data-toggle-password]').forEach(function (tombol) {
    tombol.addEventListener('click', function () {
        const input = tombol.parentElement.querySelector('input');

        if (input.type === 'password') {
            input.type = 'text';
        } else {
            input.type = 'password';
        }
    });
});
