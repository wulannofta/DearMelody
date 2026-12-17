
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
error_reporting(0);
date_default_timezone_set("Asia/Jakarta");

// Mencegah halaman dashboard tersimpan di cache browser
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Memastikan hanya admin yang dapat membuka halaman ini
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

// Mengambil nama admin
$nama_admin = isset($_SESSION['user']) ? $_SESSION['user'] : 'Administrator';
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin | DearMelody</title>

    <!-- AdminLTE 4 CSS -->
    <link rel="stylesheet" href="../assets/css/adminlte.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- OverlayScrollbars CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css">

    <!-- CSS Dashboard DearMelody -->
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- HEADER -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Buka/tutup menu">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i>
                        <?php echo htmlspecialchars($nama_admin); ?>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <span class="dropdown-item-text small text-muted">
                                Administrator DearMelody
                            </span>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item text-danger" href="../logout.php"
                               onclick="return confirm('Yakin ingin keluar dari halaman admin?')">
                                <i class="bi bi-box-arrow-right me-2"></i>Keluar
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
    <!-- END HEADER -->


    <!-- SIDEBAR -->
    <aside class="app-sidebar shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="dashboard.php" class="brand-link">
                <span class="brand-text">♫ DearMelody</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">

                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link active">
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
                        <a href="pesan.php" class="nav-link">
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
                        <a href="../logout.php" class="nav-link"
                           onclick="return confirm('Yakin ingin keluar dari halaman admin?')">
                            <i class="nav-icon bi bi-box-arrow-right"></i>
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>
    <!-- END SIDEBAR -->


    <!-- KONTEN UTAMA -->
    <main class="app-main">

        <!-- JUDUL HALAMAN -->
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">

                    <div class="col-sm-6">
                        <h1 class="mb-0 fs-3">Dashboard Admin</h1>
                    </div>

                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="dashboard.php">DearMelody</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                Dashboard
                            </li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>


        <div class="app-content">
            <div class="container-fluid">

                <!-- KARTU SAMBUTAN -->
                <div class="card welcome-card mb-4">
                    <div class="card-body p-4">
                        <div class="row align-items-center">

                            <div class="col-md-9">
                                <h3 class="fw-bold mb-2">
                                    Selamat Datang, <?php echo htmlspecialchars($nama_admin); ?>! 💙
                                </h3>

                                <p class="mb-3">
                                    Selamat datang di halaman Dashboard Admin DearMelody.
                                    Kelola pengguna dan pantau aktivitas website melalui halaman ini.
                                </p>

                                <span class="badge rounded-pill text-bg-light">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    <?php echo date("d F Y"); ?>
                                </span>
                            </div>

                            <div class="col-md-3 text-center">
                                <i class="bi bi-music-note-beamed welcome-icon"></i>
                            </div>

                        </div>
                    </div>
                </div>


                <!-- RINGKASAN DATA -->
                <div class="row">

                    <!-- Data Pengguna -->
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="info-box mb-4">
                            <span class="info-box-icon icon-blue">
                                <i class="bi bi-people-fill"></i>
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text">Data Pengguna</span>
                                <span class="info-box-number">Kelola</span>
                                <a href="pengguna.php" class="small text-decoration-none">
                                    Lihat pengguna <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Data Pesan -->
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="info-box mb-4">
                            <span class="info-box-icon icon-purple">
                                <i class="bi bi-envelope-heart-fill"></i>
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text">Data Pesan</span>
                                <span class="info-box-number">Kelola</span>
                                <a href="pesan.php" class="small text-decoration-none">
                                    Lihat pesan <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Data Musik -->
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="info-box mb-4">
                            <span class="info-box-icon icon-sky">
                                <i class="bi bi-music-note-list"></i>
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text">Data Musik</span>
                                <span class="info-box-number">Kelola</span>
                                <a href="musik.php" class="small text-decoration-none">
                                    Lihat musik <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Data Komentar -->
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="info-box mb-4">
                            <span class="info-box-icon icon-soft">
                                <i class="bi bi-chat-dots-fill"></i>
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text">Data Komentar</span>
                                <span class="info-box-number">Kelola</span>
                                <a href="komentar.php" class="small text-decoration-none">
                                    Lihat komentar <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>


                <!-- MENU CEPAT -->
                <div class="card content-card mb-4">

                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h3 class="card-title">
                            <i class="bi bi-grid me-2"></i>Menu Pengelolaan
                        </h3>
                    </div>

                    <div class="card-body px-4 pb-4">
                        <div class="row g-3">

                            <div class="col-12 col-md-6 col-xl-4">
                                <a href="pengguna.php" class="quick-link">
                                    <span class="quick-icon">
                                        <i class="bi bi-people"></i>
                                    </span>

                                    <span>
                                        <strong>Data Pengguna</strong>
                                        <small>Melihat dan mengelola akun pengguna</small>
                                    </span>
                                </a>
                            </div>

                            <div class="col-12 col-md-6 col-xl-4">
                                <a href="pesan.php" class="quick-link">
                                    <span class="quick-icon">
                                        <i class="bi bi-envelope"></i>
                                    </span>

                                    <span>
                                        <strong>Data Pesan</strong>
                                        <small>Melihat daftar pesan yang dikirim</small>
                                    </span>
                                </a>
                            </div>

                            <div class="col-12 col-md-6 col-xl-4">
                                <a href="musik.php" class="quick-link">
                                    <span class="quick-icon">
                                        <i class="bi bi-music-note-beamed"></i>
                                    </span>

                                    <span>
                                        <strong>Data Musik</strong>
                                        <small>Mengelola musik yang dibagikan</small>
                                    </span>
                                </a>
                            </div>

                            <div class="col-12 col-md-6 col-xl-4">
                                <a href="komentar.php" class="quick-link">
                                    <span class="quick-icon">
                                        <i class="bi bi-chat-dots"></i>
                                    </span>

                                    <span>
                                        <strong>Data Komentar</strong>
                                        <small>Melihat dan mengelola komentar pengguna</small>
                                    </span>
                                </a>
                            </div>

                        </div>
                    </div>
                </div>


                <!-- FOOTER -->
                <p class="page-footer text-center mt-4 mb-3">
                  
                </p>

            </div>
        </div>

    </main>
    <!-- END KONTEN UTAMA -->

</div>

<!-- JavaScript Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- OverlayScrollbars -->
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"></script>

<!-- AdminLTE -->
<script src="../assets/js/adminlte.js"></script>

</body>
</html>
