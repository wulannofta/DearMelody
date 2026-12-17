
<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

// Mencegah halaman tersimpan di cache browser
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Memastikan pengguna sudah login
if (!isset($_SESSION['pengguna'])) {
    header("Location: ../index.php");
    exit;
}

// Menghubungkan database
require_once __DIR__ . '/../config.php';
$db = new Database();

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Mengambil ID track dari link Spotify
function ambilIdSpotify($url) {
    $bagian = parse_url(trim((string)$url));

    if (
        !$bagian ||
        !isset($bagian['host']) ||
        strtolower($bagian['host']) !== 'open.spotify.com' ||
        !isset($bagian['path'])
    ) {
        return '';
    }

    if (preg_match('~/(?:intl-[a-z]{2}/)?track/([a-zA-Z0-9]+)~', $bagian['path'], $cocok)) {
        return $cocok[1];
    }

    return '';
}

// Mengambil daftar lagu dari database
$daftar_musik = [];
$pesan_error = '';
$pesan_sukses = '';

$nama_penerima = '';
$isi_pesan = '';
$musik_id = '';

try {
    $hasil = $db->sql(
        "SELECT id, judul, penyanyi, spotify_url
         FROM musik
         ORDER BY judul ASC"
    );

    if (is_object($hasil) && method_exists($hasil, 'fetchAll')) {
        $daftar_musik = $hasil->fetchAll(PDO::FETCH_ASSOC);
    } elseif (is_array($hasil)) {
        $daftar_musik = $hasil;
    }

} catch (Throwable $error) {
    $pesan_error = 'Daftar musik belum dapat dimuat. Periksa database.';
}

// Proses mengirim pesan
if (isset($_POST['kirim_pesan'])) {

    $nama_penerima = trim($_POST['nama_penerima'] ?? '');
    $isi_pesan = trim($_POST['isi_pesan'] ?? '');
    $musik_id = (int)($_POST['musik_id'] ?? 0);

    if ($nama_penerima === '' || $isi_pesan === '' || $musik_id <= 0) {
        $pesan_error = 'Semua kolom wajib diisi, ya!';
    } else {

        try {
            // Memastikan lagu benar-benar tersedia
            $cek_musik = $db->sql(
                "SELECT id FROM musik WHERE id = " . $musik_id . " LIMIT 1"
            );

            $musik_tersedia = false;

            if (is_object($cek_musik) && method_exists($cek_musik, 'fetch')) {
                $musik_tersedia = (bool)$cek_musik->fetch(PDO::FETCH_ASSOC);
            } elseif (is_array($cek_musik)) {
                $musik_tersedia = count($cek_musik) > 0;
            }

            if (!$musik_tersedia) {
                $pesan_error = 'Lagu yang dipilih tidak tersedia.';
            } else {

                // Menyimpan pesan dan ID lagu yang dipilih
                $db->insert('pesan', [
                    'nama_penerima' => $nama_penerima,
                    'isi_pesan' => $isi_pesan,
                    'musik_id' => $musik_id,
                    'tanggal_kirim' => date('Y-m-d H:i:s')
                ]);

                $pesan_sukses = 'Pesan berhasil dikirim! Terima kasih sudah berbagi cerita. 💌';

                $nama_penerima = '';
                $isi_pesan = '';
                $musik_id = '';
            }

        } catch (Throwable $error) {
            $pesan_error = 'Pesan gagal dikirim. Silakan coba kembali.';
        }
    }
}

// Mengambil judul lagu yang dipilih untuk ditampilkan kembali
$nama_musik_dipilih = '';

if ($musik_id > 0) {
    foreach ($daftar_musik as $musik) {
        if ((int)$musik['id'] === (int)$musik_id) {
            $nama_musik_dipilih = $musik['judul'] . ' - ' . $musik['penyanyi'];
            break;
        }
    }
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Kirim Pesan | DearMelody</title>

    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/kirim.css">
</head>

<body class="layout-fixed sidebar-expand-lg">

<div class="app-wrapper">

    <!-- NAVBAR -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
            </ul>

            <div class="ms-auto d-flex align-items-center gap-2">
                <span class="text-secondary small d-none d-sm-inline">
                    Share your feelings through music
                </span>

                <a href="../logout.php" class="btn btn-sm btn-outline-secondary rounded-pill"
                   onclick="return confirm('Yakin ingin keluar?')">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
            </div>

        </div>
    </nav>

    <!-- SIDEBAR -->
    <aside class="app-sidebar shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="beranda.php" class="brand-link">
                <span class="brand-text">♫ DearMelody</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">

                <ul class="nav sidebar-menu flex-column" role="menu">

                    <li class="nav-header text-uppercase">MENU UTAMA</li>

                    <li class="nav-item">
                        <a href="beranda.php" class="nav-link">
                            <i class="nav-icon bi bi-house-heart"></i>
                            <p>Beranda</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="kirim.php" class="nav-link active">
                            <i class="nav-icon bi bi-envelope-heart"></i>
                            <p>Kirim Pesan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="browse.php" class="nav-link">
                            <i class="nav-icon bi bi-search-heart"></i>
                            <p>Browse Pesan</p>
                        </a>
                    </li>

                    <li class="nav-header text-uppercase mt-3">LAINNYA</li>

                    <li class="nav-item">
                        <a href="../logout.php" class="nav-link"
                           onclick="return confirm('Yakin ingin keluar?')">
                            <i class="nav-icon bi bi-box-arrow-right"></i>
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>

            </nav>
        </div>
    </aside>

    <!-- KONTEN UTAMA -->
    <main class="app-main">

        <div class="app-content p-3 p-md-4">
            <div class="container-fluid">

                <div class="mb-4">
                    <h2 class="page-heading mb-1">
                        Kirim Pesan 💌
                    </h2>

                    <p class="text-secondary mb-0">
                        Tuliskan pesan spesial dan pilih lagu untuk menyampaikan perasaanmu.
                    </p>
                </div>

                <div class="row justify-content-center">
                    <div class="col-xl-8 col-lg-9">

                        <div class="form-card">

                            <div class="form-card-header">
                                <h4 class="fw-bold mb-1">
                                    <i class="bi bi-envelope-paper-heart me-2"></i>
                                    Sebuah Pesan untuk Seseorang
                                </h4>

                                <p class="mb-0 opacity-75 small">
                                    Karena terkadang, sebuah lagu bisa menyampaikan banyak hal.
                                </p>
                            </div>

                            <div class="form-card-body">

                                <?php if ($pesan_sukses !== ''): ?>
                                    <div class="alert alert-success">
                                        <i class="bi bi-check-circle-fill me-2"></i>
                                        <?= e($pesan_sukses) ?>

                                        <div class="mt-2">
                                            <a href="beranda.php" class="alert-link">
                                                Kembali ke beranda
                                            </a>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if ($pesan_error !== ''): ?>
                                    <div class="alert alert-danger">
                                        <i class="bi bi-exclamation-circle-fill me-2"></i>
                                        <?= e($pesan_error) ?>
                                    </div>
                                <?php endif; ?>

                                <form method="POST" action="" id="formKirim">

                                    <!-- NAMA PENERIMA -->
                                    <div class="mb-4">
                                        <label for="nama_penerima" class="form-label">
                                            Nama Penerima
                                        </label>

                                        <input
                                            type="text"
                                            name="nama_penerima"
                                            id="nama_penerima"
                                            class="form-control"
                                            placeholder="Masukkan nama orang yang ingin kamu kirimi pesan"
                                            value="<?= e($nama_penerima) ?>"
                                            maxlength="100"
                                            required
                                        >

                                        <small class="text-secondary">
                                            Tuliskan nama orang yang akan menerima pesan ini.
                                        </small>
                                    </div>

                                    <!-- ISI PESAN -->
                                    <div class="mb-4">
                                        <label for="isi_pesan" class="form-label">
                                            Isi Pesan
                                        </label>

                                        <textarea
                                            name="isi_pesan"
                                            id="isi_pesan"
                                            class="form-control"
                                            placeholder="Tuliskan sesuatu yang ingin kamu sampaikan..."
                                            required
                                        ><?= e($isi_pesan) ?></textarea>

                                        <small class="text-secondary">
                                            Sampaikan perasaanmu melalui kata-kata.
                                        </small>
                                    </div>

                                    <!-- PILIH DAN CARI LAGU -->
                                    <div class="mb-4">

                                        <label class="form-label">
                                            Pilih Lagu 🎵
                                        </label>

                                        <div class="music-search-box">

                                            <i class="bi bi-search music-search-icon"></i>

                                            <input
                                                type="text"
                                                id="cariMusik"
                                                class="form-control music-search-input"
                                                placeholder="Cari judul lagu atau nama penyanyi..."
                                                autocomplete="off"
                                                <?= count($daftar_musik) === 0 ? 'disabled' : '' ?>
                                            >

                                            <button
                                                type="button"
                                                class="music-clear"
                                                id="hapusCari"
                                                aria-label="Hapus pencarian"
                                            >
                                                <i class="bi bi-x-circle-fill"></i>
                                            </button>

                                        </div>

                                        <!-- HASIL PENCARIAN -->
                                        <div class="music-results" id="hasilMusik">

                                            <?php foreach ($daftar_musik as $musik): ?>

                                                <?php
                                                $idSpotify = ambilIdSpotify($musik['spotify_url'] ?? '');
                                                ?>

                                                <div class="music-option"
                                                     data-id="<?= (int)$musik['id'] ?>"
                                                     data-judul="<?= e($musik['judul']) ?>"
                                                     data-penyanyi="<?= e($musik['penyanyi']) ?>"
                                                     data-spotify-id="<?= e($idSpotify) ?>">

                                                    <div class="music-option-icon">
                                                        <i class="bi bi-music-note-beamed"></i>
                                                    </div>

                                                    <div class="music-option-info">
                                                        <div class="music-option-title">
                                                            <?= e($musik['judul']) ?>
                                                        </div>

                                                        <div class="music-option-artist">
                                                            <?= e($musik['penyanyi']) ?>
                                                        </div>
                                                    </div>

                                                    <div class="music-option-actions">

                                                        <button
                                                            type="button"
                                                            class="btn-listen"
                                                            data-action="listen"
                                                            <?= $idSpotify === '' ? 'disabled' : '' ?>
                                                        >
                                                            <i class="bi bi-play-circle me-1"></i>
                                                            Dengarkan
                                                        </button>

                                                        <button
                                                            type="button"
                                                            class="btn-select"
                                                            data-action="select"
                                                        >
                                                            <i class="bi bi-check-circle me-1"></i>
                                                            Pilih
                                                        </button>

                                                    </div>

                                                </div>

                                            <?php endforeach; ?>

                                            <div class="no-music" id="tidakAdaMusik" style="display:none;">
                                                <i class="bi bi-music-note-list fs-4 d-block mb-2"></i>
                                                Lagu tidak ditemukan.
                                            </div>

                                        </div>

                                        <!-- PEMUTAR SPOTIFY -->
                                        <div class="spotify-preview" id="spotifyPreview">

                                            <div class="spotify-preview-title">
                                                <i class="bi bi-spotify me-1"></i>
                                                <span id="judulPreview">Putar Lagu</span>
                                            </div>

                                            <div id="spotifyPlayer"></div>

                                        </div>

                                        <!-- LAGU YANG DIPILIH -->
                                        <div class="selected-music" id="musikTerpilih">

                                            <div class="selected-music-icon">
                                                <i class="bi bi-music-note-beamed"></i>
                                            </div>

                                            <div class="selected-music-info">
                                                <strong id="judulTerpilih"></strong>
                                                <small id="penyanyiTerpilih"></small>
                                            </div>

                                            <button
                                                type="button"
                                                class="change-music"
                                                id="ubahMusik"
                                            >
                                                Ubah
                                            </button>

                                        </div>

                                        <!-- ID LAGU -->
                                        <input
                                            type="hidden"
                                            name="musik_id"
                                            id="musik_id"
                                            value="<?= e($musik_id) ?>"
                                            required
                                        >

                                        <?php if (count($daftar_musik) === 0): ?>
                                            <small class="text-danger d-block mt-2">
                                                Belum ada lagu yang tersedia. Silakan tunggu admin menambahkan lagu.
                                            </small>
                                        <?php else: ?>
                                            <small class="text-secondary d-block mt-2">
                                                Cari lagu, tekan Dengarkan untuk memutar, lalu tekan Pilih jika sudah cocok.
                                            </small>
                                        <?php endif; ?>

                                    </div>

                                    <!-- INFORMASI -->
                                    <div class="info-box mb-4">
                                        <div class="d-flex gap-3">
                                            <i class="bi bi-info-circle-fill info-icon"></i>

                                            <div>
                                                <strong>Informasi</strong><br>
                                                Pesan akan ditampilkan berdasarkan nama penerima.
                                                Kamu bisa mendengarkan lagu terlebih dahulu sebelum memilihnya.
                                            </div>
                                        </div>
                                    </div>

                                    <!-- TOMBOL -->
                                    <div class="d-flex flex-wrap gap-2 justify-content-end">

                                        <a href="beranda.php" class="btn btn-back">
                                            <i class="bi bi-arrow-left me-1"></i>
                                            Kembali
                                        </a>

                                        <button
                                            type="submit"
                                            name="kirim_pesan"
                                            class="btn btn-dm"
                                            <?= count($daftar_musik) === 0 ? 'disabled' : '' ?>
                                        >
                                            <i class="bi bi-send-heart me-2"></i>
                                            Kirim Pesan
                                        </button>

                                    </div>

                                </form>

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </main>

</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.js"></script>
<script src="../assets/js/kirim.js"></script>

</body>
</html>
