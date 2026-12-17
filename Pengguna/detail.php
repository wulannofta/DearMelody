
<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['pengguna'])) {
    header("Location: ../index.php");
    exit;
}

require_once __DIR__ . '/../config.php';
$db = new Database();

// Fungsi mengamankan tampilan teks
function aman($teks) {
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

// Mengambil ID pesan dari URL
$id_pesan = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id_pesan <= 0) {
    header("Location: browse.php");
    exit;
}

// Token keamanan form komentar
if (empty($_SESSION['csrf_komentar'])) {
    $_SESSION['csrf_komentar'] = bin2hex(random_bytes(32));
}

$error = '';

// Proses menyimpan komentar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_komentar'])) {

    $isi_komentar = trim($_POST['isi_komentar'] ?? '');
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_komentar'], $token)) {
        $error = "Permintaan tidak valid. Silakan coba lagi.";
    } elseif ($isi_komentar === '') {
        $error = "Komentar tidak boleh kosong.";
    } elseif (mb_strlen($isi_komentar) > 1000) {
        $error = "Komentar maksimal 1000 karakter.";
    } else {
        try {
            $db->insert('komentar', [
                'pesan_id' => $id_pesan,
                'user_id' => (int) $_SESSION['id'],
                'isi_komentar' => $isi_komentar,
                'tanggal_komentar' => date('Y-m-d H:i:s')
            ]);

            header("Location: detail.php?id=" . $id_pesan . "#komentar");
            exit;
        } catch (Exception $e) {
            $error = "Komentar gagal dikirim. Silakan coba lagi.";
        }
    }
}

// Mengambil data pesan dan musik
$pesan = null;

try {
    $hasil_pesan = $db->sql("
        SELECT 
            pesan.id,
            pesan.nama_penerima,
            pesan.isi_pesan,
            pesan.tanggal_kirim,
            musik.judul AS judul_musik,
            musik.penyanyi,
            musik.spotify_url
        FROM pesan
        LEFT JOIN musik ON pesan.musik_id = musik.id
        WHERE pesan.id = $id_pesan
        LIMIT 1
    ");

    foreach ($hasil_pesan as $data) {
        $pesan = $data;
        break;
    }
} catch (Exception $e) {
    $pesan = null;
}

if (!$pesan) {
    header("Location: browse.php");
    exit;
}

// Mengubah link Spotify menjadi link Embed
$spotify_embed_url = '';

if (!empty($pesan['spotify_url'])) {

    $link_spotify = trim($pesan['spotify_url']);

    // Menerima link lagu Spotify biasa maupun link Embed
    if (preg_match(
        '~^https?://open\.spotify\.com/(?:intl-[a-z]{2}/)?(?:embed/)?track/([a-zA-Z0-9]{22})(?:[/?#].*)?$~',
        $link_spotify,
        $cocok
    )) {
        $id_lagu = $cocok[1];

        $spotify_embed_url = 'https://open.spotify.com/embed/track/' . $id_lagu . '?utm_source=generator';
    }
}

// Mengambil komentar beserta nama pengguna
$daftar_komentar = [];

try {
    $hasil_komentar = $db->sql("
        SELECT 
            komentar.id,
            komentar.isi_komentar,
            komentar.tanggal_komentar,
            users.user AS nama_pengguna
        FROM komentar
        LEFT JOIN users ON komentar.user_id = users.id
        WHERE komentar.pesan_id = $id_pesan
        ORDER BY komentar.tanggal_komentar DESC
    ");

    foreach ($hasil_komentar as $data) {
        $daftar_komentar[] = $data;
    }
} catch (Exception $e) {
    $daftar_komentar = [];
}

$nama_pengguna = $_SESSION['user'] ?? 'Pengguna';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baca Pesan | DearMelody</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- CSS Detail Pesan -->
    <link rel="stylesheet" href="../assets/css/detail.css">
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="brand">
        <i class="bi bi-music-note-beamed"></i> DearMelody
    </div>

    <div class="menu-title">MENU UTAMA</div>

    <a href="beranda.php">
        <i class="bi bi-house-door"></i> Beranda
    </a>

    <a href="kirim.php">
        <i class="bi bi-envelope-plus"></i> Kirim Pesan
    </a>

    <a href="browse.php" class="active">
        <i class="bi bi-search"></i> Browse Pesan
    </a>

    <div class="menu-title">LAINNYA</div>

    <a href="../logout.php" class="logout-confirm">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</aside>

<!-- KONTEN UTAMA -->
<main class="main-content">

    <div class="topbar">
        <div>
            <h5 class="mb-1 fw-bold">Baca Pesan</h5>
            <small class="text-secondary">Baca cerita dan ungkapan melalui musik.</small>
        </div>

        <div>
            <i class="bi bi-person-circle fs-4 me-2"></i>
            <?= aman($nama_pengguna) ?>
        </div>
    </div>

    <a href="browse.php" class="back-link d-inline-block mb-4">
        <i class="bi bi-arrow-left"></i> Kembali ke Browse Pesan
    </a>

    <!-- DETAIL PESAN -->
    <div class="content-card">

        <div class="message-label">
            <i class="bi bi-envelope-heart"></i> SEBUAH PESAN UNTUK
        </div>

        <div class="recipient-name">
            <?= aman($pesan['nama_penerima']) ?>
        </div>

        <div class="message-text"><?= aman($pesan['isi_pesan']) ?></div>

        <div class="text-secondary small mt-3">
            <i class="bi bi-calendar-heart"></i>
            Dikirim pada
            <?= !empty($pesan['tanggal_kirim'])
                ? date('d F Y, H:i', strtotime($pesan['tanggal_kirim'])) . ' WIB'
                : '-' ?>
        </div>

        <!-- MUSIK SPOTIFY -->
        <div class="music-box">

            <div class="d-flex align-items-center gap-3">
                <div class="music-icon">
                    <i class="bi bi-music-note-beamed"></i>
                </div>

                <div>
                    <div class="fw-bold">
                        <?= aman($pesan['judul_musik'] ?? 'Musik tidak tersedia') ?>
                    </div>

                    <small class="text-secondary">
                        <?= aman($pesan['penyanyi'] ?? '-') ?>
                    </small>
                </div>
            </div>

            <?php if ($spotify_embed_url): ?>

                <iframe
                    class="spotify-player"
                    src="<?= aman($spotify_embed_url) ?>"
                    title="Pemutar Spotify"
                    allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
                    loading="lazy">
                </iframe>

            <?php else: ?>

                <p class="text-secondary small mt-3 mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    Link Spotify untuk lagu ini belum tersedia atau tidak valid.
                </p>

            <?php endif; ?>

        </div>

    </div>

    <!-- KOMENTAR -->
    <div class="content-card" id="komentar">

        <h5 class="section-title">
            <i class="bi bi-chat-heart"></i>
            Komentar
            <span class="badge rounded-pill text-bg-light">
                <?= count($daftar_komentar) ?>
            </span>
        </h5>

        <p class="text-secondary small">
            Bagikan tanggapanmu tentang pesan ini.
        </p>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?= aman($error) ?>
            </div>
        <?php endif; ?>

        <!-- FORM KOMENTAR -->
        <form method="POST" class="comment-form mb-4">

            <input type="hidden" name="csrf_token"
                   value="<?= aman($_SESSION['csrf_komentar']) ?>">

            <textarea
                name="isi_komentar"
                class="form-control mb-3"
                rows="3"
                maxlength="1000"
                placeholder="Tulis komentarmu di sini..."
                required></textarea>

            <div class="text-end">
                <button type="submit" name="kirim_komentar" class="btn-send">
                    <i class="bi bi-send-fill me-1"></i>
                    Kirim Komentar
                </button>
            </div>

        </form>

        <hr>

        <!-- DAFTAR KOMENTAR -->
        <?php if (count($daftar_komentar) > 0): ?>

            <?php foreach ($daftar_komentar as $komentar): ?>

                <div class="comment-item">

                    <div class="d-flex gap-3">

                        <div class="comment-avatar">
                            <i class="bi bi-person-fill"></i>
                        </div>

                        <div class="flex-grow-1">

                            <div class="fw-bold">
                                <?= aman($komentar['nama_pengguna'] ?? 'Pengguna') ?>
                            </div>

                            <small class="text-secondary">
                                <?= !empty($komentar['tanggal_komentar'])
                                    ? date('d M Y, H:i', strtotime($komentar['tanggal_komentar'])) . ' WIB'
                                    : '-' ?>
                            </small>

                            <p class="comment-content">
                                <?= aman($komentar['isi_komentar']) ?>
                            </p>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="text-center py-4">
                <i class="bi bi-chat-square-heart fs-1 empty-comment-icon"></i>

                <h6 class="fw-bold mt-3">Belum Ada Komentar</h6>

                <p class="text-secondary small mb-0">
                    Jadilah orang pertama yang memberikan komentar.
                </p>
            </div>

        <?php endif; ?>

    </div>

</main>

<!-- JAVASCRIPT -->
<script src="../assets/js/detail.js"></script>

</body>
</html>
