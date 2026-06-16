<!DOCTYPE html><html lang="id"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Kontak - Alaska Outdoor</title>
<!-- Fonts -->
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&amp;family=Montserrat:wght@400;600;700&amp;display=swap" rel="stylesheet">
<!-- Material Symbols -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<!-- Tailwind Config -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script src="../js/tailwind-config.js"></script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .icon-fill {
            font-variation-settings: 'FILL' 1;
        }
        /* Custom Input Styling matching guidelines */
        .form-input {
            border-color: #c2c9bb; /* outline-variant */
            transition: all 0.2s ease;
        }
        .form-input:focus {
            border-color: #154212; /* primary */
            box-shadow: 0 0 0 1px #154212;
            outline: none;
        }
    </style>
</head>
<body class="bg-surface text-on-surface font-body-md antialiased flex flex-col min-h-screen selection:bg-primary-container selection:text-on-primary-container">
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
  <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="alatmasak.php">Alat Masak</a>
  <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="tentangkami.php">Tentang Kami</a>
  <a class="font-body-md text-body-md text-primary font-bold border-b-2 border-primary pb-1" href="kontak.php">Kontak</a>
</nav>
<!-- Trailing Actions -->
<div class="flex items-center gap-2">
<a href="tas.php" class="text-on-surface-variant hover:text-primary transition-colors duration-200 p-2 rounded-full hover:bg-surface-container-highest scale-95 active:scale-90 transition-transform" aria-label="Shopping Cart">
<span class="material-symbols-outlined">shopping_cart</span>
</a>
<a href="profile.php" class="flex items-center gap-2 pr-4 bg-surface-container-low border border-outline-variant/30 text-on-surface-variant hover:text-primary transition-colors duration-200 p-2 rounded-full hover:bg-surface-container-highest scale-95 active:scale-90 transition-transform" aria-label="User Profile">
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
<div id="mobile-menu" class="hidden md:hidden bg-surface-container-lowest border-b border-outline-variant/30 px-4 py-4 space-y-3 shadow-md">
    <a href="../index.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Beranda</a>
    <a href="tenda.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Tenda</a>
    <a href="tas.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Tas Carrier</a>
    <a href="alatmasak.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Alat Masak</a>
    <a href="tentangkami.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Tentang Kami</a>
    <a href="kontak.php" class="block font-body-md text-body-md text-primary font-bold py-2">Kontak</a>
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
<!-- Main Content Canvas -->
<main class="flex-grow w-full px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto py-12 md:py-16">
    <!-- Top Section: Hubungi Kami text + Informasi Kontak side-by-side -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start mb-12">
        <!-- Left Column: Heading and description -->
        <div class="md:col-span-7">
            <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-primary mb-4">Hubungi Kami</h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">
                Punya pertanyaan tentang perlengkapan kami atau butuh bantuan merencanakan pendakian Anda? Tim ekspedisi kami siap membantu.
            </p>
        </div>
        <!-- Right Column: Informasi Kontak -->
        <div class="md:col-span-5 bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-6 md:p-8">
            <h3 class="font-headline-md text-[20px] font-semibold text-primary mb-6">Informasi Kontak</h3>
            <div class="space-y-6">
                <a class="flex items-center gap-4 group" href="https://wa.me/6281234567890" target="_blank">
                    <div class="w-12 h-12 rounded-full bg-surface-container-high flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors duration-200">
                        <span class="material-symbols-outlined icon-fill">chat</span>
                    </div>
                    <div>
                        <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">WhatsApp</p>
                        <p class="font-body-md text-body-md text-on-surface font-semibold">+62 812 3456 7890</p>
                    </div>
                </a>
                <a class="flex items-center gap-4 group" href="#" target="_blank">
                    <div class="w-12 h-12 rounded-full bg-surface-container-high flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors duration-200">
                        <span class="material-symbols-outlined icon-fill">photo_camera</span>
                    </div>
                    <div>
                        <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Instagram</p>
                        <p class="font-body-md text-body-md text-on-surface font-semibold">@alaskaoutdoor.id</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Bottom Section: Lokasi Map Toko (Sangat Besar) -->
    <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 overflow-hidden hover:shadow-md transition-shadow duration-300">
        <div class="grid grid-cols-1 lg:grid-cols-12">
            <!-- Big Map Image on the left -->
            <div class="lg:col-span-8 w-full h-96 md:h-[500px] bg-surface-variant relative overflow-hidden">
                <!-- <img alt="Peta lokasi toko Alaska Outdoor" class="absolute inset-0 w-full h-full object-cover" data-location="Yogyakarta" src="https://lh3.googleusercontent.com/aida/AP1WRLsvh2K03mo1gGGdNIjTgRnZ_GNNGENpuRKXZRbdonDLw0j0H5gkbQZAomMV_nPDD2_tJWnsV65P4rNG6ZSxMOxJYMjLsIa6sbqzdv4Ek6BH9cJmGjY1cfHz4pYFgeOTfOkfee34UKo0Bn5H5VUJ1ttgWy5RzsVH6djuJHam_KGBpaV1ldoz28yFHapDiR7HLeVhFhGrZr-8t7WYZtuOnWh3mDpnSftRjzhb4oYEMmBuNyxqzQiSzv1z5fay"> -->
                 <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3996.27205664366!2d110.35784459999999!3d-6.988443499999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708bf5b18f2c49%3A0x25644bc7234bf2b9!2sAlaska%20Outdoor%20Persewaan%20Tenda%20dan%20Peralatan%20Mendaki!5e1!3m2!1sen!2sid!4v1781578592687!5m2!1sen!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
            </div>
            <!-- Store Details on the right -->
            <div class="lg:col-span-4 p-8 md:p-12 flex flex-col justify-center">
                <h3 class="font-headline-lg text-[24px] font-bold text-primary mb-6 flex items-center gap-3">
                    <span class="material-symbols-outlined text-[32px] text-primary">location_on</span>
                    Lokasi Toko
                </h3>
                <p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed mb-8">
                    Jl. Kaliurang No. 10,<br>
                    Sleman, Yogyakarta<br>
                    Indonesia
                </p>
                <a class="inline-flex items-center gap-3 text-primary font-semibold text-lg hover:underline decoration-2 underline-offset-4 transition-all" href="https://maps.app.goo.gl/qsF7H5WazD4KHQmw8" target="_blank">
                    Buka di Google Maps
                    <span class="material-symbols-outlined text-[20px]">open_in_new</span>
                </a>
            </div>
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


</body></html>
