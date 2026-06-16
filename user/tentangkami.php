<!DOCTYPE html>

<html lang="id"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Tentang Kami - Alaska Outdoor</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }
</style>
<script src="../js/tailwind-config.js"></script>
<style data-purpose="custom-utilities">
    .text-balance {
      text-wrap: balance;
    }
  </style>
</head>
<body class="bg-black font-sans text-white min-h-screen flex flex-col">
<!-- TopNavBar -->
<header class="bg-surface-container-low shadow-sm z-50 sticky top-0 full-width w-full text-gray-900">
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
  <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="alatmasak.php">Alat Masak</a>
  <a class="font-body-md text-body-md text-primary font-bold border-b-2 border-primary pb-1" href="tentangkami.php">Tentang Kami</a>
  <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="kontak.php">Kontak</a>
</nav>
<!-- Trailing Actions -->
<div class="flex items-center gap-2">
<a href="tas.php" class="text-on-surface-variant hover:text-primary transition-colors duration-200 p-2 rounded-full hover:bg-surface-container-high scale-95 active:scale-90 transition-transform" aria-label="Shopping Cart">
<span class="material-symbols-outlined">shopping_cart</span>
</a>
<a href="profile.php" class="flex items-center gap-2 pr-4 bg-surface-container-low border border-outline-variant/30 text-on-surface-variant hover:text-primary transition-colors duration-200 p-2 rounded-full hover:bg-surface-container-high scale-95 active:scale-90 transition-transform" aria-label="User Profile">
<?php
session_start();
if (isset($_SESSION['user_id'])): ?>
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
<div id="mobile-menu" class="hidden md:hidden bg-surface-container-low border-b border-outline-variant/30 px-4 py-4 space-y-3 shadow-md">
    <a href="../index.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Beranda</a>
    <a href="tenda.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Tenda</a>
    <a href="tas.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Tas Carrier</a>
    <a href="alatmasak.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Alat Masak</a>
    <a href="tentangkami.php" class="block font-body-md text-body-md text-primary font-bold py-2 border-b border-outline-variant/10">Tentang Kami</a>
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
<!-- END: MainHeader -->
<!-- BEGIN: MainContent -->
<main class="flex-grow flex flex-col">
<!-- BEGIN: Hero Section -->
<section class="relative h-[60vh] min-h-[400px] flex items-center justify-center text-center overflow-hidden">
<!-- Background Image -->
<div class="absolute inset-0 z-0">
<img alt="Alaska Mountains" class="w-full h-full object-cover" src="../img/gunung.jpeg"/>
<!-- Dark Overlay for Contrast -->
<div class="absolute inset-0 bg-black/40"></div>
<!-- Gradient to blend with content below -->
<div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-black to-transparent"></div>
</div>
<!-- Hero Content -->
<div class="relative z-10 container mx-auto px-6 mt-16 max-w-4xl">
<h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight text-balance shadow-sm">
          Menemani Setiap Langkah Petualangan Anda
        </h1>
<p class="text-lg md:text-xl text-gray-200 max-w-2xl mx-auto font-medium text-balance">
          Penyedia perlengkapan outdoor terpercaya untuk semangat penjelajah yang tak kenal batas.
        </p>
</div>
</section>
<!-- END: Hero Section -->
<!-- BEGIN: About Details Section -->
<section class="container mx-auto px-6 py-16 lg:py-24 max-w-6xl">
<div class="grid grid-cols-1 md:grid-cols-12 gap-6 lg:gap-8">
<!-- Misi Kami Card -->
<div class="bg-surface-container-low text-gray-800 rounded p-8 md:col-span-8 shadow-sm flex flex-col justify-center">
<div class="flex items-center gap-3 mb-6 text-primary">
<i class="fa-regular fa-flag text-2xl"></i>
<h2 class="text-2xl font-bold">Misi Kami</h2>
</div>
<p class="text-gray-600 leading-relaxed text-lg">
            Kami berdedikasi untuk menyediakan peralatan luar ruang berkualitas profesional yang dapat diakses oleh semua orang, terutama para mahasiswa dan penggiat alam. Kami percaya bahwa perlengkapan yang andal adalah kunci untuk pengalaman eksplorasi yang aman dan tak terlupakan di alam bebas.
          </p>
</div>
<!-- Komitmen Layanan Card -->
<div class="bg-primary text-white rounded p-8 md:col-span-4 shadow-sm flex flex-col justify-center">
<div class="mb-6 opacity-90">
<i class="fa-solid fa-handshake-angle text-3xl"></i>
</div>
<h2 class="text-2xl font-bold mb-4">Komitmen Layanan</h2>
<p class="text-green-50 leading-relaxed">
            Keandalan perlengkapan dan pelayanan pelanggan yang responsif adalah prioritas utama kami untuk memastikan petualangan Anda bebas dari rasa khawatir.
          </p>
</div>
<!-- Sejarah Kami Card -->
<div class="bg-[#f3f4f5] text-gray-800 rounded p-8 md:col-span-5 shadow-sm flex flex-col justify-center">
<div class="flex items-center gap-3 mb-6 text-gray-700">
<i class="fa-solid fa-book-open text-2xl"></i>
<h2 class="text-2xl font-bold">Sejarah Kami</h2>
</div>
<p class="text-gray-600 leading-relaxed">
            Berawal dari kecintaan sekelompok mahasiswa akan pendakian di akhir pekan, Alaska Outdoor lahir dari kebutuhan akan peralatan sewa yang tangguh namun terjangkau. Kisah kami adalah narasi hangat tentang semangat menjelajah yang tak pernah padam.
          </p>
</div>
<!-- Lokasi Strategis Card -->
<div class="bg-surface-container-low text-gray-800 rounded p-8 md:col-span-7 shadow-sm flex flex-col justify-between">
<div>
<div class="flex items-center gap-3 mb-4 text-primary">
<i class="fa-solid fa-location-dot text-2xl"></i>
<h2 class="text-2xl font-bold">Lokasi Strategis</h2>
</div>
<p class="text-gray-600 leading-relaxed mb-6">
              Terletak strategis di dekat area kampus, kami memudahkan para mahasiswa untuk mengambil dan mengembalikan perlengkapan tanpa harus repot, memaksimalkan waktu untuk petualangan itu sendiri.
            </p>
</div>
<!-- Placeholder Map Area -->
<div class="w-full h-48 rounded overflow-hidden border border-gray-100">
<!-- <img alt="Peta Lokasi Alaska Outdoor" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAJUwBOvTlo59bM8fMKzR5Ngue0Hc3Z2V6yooqW9vVO1bGNY4DRleuRSvxXc1cy6F5R_GeVpiDvLdcHEAL68EyV9XRdoj93daRpC1clD9VQqEn1eJFpRtvRTWIjaivKuTZEyK251ka9ZdDSz7o9Dsbgjl5qAHbFvCLo6KjWF1BBuEzl9frc60b4o6cyhh2jB7j4fEDuvWCEzeG8xVI5-L7GLdSQBJ_YTxzT3OhioC1u6GRaTpyL9Fgtosb8VgQT2eAm4sJWQ3Sl2TJK"/> -->
 <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3996.27205664366!2d110.35784459999999!3d-6.988443499999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708bf5b18f2c49%3A0x25644bc7234bf2b9!2sAlaska%20Outdoor%20Persewaan%20Tenda%20dan%20Peralatan%20Mendaki!5e1!3m2!1sen!2sid!4v1781578592687!5m2!1sen!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>
</div>
</div>
</section>
<!-- END: About Details Section -->
</main>
<!-- END: MainContent -->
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
