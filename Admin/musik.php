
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

// Koneksi database
require_once '../config.php';
$db = new Database();

$pesan_notif = "";
$jenis_notif = "";

// Memeriksa apakah link merupakan link lagu Spotify yang valid
function ambilIdSpotify($url)
{
    $url = trim($url);
    $bagian = parse_url($url);

    if (
        !$bagian ||
        !isset($bagian['host']) ||
        strtolower($bagian['host']) !== 'open.spotify.com' ||
        !isset($bagian['path'])
    ) {
        return false;
    }

    if (preg_match('~/(?:intl-[a-z]{2}/)?track/([a-zA-Z0-9]+)~', $bagian['path'], $cocok)) {
        return $cocok[1];
    }

    return false;
}

// ==========================================
// PROSES TAMBAH MUSIK
// ==========================================
if (isset($_POST['tambah_musik'])) {

    $judul = trim($_POST['judul'] ?? '');
    $penyanyi = trim($_POST['penyanyi'] ?? '');
    $spotify_url = trim($_POST['spotify_url'] ?? '');

    $id_spotify = ambilIdSpotify($spotify_url);

    if ($judul != "" && $penyanyi != "" && $spotify_url != "") {

        if ($id_spotify !== false) {

            $db->insert("musik", [
                "judul" => $judul,
                "penyanyi" => $penyanyi,
                "file_musik" => "",
                "spotify_url" => $spotify_url
            ]);

            header("Location: musik.php?status=tambah");
            exit;

        } else {
            $pesan_notif = "Link Spotify tidak valid. Gunakan link lagu Spotify, bukan link playlist atau album.";
            $jenis_notif = "danger";
        }

    } else {
        $pesan_notif = "Semua kolom wajib diisi!";
        $jenis_notif = "danger";
    }
}

// ==========================================
// PROSES EDIT MUSIK
// ==========================================
if (isset($_POST['edit_musik'])) {

    $id = (int) $_POST['id'];
    $judul = trim($_POST['judul'] ?? '');
    $penyanyi = trim($_POST['penyanyi'] ?? '');
    $spotify_url = trim($_POST['spotify_url'] ?? '');

    $id_spotify = ambilIdSpotify($spotify_url);

    if ($judul != "" && $penyanyi != "" && $spotify_url != "") {

        if ($id_spotify !== false) {

            $db->save("musik", [
                "judul" => $judul,
                "penyanyi" => $penyanyi,
                "spotify_url" => $spotify_url
            ], [
                "id" => $id
            ]);

            header("Location: musik.php?status=edit");
            exit;

        } else {
            $pesan_notif = "Link Spotify tidak valid. Masukkan link lagu Spotify yang benar.";
            $jenis_notif = "danger";
        }

    } else {
        $pesan_notif = "Semua kolom wajib diisi!";
        $jenis_notif = "danger";
    }
}

// ==========================================
// PROSES HAPUS MUSIK
// ==========================================
if (isset($_GET['hapus'])) {

    $id = (int) $_GET['hapus'];

    $data = $db->get("musik", ["id" => $id]);

    if ($data) {
        // Data musik dihapus dari database.
        // File MP3 lama tidak dihapus agar tetap aman.
        $db->del("musik", ["id" => $id]);
    }

    header("Location: musik.php?status=hapus");
    exit;
}

// ==========================================
// MENGAMBIL DATA MUSIK
// ==========================================
$daftar_musik = $db->show("musik");
$total_musik = count($daftar_musik);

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

    <title>Data Musik | DearMelody</title>

    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/musik.css">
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
                                <i class="bi bi-box-arrow-right me-2"></i>
                                Logout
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
                        <a href="musik.php" class="nav-link active">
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
    <!-- END SIDEBAR -->


    <!-- KONTEN UTAMA -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">

                <div class="row">

                    <div class="col-sm-6">
                        <h1 class="mb-0 fs-3">Data Musik</h1>
                    </div>

                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="dashboard.php">DearMelody</a>
                            </li>

                            <li class="breadcrumb-item active">
                                Data Musik
                            </li>
                        </ol>
                    </div>

                </div>

            </div>
        </div>


        <div class="app-content">
            <div class="container-fluid">

                <!-- NOTIFIKASI -->
                <?php if (isset($_GET['status'])): ?>

                    <div class="alert alert-success alert-dismissible fade show">

                        <?php
                        if ($_GET['status'] == 'tambah') {
                            echo "Musik berhasil ditambahkan!";
                        } elseif ($_GET['status'] == 'edit') {
                            echo "Musik berhasil diperbarui!";
                        } elseif ($_GET['status'] == 'hapus') {
                            echo "Musik berhasil dihapus!";
                        }
                        ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

                    </div>

                <?php endif; ?>


                <?php if ($pesan_notif != ""): ?>

                    <div class="alert alert-<?php echo $jenis_notif; ?> alert-dismissible fade show">

                        <?php echo htmlspecialchars($pesan_notif); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

                    </div>

                <?php endif; ?>


                <!-- RINGKASAN MUSIK -->
                <div class="row mb-4">

                    <div class="col-12 col-md-6 col-xl-4">

                        <div class="summary-box">

                            <div class="summary-icon">
                                <i class="bi bi-music-note-list"></i>
                            </div>

                            <div>
                                <p>Total Musik</p>
                                <h4><?php echo $total_musik; ?></h4>
                            </div>

                        </div>

                    </div>

                </div>


                <!-- FORM TAMBAH MUSIK -->
                <div class="card content-card mb-4">

                    <div class="card-header bg-white border-0 pt-4 px-4">

                        <h3 class="card-title">
                            <i class="bi bi-spotify me-2"></i>
                            Tambahkan Musik dari Spotify
                        </h3>

                    </div>

                    <div class="card-body px-4">

                        <form method="POST">

                            <div class="row">

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Judul Lagu</label>

                                    <input type="text"
                                           name="judul"
                                           class="form-control"
                                           placeholder="Masukkan judul lagu"
                                           required>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Nama Penyanyi</label>

                                    <input type="text"
                                           name="penyanyi"
                                           class="form-control"
                                           placeholder="Masukkan nama penyanyi"
                                           required>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Link Lagu Spotify</label>

                                    <input type="url"
                                           name="spotify_url"
                                           class="form-control"
                                           placeholder="https://open.spotify.com/track/..."
                                           required>
                                </div>

                            </div>

                            <p class="spotify-info mb-3">
                                <i class="bi bi-info-circle me-1"></i>
                                Salin tautan lagu dari Spotify melalui menu Bagikan
                                kemudian Salin Tautan.
                            </p>

                            <button type="submit"
                                    name="tambah_musik"
                                    class="btn btn-dm">

                                <i class="bi bi-plus-circle me-1"></i>
                                Tambah Musik

                            </button>

                        </form>

                    </div>
                </div>


                <!-- DAFTAR MUSIK -->
                <div class="card content-card mb-4">

                    <div class="card-header bg-white border-0 pt-4 px-4">

                        <h3 class="card-title">
                            <i class="bi bi-music-note-list me-2"></i>
                            Daftar Musik DearMelody
                        </h3>

                    </div>

                    <div class="card-body px-4">

                        <div class="table-responsive">

                            <table class="table table-musik table-hover align-middle">

                                <thead>
                                    <tr>
                                        <th style="width: 6%;">No.</th>
                                        <th style="width: 9%;">Musik</th>
                                        <th style="width: 20%;">Judul Lagu</th>
                                        <th style="width: 20%;">Penyanyi</th>
                                        <th style="width: 20%;">Spotify</th>
                                        <th style="width: 190px;">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                <?php if ($total_musik > 0): ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($daftar_musik as $musik): ?>

                                        <tr>

                                            <td><?php echo $no++; ?></td>

                                            <td>
                                                <span class="music-icon">
                                                    <i class="bi bi-music-note"></i>
                                                </span>
                                            </td>

                                            <td>
                                                <strong>
                                                    <?php echo htmlspecialchars($musik['judul']); ?>
                                                </strong>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars($musik['penyanyi']); ?>
                                            </td>

                                            <td>
                                                <?php if (!empty($musik['spotify_url'])): ?>

                                                    <a href="<?php echo htmlspecialchars($musik['spotify_url']); ?>"
                                                       target="_blank"
                                                       rel="noopener noreferrer"
                                                       class="spotify-link">

                                                        <i class="bi bi-spotify me-1"></i>
                                                        Buka Spotify

                                                    </a>

                                                <?php else: ?>

                                                    <span class="text-muted small">
                                                        Belum ada link Spotify
                                                    </span>

                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <div class="aksi-musik">

                                                    <button type="button"
                                                            class="btn btn-edit"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#edit<?php echo $musik['id']; ?>">

                                                        <i class="bi bi-pencil-square"></i>
                                                        Edit

                                                    </button>

                                                    <a href="musik.php?hapus=<?php echo $musik['id']; ?>"
                                                       class="btn btn-delete"
                                                       onclick="return confirm('Yakin ingin menghapus musik ini?')">

                                                        <i class="bi bi-trash"></i>
                                                        Hapus

                                                    </a>

                                                </div>
                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="6" class="text-center py-4">

                                            <i class="bi bi-music-note-list display-5 text-muted"></i>

                                            <p class="text-muted mt-2 mb-0">
                                                Belum ada musik yang ditambahkan.
                                            </p>

                                        </td>
                                    </tr>

                                <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>
                </div>


                <!-- MODAL EDIT MUSIK -->
                <?php if ($total_musik > 0): ?>

                    <?php foreach ($daftar_musik as $musik): ?>

                        <div class="modal fade"
                             id="edit<?php echo $musik['id']; ?>"
                             tabindex="-1">

                            <div class="modal-dialog">

                                <div class="modal-content">

                                    <form method="POST">

                                        <div class="modal-header">

                                            <h5 class="modal-title fw-bold">
                                                Edit Data Musik
                                            </h5>

                                            <button type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal"></button>

                                        </div>

                                        <div class="modal-body">

                                            <input type="hidden"
                                                   name="id"
                                                   value="<?php echo $musik['id']; ?>">

                                            <div class="mb-3">

                                                <label class="form-label">
                                                    Judul Lagu
                                                </label>

                                                <input type="text"
                                                       name="judul"
                                                       class="form-control"
                                                       value="<?php echo htmlspecialchars($musik['judul']); ?>"
                                                       required>

                                            </div>

                                            <div class="mb-3">

                                                <label class="form-label">
                                                    Nama Penyanyi
                                                </label>

                                                <input type="text"
                                                       name="penyanyi"
                                                       class="form-control"
                                                       value="<?php echo htmlspecialchars($musik['penyanyi']); ?>"
                                                       required>

                                            </div>

                                            <div class="mb-3">

                                                <label class="form-label">
                                                    Link Lagu Spotify
                                                </label>

                                                <input type="url"
                                                       name="spotify_url"
                                                       class="form-control"
                                                       value="<?php echo htmlspecialchars($musik['spotify_url'] ?? ''); ?>"
                                                       placeholder="https://open.spotify.com/track/..."
                                                       required>

                                            </div>

                                        </div>

                                        <div class="modal-footer">

                                            <button type="button"
                                                    class="btn btn-secondary"
                                                    data-bs-dismiss="modal">
                                                Batal
                                            </button>

                                            <button type="submit"
                                                    name="edit_musik"
                                                    class="btn btn-dm">

                                                <i class="bi bi-save me-1"></i>
                                                Simpan Perubahan

                                            </button>

                                        </div>

                                    </form>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>


                <!-- FOOTER -->
                <p class="page-footer text-center mt-4 mb-3">
                   
                </p>

            </div>
        </div>

    </main>
    <!-- END KONTEN UTAMA -->

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.js"></script>

</body>
</html>
