<?php
session_start();
require_once 'koneksi.php';
// Ambil 3 produk dari database
$stmt = $conn->query("SELECT * FROM produk LIMIT 3");
$produk_list = $stmt->fetchAll();
?>
<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Alaska Outdoor - Gear Rental</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&amp;family=Montserrat:wght@600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script src="js/tailwind-config.js"></script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .hero-bg {
            background-image: linear-gradient(rgba(21, 66, 18, 0.4), rgba(21, 66, 18, 0.7)), url('img/gunung.jpeg');
            background-size: cover;
            background-position: center;
        }
        .card-shadow {
            box-shadow: 0 4px 6px -1px rgba(94, 94, 94, 0.1), 0 2px 4px -1px rgba(94, 94, 94, 0.06);
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(94, 94, 94, 0.15), 0 4px 6px -2px rgba(94, 94, 94, 0.1);
        }
    </style>
</head>
<body class="bg-background text-on-background font-body-md selection:bg-primary selection:text-on-primary">
<!-- TopNavBar -->
<header class="bg-surface-container-lowest shadow-sm z-50 sticky top-0 full-width w-full">
    <div class="flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop py-4 max-w-container-max mx-auto">
    <!-- Brand Logo -->
    <a class="font-display-lg text-xl font-bold text-primary dark:text-inverse-primary uppercase tracking-tight flex items-center gap-2" href="index.php">
      <span class="material-symbols-outlined text-3xl" style="font-variation-settings: 'FILL' 1;">landscape</span>
      Alaska Outdoor
    </a>
    <!-- Navigation Links (Desktop) -->
    <nav class="hidden md:flex items-center gap-8">
        <a class="font-body-md text-body-md text-primary font-bold border-b-2 border-primary pb-1" href="index.php">Beranda</a>
        <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="user/tenda.php">Tenda</a>
        <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="user/tas.php">Tas Carrier</a>
        <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="user/alatmasak.php">Alat Masak</a>
        <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="user/tentangkami.php">Tentang Kami</a>
        <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="user/kontak.php">Kontak</a>
    </nav>
    <!-- Trailing Actions -->
    <div class="flex items-center gap-2">
    <a href="user/profile.php" class="text-on-surface-variant hover:text-primary transition-colors duration-200 p-2 rounded-full hover:bg-surface-container-highest scale-95 active:scale-90 transition-transform" aria-label="Shopping Cart">
    <span class="material-symbols-outlined">shopping_cart</span>
    </a>
    <a href="user/profile.php" class="flex items-center gap-2 pr-4 bg-surface-container-low border border-outline-variant/30 text-on-surface-variant hover:text-primary transition-colors duration-200 p-2 rounded-full hover:bg-surface-container-highest scale-95 active:scale-90 transition-transform" aria-label="User Profile">
<?php if (isset($_SESSION['user_id'])): ?>
    <img src="/alaska_outdoor/user/<?php echo htmlspecialchars($_SESSION['foto_identitas'] ?? ''); ?>" alt="Profile" class="w-8 h-8 rounded-full object-cover bg-surface-container" onerror="this.src='https://placehold.co/32/e8f5e9/2d6a4f?text=U'"/>
    <span class="font-label-sm text-label-sm hidden sm:block truncate max-w-[100px] text-on-surface"><?php echo htmlspecialchars($_SESSION['nama_lengkap'] ?? ''); ?></span>
<?php else: ?>
    <span class="material-symbols-outlined filled p-1">account_circle</span>
<?php endif; ?>
</a>
    <button id="mobile-menu-btn" class="md:hidden text-primary p-2 focus:outline-none" aria-label="Menu">
    <span class="material-symbols-outlined">menu</span>
    </button>
    </div>
    </div>
    <!-- Mobile Navigation Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-surface-container-lowest border-b border-outline-variant/30 px-4 py-4 space-y-3 shadow-md">
        <a href="index.php" class="block font-body-md text-body-md text-primary font-bold py-2 border-b border-outline-variant/10">Beranda</a>
        <a href="user/tenda.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Tenda</a>
        <a href="user/tas.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Tas Carrier</a>
        <a href="user/alatmasak.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Alat Masak</a>
        <a href="user/tentangkami.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Tentang Kami</a>
        <a href="user/kontak.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2">Kontak</a>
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
    <!-- Hero Section -->
<header class="hero-bg w-full min-h-[600px] flex flex-col items-center justify-center px-margin-mobile md:px-margin-desktop py-16 relative">
<div class="max-w-3xl text-center mb-12">
<h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-white mb-6 drop-shadow-lg">Siapkan Perlengkapan untuk Petualangan Anda</h1>
<p class="font-body-lg text-body-lg text-surface-container-low mb-8 drop-shadow-md max-w-2xl mx-auto">Penyewaan perlengkapan outdoor premium untuk petualangan Anda berikutnya. Alat yang handal, siap saat Anda membutuhkannya.</p>
</div>
<!-- Search & Filter Bar -->
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-lg w-full max-w-4xl max-w-container-max mx-auto card-shadow backdrop-blur-sm bg-opacity-95">
<form class="flex flex-col md:flex-row gap-4 items-end">
<div class="w-full md:w-1/3">
<label class="block font-label-sm text-label-sm text-on-surface-variant mb-2">Kategori Alat</label>
<div class="relative">
<select class="w-full bg-surface border border-outline-variant text-on-surface rounded-lg px-4 py-3 appearance-none focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary font-body-md">
<option>All Gear</option>
<option>Tents &amp; Shelters</option>
<option>Carriers &amp; Packs</option>
<option>Cooking &amp; Hydration</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-3 text-on-surface-variant pointer-events-none">expand_more</span>
</div>
</div>
<div class="w-full md:w-1/4">
<label class="block font-label-sm text-label-sm text-on-surface-variant mb-2">Tanggal Pengambilan</label>
<input class="w-full bg-surface border border-outline-variant text-on-surface rounded-lg px-4 py-3 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary font-body-md" type="date"/>
</div>
<div class="w-full md:w-1/4">
<label class="block font-label-sm text-label-sm text-on-surface-variant mb-2">Tanggal Pengembalian</label>
<input class="w-full bg-surface border border-outline-variant text-on-surface rounded-lg px-4 py-3 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary font-body-md" type="date"/>
</div>
<div class="w-full md:w-auto flex-grow">
<a href="user/tenda.php" class="w-[150px] bg-tertiary-container text-on-tertiary-container hover:bg-tertiary font-label-sm text-label-sm px-6 py-3 rounded-lg transition-colors flex items-center justify-center gap-2 h-[46px]">
<span class="material-symbols-outlined text-[20px]">search</span>
                        Cari Alat
    </a>
</div>
</form>
</div>
</header>
<!-- Main Content -->
<main class="px-margin-mobile md:px-margin-desktop py-16 max-w-container-max mx-auto">
<div class="flex justify-between items-end mb-8">
<div>
<h2 class="font-headline-md text-headline-md text-on-background mb-2">Alat Terpopuler</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Perlengkapan terbaik untuk ekspedisi Anda.</p>
</div>
<a class="font-label-sm text-label-sm text-primary hover:underline flex items-center gap-1" href="#">
                View All <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
<!-- Gear Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
<?php foreach ($produk_list as $p): 
    $img = !empty($p['gambar']) ? (str_starts_with($p['gambar'], 'http') ? $p['gambar'] : $p['gambar']) : 'https://placehold.co/400x300?text=No+Image';
?>
<!-- Item Card -->
<article class="bg-surface-container-lowest rounded-[16px] overflow-hidden card-shadow card-hover transition-all duration-300 flex flex-col group">
<div class="relative h-64 overflow-hidden bg-surface-container">
<img alt="<?php echo htmlspecialchars($p['nama_barang']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?php echo htmlspecialchars($img); ?>"/>
<div class="absolute top-4 left-4 flex gap-2">
<span class="bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm px-2 py-1 rounded-[4px]"><?php echo htmlspecialchars($p['kategori']); ?></span>
<?php if ($p['stok'] > 0): ?>
<span class="bg-green-600 text-white font-label-sm text-label-sm px-2 py-1 rounded-[4px] shadow-sm flex items-center gap-1">
<span class="w-2 h-2 rounded-full bg-green-300"></span> Tersedia (<?php echo $p['stok']; ?>)
</span>
<?php else: ?>
<span class="bg-red-600 text-white font-label-sm text-label-sm px-2 py-1 rounded-[4px] shadow-sm flex items-center gap-1">
<span class="w-2 h-2 rounded-full bg-red-300"></span> Habis
</span>
<?php endif; ?>
</div>
</div>
<div class="p-6 flex flex-col flex-grow">
<h3 class="font-headline-md text-headline-md text-on-background mb-2"><?php echo htmlspecialchars($p['nama_barang']); ?></h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-6 flex-grow line-clamp-3" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;"><?php echo htmlspecialchars($p['deskripsi']); ?></p>
<div class="bg-surface-container-low rounded-lg p-4 mb-6 border border-outline-variant/30">
<p class="font-label-sm text-label-sm text-secondary mb-2 uppercase tracking-wider">Tarif Sewa</p>
<div class="font-body-lg text-primary font-semibold text-xl">
    Rp <?php echo number_format($p['harga_sewa'], 0, ',', '.'); ?> <span class="text-on-surface-variant font-normal text-sm">/ hari</span>
</div>
</div>
<?php if ($p['stok'] > 0): ?>
<a href="katalog/detailBarang.php?id=<?php echo $p['id_produk']; ?>" class="w-full bg-primary text-on-primary hover:bg-primary-container font-label-sm text-label-sm px-4 py-3 rounded-lg transition-colors border border-transparent text-center block font-bold">
Lihat Detail
</a>
<?php else: ?>
<span class="w-full bg-surface-variant text-on-surface-variant font-label-sm text-label-sm px-4 py-3 rounded-lg border border-transparent text-center block font-bold opacity-70 cursor-not-allowed">
Stok Habis
</span>
<?php endif; ?>
</div>
</article>
<?php endforeach; ?>
<?php if (empty($produk_list)): ?>
<div class="col-span-full text-center py-12 text-on-surface-variant">
    Belum ada alat yang tersedia.
</div>
<?php endif; ?>
</div>
</main>
<!-- Footer -->
<footer class="bg-inverse-surface mt-auto py-12 w-full">
    <div class="max-w-container-max mx-auto flex flex-col md:flex-row justify-between items-center px-margin-mobile md:px-margin-desktop gap-gutter">
        <div class="text-center md:text-left mb-6 md:mb-0">
            <div class="font-headline-md text-headline-md font-bold text-on-primary mb-2">Alaska Outdoor</div>
            <p class="font-body-md text-body-md text-surface-variant opacity-80">© 2024 Alaska Outdoor Equipment. Dibangun untuk alam liar.</p>
        </div>
        <div class="flex flex-wrap justify-center md:justify-end gap-6 text-body-md">
            <a class="font-body-md text-body-md text-surface-variant hover:text-primary-fixed-dim transition-colors opacity-80 hover:opacity-100" href="#">Kebijakan Privasi</a>
            <a class="font-body-md text-body-md text-surface-variant hover:text-primary-fixed-dim transition-colors opacity-80 hover:opacity-100" href="#">Ketentuan Layanan</a>
            <a class="font-body-md text-body-md text-surface-variant hover:text-primary-fixed-dim transition-colors opacity-80 hover:opacity-100" href="#">Perjanjian Sewa</a>
            <a class="font-body-md text-body-md text-surface-variant hover:text-primary-fixed-dim transition-colors opacity-80 hover:opacity-100" href="user/kontak.php">Hubungi Kami</a>
        </div>
    </div>
</footer>
</body></html>