
document.addEventListener("DOMContentLoaded", function () {

    // Konfirmasi sebelum menghapus komentar
    const formHapus = document.querySelectorAll(".form-hapus-komentar");

    formHapus.forEach(function (form) {
        form.addEventListener("submit", function (event) {
            const yakin = confirm("Yakin ingin menghapus komentar ini?");

            if (!yakin) {
                event.preventDefault();
            }
        });
    });

    // Konfirmasi sebelum logout
    const tombolLogout = document.querySelectorAll(".konfirmasi-logout");

    tombolLogout.forEach(function (tombol) {
        tombol.addEventListener("click", function (event) {
            const yakin = confirm("Yakin ingin keluar?");

            if (!yakin) {
                event.preventDefault();
            }
        });
    });

});
