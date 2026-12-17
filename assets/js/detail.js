document.addEventListener("DOMContentLoaded", function () {

    // Konfirmasi sebelum logout
    const tombolLogout = document.querySelectorAll(".logout-confirm");

    tombolLogout.forEach(function (tombol) {
        tombol.addEventListener("click", function (event) {
            const yakin = confirm("Yakin ingin keluar?");

            if (!yakin) {
                event.preventDefault();
            }
        });
    });

});
