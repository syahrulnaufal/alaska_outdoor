<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}
require_once '../koneksi.php';

if (!isset($_SESSION['checkout'])) {
    header("Location: ../index.html");
    exit();
}

// Process data from Step 1
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['checkout']['biaya_pembersihan'] = isset($_POST['pembersihan']) ? 30000 : 0;
    $_SESSION['checkout']['total_bayar'] = $_SESSION['checkout']['total_sewa_beli'] + $_SESSION['checkout']['biaya_asuransi'] + $_SESSION['checkout']['biaya_pembersihan'];
}

// Get user data
try {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id_user = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    if (!$user) {
        header("Location: ../user/login.php");
        exit();
    }
} catch (PDOException $e) {
    die("Kesalahan database: " . $e->getMessage());
}

$checkout = $_SESSION['checkout'];
?>
<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Alaska Outdoor - Checkout Data Penyewa</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&amp;family=Montserrat:wght@400;600;700&amp;display=swap" rel="stylesheet"/>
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
        .glass-panel {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
        }
        
        .ambient-shadow {
            box-shadow: 0 4px 20px -2px rgba(94, 94, 94, 0.1);
        }
        
        .ambient-shadow-hover:hover {
            box-shadow: 0 8px 30px -4px rgba(94, 94, 94, 0.15);
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }

        .upload-dashed {
            background-image: url("data:image/svg+xml,%3csvg width='100%25' height='100%25' xmlns='http://www.w3.org/2000/svg'%3e%3crect width='100%25' height='100%25' fill='none' rx='12' ry='12' stroke='%2372796E' stroke-width='2' stroke-dasharray='8%2c 8' stroke-dashoffset='0' stroke-linecap='square'/%3e%3c/svg%3e");
            border-radius: 12px;
        }

        /* Focus styles for inputs */
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #154212 !important;
            box-shadow: 0 0 0 1px #154212 !important;
        }
    </style>
</head>
<body class="bg-background text-on-background font-body-md antialiased min-h-screen flex flex-col">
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
<main class="flex-grow w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-8 md:py-12 flex flex-col lg:flex-row gap-gutter">
<!-- Left Column: Form & Progress -->
<div class="w-full lg:w-2/3 flex flex-col gap-8">
<!-- Progress Bar -->
<div class="w-full mb-4">
<div class="flex justify-between items-center mb-2">
<span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider">Langkah 2 dari 3</span>
<span class="font-label-sm text-label-sm text-primary uppercase tracking-wider">Data Penyewa</span>
</div>
<div class="w-full h-2 bg-surface-container-high rounded-full overflow-hidden">
<div class="h-full bg-primary w-2/3 transition-all duration-500 ease-in-out"></div>
</div>
</div>
<!-- Header -->
<div>
<h1 class="font-headline-md text-headline-md md:font-display-lg md:text-display-lg text-on-surface mb-2">Detail Penyewa &amp; Identitas</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant">Harap berikan informasi kontak Anda dan identitas yang valid untuk mengamankan sewaan Anda.</p>
</div>
<form action="reservasi3.php" class="flex flex-col gap-8" method="POST" enctype="multipart/form-data">
<!-- Contact Info Section -->
<section class="bg-surface-container-lowest rounded-xl p-6 md:p-8 ambient-shadow border border-surface-container-high">
<h2 class="font-headline-md text-headline-md text-on-surface mb-6 flex items-center gap-2 border-b border-surface-variant pb-4">
<span class="material-symbols-outlined text-primary">person</span>
                        Informasi Kontak
                    </h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="col-span-1 md:col-span-2">
<label class="block font-label-sm text-label-sm text-on-surface-variant mb-2" for="fullName">Nama Lengkap (sesuai Identitas)</label>
<input class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 font-body-md text-on-surface transition-colors focus:border-primary" id="fullName" name="fullName" value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" required="" type="text"/>
</div>
<div>
<label class="block font-label-sm text-label-sm text-on-surface-variant mb-2" for="whatsapp">Nomor WhatsApp</label>
<div class="relative">
<span class="absolute inset-y-0 left-0 flex items-center pl-4 text-on-surface-variant">
<span class="material-symbols-outlined text-secondary">phone_iphone</span>
</span>
<input class="w-full bg-surface border border-outline-variant rounded-lg pl-12 pr-4 py-3 font-body-md text-on-surface transition-colors focus:border-primary" id="whatsapp" name="whatsapp" value="<?php echo htmlspecialchars($user['whatsapp']); ?>" required="" type="tel"/>
</div>
</div>
<div>
<label class="block font-label-sm text-label-sm text-on-surface-variant mb-2" for="email">Alamat Email</label>
<div class="relative">
<span class="absolute inset-y-0 left-0 flex items-center pl-4 text-on-surface-variant">
<span class="material-symbols-outlined text-secondary">mail</span>
</span>
<input class="w-full bg-surface border border-outline-variant rounded-lg pl-12 pr-4 py-3 font-body-md text-on-surface transition-colors focus:border-primary" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required="" type="email"/>
</div>
</div>
</div>
</section>
<!-- ID Verification Section -->
<section class="bg-surface-container-lowest rounded-xl p-6 md:p-8 ambient-shadow border border-surface-container-high">
<h2 class="font-headline-md text-headline-md text-on-surface mb-2 flex items-center gap-2">
<span class="material-symbols-outlined text-primary">badge</span>
                        Verifikasi Identitas
                    </h2>
<p class="font-body-md text-body-md text-on-surface-variant mb-6 border-b border-surface-variant pb-4">Unggah foto KTP atau KTM yang jelas. Ini diperlukan untuk semua sewa perlengkapan.</p>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<!-- Upload Area -->
<div class="upload-dashed p-8 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-surface-container-low transition-colors group relative h-64">
<input accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" id="idUpload" name="idUpload" <?php echo empty($user['foto_identitas']) ? 'required' : ''; ?> type="file"/>
<div class="w-16 h-16 bg-primary-container text-on-primary-container rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-3xl">add_photo_alternate</span>
</div>
<?php if (!empty($user['foto_identitas'])): ?>
<span class="font-headline-md text-headline-md text-primary mb-2">Identitas Sudah Diunggah</span>
<span class="font-body-md text-body-md text-on-surface-variant">Ketuk untuk mengunggah ulang</span>
<?php else: ?>
<span class="font-headline-md text-headline-md text-primary mb-2">Ketuk untuk Unggah Identitas</span>
<span class="font-body-md text-body-md text-on-surface-variant">atau tarik dan lepas di sini</span>
<?php endif; ?>
<span class="font-label-sm text-label-sm text-secondary mt-2">JPG, PNG up to 5MB</span>
</div>
<!-- Example/Guidance -->
<div class="bg-surface-container rounded-xl p-6 flex flex-col justify-center">
<h3 class="font-headline-md text-headline-md text-on-surface mb-4">Panduan Identitas Valid:</h3>
<ul class="space-y-3">
<li class="flex items-start gap-3">
<span class="material-symbols-outlined text-primary">check_circle</span>
<span class="font-body-md text-body-md text-on-surface-variant">Pastikan semua teks terbaca dengan jelas.</span>
</li>
<li class="flex items-start gap-3">
<span class="material-symbols-outlined text-primary">check_circle</span>
<span class="font-body-md text-body-md text-on-surface-variant">Tidak ada pantulan cahaya atau bayangan yang menutupi wajah.</span>
</li>
<li class="flex items-start gap-3">
<span class="material-symbols-outlined text-primary">check_circle</span>
<span class="font-body-md text-body-md text-on-surface-variant">Keempat sudut kartu harus terlihat.</span>
</li>
</ul>
</div>
</div>
</section>
<!-- Actions Mobile (Hidden on Desktop) -->
<div class="block lg:hidden mt-4">
<button class="w-full bg-primary text-on-primary font-headline-md text-headline-md py-4 rounded-lg hover:bg-on-primary-fixed-variant transition-colors flex items-center justify-center gap-2 ambient-shadow-hover" type="submit">
                        Lanjut ke Pembayaran
                        <span class="material-symbols-outlined">arrow_forward</span>
</button>
<a class="w-full mt-4 bg-transparent text-secondary border border-outline py-4 rounded-lg hover:bg-surface-container-low transition-colors flex items-center justify-center gap-2 font-headline-md text-headline-md" href="../katalog/detailBarang.php?id=<?php echo $checkout['id_produk']; ?>">
<span class="material-symbols-outlined">arrow_back</span>
                        Kembali
                    </a>
</div>
</form>
</div>
<!-- Right Column: Order Summary -->
<div class="w-full lg:w-1/3 lg:sticky lg:top-8 h-fit">
<div class="glass-panel rounded-xl p-6 md:p-8 flex flex-col">
<h2 class="font-headline-md text-headline-md text-on-surface mb-6 border-b border-surface-variant pb-4 flex justify-between items-center">
                    Ringkasan Pesanan
                    <span class="material-symbols-outlined text-secondary">shopping_bag</span>
</h2>
<!-- Items -->
<div class="space-y-4 mb-6 flex-grow">
<div class="flex gap-4 items-center">
<div class="w-16 h-16 rounded-lg bg-surface-container-highest overflow-hidden flex-shrink-0 relative">
<img alt="<?php echo htmlspecialchars($checkout['nama_barang']); ?>" class="w-full h-full object-cover" src="<?php echo htmlspecialchars($checkout['gambar']); ?>"/>
</div>
<div class="flex-grow">
<h3 class="font-headline-md text-body-md text-on-surface leading-tight"><?php echo htmlspecialchars($checkout['nama_barang']); ?></h3>
<p class="font-label-sm text-label-sm text-secondary">Jml: 1<?php echo ($checkout['action'] === 'sewa') ? ' • ' . $checkout['days'] . ' Hari' : ''; ?></p>
</div>
<div class="font-body-md text-body-md text-on-surface font-semibold">
                            Rp <?php echo number_format($checkout['price_per_item'], 0, ',', '.'); ?>
                        </div>
</div>
</div>
<!-- Totals -->
<div class="border-t border-surface-variant pt-4 space-y-2 mb-8">
<div class="flex justify-between font-body-md text-body-md text-on-surface-variant">
<span><?php echo ($checkout['action'] === 'sewa') ? 'Sewa' : 'Beli'; ?> Dasar</span>
<span>Rp <?php echo number_format($checkout['total_sewa_beli'], 0, ',', '.'); ?></span>
</div>
<?php if ($checkout['action'] === 'sewa'): ?>
<div class="flex justify-between font-body-md text-body-md text-on-surface-variant">
<span>Asuransi Kerusakan</span>
<span>Rp 15.000</span>
</div>
<?php if ($checkout['biaya_pembersihan'] > 0): ?>
<div class="flex justify-between font-body-md text-body-md text-on-surface-variant">
<span>Layanan Pembersihan</span>
<span>Rp 30.000</span>
</div>
<?php endif; ?>
<?php endif; ?>
<div class="flex justify-between font-headline-md text-headline-md text-primary pt-2 mt-2 border-t border-surface-variant">
<span>Total Tagihan</span>
<span>Rp <?php echo number_format($checkout['total_bayar'], 0, ',', '.'); ?></span>
</div>
</div>
<!-- Actions Desktop -->
<div class="hidden lg:block space-y-4">
<button class="w-full bg-primary text-on-primary font-headline-md text-headline-md py-4 rounded-lg hover:bg-on-primary-fixed-variant transition-colors flex items-center justify-center gap-2 ambient-shadow-hover" onclick="document.querySelector('form').submit()" type="button">
                        Lanjut ke Pembayaran
                        <span class="material-symbols-outlined">arrow_forward</span>
</button>
<a class="w-full bg-transparent text-secondary border border-outline py-3 rounded-lg hover:bg-surface-container-low transition-colors flex items-center justify-center gap-2 font-headline-md text-body-md" href="../katalog/detailBarang.php?id=<?php echo $checkout['id_produk']; ?>">
<span class="material-symbols-outlined text-sm">arrow_back</span>
                        Kembali
                    </a>
</div>
<!-- Trust badge -->
<div class="mt-6 flex items-center justify-center gap-2 text-secondary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-sm">lock</span>
                    Pembayaran Aman &amp; Terenkripsi
                </div>
</div>
</div>
</main>
<!-- Footer suppressed as per transactional flow rule -->
</body></html>
