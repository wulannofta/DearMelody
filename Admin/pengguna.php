<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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

$pesan = "";
$jenis_pesan = "";

// ==========================================
// PROSES EDIT DATA PENGGUNA
// ==========================================
if (isset($_POST['edit_pengguna'])) {

    $id = (int) $_POST['id'];
    $username = trim($_POST['user']);
    $password = trim($_POST['pass']);

    $data_lama = $db->get("users", ['id' => $id]);

    if (!$data_lama || $data_lama['role'] != 'pengguna') {

        $pesan = "Data pengguna tidak ditemukan!";
        $jenis_pesan = "danger";

    } elseif ($username == "") {

        $pesan = "Username tidak boleh kosong!";
        $jenis_pesan = "danger";

    } else {

        // Mengecek username agar tidak sama dengan pengguna lain
        $semua_user = $db->show("users");
        $username_ada = false;

        foreach ($semua_user as $u) {
            if ($u['user'] == $username && $u['id'] != $id) {
                $username_ada = true;
                break;
            }
        }

        if ($username_ada) {

            $pesan = "Username sudah digunakan!";
            $jenis_pesan = "danger";

        } else {

            // Password hanya diubah jika diisi
            if ($password != "") {

                $db->save("users", [
                    'user' => $username,
                    'pass' => md5($password)
                ], [
                    'id' => $id
                ]);

            } else {

                $db->save("users", [
                    'user' => $username
                ], [
                    'id' => $id
                ]);

            }

            $pesan = "Data pengguna berhasil diperbarui!";
            $jenis_pesan = "success";
        }
    }
}

// ==========================================
// PROSES HAPUS DATA PENGGUNA
// ==========================================
if (isset($_POST['hapus_pengguna'])) {

    $id = (int) $_POST['id'];

    $data_hapus = $db->get("users", ['id' => $id]);

    if ($data_hapus && $data_hapus['role'] == 'pengguna') {

        $db->del("users", ['id' => $id]);

        $pesan = "Akun pengguna berhasil dihapus!";
        $jenis_pesan = "success";

    } else {

        $pesan = "Data pengguna tidak ditemukan!";
        $jenis_pesan = "danger";
    }
}

// ==========================================
// MENGAMBIL DATA UNTUK DIEDIT
// ==========================================
$data_edit = null;

if (isset($_GET['edit'])) {

    $id_edit = (int) $_GET['edit'];

    $data_edit = $db->get("users", [
        'id' => $id_edit,
        'role' => 'pengguna'
    ]);
}

// ==========================================
// MENAMPILKAN DAFTAR PENGGUNA
// ==========================================
$data_pengguna = $db->getWhere("users", [
    'role' => 'pengguna'
]);

$total_pengguna = count($data_pengguna);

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

    <title>Data Pengguna | DearMelody</title>

    <!-- AdminLTE 4 CSS -->
    <link rel="stylesheet" href="../assets/css/adminlte.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- CSS Data Pengguna -->
    <link rel="stylesheet" href="../assets/css/pengguna.css">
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
                            <span class="dropdown-item-text small text-muted">
                                Administrator DearMelody
                            </span>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item text-danger"
                               href="../logout.php"
                               onclick="return confirm('Yakin ingin keluar?')">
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
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="pengguna.php" class="nav-link active">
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
                           onclick="return confirm('Yakin ingin keluar?')">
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
                        <h1 class="mb-0 fs-3">Data Pengguna</h1>
                    </div>

                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="dashboard.php">DearMelody</a>
                            </li>
                            <li class="breadcrumb-item active">
                                Data Pengguna
                            </li>
                        </ol>
                    </div>
                </div>

            </div>
        </div>


        <div class="app-content">
            <div class="container-fluid">

                <!-- PESAN NOTIFIKASI -->
                <?php if ($pesan != "") { ?>
                    <div class="alert alert-<?php echo $jenis_pesan; ?> alert-dismissible fade show">
                        <?php echo htmlspecialchars($pesan); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php } ?>


                <!-- RINGKASAN PENGGUNA -->
                <div class="row mb-4">

                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="summary-box">

                            <div class="summary-icon">
                                <i class="bi bi-people-fill"></i>
                            </div>

                            <div>
                                <p>Total Pengguna</p>
                                <h4><?php echo $total_pengguna; ?></h4>
                            </div>

                        </div>
                    </div>

                </div>


                <!-- FORM EDIT PENGGUNA -->
                <?php if ($data_edit) { ?>

                    <div class="card content-card mb-4">

                        <div class="card-header bg-white border-0 pt-4 px-4">
                            <h3 class="card-title">
                                <i class="bi bi-pencil-square me-2"></i>
                                Edit Data Pengguna
                            </h3>
                        </div>

                        <div class="card-body px-4">

                            <form method="POST">

                                <input type="hidden" name="id"
                                       value="<?php echo $data_edit['id']; ?>">

                                <div class="mb-3">
                                    <label class="form-label">Username</label>

                                    <input type="text" name="user"
                                           class="form-control"
                                           value="<?php echo htmlspecialchars($data_edit['user']); ?>"
                                           required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Password Baru</label>

                                    <input type="password" name="pass"
                                           class="form-control"
                                           placeholder="Kosongkan jika tidak ingin mengubah password">

                                    <small class="text-muted">
                                        Isi hanya jika ingin mengganti password pengguna.
                                    </small>
                                </div>

                                <button type="submit" name="edit_pengguna"
                                        class="btn btn-primary">
                                    <i class="bi bi-save me-1"></i>
                                    Simpan Perubahan
                                </button>

                                <a href="pengguna.php" class="btn btn-secondary">
                                    Batal
                                </a>

                            </form>

                        </div>
                    </div>

                <?php } ?>


                <!-- TABEL DATA PENGGUNA -->
                <div class="card content-card mb-4">

                    <div class="card-header bg-white border-0 pt-4 px-4">

                        <h3 class="card-title">
                            <i class="bi bi-people me-2"></i>
                            Daftar Pengguna DearMelody
                        </h3>

                    </div>

                    <div class="card-body px-4">

                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead>
                                    <tr>
                                        <th width="70">No.</th>
                                        <th>Username</th>
                                        <th>Role</th>
                                        <th width="180">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php if ($total_pengguna > 0) { ?>

                                        <?php $no = 1; ?>

                                        <?php foreach ($data_pengguna as $p) { ?>

                                            <tr>

                                                <td>
                                                    <?php echo $no++; ?>
                                                </td>

                                                <td>
                                                    <span class="user-avatar">
                                                        <i class="bi bi-person-fill"></i>
                                                    </span>

                                                    <strong>
                                                        <?php echo htmlspecialchars($p['user']); ?>
                                                    </strong>
                                                </td>

                                                <td>
                                                    <span class="badge-pengguna">
                                                        <?php echo htmlspecialchars($p['role']); ?>
                                                    </span>
                                                </td>

                                                <td>

                                                    <!-- TOMBOL EDIT -->
                                                    <a href="pengguna.php?edit=<?php echo $p['id']; ?>"
                                                       class="btn btn-sm btn-edit">
                                                        <i class="bi bi-pencil-square"></i>
                                                        Edit
                                                    </a>

                                                    <!-- TOMBOL HAPUS -->
                                                    <form method="POST" style="display:inline;"
                                                          onsubmit="return confirm('Yakin ingin menghapus akun pengguna ini?')">

                                                        <input type="hidden" name="id"
                                                               value="<?php echo $p['id']; ?>">

                                                        <button type="submit"
                                                                name="hapus_pengguna"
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
                                            <td colspan="4" class="text-center py-4">

                                                <i class="bi bi-people display-5 text-muted"></i>

                                                <p class="text-muted mt-2 mb-0">
                                                    Belum ada pengguna yang terdaftar.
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
    <!-- END KONTEN UTAMA -->

</div>


<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- OverlayScrollbars -->
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlaysscrollbars.browser.es6.min.js"></script>

<!-- AdminLTE -->
<script src="../assets/js/adminlte.js"></script>

</body>
</html>
