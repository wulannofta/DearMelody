
document.addEventListener('DOMContentLoaded', function () {

    const cariMusik = document.getElementById('cariMusik');
    const hasilMusik = document.getElementById('hasilMusik');
    const pilihanMusik = document.querySelectorAll('.music-option');
    const tidakAdaMusik = document.getElementById('tidakAdaMusik');

    const musikTerpilih = document.getElementById('musikTerpilih');
    const judulTerpilih = document.getElementById('judulTerpilih');
    const penyanyiTerpilih = document.getElementById('penyanyiTerpilih');

    const inputMusikId = document.getElementById('musik_id');
    const hapusCari = document.getElementById('hapusCari');
    const ubahMusik = document.getElementById('ubahMusik');
    const formKirim = document.getElementById('formKirim');

    const spotifyPreview = document.getElementById('spotifyPreview');
    const spotifyPlayer = document.getElementById('spotifyPlayer');
    const judulPreview = document.getElementById('judulPreview');

    // Menampilkan hasil pencarian
    function tampilkanHasil() {

        const kataKunci = cariMusik.value.toLowerCase().trim();
        let jumlahHasil = 0;

        pilihanMusik.forEach(function (item) {

            const judul = item.dataset.judul.toLowerCase();
            const penyanyi = item.dataset.penyanyi.toLowerCase();

            const cocok =
                judul.includes(kataKunci) ||
                penyanyi.includes(kataKunci);

            item.style.display = cocok ? 'flex' : 'none';

            if (cocok) {
                jumlahHasil++;
            }
        });

        tidakAdaMusik.style.display =
            jumlahHasil === 0 ? 'block' : 'none';

        hasilMusik.style.display = 'block';

        hapusCari.style.display =
            kataKunci !== '' ? 'block' : 'none';
    }

    // Menutup pemutar Spotify
    function tutupPlayer() {
        spotifyPlayer.innerHTML = '';
        spotifyPreview.style.display = 'none';
    }

    // Memutar lagu melalui Spotify Embed
    function putarLagu(item) {

        const idSpotify = item.dataset.spotifyId;

        if (!idSpotify) {
            alert('Link Spotify untuk lagu ini belum tersedia.');
            return;
        }

        const judul = item.dataset.judul;
        const penyanyi = item.dataset.penyanyi;

        judulPreview.textContent = judul + ' - ' + penyanyi;

        const iframe = document.createElement('iframe');

        iframe.src =
            'https://open.spotify.com/embed/track/' +
            encodeURIComponent(idSpotify) +
            '?utm_source=generator&theme=0';

        iframe.title = 'Pemutar Spotify ' + judul;
        iframe.width = '100%';
        iframe.height = '152';
        iframe.allow =
            'autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture';
        iframe.loading = 'lazy';
        iframe.allowFullscreen = true;

        spotifyPlayer.innerHTML = '';
        spotifyPlayer.appendChild(iframe);

        spotifyPreview.style.display = 'block';
    }

    // Pencarian ketika pengguna mengetik
    cariMusik.addEventListener('input', function () {
        tampilkanHasil();
    });

    cariMusik.addEventListener('focus', function () {
        tampilkanHasil();
    });

    // Tombol Dengarkan dan Pilih
    pilihanMusik.forEach(function (item) {

        const tombolDengarkan = item.querySelector('[data-action="listen"]');
        const tombolPilih = item.querySelector('[data-action="select"]');

        tombolDengarkan.addEventListener('click', function () {
            putarLagu(item);
        });

        tombolPilih.addEventListener('click', function () {

            const id = item.dataset.id;
            const judul = item.dataset.judul;
            const penyanyi = item.dataset.penyanyi;

            inputMusikId.value = id;

            judulTerpilih.textContent = judul;
            penyanyiTerpilih.textContent = penyanyi;

            musikTerpilih.style.display = 'flex';
            hasilMusik.style.display = 'none';

            cariMusik.value = judul + ' - ' + penyanyi;
            hapusCari.style.display = 'block';

            pilihanMusik.forEach(function (lagu) {
                lagu.classList.remove('selected');
            });

            item.classList.add('selected');
        });

    });

    // Tombol hapus pencarian
    hapusCari.addEventListener('click', function () {

        cariMusik.value = '';
        inputMusikId.value = '';

        musikTerpilih.style.display = 'none';
        hapusCari.style.display = 'none';

        tutupPlayer();
        tampilkanHasil();
        cariMusik.focus();

        pilihanMusik.forEach(function (lagu) {
            lagu.classList.remove('selected');
        });
    });

    // Mengubah lagu yang sudah dipilih
    ubahMusik.addEventListener('click', function () {

        inputMusikId.value = '';
        musikTerpilih.style.display = 'none';

        cariMusik.value = '';

        tampilkanHasil();
        cariMusik.focus();

        pilihanMusik.forEach(function (lagu) {
            lagu.classList.remove('selected');
        });
    });

    // Memulihkan pilihan lagu jika validasi gagal
    const idAwal = inputMusikId.value;

    if (idAwal !== '') {

        pilihanMusik.forEach(function (item) {

            if (item.dataset.id === idAwal) {

                judulTerpilih.textContent = item.dataset.judul;
                penyanyiTerpilih.textContent = item.dataset.penyanyi;

                musikTerpilih.style.display = 'flex';

                cariMusik.value =
                    item.dataset.judul + ' - ' + item.dataset.penyanyi;

                item.classList.add('selected');
            }

        });
    }

    // Menutup daftar hasil jika klik di luar pencarian
    document.addEventListener('click', function (event) {

        if (
            !cariMusik.contains(event.target) &&
            !hasilMusik.contains(event.target) &&
            !musikTerpilih.contains(event.target)
        ) {
            hasilMusik.style.display = 'none';
        }

    });

    // Memastikan pengguna sudah memilih lagu
    formKirim.addEventListener('submit', function (event) {

        if (inputMusikId.value === '') {

            event.preventDefault();

            alert('Silakan cari dan pilih lagu terlebih dahulu.');

            cariMusik.focus();
        }

    });

});
