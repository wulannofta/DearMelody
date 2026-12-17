
<?php
session_start();

// Mencegah halaman tampil kembali dari cache setelah logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

error_reporting(0);
date_default_timezone_set("Asia/Jakarta");

// Memastikan hanya admin yang dapat membuka halaman ini
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

// Koneksi database DearMelody
require_once '../config.php';
$db = new Database();

$pesan_notifikasi = "";
$jenis_notifikasi = "";

// ==========================================
// PROSES HAPUS DATA PESAN
// ==========================================
if (isset($_POST['hapus_pesan'])) {

    $id = (int) $_POST['id'];

    $data_hapus = $db->get("pesan", ['id' => $id]);

    if ($data_hapus) {
        $db->del("pesan", ['id' => $id]);

        header("Location: pesan.php?status=hapus");
        exit;
    } else {
        $pesan_notifikasi = "Data pesan tidak ditemukan!";
        $jenis_notifikasi = "danger";
    }
}

// ==========================================
// MENGAMBIL DATA PESAN DAN MUSIK
// ==========================================
$daftar_pesan = $db->sql("
    SELECT
        pesan.id,
        pesan.nama_penerima,
        pesan.isi_pesan,
        pesan.tanggal_kirim,
        musik.judul,
        musik.penyanyi,
        musik.spotify_url
    FROM pesan
    LEFT JOIN musik ON pesan.musik_id = musik.id
    ORDER BY pesan.tanggal_kirim DESC
");

// Total pesan
$total_pesan = count($daftar_pesan);

// Nama admin
$nama_admin = isset($_SESSION['user'])
    ? $_SESSION['user']
    : 'Administrator';

?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Data Pesan | DearMelody</title>

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="../assets/css/adminlte.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- CSS Data Pesan -->
    <link rel="stylesheet" href="../assets/css/pesan.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- HEADER -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i>
                        <?= htmlspecialchars($nama_admin); ?>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <span class="dropdown-item-text small text-muted">
                                Administrator DearMelody
                            </span>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item text-danger"
                               href="../logout.php"
                               onclick="return confirm('Yakin ingin keluar?')">
                                <i class="bi bi-box-arrow-right me-2"></i>
                                Logout
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>

        </div>
    </nav>

    <!-- SIDEBAR -->
    <aside class="app-sidebar shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="dashboard.php" class="brand-link">
                <span class="brand-text">♫ DearMelody</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">

                <ul class="nav sidebar-menu flex-column" role="menu">

                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="pengguna.php" class="nav-link">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Data Pengguna</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="pesan.php" class="nav-link active">
                            <i class="nav-icon bi bi-envelope-heart"></i>
                            <p>Data Pesan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="musik.php" class="nav-link">
                            <i class="nav-icon bi bi-music-note-list"></i>
                            <p>Data Musik</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="komentar.php" class="nav-link">
                            <i class="nav-icon bi bi-chat-dots"></i>
                            <p>Data Komentar</p>
                        </a>
                    </li>

                    <li class="nav-header text-uppercase">Lainnya</li>

                    <li class="nav-item">
                        <a href="../logout.php"
                           class="nav-link"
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

        <div class="app-content-header">
            <div class="container-fluid">

                <div class="row">

                    <div class="col-sm-6">
                        <h1 class="mb-0 fs-3">Data Pesan</h1>
                    </div>

                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="dashboard.php">DearMelody</a>
                            </li>

                            <li class="breadcrumb-item active">
                                Data Pesan
                            </li>
                        </ol>
                    </div>

                </div>

            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <!-- NOTIFIKASI -->
                <?php if (isset($_GET['status']) && $_GET['status'] == 'hapus') { ?>

                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle me-2"></i>
                        Pesan berhasil dihapus!

                        <button type="button" class="btn-close"
                                data-bs-dismiss="alert"></button>
                    </div>

                <?php } ?>

                <?php if ($pesan_notifikasi != "") { ?>

                    <div class="alert alert-<?= $jenis_notifikasi; ?> alert-dismissible fade show">
                        <?= htmlspecialchars($pesan_notifikasi); ?>

                        <button type="button" class="btn-close"
                                data-bs-dismiss="alert"></button>
                    </div>

                <?php } ?>

                <!-- RINGKASAN PESAN -->
                <div class="row mb-4">

                    <div class="col-12 col-md-6 col-xl-4">

                        <div class="summary-box">

                            <div class="summary-icon">
                                <i class="bi bi-envelope-heart-fill"></i>
                            </div>

                            <div>
                                <p>Total Pesan Masuk</p>
                                <h4><?= $total_pesan; ?></h4>
                            </div>

                        </div>

                    </div>

                </div>

                <!-- TABEL DATA PESAN -->
                <div class="card content-card mb-4">

                    <div class="card-header bg-white border-0 pt-4 px-4">

                        <h3 class="card-title">
                            <i class="bi bi-envelope-heart me-2"></i>
                            Daftar Pesan Anonim
                        </h3>

                    </div>

                    <div class="card-body px-4">

                        <div class="table-responsive">

                            <table class="table table-pesan table-hover align-middle">

                                <thead>
                                    <tr>
                                        <th style="width: 6%;">No.</th>
                                        <th style="width: 17%;">Penerima</th>
                                        <th style="width: 34%;">Isi Pesan</th>
                                        <th style="width: 15%;">Musik</th>
                                        <th style="width: 17%;">Tanggal Kirim</th>
                                        <th style="width: 11%;">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                <?php if ($total_pesan > 0) { ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($daftar_pesan as $p) { ?>

                                        <tr>

                                            <td class="nomor-pesan">
                                                <?= $no++; ?>
                                            </td>

                                            <td>
                                                <div class="penerima-info">

                                                    <span class="pesan-avatar">
                                                        <i class="bi bi-person-fill"></i>
                                                    </span>

                                                    <strong>
                                                        <?= htmlspecialchars($p['nama_penerima']); ?>
                                                    </strong>

                                                </div>
                                            </td>

                                            <td class="kolom-isi-pesan">

                                                <div class="isi-pesan"><?php
                                                    $isi_pesan_tampil = preg_replace(
                                                        '/\s+/u',
                                                        ' ',
                                                        trim($p['isi_pesan'] ?? '')
                                                    );

                                                    echo htmlspecialchars(
                                                        $isi_pesan_tampil,
                                                        ENT_QUOTES,
                                                        'UTF-8'
                                                    );
                                                ?></div>

                                            </td>

                                            <!-- MENAMPILKAN MUSIK SPOTIFY -->
                                            <td>
                                                <div class="musik-info">

                                                    <?php if (!empty($p['spotify_url'])) { ?>

                                                        <strong>
                                                            <?= htmlspecialchars($p['judul'] ?? ''); ?>
                                                        </strong>

                                                        <small>
                                                            <?= htmlspecialchars($p['penyanyi'] ?? ''); ?>
                                                        </small>

                                                        <br>

                                                        <a href="<?= htmlspecialchars($p['spotify_url']); ?>"
                                                           target="_blank"
                                                           rel="noopener noreferrer"
                                                           class="spotify-link">

                                                            <i class="bi bi-spotify"></i>
                                                            Buka Spotify

                                                        </a>

                                                    <?php } else { ?>

                                                        <span class="text-muted">
                                                            Tidak ada musik
                                                        </span>

                                                    <?php } ?>

                                                </div>
                                            </td>

                                            <td>
                                                <span class="tanggal-pesan">
                                                    <i class="bi bi-calendar3 me-1"></i>
                                                    <?= date('d-m-Y H:i', strtotime($p['tanggal_kirim'])); ?>
                                                </span>
                                            </td>

                                            <td>

                                                <form method="POST"
                                                      style="display:inline;"
                                                      onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">

                                                    <input type="hidden"
                                                           name="id"
                                                           value="<?= (int)$p['id']; ?>">

                                                    <button type="submit"
                                                            name="hapus_pesan"
                                                            class="btn btn-sm btn-delete">

                                                        <i class="bi bi-trash"></i>
                                                        Hapus

                                                    </button>

                                                </form>

                                            </td>

                                        </tr>

                                    <?php } ?>

                                <?php } else { ?>

                                    <tr>
                                        <td colspan="6" class="text-center py-4">

                                            <i class="bi bi-envelope-open display-5 text-muted"></i>

                                            <p class="text-muted mt-2 mb-0">
                                                Belum ada pesan yang masuk.
                                            </p>

                                        </td>
                                    </tr>

                                <?php } ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

                <!-- FOOTER -->
                <p class="page-footer text-center mt-4 mb-3">
                   
                </p>

            </div>
        </div>

    </main>

</div>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- OverlayScrollbars -->
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlaysscrollbars.browser.es6.min.js"></script>

<!-- AdminLTE -->
<script src="../assets/js/adminlte.js"></script>

</body>
</html>
