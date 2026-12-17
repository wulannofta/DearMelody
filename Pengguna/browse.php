
<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

date_default_timezone_set('Asia/Jakarta');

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

// Mengambil kata pencarian
$kata_kunci = trim($_GET['cari'] ?? '');

$daftar_pesan = [];
$pesan_error = '';

try {

    // Mengambil pesan dan informasi lagu
    if ($kata_kunci !== '') {

        $kata_aman = addcslashes($kata_kunci, "\\%_");
        $kata_sql = addslashes($kata_aman);

        $hasil = $db->sql(
            "SELECT
                pesan.id,
                pesan.nama_penerima,
                pesan.isi_pesan,
                pesan.tanggal_kirim,
                musik.judul AS judul_musik,
                musik.penyanyi,
                musik.spotify_url
            FROM pesan
            LEFT JOIN musik ON pesan.musik_id = musik.id
            WHERE pesan.nama_penerima LIKE '%" . $kata_sql . "%'
            ORDER BY pesan.tanggal_kirim DESC"
        );

    } else {

        $hasil = $db->sql(
            "SELECT
                pesan.id,
                pesan.nama_penerima,
                pesan.isi_pesan,
                pesan.tanggal_kirim,
                musik.judul AS judul_musik,
                musik.penyanyi,
                musik.spotify_url
            FROM pesan
            LEFT JOIN musik ON pesan.musik_id = musik.id
            ORDER BY pesan.tanggal_kirim DESC"
        );
    }

    if (is_object($hasil) && method_exists($hasil, 'fetchAll')) {
        $daftar_pesan = $hasil->fetchAll(PDO::FETCH_ASSOC);
    } elseif (is_array($hasil)) {
        $daftar_pesan = $hasil;
    }

} catch (Throwable $e) {
    $pesan_error = 'Pesan belum dapat ditampilkan. Periksa database.';
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Browse Pesan | DearMelody</title>

    <!-- AdminLTE -->
    <link rel="stylesheet" href="../assets/css/adminlte.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- CSS Browse Pesan -->
    <link rel="stylesheet" href="../assets/css/browse.css">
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

                <a href="../logout.php"
                   class="btn btn-sm btn-outline-secondary rounded-pill"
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
                        <a href="kirim.php" class="nav-link">
                            <i class="nav-icon bi bi-envelope-heart"></i>
                            <p>Kirim Pesan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="browse.php" class="nav-link active">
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

                <!-- JUDUL -->
                <div class="mb-4">
                    <h2 class="page-heading mb-1">
                        Browse Pesan 💌
                    </h2>

                    <p class="text-secondary mb-0">
                        Temukan pesan dan cerita yang dibagikan melalui musik.
                    </p>
                </div>

                <!-- PENCARIAN -->
                <div class="search-card mb-4">

                    <form method="GET" action="browse.php">

                        <label for="cari" class="form-label fw-semibold"
                               style="color:var(--dm-navy)">
                            Cari berdasarkan nama penerima
                        </label>

                        <div class="input-group">

                            <input
                                type="text"
                                name="cari"
                                id="cari"
                                class="form-control search-input"
                                placeholder="Masukkan nama penerima..."
                                value="<?= e($kata_kunci) ?>"
                            >

                            <button type="submit" class="search-button">
                                <i class="bi bi-search me-1"></i>
                                Cari
                            </button>

                        </div>

                        <small class="text-secondary d-block mt-2">
                            Ketik nama penerima untuk menemukan pesan yang ingin kamu cari.
                        </small>

                    </form>

                </div>

                <!-- JUDUL HASIL -->
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                    <div>
                        <h5 class="fw-bold mb-1" style="color:var(--dm-navy)">
                            <?php if ($kata_kunci !== ''): ?>
                                Hasil Pencarian
                            <?php else: ?>
                                Semua Pesan
                            <?php endif; ?>
                        </h5>

                        <div class="result-count">
                            <?php if ($kata_kunci !== ''): ?>
                                Hasil untuk "<strong><?= e($kata_kunci) ?></strong>"
                            <?php else: ?>
                                Jelajahi pesan-pesan yang telah dibagikan.
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ($kata_kunci !== ''): ?>
                        <a href="browse.php" class="text-decoration-none fw-semibold"
                           style="color:var(--dm-blue)">
                            <i class="bi bi-x-circle me-1"></i>
                            Hapus pencarian
                        </a>
                    <?php endif; ?>

                </div>

                <!-- DAFTAR PESAN -->
                <?php if ($pesan_error !== ''): ?>

                    <div class="alert alert-warning">
                        <?= e($pesan_error) ?>
                    </div>

                <?php elseif (count($daftar_pesan) > 0): ?>

                    <div class="row g-3">

                        <?php foreach ($daftar_pesan as $pesan): ?>

                            <div class="col-xl-4 col-md-6">

                                <div class="message-card">

                                    <div class="message-card-body">

                                        <span class="to-label">
                                            <i class="bi bi-envelope-heart me-1"></i>
                                            To: <?= e($pesan['nama_penerima']) ?>
                                        </span>

                                        <div class="message-text">
                                            “<?= e($pesan['isi_pesan']) ?>”
                                        </div>

                                        <div class="song-info">

                                            <div class="song-icon">
                                                <i class="bi bi-music-note-beamed"></i>
                                            </div>

                                            <div class="min-w-0">

                                                <div class="song-title text-truncate">
                                                    <?= e($pesan['judul_musik'] ?: 'Lagu pilihan') ?>
                                                </div>

                                                <div class="song-artist text-truncate">
                                                    <?= e($pesan['penyanyi'] ?: 'DearMelody') ?>
                                                </div>

                                                <?php
                                                // Memeriksa link Spotify
                                                $link_lagu = trim($pesan['spotify_url'] ?? '');

                                                $spotify_valid = preg_match(
                                                    '~^https?://open\.spotify\.com/(?:intl-[a-z]{2}/)?(?:embed/)?track/[a-zA-Z0-9]{22}(?:[/?#].*)?$~',
                                                    $link_lagu
                                                );
                                                ?>

                                                <?php if ($spotify_valid): ?>
                                                    <div class="spotify-label">
                                                        <i class="bi bi-spotify"></i>
                                                        Spotify
                                                    </div>
                                                <?php endif; ?>

                                            </div>

                                        </div>

                                        <a href="detail.php?id=<?= (int)$pesan['id'] ?>"
                                           class="btn-detail">
                                            Baca Pesan
                                            <i class="bi bi-arrow-right ms-1"></i>
                                        </a>

                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>

                    <div class="text-center mt-4 result-count">
                        Menampilkan <?= count($daftar_pesan) ?> pesan.
                    </div>

                <?php else: ?>

                    <div class="empty-state">

                        <div class="empty-icon mb-3">
                            <i class="bi bi-envelope-open-heart"></i>
                        </div>

                        <?php if ($kata_kunci !== ''): ?>

                            <h5 class="fw-bold" style="color:var(--dm-navy)">
                                Pesan tidak ditemukan
                            </h5>

                            <p class="mb-3">
                                Belum ada pesan untuk nama
                                <strong><?= e($kata_kunci) ?></strong>.
                            </p>

                            <a href="browse.php" class="btn btn-outline-secondary rounded-pill px-4">
                                Lihat Semua Pesan
                            </a>

                        <?php else: ?>

                            <h5 class="fw-bold" style="color:var(--dm-navy)">
                                Belum Ada Pesan
                            </h5>

                            <p class="mb-3">
                                Belum ada pesan yang dibagikan di DearMelody.
                            </p>

                            <a href="kirim.php" class="btn btn-sm rounded-pill px-4"
                               style="background:var(--dm-navy);color:white">
                                <i class="bi bi-send-heart me-1"></i>
                                Kirim Pesan
                            </a>

                        <?php endif; ?>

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
