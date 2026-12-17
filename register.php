
<?php
session_start();
error_reporting(0);

if (isset($_POST['cregister'])) {

    $tuser = trim($_POST['tuser']);
    $tpass = md5($_POST['tpass']);
    $tkonfirmasi = md5($_POST['tkonfirmasi']);

    require_once __DIR__ . '/config.php';
    $db = new Database();

    // Mengecek apakah username sudah digunakan
    $cek = $db->get("users", [
        'user' => $tuser
    ]);

    if ($cek) {

        echo "<script>alert('Username sudah digunakan!');</script>";

    } elseif ($tpass != $tkonfirmasi) {

        echo "<script>alert('Konfirmasi password tidak sesuai!');</script>";

    } else {

        // Menyimpan data pengguna baru
        $simpan = $db->insert("users", [
            'user' => $tuser,
            'pass' => $tpass,
            'role' => 'pengguna'
        ]);

        if ($simpan) {
            echo "<script>
                alert('Pendaftaran berhasil! Silakan login.');
                window.location='index.php';
            </script>";
        } else {
            echo "<script>alert('Pendaftaran gagal!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | DearMelody</title>

    <!-- CSS AdminLTE -->
    <link rel="stylesheet" href="./assets/css/adminlte.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- CSS Register DearMelody -->
    <link rel="stylesheet" href="./assets/css/register.css">
</head>

<body>

<div class="register-box">

    <div class="brand">♫ DearMelody</div>

    <div class="subtitle">
        Buat akun dan mulai bagikan cerita melalui melodi.
    </div>

    <form method="POST">

        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="tuser" class="form-control"
                   placeholder="Masukkan username" required>
        </div>

        <div class="mb-3">
            <label>Password</label>

            <!-- Ikon mata untuk password -->
            <div class="password-wrapper">
                <input type="password" name="tpass" id="password"
                       class="form-control"
                       placeholder="Masukkan password" required>

                <button type="button" class="toggle-password"
                        onclick="togglePassword('password', 'eyeIcon1')"
                        aria-label="Tampilkan password">
                    <i class="bi bi-eye" id="eyeIcon1"></i>
                </button>
            </div>
        </div>

        <div class="mb-3">
            <label>Konfirmasi Password</label>

            <!-- Ikon mata untuk konfirmasi password -->
            <div class="password-wrapper">
                <input type="password" name="tkonfirmasi" id="konfirmasi"
                       class="form-control"
                       placeholder="Masukkan ulang password" required>

                <button type="button" class="toggle-password"
                        onclick="togglePassword('konfirmasi', 'eyeIcon2')"
                        aria-label="Tampilkan konfirmasi password">
                    <i class="bi bi-eye" id="eyeIcon2"></i>
                </button>
            </div>
        </div>

        <button type="submit" name="cregister" class="btn-register">
            Daftar
        </button>

    </form>

    <div class="footer">
        Sudah punya akun?
        <a href="index.php">Login di sini</a>
    </div>

</div>

<!-- JavaScript Register -->
<script src="./assets/js/register.js"></script>

</body>
</html>
