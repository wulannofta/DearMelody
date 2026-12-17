
<?php
session_start();
error_reporting(0);
date_default_timezone_set("Asia/Jakarta");

// Mencegah halaman tersimpan di cache browser
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Memastikan hanya admin yang dapat membuka halaman ini
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

// Koneksi database
require_once '../config.php';
$db = new Database();

$pesan_notif = "";
$jenis_notif = "";

// ==========================================
// PROSES HAPUS KOMENTAR
// ==========================================
if (isset($_POST['hapus_komentar'])) {
    $id = (int) $_POST['id'];

    if ($id > 0) {
        $db->del("komentar", ["id" => $id]);
        header("Location: komentar.php?status=hapus");
        exit;
    }
}

// ==========================================
// MENGAMBIL DATA KOMENTAR
// Menghubungkan komentar dengan pesan dan pengguna
// ==========================================
$sql = "SELECT
            komentar.id,
            komentar.pesan_id,
            komentar.user_id,
            komentar.isi_komentar,
            komentar.tanggal_komentar,
            users.user AS nama_pengguna,
            pesan.nama_penerima,
            pesan.isi_pesan
        FROM komentar
        LEFT JOIN users ON komentar.user_id = users.id
        LEFT JOIN pesan ON komentar.pesan_id = pesan.id
        ORDER BY komentar.tanggal_komentar DESC";

$daftar_komentar = $db->sql($sql);
$total_komentar = is_array($daftar_komentar) ? count($daftar_komentar) : 0;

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
    <title>Data Komentar | DearMelody</title>

    <!-- AdminLTE 4 CSS -->
    <link rel="stylesheet" href="../assets/css/adminlte.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- CSS khusus halaman komentar -->
    <link rel="stylesheet" href="../assets/css/komentar.css">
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
                        <?php echo htmlspecialchars($nama_admin); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <span class="dropdown-item-text small text-muted">Administrator DearMelody</span>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger konfirmasi-logout"
                               href="../logout.php">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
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
                <ul class="nav sidebar-menu flex-column" role="menu">
                   
                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link">
                            <i class="nav-icon bi bi-speedometer2"></i><p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="pengguna.php" class="nav-link">
                            <i class="nav-icon bi bi-people"></i><p>Data Pengguna</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="pesan.php" class="nav-link">
                            <i class="nav-icon bi bi-envelope-heart"></i><p>Data Pesan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="musik.php" class="nav-link">
                            <i class="nav-icon bi bi-music-note-list"></i><p>Data Musik</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="komentar.php" class="nav-link active">
                            <i class="nav-icon bi bi-chat-dots"></i><p>Data Komentar</p>
                        </a>
                    </li>

                    <li class="nav-header text-uppercase">Lainnya</li>
                    <li class="nav-item">
                        <a href="../logout.php" class="nav-link konfirmasi-logout">
                            <i class="nav-icon bi bi-box-arrow-right"></i><p>Logout</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>
    <!-- END SIDEBAR -->

    <!-- KONTEN UTAMA -->
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h1 class="mb-0 fs-3">Data Komentar</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="dashboard.php">DearMelody</a></li>
                            <li class="breadcrumb-item active">Data Komentar</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <?php if (isset($_GET['status']) && $_GET['status'] == 'hapus'): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        Komentar berhasil dihapus!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- RINGKASAN KOMENTAR -->
                <div class="row mb-4">
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="summary-box">
                            <div class="summary-icon">
                                <i class="bi bi-chat-dots"></i>
                            </div>
                            <div>
                                <p>Total Komentar</p>
                                <h4><?php echo $total_komentar; ?></h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- DAFTAR KOMENTAR -->
                <div class="card content-card mb-4">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h3 class="card-title">
                            <i class="bi bi-chat-square-text me-2"></i>
                            Daftar Komentar Pengguna
                        </h3>
                    </div>

                    <div class="card-body px-4">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th width="65">No.</th>
                                        <th>Pengguna</th>
                                        <th>Penerima Pesan</th>
                                        <th>Isi Komentar</th>
                                        <th>Tanggal Komentar</th>
                                        <th width="110">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if ($total_komentar > 0): ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($daftar_komentar as $komentar): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td>
                                                <i class="bi bi-person-circle me-1 text-secondary"></i>
                                                <?php echo htmlspecialchars($komentar['nama_pengguna'] ?? 'Pengguna tidak ditemukan'); ?>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($komentar['nama_penerima'] ?? 'Pesan tidak ditemukan'); ?>
                                            </td>
                                            <td>
                                                <div class="comment-content">
                                                    <?php echo nl2br(htmlspecialchars($komentar['isi_komentar'] ?? '')); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php
                                                if (!empty($komentar['tanggal_komentar'])) {
                                                    echo date('d-m-Y H:i', strtotime($komentar['tanggal_komentar']));
                                                } else {
                                                    echo '-';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <form method="POST" class="form-hapus-komentar">
                                                    <input type="hidden" name="id" value="<?php echo (int) $komentar['id']; ?>">
                                                    <button type="submit" name="hapus_komentar" class="btn btn-sm btn-delete">
                                                        <i class="bi bi-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <i class="bi bi-chat-square-dots display-5 text-muted"></i>
                                            <p class="text-muted mt-2 mb-0">Belum ada komentar dari pengguna.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <p class="page-footer text-center mt-4 mb-3">
                   
                </p>
            </div>
        </div>
    </main>
    <!-- END KONTEN UTAMA -->
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.js"></script>
<script src="../assets/js/komentar.js"></script>

</body>
</html>
