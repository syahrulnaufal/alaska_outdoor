<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}
require_once '../koneksi.php';

$kode_transaksi = isset($_SESSION['last_transaction_code']) ? $_SESSION['last_transaction_code'] : '';

// Fallback or debug mode
if (empty($kode_transaksi)) {
    // If no code, redirect to index
    header("Location: ../index.html");
    exit();
}

try {
    // Fetch transaction details
    $stmt = $conn->prepare("
        SELECT t.*, p.nama_barang, p.gambar, p.kategori, p.spesifikasi
        FROM transaksi t
        JOIN produk p ON t.id_produk = p.id_produk
        WHERE t.kode_transaksi = ? AND t.id_user = ?
    ");
    $stmt->execute([$kode_transaksi, $_SESSION['user_id']]);
    $transaksi = $stmt->fetch();
    
    if (!$transaksi) {
        header("Location: ../index.html");
        exit();
    }
} catch (PDOException $e) {
    die("Kesalahan database: " . $e->getMessage());
}

// Format dates
$tanggal_mulai = $transaksi['tanggal_mulai'];
$tanggal_selesai = $transaksi['tanggal_selesai'];

$start_formatted = '';
$end_formatted = '';
if (!empty($tanggal_mulai)) {
    $start_dt = new DateTime($tanggal_mulai);
    $start_formatted = $start_dt->format('M j, Y');
}
if (!empty($tanggal_selesai)) {
    $end_dt = new DateTime($tanggal_selesai);
    $end_formatted = $end_dt->format('M j, Y');
}

// Calculate days
$days = 1;
if (!empty($tanggal_mulai) && !empty($tanggal_selesai)) {
    $start_dt = new DateTime($tanggal_mulai);
    $end_dt = new DateTime($tanggal_selesai);
    $interval = $start_dt->diff($end_dt);
    $days = max(1, $interval->days);
}
?>
<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Alaska Outdoor - Booking Confirmed</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Montserrat:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "surface-bright": "#f8f9fa",
                      "surface-tint": "#3b6934",
                      "on-tertiary": "#ffffff",
                      "surface-variant": "#e1e3e4",
                      "on-tertiary-fixed-variant": "#663e00",
                      "inverse-on-surface": "#f0f1f2",
                      "surface-container-low": "#f3f4f5",
                      "on-primary-fixed-variant": "#23501e",
                      "background": "#f8f9fa",
                      "tertiary-container": "#724600",
                      "tertiary": "#533200",
                      "surface-container-lowest": "#ffffff",
                      "primary-container": "#2d5a27",
                      "outline-variant": "#c2c9bb",
                      "inverse-primary": "#a1d494",
                      "surface-container": "#edeeef",
                      "tertiary-fixed": "#ffddb9",
                      "on-secondary-fixed": "#1b1c1c",
                      "inverse-surface": "#2e3132",
                      "on-secondary": "#ffffff",
                      "error-container": "#ffdad6",
                      "on-background": "#191c1d",
                      "surface-container-high": "#e7e8e9",
                      "on-error-container": "#93000a",
                      "surface-dim": "#d9dadb",
                      "on-primary": "#ffffff",
                      "on-surface-variant": "#42493e",
                      "on-surface": "#191c1d",
                      "secondary": "#5e5e5e",
                      "secondary-fixed": "#e4e2e2",
                      "surface": "#f8f9fa",
                      "primary-fixed": "#bcf0ae",
                      "on-secondary-container": "#646464",
                      "on-secondary-fixed-variant": "#474747",
                      "secondary-container": "#e4e2e2",
                      "outline": "#72796e",
                      "on-error": "#ffffff",
                      "tertiary-fixed-dim": "#ffb961",
                      "on-tertiary-fixed": "#2b1700",
                      "on-primary-fixed": "#002201",
                      "primary-fixed-dim": "#a1d494",
                      "secondary-fixed-dim": "#c8c6c6",
                      "primary": "#154212",
                      "error": "#ba1a1a",
                      "on-primary-container": "#9dd090",
                      "surface-container-highest": "#e1e3e4",
                      "on-tertiary-container": "#ffb351"
              },
              "borderRadius": {
                      "DEFAULT": "0.25rem",
                      "lg": "0.5rem",
                      "xl": "0.75rem",
                      "full": "9999px"
              },
              "spacing": {
                      "unit": "8px",
                      "gutter": "24px",
                      "margin-mobile": "16px",
                      "margin-desktop": "40px",
                      "container-max": "1280px"
              },
              "fontFamily": {
                      "label-sm": [
                              "Inter"
                      ],
                      "display-lg-mobile": [
                              "Montserrat"
                      ],
                      "display-lg": [
                              "Montserrat"
                      ],
                      "headline-md": [
                              "Montserrat"
                      ],
                      "body-md": [
                              "Inter"
                      ],
                      "body-lg": [
                              "Inter"
                      ]
              },
              "fontSize": {
                      "label-sm": [
                              "12px",
                              {
                                      "lineHeight": "16px",
                                      "letterSpacing": "0.05em",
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
                      "display-lg": [
                              "48px",
                              {
                                      "lineHeight": "56px",
                                      "letterSpacing": "-0.02em",
                                      "fontWeight": "700"
                              }
                      ],
                      "headline-md": [
                              "24px",
                              {
                                      "lineHeight": "32px",
                                      "fontWeight": "600"
                              }
                      ],
                      "body-md": [
                              "16px",
                              {
                                      "lineHeight": "24px",
                                      "fontWeight": "400"
                              }
                      ],
                      "body-lg": [
                              "18px",
                              {
                                      "lineHeight": "28px",
                                      "fontWeight": "400"
                              }
                      ]
              }
            },
          },
        }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .material-symbols-outlined.fill {
            font-variation-settings: 'FILL' 1;
        }
        
        .shadow-ambient {
            box-shadow: 0 4px 20px -2px rgba(94, 94, 94, 0.1);
        }
        .shadow-lifted {
            box-shadow: 0 12px 30px -4px rgba(94, 94, 94, 0.15);
        }
    </style>
</head>
<body class="bg-surface text-on-surface font-body-md text-body-md antialiased min-h-screen flex flex-col">
<!-- TopNavBar Omitted as per Source of Truth instructions for Linear/Transactional flows like "Success/Confirmation" -->
<!-- Main Content Canvas -->
<main class="flex-grow pt-[80px] pb-margin-desktop px-margin-mobile md:px-margin-desktop">
<div class="max-w-3xl mx-auto space-y-gutter mt-12 mb-24">
<!-- Success Header -->
<div class="text-center flex flex-col items-center justify-center py-12">
<div class="w-24 h-24 bg-primary-container rounded-full flex items-center justify-center mb-6 shadow-ambient">
<span class="material-symbols-outlined fill text-on-primary-container text-[48px]" data-icon="check_circle">check_circle</span>
</div>
<h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-primary tracking-tight mb-2">Pemesanan Dikonfirmasi!</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-md mx-auto">Perlengkapan Anda telah dipesan dan siap untuk petualangan. Tanda terima email telah dikirim ke kotak masuk Anda.</p>
</div>
<!-- Bento Layout for Order Details -->
<div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
<!-- Left Column: QR & Primary Actions -->
<div class="md:col-span-5 space-y-gutter">
<!-- QR Code Card -->
<div class="bg-surface-container-lowest rounded-xl p-8 shadow-ambient flex flex-col items-center text-center border border-surface-container-high transition-transform duration-300 hover:-translate-y-1 hover:shadow-lifted">
<p class="font-label-sm text-label-sm text-primary mb-6 uppercase tracking-widest">Tiket Pengambilan</p>
<div class="bg-white p-4 rounded-lg border border-surface-container-high shadow-sm mb-6 inline-block">
<!-- Placeholder for QR Code - generating a mock QR with div grids -->
<div class="grid grid-cols-5 gap-1 w-32 h-32 opacity-80">
<div class="bg-primary col-span-2 row-span-2 rounded-sm"></div>
<div class="bg-surface-variant col-span-1 rounded-sm"></div>
<div class="bg-primary col-span-2 row-span-2 rounded-sm"></div>
<div class="bg-primary col-span-1 rounded-sm"></div>
<div class="bg-surface-variant col-span-1 rounded-sm"></div>
<div class="bg-primary col-span-1 rounded-sm"></div>
<div class="bg-primary col-span-2 row-span-2 rounded-sm"></div>
<div class="bg-surface-variant col-span-2 rounded-sm"></div>
<div class="bg-primary col-span-1 rounded-sm"></div>
<div class="bg-surface-variant col-span-3 rounded-sm"></div>
<div class="bg-primary col-span-1 rounded-sm"></div>
<div class="bg-primary col-span-1 rounded-sm"></div>
</div>
</div>
<h3 class="font-headline-md text-headline-md text-on-surface mb-2">#<?php echo htmlspecialchars($transaksi['kode_transaksi']); ?></h3>
<p class="font-body-md text-body-md text-on-surface-variant">Tunjukkan kode QR ini kepada petugas toko saat kedatangan.</p>
</div>
<!-- Actions -->
<div class="flex flex-col gap-4">
<button class="w-full py-4 px-6 bg-[#E25C2A] text-white font-headline-md text-body-md rounded-lg shadow-sm hover:bg-[#c94b1c] hover:shadow-md transition-all flex items-center justify-center gap-2" onclick="window.print()">
<span class="material-symbols-outlined" data-icon="download">download</span>
                            Cetak Tanda Terima
                        </button>
<a class="w-full py-4 px-6 bg-transparent border-2 border-primary text-primary font-headline-md text-body-md rounded-lg hover:bg-surface-container transition-all flex items-center justify-center gap-2" href="../index.html">
<span class="material-symbols-outlined" data-icon="explore">explore</span>
                            Kembali ke Beranda
                        </a>
</div>
</div>
<!-- Right Column: Details & Schedule -->
<div class="md:col-span-7 space-y-gutter">
<?php if ($transaksi['tipe_transaksi'] === 'sewa'): ?>
<!-- Schedule Card -->
<div class="bg-surface-container-lowest rounded-xl p-6 md:p-8 shadow-ambient border border-surface-container-high relative overflow-hidden">
<div class="absolute top-0 right-0 w-32 h-32 bg-primary/5 rounded-bl-full -mr-8 -mt-8 pointer-events-none"></div>
<h2 class="font-headline-md text-headline-md text-on-surface mb-6 border-b border-surface-container-high pb-4">Jadwal</h2>
<div class="relative pl-8 space-y-8 before:absolute before:inset-y-2 before:left-[11px] before:w-[2px] before:bg-surface-container-high">
<!-- Pickup -->
<div class="relative">
<div class="absolute w-6 h-6 bg-primary rounded-full -left-8 top-0 border-4 border-surface-container-lowest flex items-center justify-center shadow-sm"></div>
<p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-widest mb-1">Pengambilan</p>
<p class="font-headline-md text-body-lg text-on-surface mb-1"><?php echo $start_formatted; ?></p>
<p class="font-body-md text-body-md text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[18px]" data-icon="location_on">location_on</span>
                                    Basecamp Anchorage
                                </p>
</div>
<!-- Return -->
<div class="relative">
<div class="absolute w-6 h-6 bg-surface-variant rounded-full -left-8 top-0 border-4 border-surface-container-lowest flex items-center justify-center shadow-sm"></div>
<p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-widest mb-1">Batas Pengembalian</p>
<p class="font-headline-md text-body-lg text-on-surface mb-1"><?php echo $end_formatted; ?> <span class="text-error font-medium text-body-md ml-2">Sebelum pukul 17:00</span></p>
</div>
</div>
<!-- Notification Toggle -->
<div class="mt-8 pt-6 border-t border-surface-container-high flex items-center justify-between bg-surface-container-low p-4 rounded-lg">
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-primary mt-0.5" data-icon="notifications_active">notifications_active</span>
<div>
<p class="font-headline-md text-body-md text-on-surface">Pengingat Pengembalian (H-1)</p>
<p class="font-body-md text-body-md text-on-surface-variant text-sm mt-1">Kami akan mengirim pesan 1 hari sebelum batas waktu.</p>
</div>
</div>
<!-- Toggle Switch -->
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox" value=""/>
<div class="w-11 h-6 bg-surface-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
</label>
</div>
</div>
<?php else: ?>
<!-- Purchase Info Card -->
<div class="bg-surface-container-lowest rounded-xl p-6 md:p-8 shadow-ambient border border-surface-container-high relative overflow-hidden">
<div class="absolute top-0 right-0 w-32 h-32 bg-primary/5 rounded-bl-full -mr-8 -mt-8 pointer-events-none"></div>
<h2 class="font-headline-md text-headline-md text-on-surface mb-6 border-b border-surface-container-high pb-4">Pengambilan Barang</h2>
<p class="font-body-md text-body-md text-on-surface-variant mb-4">Barang pembelian Anda siap diambil di <strong>Basecamp Anchorage</strong> kapan saja selama jam operasional toko.</p>
<p class="font-body-md text-body-md text-on-surface-variant">Harap membawa bukti identitas dan tunjukkan tiket pengambilan (Kode QR) kepada petugas kami.</p>
</div>
<?php endif; ?>
<!-- Items Summary Card -->
<div class="bg-surface-container-lowest rounded-xl p-6 md:p-8 shadow-ambient border border-surface-container-high">
<h2 class="font-headline-md text-headline-md text-on-surface mb-6 flex items-center justify-between">
                            Ringkasan Pesanan
                            <span class="font-body-md text-body-md text-on-surface-variant font-normal">1 Item</span>
</h2>
<div class="space-y-4 mb-6">
<!-- Item 1 -->
<div class="flex items-center gap-4 py-2">
<div class="w-16 h-16 bg-surface-container rounded-lg flex-shrink-0 bg-cover bg-center" style="background-image: url('<?php echo htmlspecialchars($transaksi['gambar']); ?>');"></div>
<div class="flex-grow">
<p class="font-headline-md text-body-md text-on-surface"><?php echo htmlspecialchars($transaksi['nama_barang']); ?></p>
<p class="font-body-md text-body-md text-on-surface-variant">Jml: <?php echo $transaksi['jumlah']; ?><?php echo ($transaksi['tipe_transaksi'] === 'sewa') ? ' • ' . $days . ' Hari' : ''; ?></p>
</div>
<p class="font-headline-md text-body-md text-on-surface whitespace-nowrap">Rp <?php echo number_format($transaksi['total_harga'], 0, ',', '.'); ?></p>
</div>
</div>
<!-- Total -->
<div class="border-t border-surface-container-high pt-6 mt-2 flex items-center justify-between">
<p class="font-headline-md text-body-lg text-on-surface">Total Dibayar</p>
<p class="font-display-lg text-headline-md text-primary tracking-tight">Rp <?php echo number_format($transaksi['total_harga'], 0, ',', '.'); ?></p>
</div>
</div>
</div>
</div>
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
            <a class="font-body-md text-body-md text-surface-variant hover:text-primary-fixed-dim transition-colors opacity-80 hover:opacity-100" href="../user/kontak.php">Hubungi Kami</a>
        </div>
    </div>
</footer>
</body></html>
