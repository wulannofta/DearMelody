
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

// Mengambil pesan terbaru beserta lagu Spotify
$daftar_pesan = [];
$pesan_error = '';

try {
    $hasil = $db->sql("SELECT pesan.id, pesan.nama_penerima, pesan.isi_pesan,
                              pesan.tanggal_kirim, musik.judul AS judul_musik,
                              musik.penyanyi, musik.spotify_url
                       FROM pesan
                       LEFT JOIN musik ON pesan.musik_id = musik.id
                       ORDER BY pesan.tanggal_kirim DESC");

    if (is_object($hasil) && method_exists($hasil, 'fetchAll')) {
        $daftar_pesan = $hasil->fetchAll(PDO::FETCH_ASSOC);
    } elseif (is_array($hasil)) {
        $daftar_pesan = $hasil;
    }

} catch (Throwable $e) {
    $pesan_error = 'Pesan belum dapat ditampilkan. Periksa database.';
}

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Beranda | DearMelody</title>

    <!-- AdminLTE -->
    <link rel="stylesheet" href="../assets/css/adminlte.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- CSS Beranda Pengguna -->
    <link rel="stylesheet" href="../assets/css/beranda.css">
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
                        <a href="beranda.php" class="nav-link active">
                            <i class="nav-icon bi bi-house-heart"></i>
                            <p>Beranda</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="kirim.php" class="nav-link">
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

                <!-- HERO -->
                <section class="hero-box mb-4">

                    <div class="hero-content">

                        <div class="mb-3">
                            <span class="badge rounded-pill text-bg-light px-3 py-2">
                                <i class="bi bi-music-note-beamed me-1"></i>
                                A little message, a meaningful song
                            </span>
                        </div>

                        <h1 class="hero-title mb-3">
                            Dear Melody <br>
                            Sampaikan Perasaanmu <span>Lewat Musik</span>
                        </h1>

                        <p class="text-secondary mb-4" style="max-width:570px">
                            Sampaikan perasaan, cerita, dan pesan spesial melalui lagu.
                            Pilih lagu yang tepat dan kirimkan pesan dari hati.
                        </p>

                        <div class="d-flex flex-wrap gap-2">

                            <a href="kirim.php" class="btn btn-dm">
                                <i class="bi bi-pencil-square me-2"></i>
                                Kirim Pesan
                            </a>

                            <a href="browse.php" class="btn btn-outline-dm">
                                <i class="bi bi-search me-2"></i>
                                Browse Pesan
                            </a>

                        </div>

                    </div>
                </section>

                <!-- DAFTAR PESAN -->
                <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-2">

                    <div>
                        <h3 class="section-heading mb-1">
                            Cerita di Balik Melodi 💌
                        </h3>

                        <p class="text-secondary mb-0 small">
                            Pesan-pesan yang dibagikan melalui musik.
                        </p>
                    </div>

                    <a href="browse.php" class="text-decoration-none fw-semibold"
                       style="color:var(--dm-blue)">
                        Lihat semua <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

                <?php if ($pesan_error !== ''): ?>

                    <div class="alert alert-warning mt-3">
                        <?= e($pesan_error) ?>
                    </div>

                <?php elseif (count($daftar_pesan) > 0): ?>

                    <div class="message-track-wrap">

                        <div class="message-track">

                            <?php for ($putaran = 0; $putaran < 2; $putaran++): ?>

                                <?php foreach ($daftar_pesan as $pesan): ?>

                                    <a class="message-card text-decoration-none"
                                       href="detail.php?id=<?= (int)$pesan['id'] ?>">

                                        <div class="message-card-body">

                                            <span class="to-label">
                                                To: <?= e($pesan['nama_penerima']) ?>
                                            </span>

                                            <p class="message-preview">
                                                “<?= e($pesan['isi_pesan']) ?>”
                                            </p>

                                            <div class="song-info">

                                                <div class="song-icon">
                                                    <i class="bi bi-music-note-beamed"></i>
                                                </div>

                                                <div class="min-w-0">

                                                    <div class="fw-bold text-dark text-truncate">
                                                        <?= e($pesan['judul_musik'] ?: 'Lagu pilihan') ?>
                                                    </div>

                                                    <small class="text-secondary text-truncate d-block">
                                                        <?= e($pesan['penyanyi'] ?: 'DearMelody') ?>
                                                    </small>

                                                    <?php if (!empty($pesan['spotify_url'])): ?>
                                                        <span class="spotify-label">
                                                            <i class="bi bi-spotify"></i> Spotify
                                                        </span>
                                                    <?php endif; ?>

                                                </div>

                                                <i class="bi bi-play-circle ms-auto fs-4"
                                                   style="color:var(--dm-blue)"></i>

                                            </div>

                                        </div>

                                    </a>

                                <?php endforeach; ?>

                            <?php endfor; ?>

                        </div>

                    </div>

                <?php else: ?>

                    <div class="empty-state mt-3">

                        <div class="fs-1 mb-2" style="color:var(--dm-lavender)">
                            <i class="bi bi-envelope-heart"></i>
                        </div>

                        <h5 class="fw-bold" style="color:var(--dm-navy)">
                            Belum ada pesan
                        </h5>

                        <p class="mb-3">
                            Jadilah orang pertama yang mengirimkan pesan dan lagu spesial.
                        </p>

                        <a href="kirim.php" class="btn btn-dm">
                            <i class="bi bi-send-heart me-2"></i>
                            Kirim Pesan Pertama
                        </a>

                    </div>

                <?php endif; ?>

            </div>
        </div>

    </main>

</div>

<!-- JAVASCRIPT ADMINLTE -->
<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.js"></script>

</body>
</html>
