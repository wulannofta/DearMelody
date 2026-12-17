
<?php
session_start();
error_reporting(0);

// Mencegah halaman login tersimpan di cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Jika admin sudah login
if (isset($_SESSION['admin'])) {
    header("Location: Admin/dashboard.php");
    exit;
}

// Jika pengguna sudah login
if (isset($_SESSION['pengguna'])) {
    header("Location: Pengguna/beranda.php");
    exit;
}

if (isset($_POST['clogin'])) {

    $tuser = trim($_POST['tuser']);
    $tpass = md5($_POST['tpass']);

    // Koneksi ke database DearMelody
    require_once __DIR__ . '/config.php';
    $db = new Database();

    // Mengecek username dan password
    $d = $db->get("users", [
        'user' => $tuser,
        'pass' => $tpass
    ]);

    if ($d) {

        $role = $d['role'];

        // Memperbarui ID session setelah login berhasil
        session_regenerate_id(true);

        // Menyimpan session login
        $_SESSION[$role] = true;
        $_SESSION['user'] = $d['user'];
        $_SESSION['id'] = $d['id'];

        // Mengarahkan sesuai role
        if ($role == 'admin') {

            header("Location: Admin/dashboard.php");
            exit;

        } elseif ($role == 'pengguna') {

            header("Location: Pengguna/beranda.php");
            exit;

        }

    } else {

        echo "<script>alert('Username atau Password Salah!');</script>";

    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | DearMelody</title>

  <!-- CSS AdminLTE dari dosen -->
  <link rel="stylesheet" href="./assets/css/adminlte.css">

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

  <!-- CSS Login DearMelody -->
  <link rel="stylesheet" href="./assets/css/login.css">
</head>

<body>

  <div class="login-box">

    <!-- Logo musik dan nama DearMelody -->
    <div class="brand-title">
      <span class="music-logo">♫</span>
      <h2 class="login-title">DearMelody</h2>
    </div>

    <!-- Slogan DearMelody -->
    <p class="login-description">
      Setiap pesan memiliki cerita dan setiap lagu memiliki makna.
    </p>

    <!-- Form login -->
    <form action="" method="post">

      <label>Username</label>
      <input
        type="text"
        name="tuser"
        class="form-control"
        placeholder="Masukkan username"
        required
      >

      <label>Password</label>

      <!-- Kolom password dengan ikon mata -->
      <div class="password-wrapper">

        <input
          type="password"
          name="tpass"
          id="password"
          class="form-control"
          placeholder="Masukkan password"
          required
        >

        <button
          type="button"
          class="toggle-password"
          onclick="togglePassword()"
          aria-label="Tampilkan password"
        >
          <i class="bi bi-eye" id="eyeIcon"></i>
        </button>

      </div>

      <!-- Kalimat ajakan -->
      <p class="login-subtitle">
        Kirimkan pesan rahasia, bagikan lagu favoritmu,
        dan sampaikan perasaan melalui sebuah melodi.
      </p>

      <!-- Tombol login -->
      <button type="submit" name="clogin" class="btn-login">
        LOGIN
      </button>

    </form>

    <!-- Pendaftaran akun -->
    <div class="register-text">
      Belum punya akun?
      <a href="register.php">Daftar di sini</a>
    </div>

  </div>

  <!-- JavaScript Login -->
  <script src="./assets/js/login.js"></script>

</body>
</html>
