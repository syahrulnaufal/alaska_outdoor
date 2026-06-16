<?php
session_start();
require_once '../koneksi.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user data from database
try {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id_user = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    if (!$user) {
        // Session invalid
        session_destroy();
        header("Location: login.php");
        exit();
    }
} catch (PDOException $e) {
    die("Kesalahan database: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>User Profile - Alaska Outdoor</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&amp;family=Montserrat:wght@600;700&amp;display=swap" rel="stylesheet"/>
    <script src="../js/tailwind-config.js"></script>
    <style>
        body { background-color: theme('colors.background'); color: theme('colors.on-background'); }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .material-symbols-outlined.filled { font-variation-settings: 'FILL' 1; }
    </style>
</head>
<body class="antialiased min-h-screen pb-24 md:pb-0">
<!-- TopNavBar -->
<header class="bg-surface-container-lowest shadow-sm z-50 sticky top-0 full-width w-full">
<div class="flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop py-4 max-w-container-max mx-auto">
<!-- Brand Logo -->
<a class="font-display-lg text-xl font-bold text-primary dark:text-inverse-primary uppercase tracking-tight flex items-center gap-2" href="../index.html">
  <span class="material-symbols-outlined text-3xl" style="font-variation-settings: 'FILL' 1;">landscape</span>
  Alaska Outdoor
</a>
<!-- Navigation Links (Desktop) -->
<nav class="hidden md:flex items-center gap-8">
  <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="../index.html">Beranda</a>
  <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="tenda.php">Tenda</a>
  <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="tas.php">Tas Carrier</a>
  <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="alatmasak.php">Alat Masak</a>
  <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="tentangkami.php">Tentang Kami</a>
  <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="kontak.php">Kontak</a>
</nav>
<!-- Trailing Actions -->
<div class="flex items-center gap-2">
<a href="tas.php" class="text-on-surface-variant hover:text-primary transition-colors duration-200 p-2 rounded-full hover:bg-surface-container-highest scale-95 active:scale-90 transition-transform" aria-label="Shopping Cart">
<span class="material-symbols-outlined">shopping_cart</span>
</a>
<a href="profile.php" class="text-primary hover:text-primary-container transition-colors duration-200 p-2 rounded-full hover:bg-surface-container-highest scale-95 active:scale-90 transition-transform" aria-label="User Profile">
<span class="material-symbols-outlined filled">account_circle</span>
</a>
<button id="mobile-menu-btn" class="md:hidden text-primary p-2 focus:outline-none" aria-label="Menu">
<span class="material-symbols-outlined">menu</span>
</button>
</div>
</div>
<!-- Mobile Navigation Menu -->
<div id="mobile-menu" class="hidden md:hidden bg-surface-container-lowest border-b border-outline-variant/30 px-4 py-4 space-y-3 shadow-md">
    <a href="../index.html" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Beranda</a>
    <a href="tenda.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Tenda</a>
    <a href="tas.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Tas Carrier</a>
    <a href="alatmasak.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Alat Masak</a>
    <a href="tentangkami.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Tentang Kami</a>
    <a href="kontak.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2">Kontak</a>
</div>
</header>
<script>
    document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
        const menu = document.getElementById('mobile-menu');
        if (menu) {
            menu.classList.toggle('hidden');
        }
    });
</script>
<main class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-8 md:py-12 space-y-8">
<!-- Profile Header Section -->
<section class="bg-surface-container-lowest rounded-xl shadow-sm p-6 md:p-8 flex flex-col md:flex-row items-center md:items-start gap-6 border border-surface-container-low">
<div class="relative group">
<img alt="<?php echo htmlspecialchars($user['nama_lengkap']); ?> Profile" class="w-24 h-24 md:w-32 md:h-32 rounded-full object-cover border-4 border-surface shadow-sm" src="<?php echo !empty($user['foto_identitas']) ? htmlspecialchars($user['foto_identitas']) : 'https://lh3.googleusercontent.com/aida-public/AB6AXuBqElBbP1V0NzU8DoGEU0g3sMxIf2_cC9aa8yYWkyW8FMm032L46Rj9cQF7vrTL3Lm5saD-9pPolfFXs5pleey6W6Y4ugO1I6s-tjBb6pKMYSrhzRN0Q3xLocUkSVe0_uLvOzUcxuHhopw9mHt16f5Rh5eFkXOddeaeVm6sztjKinOTnRSOG4JuTjyJvhmhvm00iCoOajYPk9GfikQLg6a7B6pPyYuhAVc_mSI3PMVCATri2JNqoPouwK0R3QGejXeD9ThsHPeFEEkd'; ?>"/>
</div>
<div class="flex-1 text-center md:text-left">
<div class="flex flex-col md:flex-row items-center gap-3 mb-2">
<h1 class="font-headline-md text-headline-md text-on-surface"><?php echo htmlspecialchars($user['nama_lengkap']); ?></h1>
<span class="inline-flex items-center gap-1 bg-[#f3f4f5] text-primary px-3 py-1 rounded-full font-label-sm text-label-sm">
<span class="material-symbols-outlined filled text-[16px]">check_circle</span>
                        Penjelajah Terverifikasi
                    </span>
</div>
<p class="font-body-md text-body-md text-secondary mb-1"><?php echo htmlspecialchars($user['email']); ?></p>
<p class="font-body-md text-body-md text-secondary text-sm mb-4">No. WhatsApp: <?php echo htmlspecialchars($user['whatsapp']); ?></p>
<a href="logout.php" class="inline-flex items-center gap-2 bg-red-50 hover:bg-red-100 text-red-700 px-4 py-2 rounded-lg font-label-sm text-label-sm uppercase transition-colors">
    <span class="material-symbols-outlined text-[18px]">logout</span> KELUAR
</a>
</div>
<div class="flex gap-4 w-full md:w-auto mt-4 md:mt-0">
<div class="bg-tertiary-fixed text-on-tertiary-fixed px-6 py-4 rounded-xl flex-1 md:flex-none text-center shadow-sm">
<p class="font-label-sm text-label-sm uppercase mb-1">POIN PETUALANGAN</p>
<p class="font-display-lg-mobile text-display-lg-mobile">2,450</p>
</div>
<div class="bg-surface-container px-6 py-4 rounded-xl flex-1 md:flex-none text-center shadow-sm">
<p class="font-label-sm text-label-sm text-on-surface-variant uppercase mb-1">TOTAL SEWA</p>
<p class="font-display-lg-mobile text-display-lg-mobile text-on-surface">14</p>
</div>
</div>
</section>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
<!-- Left Column: Documents -->
<div class="lg:col-span-1 space-y-8">
<section class="bg-surface-container-lowest rounded-xl shadow-sm p-6 border border-surface-container-low">
<div class="flex justify-between items-center mb-6">
<h2 class="font-headline-md text-headline-md text-on-surface text-xl">Dokumen Saya</h2>
<button class="text-primary hover:text-primary-fixed-dim font-label-sm text-label-sm">Kelola</button>
</div>
<div class="space-y-4">
<!-- Doc 1 -->
<div class="flex items-center gap-4 p-4 rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer group">
<div class="w-12 h-12 bg-surface-container-high rounded flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-secondary">badge</span>
</div>
<div class="flex-1 min-w-0">
<p class="font-body-md text-body-md font-semibold text-on-surface truncate">Kartu Tanda Mahasiswa</p>
<p class="font-label-sm text-label-sm text-primary flex items-center gap-1 mt-1">
<span class="material-symbols-outlined text-[14px]">verified</span> Terverifikasi
                                </p>
</div>
<span class="material-symbols-outlined text-outline group-hover:text-primary transition-colors">chevron_right</span>
</div>
<!-- Doc 2 -->
<div class="flex items-center gap-4 p-4 rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer group">
<div class="w-12 h-12 bg-surface-container-high rounded flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-secondary">directions_car</span>
</div>
<div class="flex-1 min-w-0">
<p class="font-body-md text-body-md font-semibold text-on-surface truncate">SIM</p>
<p class="font-label-sm text-label-sm text-primary flex items-center gap-1 mt-1">
<span class="material-symbols-outlined text-[14px]">verified</span> Terverifikasi
                                </p>
</div>
<span class="material-symbols-outlined text-outline group-hover:text-primary transition-colors">chevron_right</span>
</div>
<button class="w-full py-3 border-2 border-dashed border-outline-variant rounded-lg text-secondary hover:text-primary hover:border-primary transition-colors flex items-center justify-center gap-2 font-label-sm text-label-sm uppercase mt-2">
<span class="material-symbols-outlined">upload</span> UNGGAH DOKUMEN BARU
                        </button>
</div>
</section>
</div>
<!-- Right Column: Rental History -->
<div class="lg:col-span-2 space-y-8">
<section>
<div class="flex justify-between items-center mb-6">
<h2 class="font-headline-md text-headline-md text-on-surface text-2xl">Riwayat Penyewaan</h2>
<button class="text-secondary hover:text-primary font-body-md text-body-md flex items-center gap-1">
                            Saring <span class="material-symbols-outlined text-sm">filter_list</span>
</button>
</div>
<div class="space-y-4">
<!-- Active Rental -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm border-l-4 border-primary p-4 md:p-6 flex flex-col md:flex-row gap-4 md:items-center hover:shadow-md transition-shadow">
<img alt="Tent Rental" class="w-20 h-20 rounded-lg object-cover bg-surface-container" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCEkBWTdW7x1l0-KtOAAGNMD6cx2hr3hej1eBfh560bX_PAG420XMwhEN4V8kwvssbksJ3igJ-delfKxngsPjtBhBPCTrZpP1_oIyYkEifj5wyv8HqkV1zrS9NHyglmepM16tF6TDtWSlzyNchbHBbEnkAORh_lagZtf0ZQe61wkdP7GAJZrLNQQSrF89wvvpqq_uz7zniXyHqijrynX9-PXiRAB9-QWvz9HlSdNiCUK_3-yKyIG8gFCxtbmKulJg0lhoEBQZScttZd"/>
<div class="flex-1">
<div class="flex justify-between items-start mb-1">
<h3 class="font-body-lg text-body-lg font-semibold text-on-surface">Alpine Ridge 2-Person Tent</h3>
<span class="bg-primary-container text-on-primary-container px-2 py-1 rounded font-label-sm text-label-sm uppercase whitespace-nowrap">AKTIF</span>
</div>
<p class="font-body-md text-body-md text-secondary text-sm mb-2">Oct 12 - Oct 15, 2023</p>
<div class="flex gap-2">
<span class="bg-surface-container-low text-on-surface-variant px-2 py-1 rounded font-label-sm text-label-sm">Pesanan #RNT-8902</span>
</div>
</div>
<div class="flex md:flex-col gap-2 mt-2 md:mt-0">
<button class="flex-1 md:flex-none bg-surface-container-high hover:bg-surface-container-highest text-on-surface px-4 py-2 rounded-lg font-label-sm text-label-sm transition-colors text-center">Perpanjang</button>
<button class="flex-1 md:flex-none border border-outline hover:bg-surface-container-low text-on-surface px-4 py-2 rounded-lg font-label-sm text-label-sm transition-colors text-center">Detail</button>
</div>
</div>
<!-- Past Rental 1 -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-low p-4 md:p-6 flex flex-col md:flex-row gap-4 md:items-center hover:shadow-md transition-shadow opacity-90">
<img alt="Backpack Rental" class="w-20 h-20 rounded-lg object-cover bg-surface-container" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDcRR7ILWpE0Y-kJT_8TazrdLPOv-X68EJWwzCmDPcnHqukFUXDCrkgaHkNoO7V9QY6lvSz57E48E23qi3fdmSRL1vO_ZFUbdvNjO6ZpdPbiW6giAtEzUltVydFzDfNn9wGfM8ILkDAFA3dn5lBEyKviwgVTmm8hXkkMwPLaos2jZIbtheDUR_FJQiypAyd0TcUQEYV5P-cbzhTLl7fRaP53WuIurG5athhSGrBWcOFUGE6kWgJvfIp31BILdIZpo04r67rQdx-aUJr"/>
<div class="flex-1">
<div class="flex justify-between items-start mb-1">
<h3 class="font-body-lg text-body-lg font-semibold text-on-surface">Summit Pro 65L Backpack</h3>
<span class="bg-surface-container-high text-secondary px-2 py-1 rounded font-label-sm text-label-sm uppercase whitespace-nowrap">DIKEMBALIKAN</span>
</div>
<p class="font-body-md text-body-md text-secondary text-sm mb-2">Sep 05 - Sep 08, 2023</p>
<div class="flex gap-2">
<span class="bg-surface-container-low text-on-surface-variant px-2 py-1 rounded font-label-sm text-label-sm">Pesanan #RNT-8441</span>
</div>
</div>
<div class="mt-2 md:mt-0 flex justify-end">
<button class="text-primary hover:text-primary-fixed-dim font-label-sm text-label-sm flex items-center gap-1 uppercase">
                                     Sewa Lagi <span class="material-symbols-outlined text-[16px]">refresh</span>
</button>
</div>
</div>
<!-- Past Rental 2 -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-low p-4 md:p-6 flex flex-col md:flex-row gap-4 md:items-center hover:shadow-md transition-shadow opacity-90">
<img alt="Stove Rental" class="w-20 h-20 rounded-lg object-cover bg-surface-container" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDfUrhY8h55XChRHbdbsISD9bkZ7lDwM5_2SJNFW59ny9Yf4lE6WA0FiOPkwPGy0pI-foZLO276kiSLZ5Huov3Un06EZ63Z7JcaP4WvrayPM0cZE12SSsRTDVktcz6QhIeS0JxtFs6P9auuV58Z9vJyIKC9RflfNYXYXvCkbxA39j1H_iRcGJMxzhVuOXZuKbUBw8Pp1qvDMBN42xdiJfUrf0DbCwLpsTyKUYNVHVFZsQgFjK_DBATDA-dAmtdCIWBfKNIbESDt-xUQ"/>
<div class="flex-1">
<div class="flex justify-between items-start mb-1">
<h3 class="font-body-lg text-body-lg font-semibold text-on-surface">Ultralight Camp Stove System</h3>
<span class="bg-surface-container-high text-secondary px-2 py-1 rounded font-label-sm text-label-sm uppercase whitespace-nowrap">DIKEMBALIKAN</span>
</div>
<p class="font-body-md text-body-md text-secondary text-sm mb-2">Aug 12 - Aug 14, 2023</p>
<div class="flex gap-2">
<span class="bg-surface-container-low text-on-surface-variant px-2 py-1 rounded font-label-sm text-label-sm">Pesanan #RNT-7901</span>
</div>
</div>
<div class="mt-2 md:mt-0 flex justify-end">
<button class="text-primary hover:text-primary-fixed-dim font-label-sm text-label-sm flex items-center gap-1 uppercase">
                                     Sewa Lagi <span class="material-symbols-outlined text-[16px]">refresh</span>
</button>
</div>
</div>
</div>
<button class="w-full mt-6 py-3 text-center text-primary font-label-sm text-label-sm uppercase hover:bg-surface-container-low rounded-lg transition-colors border border-transparent hover:border-surface-container-high">
                        LIHAT SEMUA RIWAYAT
                    </button>
</section>
</div>
</div>
</main>
<!-- Footer -->
<footer class="bg-inverse-surface mt-auto py-12 w-full text-gray-400">
    <div class="max-w-container-max mx-auto flex flex-col md:flex-row justify-between items-center px-margin-mobile md:px-margin-desktop gap-gutter">
        <div class="text-center md:text-left mb-6 md:mb-0">
            <div class="font-headline-md text-headline-md font-bold text-on-primary mb-2">Alaska Outdoor</div>
            <p class="font-body-md text-body-md text-surface-variant opacity-80">© 2024 Alaska Outdoor Equipment. Dibangun untuk alam liar.</p>
        </div>
        <div class="flex flex-wrap justify-center md:justify-end gap-6 text-body-md">
            <a class="font-body-md text-body-md text-surface-variant hover:text-primary-fixed-dim transition-colors opacity-80 hover:opacity-100" href="#">Kebijakan Privasi</a>
            <a class="font-body-md text-body-md text-surface-variant hover:text-primary-fixed-dim transition-colors opacity-80 hover:opacity-100" href="#">Ketentuan Layanan</a>
            <a class="font-body-md text-body-md text-surface-variant hover:text-primary-fixed-dim transition-colors opacity-80 hover:opacity-100" href="#">Perjanjian Sewa</a>
            <a class="font-body-md text-body-md text-surface-variant hover:text-primary-fixed-dim transition-colors opacity-80 hover:opacity-100" href="kontak.php">Hubungi Kami</a>
        </div>
    </div>
</footer>
<!-- BottomNavBar (Mobile Only) -->
<nav class="fixed bottom-0 w-full z-50 flex justify-around items-center px-4 py-3 md:hidden bg-surface dark:bg-surface-container docked full-width bottom-0 rounded-t-xl shadow-lg border-t border-surface-container-low">
<a class="flex flex-col items-center justify-center text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-highest dark:hover:bg-inverse-surface active:scale-90 transition-all font-label-sm text-label-sm p-2 rounded-lg" href="#">
<span class="material-symbols-outlined mb-1">explore</span>
            Jelajahi
        </a>
<a class="flex flex-col items-center justify-center text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-highest dark:hover:bg-inverse-surface active:scale-90 transition-all font-label-sm text-label-sm p-2 rounded-lg" href="#">
<span class="material-symbols-outlined mb-1">shopping_bag</span>
            Penyewaan
        </a>
<a class="flex flex-col items-center justify-center text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-highest dark:hover:bg-inverse-surface active:scale-90 transition-all font-label-sm text-label-sm p-2 rounded-lg" href="#">
<span class="material-symbols-outlined mb-1">inventory_2</span>
            Alat Saya
        </a>
<a class="flex flex-col items-center justify-center bg-primary-container dark:bg-primary text-on-primary-container dark:text-on-primary rounded-full px-5 py-1 hover:bg-surface-container-highest dark:hover:bg-inverse-surface active:scale-90 transition-all font-label-sm text-label-sm" href="#">
<span class="material-symbols-outlined filled mb-1">person</span>
            Profil
        </a>
</nav>
</body>
</html>
