<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}
require_once '../koneksi.php';

$id_produk = isset($_GET['id']) ? intval($_GET['id']) : 0;
$action = isset($_GET['action']) ? $_GET['action'] : 'sewa';
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

if ($id_produk <= 0) {
    header("Location: ../index.html");
    exit();
}

try {
    $stmt = $conn->prepare("SELECT * FROM produk WHERE id_produk = ?");
    $stmt->execute([$id_produk]);
    $product = $stmt->fetch();
    
    if (!$product) {
        header("Location: ../index.html");
        exit();
    }
} catch (PDOException $e) {
    die("Kesalahan database: " . $e->getMessage());
}

$specs = json_decode($product['spesifikasi'], true) ?? [];
$kapasitas = $specs['Kapasitas'] ?? ($specs['Kapasitas/Kanal'] ?? ($specs['Isi Paket'] ?? ''));

// Calculate duration and prices
$days = 1;
$formatted_dates = '';
if ($action === 'sewa' && !empty($start_date) && !empty($end_date)) {
    $start = new DateTime($start_date);
    $end = new DateTime($end_date);
    $interval = $start->diff($end);
    $days = max(1, $interval->days);
    
    $months = [
        'Jan' => 'Jan', 'Feb' => 'Feb', 'Mar' => 'Mar', 'Apr' => 'Apr', 'May' => 'Mei',
        'Jun' => 'Jun', 'Jul' => 'Jul', 'Aug' => 'Agt', 'Sep' => 'Sep', 'Oct' => 'Okt',
        'Nov' => 'Nov', 'Dec' => 'Des'
    ];
    $start_formatted = $start->format('j') . ' ' . $months[$start->format('M')] . ' ' . $start->format('Y');
    $end_formatted = $end->format('j') . ' ' . $months[$end->format('M')] . ' ' . $end->format('Y');
    $formatted_dates = "($start_formatted - $end_formatted)";
}

$price_per_item = ($action === 'beli') ? $product['harga_beli'] : $product['harga_sewa'];
$total_sewa_beli = $price_per_item * $days;
$biaya_asuransi = ($action === 'sewa') ? 15000 : 0;
$total_bayar = $total_sewa_beli + $biaya_asuransi;

// Initialize session checkout variables
$_SESSION['checkout'] = [
    'id_produk' => $product['id_produk'],
    'nama_barang' => $product['nama_barang'],
    'gambar' => $product['gambar'],
    'kategori' => $product['kategori'],
    'action' => $action,
    'start_date' => $start_date,
    'end_date' => $end_date,
    'days' => $days,
    'price_per_item' => $price_per_item,
    'total_sewa_beli' => $total_sewa_beli,
    'biaya_asuransi' => $biaya_asuransi,
    'biaya_pembersihan' => 0,
    'total_bayar' => $total_bayar,
];
?>
<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Alaska Outdoor - Checkout</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&amp;family=Montserrat:wght@600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "secondary-fixed-dim": "#c8c6c6",
                      "inverse-primary": "#a1d494",
                      "on-tertiary-container": "#ffb351",
                      "on-tertiary-fixed": "#2b1700",
                      "on-primary": "#ffffff",
                      "on-secondary-fixed": "#1b1c1c",
                      "on-primary-fixed": "#002201",
                      "on-error": "#ffffff",
                      "error-container": "#ffdad6",
                      "on-surface-variant": "#42493e",
                      "surface-tint": "#3b6934",
                      "on-tertiary": "#ffffff",
                      "tertiary-fixed": "#ffddb9",
                      "primary-fixed": "#bcf0ae",
                      "on-secondary-container": "#646464",
                      "primary-fixed-dim": "#a1d494",
                      "surface-variant": "#e1e3e4",
                      "surface-container-lowest": "#ffffff",
                      "on-surface": "#191c1d",
                      "on-secondary": "#ffffff",
                      "secondary": "#5e5e5e",
                      "on-primary-container": "#9dd090",
                      "surface-container-high": "#e7e8e9",
                      "inverse-on-surface": "#f0f1f2",
                      "surface-container-low": "#f3f4f5",
                      "on-tertiary-fixed-variant": "#663e00",
                      "tertiary-container": "#724600",
                      "secondary-container": "#e4e2e2",
                      "on-error-container": "#93000a",
                      "background": "#f8f9fa",
                      "on-primary-fixed-variant": "#23501e",
                      "error": "#ba1a1a",
                      "secondary-fixed": "#e4e2e2",
                      "outline": "#72796e",
                      "inverse-surface": "#2e3132",
                      "on-background": "#191c1d",
                      "surface-container-highest": "#e1e3e4",
                      "surface-bright": "#f8f9fa",
                      "surface": "#f8f9fa",
                      "tertiary": "#533200",
                      "surface-container": "#edeeef",
                      "tertiary-fixed-dim": "#ffb961",
                      "outline-variant": "#c2c9bb",
                      "primary-container": "#2d5a27",
                      "surface-dim": "#d9dadb",
                      "primary": "#154212",
                      "on-secondary-fixed-variant": "#474747"
              },
              "borderRadius": {
                      "DEFAULT": "0.25rem",
                      "lg": "0.5rem",
                      "xl": "0.75rem",
                      "full": "9999px"
              },
              "spacing": {
                      "margin-mobile": "16px",
                      "unit": "8px",
                      "container-max": "1280px",
                      "margin-desktop": "40px",
                      "gutter": "24px"
              },
              "fontFamily": {
                      "body-lg": [
                              "Inter"
                      ],
                      "headline-md": [
                              "Montserrat"
                      ],
                      "display-lg-mobile": [
                              "Montserrat"
                      ],
                      "body-md": [
                              "Inter"
                      ],
                      "label-sm": [
                              "Inter"
                      ],
                      "display-lg": [
                              "Montserrat"
                      ]
              },
              "fontSize": {
                      "body-lg": [
                              "18px",
                              {
                                      "lineHeight": "28px",
                                      "fontWeight": "400"
                              }
                      ],
                      "headline-md": [
                              "24px",
                              {
                                      "lineHeight": "32px",
                                      "fontWeight": "600"
                              }
                      ],
                      "display-lg-mobile": [
                              "32px",
                              {
                                      "lineHeight": "40px",
                                      "letterSpacing": "-0.01em",
                                      "fontWeight": "700"
                              }
                      ],
                      "body-md": [
                              "16px",
                              {
                                      "lineHeight": "24px",
                                      "fontWeight": "400"
                              }
                      ],
                      "label-sm": [
                              "12px",
                              {
                                      "lineHeight": "16px",
                                      "letterSpacing": "0.05em",
                                      "fontWeight": "600"
                              }
                      ],
                      "display-lg": [
                              "48px",
                              {
                                      "lineHeight": "56px",
                                      "letterSpacing": "-0.02em",
                                      "fontWeight": "700"
                              }
                      ]
              }
      },
          },
        }
      </script>
<style>
        .material-symbols-outlined {
            font-variation-settings:
            'FILL' 0,
            'wght' 400,
            'GRAD' 0,
            'opsz' 24;
        }
        .icon-fill {
            font-variation-settings: 'FILL' 1;
        }
      </style>
</head>
<body class="bg-background text-on-background font-body-md min-h-screen flex flex-col">
<!-- TopAppBar - Suppressed for transactional checkout flow -->
<header class="bg-surface dark:bg-inverse-surface text-primary dark:text-primary-fixed border-b border-outline-variant dark:border-outline shadow-sm dark:shadow-none w-full sticky top-0 z-50">
<div class="flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop py-unit max-w-container-max mx-auto">
<a class="font-display-lg text-xl font-bold text-primary dark:text-inverse-primary uppercase tracking-tight flex items-center gap-2" href="../index.html">
<span class="material-symbols-outlined icon-fill text-3xl">landscape</span>
                Alaska Outdoor
            </a>
<div class="flex items-center gap-4">
<button class="scale-95 active:opacity-80 transition-all text-on-surface-variant hover:text-primary" onclick="window.location.href='../index.html'">
<span class="material-symbols-outlined">close</span>
</button>
</div>
</div>
</header>
<main class="flex-grow w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-8 md:py-12">
<div class="mb-8">
<h1 class="font-headline-md text-headline-md text-on-background mb-6">Checkout</h1>
<!-- Progress Bar -->
<div class="w-full mb-8">
<div class="flex justify-between items-center mb-2">
<span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider">Langkah 1 dari 3</span>
<span class="font-label-sm text-label-sm text-primary uppercase tracking-wider">Ringkasan Pesanan</span>
</div>
<div class="w-full h-2 bg-surface-container-high rounded-full overflow-hidden">
<div class="h-full bg-primary w-1/3 transition-all duration-500 ease-in-out"></div>
</div>
</div>
</div>
<form action="reservasi2.php" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
<!-- Left Column: Order Details -->
<div class="lg:col-span-2 space-y-6">
<!-- Rented Gear Card -->
<section class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant p-6">
<h2 class="font-headline-md text-headline-md text-on-background mb-4 pb-4 border-b border-surface-variant">Daftar Peralatan</h2>
<div class="flex flex-col sm:flex-row gap-6 items-start sm:items-center">
<div class="w-full sm:w-32 h-32 rounded-lg bg-surface-variant overflow-hidden flex-shrink-0 relative">
<img alt="<?php echo htmlspecialchars($product['nama_barang']); ?>" class="w-full h-full object-cover" src="<?php echo htmlspecialchars($product['gambar']); ?>"/>
</div>
<div class="flex-grow">
<div class="flex justify-between items-start mb-2">
<div>
<h3 class="font-headline-md text-lg text-on-background"><?php echo htmlspecialchars($product['nama_barang']); ?></h3>
<p class="text-secondary text-sm">Kategori: <?php echo htmlspecialchars($product['kategori']); ?><?php echo !empty($kapasitas) ? ' • Kapasitas: ' . htmlspecialchars($kapasitas) : ''; ?></p>
</div>
<div class="text-right">
<p class="font-bold text-on-background">Rp <?php echo number_format($price_per_item, 0, ',', '.'); ?> <span class="text-secondary text-sm font-normal">/<?php echo ($action === 'sewa') ? 'malam' : 'item'; ?></span></p>
</div>
</div>
<?php if ($action === 'sewa'): ?>
<div class="flex items-center gap-2 mt-4 text-sm text-on-surface-variant">
<span class="material-symbols-outlined text-base">calendar_month</span>
<span>Durasi: <strong><?php echo $days; ?> Malam</strong> <?php echo $formatted_dates; ?></span>
</div>
<?php endif; ?>
</div>
</div>
</section>
<!-- Additional Fees / Options -->
<section class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant p-6">
<h2 class="font-headline-md text-headline-md text-on-background mb-4 pb-4 border-b border-surface-variant">Biaya Tambahan &amp; Layanan</h2>
<div class="space-y-4">
<?php if ($action === 'sewa'): ?>
<label class="flex items-center justify-between p-4 rounded-lg border border-outline-variant hover:border-primary cursor-pointer transition-colors">
<div class="flex items-center gap-3">
<input checked="" class="w-5 h-5 text-primary border-outline rounded focus:ring-primary focus:ring-2 bg-surface" disabled="" type="checkbox"/>
<div>
<p class="font-bold text-on-background">Asuransi Kerusakan Dasar</p>
<p class="text-sm text-secondary">Wajib untuk semua penyewaan</p>
</div>
</div>
<span class="font-bold text-on-background">Rp 15.000</span>
</label>
<label class="flex items-center justify-between p-4 rounded-lg border border-outline-variant hover:border-primary cursor-pointer transition-colors group">
<div class="flex items-center gap-3">
<input name="pembersihan" id="pembersihanCheckbox" value="30000" class="w-5 h-5 text-primary border-outline rounded focus:ring-primary focus:ring-2 bg-surface" type="checkbox"/>
<div>
<p class="font-bold text-on-background group-hover:text-primary transition-colors">Layanan Pembersihan</p>
<p class="text-sm text-secondary">Kembalikan kotor, kami yang cuci</p>
</div>
</div>
<span class="font-bold text-on-background">Rp 30.000</span>
</label>
<?php else: ?>
<p class="text-secondary text-sm">Tidak ada biaya tambahan untuk pembelian barang baru.</p>
<?php endif; ?>
</div>
</section>
</div>
<!-- Right Column: Order Summary & Action -->
<div class="lg:col-span-1">
<div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant p-6 sticky top-24">
<h2 class="font-headline-md text-headline-md text-on-background mb-4 pb-4 border-b border-surface-variant">Ringkasan Biaya</h2>
<div class="space-y-3 mb-6 font-body-md text-sm">
<div class="flex justify-between text-on-surface-variant">
<span><?php echo ($action === 'sewa') ? 'Sewa' : 'Beli'; ?> <?php echo htmlspecialchars($product['nama_barang']); ?><?php echo ($action === 'sewa') ? ' (Rp ' . number_format($price_per_item, 0, ',', '.') . ' x ' . $days . ' malam)' : ''; ?></span>
<span>Rp <?php echo number_format($total_sewa_beli, 0, ',', '.'); ?></span>
</div>
<?php if ($action === 'sewa'): ?>
<div class="flex justify-between text-on-surface-variant">
<span>Asuransi Dasar</span>
<span>Rp 15.000</span>
</div>
<div class="flex justify-between text-on-surface-variant" id="pembersihanRow" style="display: none;">
<span>Layanan Pembersihan</span>
<span>Rp 30.000</span>
</div>
<?php endif; ?>
</div>
<div class="border-t border-surface-variant pt-4 mb-6">
<div class="flex justify-between items-center">
<span class="font-headline-md text-lg text-on-background">Total Bayar</span>
<span class="font-headline-md text-xl text-primary font-bold" id="totalBayarText">Rp <?php echo number_format($total_bayar, 0, ',', '.'); ?></span>
</div>
<p class="text-xs text-secondary mt-1 text-right">Termasuk pajak yang berlaku</p>
</div>
<button type="submit" class="w-full bg-primary hover:bg-primary-container text-on-primary hover:text-on-primary-container font-headline-md text-base py-3 px-6 rounded-lg transition-colors flex items-center justify-center gap-2 shadow-sm hover:shadow-md">
                        Lanjut ke Data Penyewa
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
</button>
<div class="mt-4 flex items-center justify-center gap-2 text-xs text-secondary">
<span class="material-symbols-outlined text-sm">lock</span>
<span>Transaksi Aman &amp; Terenkripsi</span>
</div>
</div>
</div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const pembersihanCheckbox = document.getElementById('pembersihanCheckbox');
    const pembersihanRow = document.getElementById('pembersihanRow');
    const totalBayarText = document.getElementById('totalBayarText');
    
    if (pembersihanCheckbox) {
        const baseTotal = <?php echo $total_bayar; ?>;
        pembersihanCheckbox.addEventListener('change', function() {
            let total = baseTotal;
            if (this.checked) {
                if (pembersihanRow) pembersihanRow.style.display = 'flex';
                total += 30000;
            } else {
                if (pembersihanRow) pembersihanRow.style.display = 'none';
            }
            totalBayarText.textContent = 'Rp ' + total.toLocaleString('id-ID');
        });
    }
});
</script>
</main>
<!-- Footer - Simplified for checkout -->
<footer class="bg-secondary-container dark:bg-inverse-surface text-on-secondary-container dark:text-on-secondary-fixed-variant font-body-md text-body-md full-width bottom-0 bg-surface-container-low dark:bg-surface-dim flat no shadows mt-auto">
<div class="flex flex-col md:flex-row justify-between items-center w-full px-margin-mobile md:px-margin-desktop py-8 max-w-container-max mx-auto gap-gutter text-sm">
<div class="font-headline-md text-base text-primary dark:text-primary-fixed mb-4 md:mb-0">
                Alaska Outdoor
            </div>
<div class="text-center md:text-left">
                © 2024 Alaska Outdoor Gear Rental. Dibuat untuk alam bebas.
            </div>
<div class="flex gap-4 mt-4 md:mt-0">
<a class="text-secondary dark:text-secondary-fixed-dim hover:text-tertiary transition-colors" href="#">Bantuan</a>
<a class="text-secondary dark:text-secondary-fixed-dim hover:text-tertiary transition-colors" href="#">Kebijakan Privasi</a>
</div>
</div>
</footer>
</body></html>