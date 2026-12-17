<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

$p = $_GET['page'] ?? 'dashboard';

switch ($p) {

    case 'dashboard':
        require_once 'dashboard.php';
        break;

    case 'pengguna':
        require_once 'pengguna.php';
        break;

    case 'pesan':
        require_once 'pesan.php';
        break;

    case 'musik':
        require_once 'musik.php';
        break;

    case 'komentar':
        require_once 'komentar.php';
        break;

    default:
        require_once 'dashboard.php';
        break;
}