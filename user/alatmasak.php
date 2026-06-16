<?php
session_start();
require_once '../koneksi.php';

try {
    $stmt = $conn->prepare("SELECT * FROM produk WHERE kategori = 'Alat Masak'");
    $stmt->execute();
    $alatmasak_products = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Kesalahan mengambil data produk: " . $e->getMessage());
}
?>
<!DOCTYPE html><html class="light" lang="id"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Alaska Outdoor - Alat Masak Camping & Portable</title>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&amp;family=Montserrat:wght@600;700&amp;display=swap" rel="stylesheet">
<!-- Material Symbols -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<!-- Tailwind Config -->
<script src="../js/tailwind-config.js"></script>
<style>
        .material-symbols-outlined {
          font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .icon-fill {
           font-variation-settings: 'FILL' 1;
        }
    </style>
</head>
<body class="bg-surface text-on-surface font-body-md antialiased min-h-screen flex flex-col">
<!-- TopNavBar -->
<header class="bg-surface-container-lowest shadow-sm z-50 sticky top-0 full-width w-full">
<div class="flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop py-4 max-w-container-max mx-auto">
<!-- Brand Logo -->
<a class="font-display-lg text-xl font-bold text-primary dark:text-inverse-primary uppercase tracking-tight flex items-center gap-2" href="../index.php">
  <span class="material-symbols-outlined text-3xl" style="font-variation-settings: 'FILL' 1;">landscape</span>
  Alaska Outdoor
</a>
<!-- Navigation Links (Desktop) -->
<nav class="hidden md:flex items-center gap-8">
  <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="../index.php">Beranda</a>
  <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="tenda.php">Tenda</a>
  <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="tas.php">Tas Carrier</a>
  <a class="font-body-md text-body-md text-primary font-bold border-b-2 border-primary pb-1" href="alatmasak.php">Alat Masak</a>
  <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="tentangkami.php">Tentang Kami</a>
  <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="kontak.php">Kontak</a>
</nav>
<!-- Trailing Actions -->
<div class="flex items-center gap-2">
<a href="tas.php" class="text-on-surface-variant hover:text-primary transition-colors duration-200 p-2 rounded-full hover:bg-surface-container-highest scale-95 active:scale-90 transition-transform" aria-label="Shopping Cart">
<span class="material-symbols-outlined">shopping_cart</span>
</a>
<a href="profile.php" class="flex items-center gap-2 pr-4 bg-surface-container-low border border-outline-variant/30 text-on-surface-variant hover:text-primary transition-colors duration-200 p-2 rounded-full hover:bg-surface-container-highest scale-95 active:scale-90 transition-transform" aria-label="User Profile">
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
    <a href="../index.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Beranda</a>
    <a href="tenda.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Tenda</a>
    <a href="tas.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Tas Carrier</a>
    <a href="alatmasak.php" class="block font-body-md text-body-md text-primary font-bold py-2 border-b border-outline-variant/10">Alat Masak</a>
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
<div class="flex flex-1 w-full">
<!-- SideNavBar -->
<aside class="hidden md:flex flex-col gap-4 p-margin-desktop w-64 border-r border-outline-variant bg-surface-container-low shrink-0">
<!-- Header section of sidebar -->
<div class="mb-6">
<h2 class="font-headline-md text-headline-md text-on-surface mb-1">Inventori</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Jelajahi Alat</p>
</div>
<!-- Primary Nav Tabs -->
<nav class="flex flex-col gap-2 flex-1"><!-- Inventori Tabs -->
<div class="flex flex-col gap-2 mb-8">
  <a class="bg-primary text-on-primary px-4 py-3 flex items-center gap-3 rounded-lg transition-all duration-200" href="#">
    <span class="material-symbols-outlined">calendar_today</span>
    <span class="font-label-sm text-label-sm">Dapat Disewa</span>
  </a>
  <a class="text-on-surface-variant px-4 py-3 flex items-center gap-3 rounded-lg hover:bg-secondary-container transition-all duration-200" href="#">
    <span class="material-symbols-outlined">shopping_bag</span>
    <span class="font-label-sm text-label-sm">Dapat Dibeli</span>
  </a>
</div>

<div class="h-px bg-outline-variant my-6 w-full"></div>

<!-- KATEGORI Section -->
<div class="mb-8">
  <div class="font-label-sm text-label-sm text-on-surface-variant mb-4 px-4 uppercase tracking-widest opacity-70">KATEGORI</div>
  <div class="flex flex-col gap-3 px-4">
    <label class="flex items-center gap-3 cursor-pointer group">
      <div class="w-5 h-5 border-2 border-primary bg-primary rounded flex items-center justify-center">
        <span class="material-symbols-outlined text-on-primary text-[16px] font-bold">check</span>
      </div>
      <span class="font-body-md text-on-surface">Tenda</span>
    </label>
    <label class="flex items-center gap-3 cursor-pointer group">
      <div class="w-5 h-5 border-2 border-outline rounded"></div>
      <span class="font-body-md text-on-surface-variant group-hover:text-on-surface">Carrier</span>
    </label>
    <label class="flex items-center gap-3 cursor-pointer group">
      <div class="w-5 h-5 border-2 border-outline rounded"></div>
      <span class="font-body-md text-on-surface-variant group-hover:text-on-surface">Kompor</span>
    </label>
  </div>
</div>

<!-- KETERSEDIAAN Section -->
<div class="mb-8">
  <div class="font-label-sm text-label-sm text-on-surface-variant mb-4 px-4 uppercase tracking-widest opacity-70">KETERSEDIAAN</div>
  <div class="flex flex-col gap-3 px-4">
    <label class="flex items-center gap-3 cursor-pointer group">
      <div class="w-5 h-5 border-2 border-primary rounded-full flex items-center justify-center">
        <div class="w-2.5 h-2.5 bg-primary rounded-full"></div>
      </div>
      <div class="flex items-center gap-2">
        <div class="w-2 h-2 rounded-full bg-primary-fixed-dim"></div>
        <span class="font-body-md text-on-surface">Tersedia</span>
      </div>
    </label>
    <label class="flex items-center gap-3 cursor-pointer group">
      <div class="w-5 h-5 border-2 border-outline rounded-full"></div>
      <div class="flex items-center gap-2">
        <div class="w-2 h-2 rounded-full bg-tertiary-fixed-dim"></div>
        <span class="font-body-md text-on-surface-variant group-hover:text-on-surface">Stok Terbatas</span>
      </div>
    </label>
    <label class="flex items-center gap-3 cursor-pointer group">
      <div class="w-5 h-5 border-2 border-outline rounded-full"></div>
      <div class="flex items-center gap-2">
        <div class="w-2 h-2 rounded-full bg-error"></div>
        <span class="font-body-md text-on-surface-variant group-hover:text-on-surface">Habis</span>
      </div>
    </label>
  </div>
</div>
</nav>
<!-- Footer Tab -->
<div class="mt-auto pt-4">
<a class="text-on-surface-variant px-4 py-2 flex items-center gap-3 rounded-lg hover:bg-secondary-container transition-all duration-200" href="#">
<span class="material-symbols-outlined">help</span>
<span class="font-label-sm text-label-sm">Bantuan</span>
</a>
</div>
</aside>
<!-- Main Content Area -->
<main class="flex-1 p-margin-mobile md:p-margin-desktop pb-24 bg-surface">
<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4 border-b border-surface-variant pb-6">
<div>
<h1 class="font-display-lg-mobile md:font-display-lg text-on-surface mb-2">Alat Masak Camping</h1>
<p class="font-body-lg text-on-surface-variant max-w-2xl">
                        Kompor portable, nesting set, dan bahan bakar untuk memasak makanan hangat di tengah petualangan luar ruangan Anda.
                    </p>
</div>
<div class="flex items-center gap-3 self-start md:self-auto bg-surface-container-highest px-4 py-2 rounded-full cursor-pointer hover:bg-secondary-container transition-colors">
<span class="font-label-sm text-label-sm text-on-surface-variant">Urutkan berdasarkan: <span class="text-on-surface font-bold">Rekomendasi</span></span>
<span class="material-symbols-outlined text-on-surface">expand_more</span>
</div>
</div>
<!-- Product Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
<?php foreach ($alatmasak_products as $p): 
    $specs = json_decode($p['spesifikasi'], true) ?? [];
    $kapasitas = $specs['Isi Paket'] ?? ($specs['Bahan Bakar'] ?? ($specs['Kapasitas'] ?? ''));
?>
<!-- Product Card -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow border border-surface-variant flex flex-col group">
<div class="relative h-64 overflow-hidden">
<img alt="<?php echo htmlspecialchars($p['nama_barang']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?php echo htmlspecialchars($p['gambar']); ?>">
<div class="absolute top-4 left-4 flex gap-2">
<span class="<?php echo $p['stok'] > 0 ? 'bg-green-600 text-white' : 'bg-red-600 text-white'; ?> px-2 py-1 rounded text-xs font-semibold shadow-sm flex items-center gap-1">
<span class="w-2 h-2 rounded-full <?php echo $p['stok'] > 0 ? 'bg-green-300' : 'bg-red-300'; ?>"></span> <?php echo $p['stok'] > 0 ? 'Tersedia' : 'Habis'; ?>
</span>
</div>
<?php if (!empty($kapasitas)): ?>
<div class="absolute top-4 right-4">
<span class="bg-surface-container-lowest/90 backdrop-blur-sm text-on-surface px-3 py-1 rounded-full font-label-sm text-label-sm border border-outline-variant">
                                <?php echo htmlspecialchars($kapasitas); ?>
                            </span>
</div>
<?php endif; ?>
</div>
<div class="p-6 flex flex-col flex-1">
<h3 class="font-headline-md text-headline-md text-on-surface mb-2 group-hover:text-primary transition-colors"><?php echo htmlspecialchars($p['nama_barang']); ?></h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-6 line-clamp-2"><?php echo htmlspecialchars($p['deskripsi']); ?></p>
<div class="mt-auto">
<div class="flex items-baseline gap-1 mb-4">
<?php if ($p['harga_sewa'] > 0): ?>
<span class="font-headline-md text-headline-md text-primary font-bold">Rp<?php echo number_format($p['harga_sewa'], 0, ',', '.'); ?></span>
<span class="font-label-sm text-label-sm text-on-surface-variant">/ MALAM</span>
<?php else: ?>
<span class="font-headline-md text-headline-md text-primary font-bold">Hanya Jual</span>
<?php endif; ?>
</div>
<div class="flex gap-3">
<?php if ($p['stok'] > 0): ?>
    <?php if ($p['harga_sewa'] > 0): ?>
    <a href="../katalog/detailBarang.php?id=<?php echo $p['id_produk']; ?>&action=sewa" class="flex-1 bg-primary hover:bg-primary-container hover:text-on-primary-container text-on-primary font-label-sm text-label-sm py-3 rounded-lg flex items-center justify-center gap-2 transition-colors">
    <span class="material-symbols-outlined text-[18px]">event_available</span> Sewa
    </a>
    <?php endif; ?>
    <a href="../katalog/detailBarang.php?id=<?php echo $p['id_produk']; ?>&action=beli" class="flex-1 border-2 border-outline hover:border-primary hover:text-primary text-on-surface font-label-sm text-label-sm py-3 rounded-lg flex items-center justify-center gap-2 transition-colors">
                                        Beli
    </a>
<?php else: ?>
    <?php if ($p['harga_sewa'] > 0): ?>
    <span class="flex-1 bg-surface-variant text-on-surface-variant font-label-sm text-label-sm py-3 rounded-lg flex items-center justify-center gap-2 opacity-70 cursor-not-allowed">
    <span class="material-symbols-outlined text-[18px]">event_busy</span> Habis
    </span>
    <?php endif; ?>
    <span class="flex-1 border-2 border-outline text-on-surface-variant font-label-sm text-label-sm py-3 rounded-lg flex items-center justify-center gap-2 opacity-70 cursor-not-allowed">
                                        Habis
    </span>
<?php endif; ?>
</div>
</div>
</div>
</div>
<?php endforeach; ?>
</div>
</main>
</div>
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
            <a class="font-body-md text-body-md text-surface-variant hover:text-primary-fixed-dim transition-colors opacity-80 hover:opacity-100" href="kontak.php">Hubungi Kami</a>
        </div>
    </div>
</footer>


</body></html>
