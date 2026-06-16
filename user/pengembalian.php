<?php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$kode    = isset($_GET['kode']) ? trim($_GET['kode']) : '';

if (empty($kode)) {
    header("Location: profile.php");
    exit();
}

// Fetch transaction + product details
try {
    $stmt = $conn->prepare("
        SELECT t.*, p.nama_barang, p.gambar, p.kategori, p.harga_sewa, p.spesifikasi
        FROM transaksi t
        JOIN produk p ON t.id_produk = p.id_produk
        WHERE t.kode_transaksi = ? AND t.id_user = ?
    ");
    $stmt->execute([$kode, $user_id]);
    $transaksi = $stmt->fetch();
} catch (PDOException $e) {
    die("Kesalahan database: " . $e->getMessage());
}

if (!$transaksi || $transaksi['tipe_transaksi'] !== 'sewa' || $transaksi['status'] !== 'dikonfirmasi') {
    header("Location: profile.php");
    exit();
}

// Calculate rental days
$tanggal_mulai   = new DateTime($transaksi['tanggal_mulai']);
$tanggal_selesai = new DateTime($transaksi['tanggal_selesai']);
$days_rented     = (int) $tanggal_mulai->diff($tanggal_selesai)->days;

// Handle form submission
$success = false;
$error   = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['konfirmasi'])) {
    // Handle photo uploads (optional — store in img/returns/)
    $upload_dir = '../img/returns/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    try {
        $stmt = $conn->prepare("
            UPDATE transaksi
            SET status = 'selesai'
            WHERE kode_transaksi = ? AND id_user = ?
        ");
        $stmt->execute([$kode, $user_id]);

        $success = true;
    } catch (PDOException $e) {
        $error = "Gagal memproses pengembalian: " . $e->getMessage();
    }
}

// Format helpers
$fmt_mulai   = $tanggal_mulai->format('j M Y');
$fmt_selesai = $tanggal_selesai->format('j M Y');
$gambar_src  = !empty($transaksi['gambar'])
    ? ((str_starts_with($transaksi['gambar'], 'http')) ? $transaksi['gambar'] : '../' . ltrim($transaksi['gambar'], '/'))
    : 'https://placehold.co/80x80/e8f5e9/2d6a4f?text=Produk';
?>
<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Pengembalian Barang – Alaska Outdoor</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet"/>
    <script src="../js/tailwind-config.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .upload-slot {
            border: 2px dashed #ccc;
            transition: border-color .2s, background .2s;
        }
        .upload-slot:hover { border-color: #2d6a4f; background: #f0fdf4; }
        .upload-slot input[type="file"] { opacity: 0; position: absolute; inset: 0; cursor: pointer; }
        .upload-slot .preview { display: none; width: 100%; height: 100%; object-fit: cover; border-radius: 8px; }
    </style>
</head>
<body class="bg-[#f3f4f5] text-on-surface antialiased min-h-screen">

<!-- Topbar -->
<header class="bg-surface-container-lowest shadow-sm sticky top-0 z-50">
    <div class="max-w-container-max mx-auto flex justify-between items-center px-margin-mobile md:px-margin-desktop py-4">
        <a class="font-display-lg text-xl font-bold text-primary uppercase tracking-tight flex items-center gap-2" href="../index.php">
            <span class="material-symbols-outlined text-3xl" style="font-variation-settings:'FILL' 1;">landscape</span>
            Alaska Outdoor
        </a>
        <a href="profile.php" class="flex items-center gap-1 text-secondary hover:text-primary font-label-sm text-label-sm transition-colors">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> Kembali ke Profil
        </a>
    </div>
</header>

<main class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-8 md:py-12">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-sm text-secondary mb-6 font-body-md">
        <a href="profile.php" class="hover:text-primary transition-colors">Dashboard</a>
        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
        <a href="profile.php" class="hover:text-primary transition-colors">Riwayat Sewa</a>
        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
        <span class="text-on-surface font-medium">Pengembalian Barang</span>
    </nav>

    <?php if ($success): ?>
    <!-- SUCCESS STATE -->
    <div class="max-w-lg mx-auto mt-16 text-center">
        <div class="w-24 h-24 bg-primary-container rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm">
            <span class="material-symbols-outlined text-5xl text-on-primary-container" style="font-variation-settings:'FILL' 1;">check_circle</span>
        </div>
        <h1 class="text-3xl font-bold text-on-surface mb-3">Pengembalian Dikonfirmasi!</h1>
        <p class="text-secondary mb-8">Pesanan <strong>#<?php echo htmlspecialchars($kode); ?></strong> telah berhasil dikonfirmasi untuk dikembalikan.</p>
        <a href="profile.php" class="inline-flex items-center gap-2 bg-primary text-on-primary px-8 py-3 rounded-xl font-semibold hover:bg-primary-container transition-colors">
            <span class="material-symbols-outlined">arrow_back</span> Kembali ke Profil
        </a>
    </div>

    <?php else: ?>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- ======================== LEFT COLUMN ======================== -->
        <div class="flex-1 space-y-6">

            <!-- Page Title -->
            <div>
                <h1 class="text-3xl font-bold text-on-surface mb-2">Pengembalian Barang</h1>
                <p class="text-secondary font-body-md">Silakan berikan informasi tentang kondisi barang saat ini untuk memastikan proses pengembalian berjalan lancar.</p>
            </div>

            <?php if ($error): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 font-body-md flex items-center gap-2">
                <span class="material-symbols-outlined">error</span> <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" id="returnForm" class="flex flex-col gap-4 w-full">

            <!-- Equipment Card -->
            <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-low p-5 shadow-sm">
                <div class="flex gap-4 items-center">
                    <img
                        src="<?php echo htmlspecialchars($gambar_src); ?>"
                        alt="<?php echo htmlspecialchars($transaksi['nama_barang']); ?>"
                        class="w-20 h-20 rounded-xl object-cover flex-shrink-0 bg-surface-container"
                        onerror="this.src='https://placehold.co/80x80/e8f5e9/2d6a4f?text=Produk'"
                    />
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <h2 class="font-bold text-lg text-on-surface"><?php echo htmlspecialchars($transaksi['nama_barang']); ?></h2>
                            <span class="bg-primary-container text-on-primary-container text-xs font-semibold px-2 py-0.5 rounded-full">Active Rental</span>
                        </div>
                        <p class="text-sm text-secondary mb-2">SKU: AO-<?php echo strtoupper(substr($transaksi['kategori'], 0, 3)); ?>-<?php echo str_pad($transaksi['id_produk'], 3, '0', STR_PAD_LEFT); ?>-001</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="inline-flex items-center gap-1 bg-surface-container text-secondary text-xs px-3 py-1 rounded-full">
                                <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                                <?php echo $fmt_mulai; ?> → <?php echo $fmt_selesai; ?>
                            </span>
                            <span class="inline-flex items-center gap-1 bg-surface-container text-secondary text-xs px-3 py-1 rounded-full">
                                <span class="material-symbols-outlined text-[14px]">schedule</span>
                                <?php echo $days_rented; ?> Malam
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upload Condition Photos -->
            <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-low p-5 shadow-sm">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="font-bold text-lg text-on-surface">Upload Kondisi Barang</h2>
                    <span class="text-xs text-secondary font-medium">Opsional</span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-4">
                    <?php
                    $slots = [
                        ['name' => 'foto_main',  'label' => 'Main Gear'],
                        ['name' => 'foto_acc',   'label' => 'Accessories'],
                        ['name' => 'foto_inner', 'label' => 'Inner Tent'],
                        ['name' => 'foto_other', 'label' => 'Other Details'],
                    ];
                    foreach ($slots as $i => $slot):
                    ?>
                    <div class="upload-slot relative rounded-xl overflow-hidden flex flex-col items-center justify-center h-28 cursor-pointer bg-[#fafafa]" id="slot-<?php echo $i; ?>">
                        <input type="file" name="<?php echo $slot['name']; ?>" accept="image/*"
                               onchange="previewSlot(this, <?php echo $i; ?>)" class="z-10"/>
                        <img id="preview-<?php echo $i; ?>" class="preview absolute inset-0" alt="preview"/>
                        <div id="placeholder-<?php echo $i; ?>" class="flex flex-col items-center justify-center pointer-events-none">
                            <span class="material-symbols-outlined text-3xl text-outline mb-1">add_a_photo</span>
                            <span class="text-xs text-secondary text-center"><?php echo $slot['label']; ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <!-- Guidance -->
                <div class="flex items-start gap-3 bg-surface-container rounded-xl p-3 text-sm text-secondary">
                    <span class="material-symbols-outlined text-primary text-[18px] mt-0.5">info</span>
                    <p>Pastikan barang bersih dan kering. Foto kondisi barang yang baru untuk menghindari pertikaian.</p>
                </div>
            </div>

            <!-- Mobile Submit Button -->
            <div class="block lg:hidden">
                <button type="submit" name="konfirmasi" value="1"
                        class="w-full bg-primary text-on-primary font-bold py-4 rounded-xl hover:bg-primary-container transition-colors flex items-center justify-center gap-2 text-base">
                    Konfirmasi Pengembalian
                    <span class="material-symbols-outlined">arrow_forward</span>
                </button>
                <p class="text-center text-xs text-secondary mt-2">Dengan mengkonfirmasi, Anda setuju dengan <a href="#" class="text-primary underline">Kebijakan Pengembalian & Pengembalian Dana</a>.</p>
            </div>

            </form>
        </div><!-- /LEFT -->

        <!-- ======================== RIGHT SIDEBAR ======================== -->
        <div class="w-full lg:w-80 flex-shrink-0 space-y-4">

            <!-- Confirmation Card -->
            <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-low shadow-sm p-6 sticky top-24">
                <h2 class="text-xl font-bold text-on-surface mb-5">Konfirmasi Pengembalian</h2>

                <!-- Desktop Submit -->
                <button type="submit" form="returnForm" name="konfirmasi" value="1"
                        class="hidden lg:flex w-full bg-primary text-on-primary font-bold py-4 rounded-xl hover:bg-primary-container transition-colors items-center justify-center gap-2 text-base mb-3">
                    Konfirmasi Pengembalian
                    <span class="material-symbols-outlined">arrow_forward</span>
                </button>
                <p class="hidden lg:block text-center text-xs text-secondary">By confirming, you agree to our <a href="#" class="text-primary underline">Return & Refund Policy</a>.</p>

                <!-- Help Card -->
                <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-low shadow-sm p-4 flex items-center gap-4 mt-10">
                    <div class="w-12 h-12 bg-primary rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-on-primary">support_agent</span>
                    </div>
                    <div>
                        <p class="font-semibold text-on-surface text-sm">Butuh bantuan?</p>
                        <a href="kontak.php" class="text-xs text-secondary hover:text-primary transition-colors">Hubungi admin untuk kendala teknis.</a>
                    </div>
                </div>
            </div>

            
        </div><!-- /RIGHT -->
    </div><!-- /flex row -->
    <?php endif; ?>

</main>

<!-- Footer -->
<footer class="bg-inverse-surface mt-12 py-10 w-full">
    <div class="max-w-container-max mx-auto flex flex-col md:flex-row justify-between items-center px-margin-mobile md:px-margin-desktop gap-4">
        <div class="text-center md:text-left">
            <div class="font-bold text-on-primary mb-1">Alaska Outdoor</div>
            <p class="text-sm text-surface-variant opacity-80">© 2024 Alaska Outdoor Equipment. Dibangun untuk alam liar.</p>
        </div>
        <div class="flex flex-wrap justify-center gap-5 text-sm text-surface-variant">
            <a class="hover:text-primary-fixed-dim transition-colors opacity-80 hover:opacity-100" href="#">Kebijakan Privasi</a>
            <a class="hover:text-primary-fixed-dim transition-colors opacity-80 hover:opacity-100" href="#">Ketentuan Layanan</a>
            <a class="hover:text-primary-fixed-dim transition-colors opacity-80 hover:opacity-100" href="kontak.php">Hubungi Kami</a>
        </div>
    </div>
</footer>

<script>
// Live preview for upload slots
function previewSlot(input, idx) {
    const preview     = document.getElementById('preview-' + idx);
    const placeholder = document.getElementById('placeholder-' + idx);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src     = e.target.result;
            preview.style.display = 'block';
            placeholder.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

</script>
</body>
</html>
