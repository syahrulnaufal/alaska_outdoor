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
        session_destroy();
        header("Location: login.php");
        exit();
    }
    
    if ($user['role'] === 'admin') {
        header("Location: ../admin/index.php");
        exit();
    }
} catch (PDOException $e) {
    die("Kesalahan database: " . $e->getMessage());
}

$msg = '';
$msg_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $whatsapp = trim($_POST['whatsapp'] ?? '');
    
    try {
        $updateStmt = $conn->prepare("UPDATE users SET nama_lengkap=?, email=?, whatsapp=? WHERE id_user=?");
        $updateStmt->execute([$nama, $email, $whatsapp, $user_id]);
        $msg = "Profil berhasil diperbarui!";
        $msg_type = 'success';
        
        // Refresh user data
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
    } catch (PDOException $e) {
        $msg = "Gagal memperbarui profil: " . $e->getMessage();
        $msg_type = 'error';
    }
}

// Get transaction history for this user (latest 5 for preview)
try {
    $stmt = $conn->prepare("
        SELECT t.*, p.nama_barang, p.gambar, p.kategori
        FROM transaksi t
        JOIN produk p ON t.id_produk = p.id_produk
        WHERE t.id_user = ?
        ORDER BY t.created_at DESC
        LIMIT 5
    ");
    $stmt->execute([$user_id]);
    $riwayat = $stmt->fetchAll();
} catch (PDOException $e) {
    $riwayat = [];
}

// Count total sewa transactions
try {
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM transaksi WHERE id_user = ?");
    $stmt->execute([$user_id]);
    $total_transaksi = $stmt->fetch()['total'];
} catch (PDOException $e) {
    $total_transaksi = 0;
}

// Helper: map status to label, color
function getStatusStyle(string $status, string $tipe): array {
    return match($status) {
        'pending'      => ['label' => 'PENDING',      'class' => 'bg-yellow-100 text-yellow-800'],
        'dikonfirmasi' => ['label' => 'AKTIF',        'class' => 'bg-primary-container text-on-primary-container'],
        'selesai'      => ['label' => 'SELESAI',      'class' => 'bg-surface-container-high text-secondary'],
        'dibatalkan'   => ['label' => 'DIBATALKAN',   'class' => 'bg-red-100 text-red-700'],
        default        => ['label' => strtoupper($status), 'class' => 'bg-surface-container-high text-secondary'],
    };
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
  <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="kontak.php">Kontak</a>
</nav>
<!-- Trailing Actions -->
<div class="flex items-center gap-2">
<a href="tas.php" class="text-on-surface-variant hover:text-primary transition-colors duration-200 p-2 rounded-full hover:bg-surface-container-highest scale-95 active:scale-90 transition-transform" aria-label="Shopping Cart">
<span class="material-symbols-outlined">shopping_cart</span>
</a>
<a href="profile.php" class="flex items-center gap-2 text-primary hover:text-primary-container transition-colors duration-200 p-1 pr-3 rounded-full hover:bg-surface-container-highest scale-95 active:scale-90 transition-transform bg-surface-container-low border border-outline-variant/30" aria-label="User Profile">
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

<?php if ($msg): ?>
<div class="rounded-xl px-5 py-4 mb-4 flex items-center gap-3 text-sm font-medium
            <?php echo $msg_type === 'success' ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-red-50 text-red-800 border border-red-200'; ?>">
    <span class="material-symbols-outlined text-[20px]"><?php echo $msg_type === 'success' ? 'check_circle' : 'error'; ?></span>
    <?php echo htmlspecialchars($msg); ?>
</div>
<?php endif; ?>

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
<div class="flex gap-2 justify-center md:justify-start">
    <button onclick="document.getElementById('editProfileModal').classList.remove('hidden')" class="inline-flex items-center gap-2 bg-primary-container text-on-primary-container px-4 py-2 rounded-lg font-label-sm text-label-sm uppercase transition-colors">
        <span class="material-symbols-outlined text-[18px]">edit</span> EDIT PROFIL
    </button>
    <a href="logout.php" class="inline-flex items-center gap-2 bg-red-50 hover:bg-red-100 text-red-700 px-4 py-2 rounded-lg font-label-sm text-label-sm uppercase transition-colors">
        <span class="material-symbols-outlined text-[18px]">logout</span> KELUAR
    </a>
</div>
</div>
<div class="flex gap-4 w-full md:w-auto mt-4 md:mt-0">
<div class="bg-tertiary-fixed text-on-tertiary-fixed px-6 py-4 rounded-xl flex-1 md:flex-none text-center shadow-sm">
<p class="font-label-sm text-label-sm uppercase mb-1">POIN PETUALANGAN</p>
<p class="font-display-lg-mobile text-display-lg-mobile">2,450</p>
</div>
<div class="bg-surface-container px-6 py-4 rounded-xl flex-1 md:flex-none text-center shadow-sm">
<p class="font-label-sm text-label-sm text-on-surface-variant uppercase mb-1">TOTAL TRANSAKSI</p>
<p class="font-display-lg-mobile text-display-lg-mobile text-on-surface"><?php echo $total_transaksi; ?></p>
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
<h2 class="font-headline-md text-headline-md text-on-surface text-2xl">Riwayat Pesanan</h2>
<span class="text-secondary font-body-md text-body-md"><?php echo count($riwayat); ?> pesanan terakhir</span>
</div>
<div class="space-y-4">
<?php if (empty($riwayat)): ?>
<!-- Empty State -->
<div class="bg-surface-container-lowest rounded-xl border border-surface-container-low p-10 flex flex-col items-center justify-center text-center">
    <span class="material-symbols-outlined text-5xl text-outline mb-4">shopping_bag</span>
    <h3 class="font-headline-md text-headline-md text-on-surface mb-2">Belum Ada Pesanan</h3>
    <p class="font-body-md text-body-md text-secondary mb-6">Anda belum pernah melakukan pemesanan. Mulai jelajahi perlengkapan outdoor kami!</p>
    <a href="../index.php" class="bg-primary text-on-primary px-6 py-3 rounded-lg font-label-sm text-label-sm uppercase hover:bg-primary-container transition-colors">Jelajahi Sekarang</a>
</div>
<?php else: ?>
<?php foreach ($riwayat as $item):
    $style = getStatusStyle($item['status'], $item['tipe_transaksi']);
    $isActive = ($item['status'] === 'dikonfirmasi');
    $cardBorder = $isActive ? 'border-l-4 border-primary' : 'border border-surface-container-low';
    $cardOpacity = ($item['status'] === 'selesai' || $item['status'] === 'dibatalkan') ? 'opacity-90' : '';
    // Format tanggal
    $tgl_mulai = '';
    $tgl_selesai = '';
    if (!empty($item['tanggal_mulai'])) {
        $tgl_mulai = (new DateTime($item['tanggal_mulai']))->format('M j, Y');
    }
    if (!empty($item['tanggal_selesai'])) {
        $tgl_selesai = (new DateTime($item['tanggal_selesai']))->format('M j, Y');
    }
    $tgl_display = ($item['tipe_transaksi'] === 'sewa' && $tgl_mulai)
        ? $tgl_mulai . ' – ' . $tgl_selesai
        : 'Pembelian • ' . (new DateTime($item['created_at']))->format('M j, Y');
    // Gambar produk — jika URL eksternal pakai langsung, jika path lokal tambah prefix '../'
    if (!empty($item['gambar'])) {
        $gambar = (str_starts_with($item['gambar'], 'http://') || str_starts_with($item['gambar'], 'https://'))
            ? $item['gambar']
            : '../' . ltrim($item['gambar'], '/');
    } else {
        $gambar = 'https://placehold.co/80x80/e8f5e9/2d6a4f?text=Produk';
    }
?>
<div class="bg-surface-container-lowest rounded-xl shadow-sm <?php echo $cardBorder; ?> p-4 md:p-6 flex flex-col md:flex-row gap-4 md:items-center hover:shadow-md transition-shadow <?php echo $cardOpacity; ?>">
    <img
        alt="<?php echo htmlspecialchars($item['nama_barang']); ?>"
        class="w-20 h-20 rounded-lg object-cover bg-surface-container flex-shrink-0"
        src="<?php echo htmlspecialchars($gambar); ?>"
        onerror="this.src='https://placehold.co/80x80/e8f5e9/2d6a4f?text=Produk'"
    />
    <div class="flex-1 min-w-0">
        <div class="flex justify-between items-start mb-1 gap-2">
            <h3 class="font-body-lg text-body-lg font-semibold text-on-surface truncate">
                <?php echo htmlspecialchars($item['nama_barang']); ?>
            </h3>
            <span class="<?php echo $style['class']; ?> px-2 py-1 rounded font-label-sm text-label-sm uppercase whitespace-nowrap flex-shrink-0">
                <?php echo $style['label']; ?>
            </span>
        </div>
        <p class="font-body-md text-body-md text-secondary text-sm mb-2"><?php echo $tgl_display; ?></p>
        <div class="flex flex-wrap gap-2">
            <span class="bg-surface-container-low text-on-surface-variant px-2 py-1 rounded font-label-sm text-label-sm">
                Pesanan #<?php echo htmlspecialchars($item['kode_transaksi']); ?>
            </span>
            <span class="bg-surface-container-low text-on-surface-variant px-2 py-1 rounded font-label-sm text-label-sm capitalize">
                <?php echo $item['tipe_transaksi'] === 'sewa' ? 'Sewa' : 'Beli'; ?>
            </span>
            <span class="bg-surface-container-low text-on-surface-variant px-2 py-1 rounded font-label-sm text-label-sm">
                Rp <?php echo number_format($item['total_harga'], 0, ',', '.'); ?>
            </span>
        </div>
    </div>
    <?php if ($isActive): ?>
    <div class="flex md:flex-col gap-2 mt-2 md:mt-0 flex-shrink-0">
        <a href="pengembalian.php?kode=<?php echo urlencode($item['kode_transaksi']); ?>"
           class="flex-1 md:flex-none bg-primary text-on-primary hover:bg-primary-container px-4 py-2 rounded-lg font-label-sm text-label-sm transition-colors text-center flex items-center justify-center gap-1 whitespace-nowrap">
            <span class="material-symbols-outlined text-[16px]">assignment_return</span>
            Kembalikan
        </a>
        <button class="flex-1 md:flex-none border border-outline hover:bg-surface-container-low text-on-surface px-4 py-2 rounded-lg font-label-sm text-label-sm transition-colors text-center">
            Detail
        </button>
    </div>
    <?php else: ?>
    <div class="mt-2 md:mt-0 flex-shrink-0">
        <a href="../katalog/detailBarang.php?id=<?php echo $item['id_produk']; ?>" class="text-primary hover:text-primary-fixed-dim font-label-sm text-label-sm flex items-center gap-1 uppercase">
            <?php echo $item['tipe_transaksi'] === 'sewa' ? 'Sewa Lagi' : 'Lihat Produk'; ?>
            <span class="material-symbols-outlined text-[16px]"><?php echo $item['tipe_transaksi'] === 'sewa' ? 'refresh' : 'arrow_forward'; ?></span>
        </a>
    </div>
    <?php endif; ?>
</div>
<?php endforeach; ?>
<?php endif; ?>
</div>
<?php if ($total_transaksi > 5): ?>
<a href="riwayat.php" class="block w-full mt-6 py-3 text-center text-primary font-label-sm text-label-sm uppercase hover:bg-surface-container-low rounded-lg transition-colors border border-transparent hover:border-surface-container-high">
    LIHAT SEMUA RIWAYAT (<?php echo $total_transaksi; ?>)
</a>
<?php endif; ?>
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

<!-- Edit Profile Modal -->
<div id="editProfileModal" class="hidden fixed inset-0 bg-black/50 z-[100] flex items-center justify-center p-4">
    <div class="bg-surface-container-lowest rounded-xl shadow-lg w-full max-w-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-on-surface">Edit Profil</h2>
            <button onclick="document.getElementById('editProfileModal').classList.add('hidden')" class="text-on-surface-variant hover:text-on-surface">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form method="POST">
            <input type="hidden" name="update_profile" value="1">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" class="w-full border border-outline-variant rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary outline-none bg-surface" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" class="w-full border border-outline-variant rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary outline-none bg-surface" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">No. WhatsApp</label>
                    <input type="text" name="whatsapp" value="<?php echo htmlspecialchars($user['whatsapp'] ?? ''); ?>" class="w-full border border-outline-variant rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary outline-none bg-surface">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-primary text-on-primary py-2 rounded-lg font-medium hover:bg-primary-container transition-colors">Simpan</button>
                    <button type="button" onclick="document.getElementById('editProfileModal').classList.add('hidden')" class="flex-1 bg-surface-container-high text-on-surface py-2 rounded-lg font-medium hover:bg-surface-container-highest transition-colors">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>

</body>
</html>
