<?php
session_start();
require_once '../koneksi.php';

$id_produk = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id_produk <= 0) {
    header("Location: ../index.php");
    exit();
}

try {
    $stmt = $conn->prepare("SELECT * FROM produk WHERE id_produk = ?");
    $stmt->execute([$id_produk]);
    $product = $stmt->fetch();
    
    if (!$product) {
        header("Location: ../index.php");
        exit();
    }
} catch (PDOException $e) {
    die("Kesalahan database: " . $e->getMessage());
}

$specs = json_decode($product['spesifikasi'], true) ?? [];
?>
<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title><?php echo htmlspecialchars($product['nama_barang']); ?> - Alaska Outdoor</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&amp;family=Inter:wght@400;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script src="../js/tailwind-config.js"></script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .fill-icon {
            font-variation-settings: 'FILL' 1;
        }
        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            opacity: 0.6;
            transition: 0.2s;
        }
        input[type="date"]::-webkit-calendar-picker-indicator:hover {
            opacity: 1;
        }
    </style>
</head>
<body class="bg-surface text-on-surface font-body-md min-h-screen flex flex-col">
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
  <a class="font-body-md text-body-md text-primary font-bold border-b-2 border-primary pb-1" href="../user/tenda.php">Tenda</a>
  <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="../user/tas.php">Tas Carrier</a>
  <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="../user/alatmasak.php">Alat Masak</a>
  <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="../user/tentangkami.php">Tentang Kami</a>
  <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="../user/kontak.php">Kontak</a>
</nav>
<!-- Trailing Actions -->
<div class="flex items-center gap-2">
<a href="../user/tas.php" class="text-on-surface-variant hover:text-primary transition-colors duration-200 p-2 rounded-full hover:bg-surface-container-highest scale-95 active:scale-90 transition-transform" aria-label="Shopping Cart">
<span class="material-symbols-outlined">shopping_cart</span>
</a>
<a href="../user/profile.php" class="flex items-center gap-2 pr-4 bg-surface-container-low border border-outline-variant/30 text-on-surface-variant hover:text-primary transition-colors duration-200 p-2 rounded-full hover:bg-surface-container-highest scale-95 active:scale-90 transition-transform" aria-label="User Profile">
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
    <a href="../user/tenda.php" class="block font-body-md text-body-md text-primary font-bold py-2 border-b border-outline-variant/10">Tenda</a>
    <a href="../user/tas.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Tas Carrier</a>
    <a href="../user/alatmasak.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Alat Masak</a>
    <a href="../user/tentangkami.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2 border-b border-outline-variant/10">Tentang Kami</a>
    <a href="../user/kontak.php" class="block font-body-md text-body-md text-on-surface-variant hover:text-primary py-2">Kontak</a>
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
<!-- Main Content -->
<main class="flex-grow w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-8 md:py-12">
<!-- Breadcrumb -->
<div class="flex items-center gap-2 text-surface-variant mb-6">
<a class="text-on-surface-variant hover:text-primary transition-colors font-body-md text-body-md" href="../index.php">Beranda</a>
<span class="material-symbols-outlined text-sm">chevron_right</span>
<a class="text-on-surface-variant hover:text-primary transition-colors font-body-md text-body-md" href="../user/<?php echo ($product['kategori'] == 'Tenda' ? 'tenda.php' : ($product['kategori'] == 'Tas Carrier' ? 'tas.php' : 'alatmasak.php')); ?>"><?php echo htmlspecialchars($product['kategori']); ?></a>
<span class="material-symbols-outlined text-sm">chevron_right</span>
<span class="text-primary font-body-md text-body-md"><?php echo htmlspecialchars($product['nama_barang']); ?></span>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-gutter">
<!-- Left Column: Imagery & Details -->
<div class="lg:col-span-7 flex flex-col gap-8">
<!-- Main Product Image -->
<div class="w-full aspect-[4/3] rounded-xl overflow-hidden shadow-sm bg-white relative group">
<img alt="<?php echo htmlspecialchars($product['nama_barang']); ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" src="<?php echo htmlspecialchars($product['gambar']); ?>"/>
<div class="absolute top-4 left-4 flex gap-2">
<?php if ($product['is_disposable']): ?>
<span class="bg-primary-container text-on-primary-container px-3 py-1 rounded font-label-sm text-label-sm shadow-sm">Habis Pakai</span>
<?php else: ?>
<span class="bg-primary-container text-on-primary-container px-3 py-1 rounded font-label-sm text-label-sm shadow-sm">Tahan Air</span>
<span class="bg-primary-container text-on-primary-container px-3 py-1 rounded font-label-sm text-label-sm shadow-sm">Sangat Ringan</span>
<?php endif; ?>
</div>
</div>
<!-- Thumbnail Gallery -->
<div class="grid grid-cols-4 gap-4">
<div class="aspect-square rounded-lg overflow-hidden border-2 border-primary cursor-pointer">
<img class="w-full h-full object-cover" src="<?php echo htmlspecialchars($product['gambar']); ?>"/>
</div>
</div>
<!-- Product Description & Specs -->
<div class="bg-surface-container-lowest rounded-xl p-8 shadow-sm">
<h2 class="font-headline-md text-headline-md text-on-surface mb-4">Deskripsi</h2>
<p class="font-body-md text-body-md text-on-surface-variant mb-8">
    <?php echo htmlspecialchars($product['deskripsi']); ?>
</p>
<h2 class="font-headline-md text-headline-md text-on-surface mb-4">Spesifikasi Teknis</h2>
<ul class="flex flex-col gap-3 font-body-md text-body-md text-on-surface-variant">
<?php 
$last_key = array_key_last($specs);
foreach ($specs as $key => $val): 
    $is_last = ($key === $last_key);
?>
<li class="flex justify-between <?php echo !$is_last ? 'border-b border-surface-container-high pb-2' : 'pb-2'; ?>">
<span><?php echo htmlspecialchars($key); ?></span>
<span class="font-semibold text-on-surface"><?php echo htmlspecialchars($val); ?></span>
</li>
<?php endforeach; ?>
</ul>
</div>
</div>
<!-- Right Column: Booking & Pricing Card -->
<div class="lg:col-span-5">
<div class="bg-surface-container-lowest rounded-xl p-8 shadow-md sticky top-[100px]">
<h1 class="font-headline-md text-headline-md text-on-surface mb-2"><?php echo htmlspecialchars($product['nama_barang']); ?></h1>
<div class="flex items-center gap-2 mb-6">
<div class="flex text-tertiary-fixed-dim">
<span class="material-symbols-outlined fill-icon text-sm">star</span>
<span class="material-symbols-outlined fill-icon text-sm">star</span>
<span class="material-symbols-outlined fill-icon text-sm">star</span>
<span class="material-symbols-outlined fill-icon text-sm">star</span>
<span class="material-symbols-outlined text-sm">star_half</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">4.8 (124 Ulasan)</span>
</div>

<div class="text-primary font-headline-md text-headline-md mb-8">
    <?php if ($product['harga_sewa'] > 0): ?>
        Rp <?php echo number_format($product['harga_sewa'], 0, ',', '.'); ?> <span class="font-body-md text-body-md text-on-surface-variant font-normal">/ malam</span>
    <?php else: ?>
        Hanya untuk Pembelian
    <?php endif; ?>
</div>

<form action="../reservasi/reservasi1.php" method="GET">
    <input type="hidden" name="id" value="<?php echo $product['id_produk']; ?>">
    
    <?php if ($product['harga_sewa'] > 0): ?>
    <!-- Date Picker -->
    <div class="flex flex-col gap-4 mb-8">
        <div class="flex flex-col gap-1">
            <label class="font-label-sm text-label-sm text-on-surface">Tanggal Mulai Sewa</label>
            <input name="start_date" class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 font-body-md text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors" id="startDate" type="date" required/>
        </div>
        <div class="flex flex-col gap-1">
            <label class="font-label-sm text-label-sm text-on-surface">Tanggal Selesai Sewa</label>
            <input name="end_date" class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 font-body-md text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors" id="endDate" type="date" required/>
        </div>
    </div>
    <!-- Dynamic Pricing Calculation -->
    <div class="bg-surface-container-low rounded-lg p-4 mb-8">
        <div class="flex justify-between items-center mb-2 font-body-md text-body-md text-on-surface-variant">
            <span>Durasi Sewa</span>
            <span class="font-semibold text-on-surface" id="durationDisplay">0 Hari</span>
        </div>
        <div class="flex justify-between items-center font-headline-md text-headline-md text-on-surface">
            <span>Estimasi Total Harga</span>
            <span class="text-tertiary" id="totalPriceDisplay">Rp 0</span>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Actions -->
    <div class="flex flex-col gap-4">
        <?php if ($product['harga_sewa'] > 0): ?>
        <button type="submit" name="action" value="sewa" class="w-full bg-tertiary hover:bg-on-tertiary-fixed-variant text-white font-headline-md text-headline-md text-center py-4 rounded-lg shadow-sm hover:shadow-md transition-all active:scale-[0.98]">
            Sewa Sekarang
        </button>
        <?php endif; ?>
        <?php if ($product['harga_beli'] > 0): ?>
        <button type="submit" name="action" value="beli" class="w-full bg-surface border-2 border-primary text-primary hover:bg-surface-container-low font-headline-md text-headline-md text-center py-4 rounded-lg transition-colors active:scale-[0.98]">
            Beli Baru (Rp <?php echo number_format($product['harga_beli'], 0, ',', '.'); ?>)
        </button>
        <?php endif; ?>
    </div>
</form>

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
        <div class="flex flex-wrap justify-center md:justify-end gap-6 text-body-md text-surface-variant">
            <a class="font-body-md text-body-md hover:text-primary-fixed-dim transition-colors opacity-80 hover:opacity-100" href="#">Kebijakan Privasi</a>
            <a class="font-body-md text-body-md hover:text-primary-fixed-dim transition-colors opacity-80 hover:opacity-100" href="#">Ketentuan Layanan</a>
            <a class="font-body-md text-body-md hover:text-primary-fixed-dim transition-colors opacity-80 hover:opacity-100" href="#">Perjanjian Sewa</a>
            <a class="font-body-md text-body-md hover:text-primary-fixed-dim transition-colors opacity-80 hover:opacity-100" href="../user/kontak.php">Hubungi Kami</a>
        </div>
    </div>
</footer>
<script>
        const ratePerDay = <?php echo intval($product['harga_sewa']); ?>;
        const startDateInput = document.getElementById('startDate');
        const endDateInput = document.getElementById('endDate');
        const durationDisplay = document.getElementById('durationDisplay');
        const totalPriceDisplay = document.getElementById('totalPriceDisplay');

        // Set minimum dates
        const today = new Date().toISOString().split('T')[0];
        startDateInput.setAttribute('min', today);
        endDateInput.setAttribute('min', today);

        function calculatePrice() {
            const start = new Date(startDateInput.value);
            const end = new Date(endDateInput.value);

            if (startDateInput.value && endDateInput.value && end >= start) {
                // Calculate difference in time
                const timeDiff = end.getTime() - start.getTime();
                // Calculate difference in days (add 1 to include both start and end day if needed, but standard logic is diff in ms / day)
                const daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) || 1; // Minimum 1 day if same day

                durationDisplay.textContent = `${daysDiff} Hari`;
                
                const total = daysDiff * ratePerDay;
                totalPriceDisplay.textContent = `Rp ${total.toLocaleString('id-ID')}`;
            } else {
                durationDisplay.textContent = '0 Hari';
                totalPriceDisplay.textContent = 'Rp 0';
            }
        }

        startDateInput.addEventListener('change', () => {
            if(startDateInput.value) {
                endDateInput.setAttribute('min', startDateInput.value);
            }
            calculatePrice();
        });
        
        endDateInput.addEventListener('change', calculatePrice);
    </script>
</body></html>
