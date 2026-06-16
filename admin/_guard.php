<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

$admin_nama = $_SESSION['nama_lengkap'] ?? 'Admin';
