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

// Handle Form Submission from Step 2
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fullName'])) {
    $fullName = trim($_POST['fullName']);
    $whatsapp = trim($_POST['whatsapp']);
    $email = trim($_POST['email']);
    
    // File upload logic
    $foto_identitas = '';
    if (isset($_FILES['idUpload']) && $_FILES['idUpload']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['idUpload']['tmp_name'];
        $fileName = $_FILES['idUpload']['name'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));
        
        $newFileName = md5(time() . $_SESSION['user_id'] . $fileName) . '.' . $fileExtension;
        
        $uploadFileDir = '../img/uploads/';
        if (!is_dir($uploadFileDir)) {
            mkdir($uploadFileDir, 0755, true);
        }
        $dest_path = $uploadFileDir . $newFileName;
        
        if (move_uploaded_file($fileTmpPath, $dest_path)) {
            $foto_identitas = 'img/uploads/' . $newFileName;
        }
    }
    
    try {
        if (!empty($foto_identitas)) {
            $stmt = $conn->prepare("UPDATE users SET nama_lengkap = ?, whatsapp = ?, email = ?, foto_identitas = ? WHERE id_user = ?");
            $stmt->execute([$fullName, $whatsapp, $email, $foto_identitas, $_SESSION['user_id']]);
        } else {
            $stmt = $conn->prepare("UPDATE users SET nama_lengkap = ?, whatsapp = ?, email = ? WHERE id_user = ?");
            $stmt->execute([$fullName, $whatsapp, $email, $_SESSION['user_id']]);
        }
    } catch (PDOException $e) {
        die("Kesalahan database saat update profil: " . $e->getMessage());
    }
}

// Handle final checkout confirmation (form submission from step 3)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_payment'])) {
    $payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : 'qris';
    if ($payment_method === 'ewallet') {
        $payment_method = 'E-Wallet';
    } else if ($payment_method === 'transfer') {
        $payment_method = 'Virtual Account';
    } else {
        $payment_method = 'QRIS';
    }
    
    // Insert into transaksi
    $kode_transaksi = 'RNT-' . rand(1000, 9999);
    $id_user = $_SESSION['user_id'];
    $id_produk = $_SESSION['checkout']['id_produk'];
    $tipe_transaksi = $_SESSION['checkout']['action'];
    $tanggal_mulai = !empty($_SESSION['checkout']['start_date']) ? $_SESSION['checkout']['start_date'] : null;
    $tanggal_selesai = !empty($_SESSION['checkout']['end_date']) ? $_SESSION['checkout']['end_date'] : null;
    $jumlah = 1;
    $biaya_asuransi = $_SESSION['checkout']['biaya_asuransi'];
    $biaya_pembersihan = $_SESSION['checkout']['biaya_pembersihan'];
    $total_harga = $_SESSION['checkout']['total_bayar'];
    $status = 'pending';
    
    try {
        $stmt = $conn->prepare("INSERT INTO transaksi (kode_transaksi, id_user, id_produk, tipe_transaksi, tanggal_mulai, tanggal_selesai, jumlah, biaya_asuransi, biaya_pembersihan, total_harga, metode_pembayaran, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $kode_transaksi,
            $id_user,
            $id_produk,
            $tipe_transaksi,
            $tanggal_mulai,
            $tanggal_selesai,
            $jumlah,
            $biaya_asuransi,
            $biaya_pembersihan,
            $total_harga,
            $payment_method,
            $status
        ]);
        
        $_SESSION['last_transaction_code'] = $kode_transaksi;
        
        // Clear checkout session
        unset($_SESSION['checkout']);
        
        header("Location: sukses.php");
        exit();
    } catch (PDOException $e) {
        die("Kesalahan database saat membuat transaksi: " . $e->getMessage());
    }
}

$checkout = $_SESSION['checkout'];
?>
<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Checkout - Langkah 3: Pembayaran | Alaska Outdoor</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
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
                        "body-lg": ["Inter"],
                        "headline-md": ["Montserrat"],
                        "display-lg-mobile": ["Montserrat"],
                        "body-md": ["Inter"],
                        "label-sm": ["Inter"],
                        "display-lg": ["Montserrat"]
                    },
                    "fontSize": {
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "display-lg-mobile": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "label-sm": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}],
                        "display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}]
                    }
                }
            }
        }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .icon-fill {
            font-variation-settings: 'FILL' 1;
        }
        
        /* Ambient Shadows */
        .ambient-shadow {
            box-shadow: 0 4px 20px rgba(94, 94, 94, 0.1);
        }
        .ambient-shadow-hover:hover {
            box-shadow: 0 8px 30px rgba(94, 94, 94, 0.15);
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }
        
        /* Radio Customization */
        .payment-radio:checked + div {
            border-color: #154212;
            background-color: rgba(21, 66, 18, 0.05);
        }
        .payment-radio:checked + div .radio-indicator {
            border-color: #154212;
        }
        .payment-radio:checked + div .radio-indicator::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 8px;
            height: 8px;
            background-color: #154212;
            border-radius: 50%;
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
<!-- Main Content Canvas -->
<main class="flex-grow w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-8 md:py-12">
<!-- Progress Bar -->
<div class="w-full mb-8">
<div class="flex justify-between items-center mb-2">
<span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider">Langkah 3 dari 3</span>
<span class="font-label-sm text-label-sm text-primary uppercase tracking-wider">Pembayaran</span>
</div>
<div class="w-full h-2 bg-surface-container-high rounded-full overflow-hidden">
<div class="h-full bg-primary w-full transition-all duration-500 ease-in-out"></div>
</div>
</div>
<form method="POST" action="reservasi3.php" class="flex flex-col lg:flex-row gap-gutter w-full">
<input type="hidden" name="action_payment" value="1" />
<!-- Left Column: Payment Options -->
<div class="w-full lg:w-2/3 flex flex-col gap-8">
<section>
<h1 class="font-headline-md text-headline-md text-on-surface mb-6">Pilih Metode Pembayaran</h1>
<div class="flex flex-col gap-4">
<!-- QRIS Option -->
<label class="relative cursor-pointer group">
<input checked="" class="payment-radio sr-only" name="payment_method" onchange="togglePaymentDetails('qris')" type="radio" value="qris"/>
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 md:p-6 ambient-shadow-hover flex flex-col gap-4 transition-all">
<div class="flex items-center justify-between">
<div class="flex items-center gap-4">
<div class="radio-indicator w-5 h-5 rounded-full border-2 border-outline-variant relative flex-shrink-0 transition-colors"></div>
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-primary text-3xl">qr_code_scanner</span>
<div>
<h3 class="font-body-md font-semibold text-on-surface">QRIS</h3>
<p class="font-label-sm text-on-surface-variant">Bayar instan dengan aplikasi yang didukung</p>
</div>
</div>
</div>
<img alt="QRIS Logo" class="h-6 object-contain hidden sm:block opacity-50" onerror="this.style.display='none'" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCON9RI6RaQ-UQh0UZMAguuTy83bmrT5dpAlCtgreO7sqhIVrzXq_o4tfvL1wa8EwE4KEPgD3wDCRgZCwzNobPyuUyBF0CbnYw0CYwHYTr81sX8BIFkTgGo54w9rISJxgExZ_PU-O8ZAn-3wYZdKIgy9EN_iOQmu6_l4BiO9VaFN85rYCMcv8PCQ15I10J7Ivlk_adQgiHLnDg_DiNTfCCYpzQnyc74vDLW9DQuAhq-_fZi_lAl3evbI8xEMcnsUh4QN2vG-Qlo9Hee"/>
</div>
<!-- Expanding Details for QRIS -->
<div class="payment-details mt-2 border-t border-surface-variant pt-4 flex flex-col items-center animate-fade-in" id="details-qris">
<p class="font-body-md text-on-surface-variant mb-4 text-center">Pindai kode QR di bawah menggunakan aplikasi perbankan atau e-wallet Anda.</p>
<div class="bg-white p-4 rounded-lg shadow-sm inline-block">
<img alt="Dummy QR Code for Payment" class="w-48 h-48 object-cover mix-blend-multiply" data-alt="A clean, high-contrast, black and white dummy QR code displayed centrally on a white card background. The aesthetic is modern and digital, representing a secure financial transaction interface in a light-mode UI context. No surrounding distractions." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDdX4qDhFmxJ2kgwik5v7IiHwm_FGyl-ZvbkeZsiqM6av9uJUNxUHpmhAWGzop_-I3gYAmAea-uv2zl-0tlIzBk9YzfIFj_BJH3StQkf2yoB4xI2uYmTlQWtEPT7HDXTLr0GigO-xqPLvd_qnUsdvxFfMebbR3Z12gtXXlU2yhn7ZBu55bFcMTSonXVkKnmvJ5ecJGeqi0DFUoZSNFc5UOddO2AT0EkmJTNWIulMRPn0e4B_lGknRh_X9-DsVn6JxkAoUOy7mL2RywD"/>
</div>
<p class="font-label-sm text-secondary mt-3">Menunggu pembayaran...</p>
</div>
</div>
</label>
<!-- E-Wallet Option -->
<label class="relative cursor-pointer group">
<input class="payment-radio sr-only" name="payment_method" onchange="togglePaymentDetails('ewallet')" type="radio" value="ewallet"/>
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 md:p-6 ambient-shadow-hover flex flex-col gap-4 transition-all">
<div class="flex items-center justify-between">
<div class="flex items-center gap-4">
<div class="radio-indicator w-5 h-5 rounded-full border-2 border-outline-variant relative flex-shrink-0 transition-colors"></div>
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-primary text-3xl">account_balance_wallet</span>
<div>
<h3 class="font-body-md font-semibold text-on-surface">E-Wallet</h3>
<p class="font-label-sm text-on-surface-variant">OVO, GoPay, DANA, ShopeePay</p>
</div>
</div>
</div>
</div>
<!-- Expanding Details for E-Wallet -->
<div class="payment-details hidden mt-2 border-t border-surface-variant pt-4" id="details-ewallet">
<div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
<button class="border border-outline-variant rounded-lg p-3 flex justify-center items-center hover:border-primary hover:bg-primary/5 transition-colors focus:ring-2 focus:ring-primary focus:outline-none" type="button">
<span class="font-body-md font-semibold">OVO</span>
</button>
<button class="border border-outline-variant rounded-lg p-3 flex justify-center items-center hover:border-primary hover:bg-primary/5 transition-colors focus:ring-2 focus:ring-primary focus:outline-none" type="button">
<span class="font-body-md font-semibold">GoPay</span>
</button>
<button class="border border-outline-variant rounded-lg p-3 flex justify-center items-center hover:border-primary hover:bg-primary/5 transition-colors focus:ring-2 focus:ring-primary focus:outline-none" type="button">
<span class="font-body-md font-semibold">DANA</span>
</button>
<button class="border border-outline-variant rounded-lg p-3 flex justify-center items-center hover:border-primary hover:bg-primary/5 transition-colors focus:ring-2 focus:ring-primary focus:outline-none" type="button">
<span class="font-body-md font-semibold">ShopeePay</span>
</button>
</div>
<div class="mt-4">
<label class="block font-label-sm text-on-surface mb-1">Nomor Telepon yang Terhubung ke E-Wallet</label>
<input class="w-full bg-surface-bright border border-outline-variant rounded-lg p-3 text-body-md focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-shadow" placeholder="+62 8..." type="tel"/>
</div>
</div>
</div>
</label>
<!-- Bank Transfer Option -->
<label class="relative cursor-pointer group">
<input class="payment-radio sr-only" name="payment_method" onchange="togglePaymentDetails('transfer')" type="radio" value="transfer"/>
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 md:p-6 ambient-shadow-hover flex flex-col gap-4 transition-all">
<div class="flex items-center justify-between">
<div class="flex items-center gap-4">
<div class="radio-indicator w-5 h-5 rounded-full border-2 border-outline-variant relative flex-shrink-0 transition-colors"></div>
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-primary text-3xl">account_balance</span>
<div>
<h3 class="font-body-md font-semibold text-on-surface">Virtual Account Transfer</h3>
<p class="font-label-sm text-on-surface-variant">BCA, Mandiri, BNI, BRI</p>
</div>
</div>
</div>
</div>
<!-- Expanding Details for Bank Transfer -->
<div class="payment-details hidden mt-2 border-t border-surface-variant pt-4" id="details-transfer">
<div class="space-y-3">
<div class="flex items-center justify-between p-3 border border-outline-variant rounded-lg cursor-pointer hover:bg-surface-container-low">
<span class="font-body-md font-semibold">BCA Virtual Account</span>
<span class="material-symbols-outlined text-secondary">chevron_right</span>
</div>
<div class="flex items-center justify-between p-3 border border-outline-variant rounded-lg cursor-pointer hover:bg-surface-container-low">
<span class="font-body-md font-semibold">Mandiri Virtual Account</span>
<span class="material-symbols-outlined text-secondary">chevron_right</span>
</div>
<div class="flex items-center justify-between p-3 border border-outline-variant rounded-lg cursor-pointer hover:bg-surface-container-low">
<span class="font-body-md font-semibold">BNI Virtual Account</span>
<span class="material-symbols-outlined text-secondary">chevron_right</span>
</div>
</div>
</div>
</div>
</label>
</div>
</section>
<!-- Pickup Information Alert -->
<section class="bg-primary/5 border border-primary/20 rounded-xl p-4 md:p-6 flex items-start gap-4">
<span class="material-symbols-outlined text-primary flex-shrink-0 icon-fill">info</span>
<div>
<h4 class="font-body-md font-semibold text-on-surface mb-1">Konfirmasi Lokasi Pengambilan</h4>
<p class="font-body-md text-on-surface-variant">Perlengkapan Anda akan siap diambil di <strong>Anchorage Basecamp</strong> pada tanggal yang Anda pilih. Anda akan menerima email dengan koordinat pasti dan kode loker setelah pembayaran dikonfirmasi.</p>
</div>
</section>
</div>
<!-- Right Column: Order Summary (Sticky) -->
<div class="w-full lg:w-1/3 relative">
<div class="sticky top-24 bg-surface-container-lowest border border-outline-variant rounded-xl p-6 ambient-shadow flex flex-col gap-6">
<h2 class="font-headline-md text-headline-md text-on-surface border-b border-surface-variant pb-4">Ringkasan Pesanan</h2>
<!-- Items -->
<div class="flex flex-col gap-4 border-b border-surface-variant pb-4">
<div class="flex gap-4">
<div class="w-16 h-16 bg-surface-container rounded-lg overflow-hidden flex-shrink-0">
<img alt="<?php echo htmlspecialchars($checkout['nama_barang']); ?>" class="w-full h-full object-cover" src="<?php echo htmlspecialchars($checkout['gambar']); ?>"/>
</div>
<div class="flex-grow">
<h4 class="font-body-md font-semibold text-on-surface leading-tight"><?php echo htmlspecialchars($checkout['nama_barang']); ?></h4>
<p class="font-label-sm text-secondary"><?php echo ($checkout['action'] === 'sewa') ? $checkout['days'] . ' Hari' : '1 Item'; ?></p>
</div>
<div class="text-right">
<span class="font-body-md text-on-surface">Rp <?php echo number_format($checkout['price_per_item'], 0, ',', '.'); ?></span>
</div>
</div>
</div>
<!-- Cost Breakdown -->
<div class="flex flex-col gap-3 font-body-md text-on-surface-variant">
<div class="flex justify-between">
<span><?php echo ($checkout['action'] === 'sewa') ? 'Sewa' : 'Beli'; ?> Dasar</span>
<span>Rp <?php echo number_format($checkout['total_sewa_beli'], 0, ',', '.'); ?></span>
</div>
<?php if ($checkout['action'] === 'sewa'): ?>
<div class="flex justify-between">
<span class="flex items-center gap-1 cursor-help group relative">
                                Asuransi Kerusakan
                                <span class="material-symbols-outlined text-secondary" style="font-size: 16px;">help</span>
<!-- Tooltip -->
<div class="hidden group-hover:block absolute bottom-full left-0 mb-2 w-48 bg-inverse-surface text-inverse-on-surface text-xs p-2 rounded shadow-lg z-20">
                                    Melindungi dari robekan tak disengaja dan kerusakan ringan.
                                </div>
</span>
<span>Rp 15.000</span>
</div>
<?php if ($checkout['biaya_pembersihan'] > 0): ?>
<div class="flex justify-between">
<span>Layanan Pembersihan</span>
<span>Rp 30.000</span>
</div>
<?php endif; ?>
<?php endif; ?>
</div>
<!-- Total -->
<div class="border-t border-surface-variant pt-4 flex justify-between items-end">
<span class="font-headline-md text-on-surface">Total</span>
<div class="text-right">
<span class="font-label-sm text-secondary block">IDR</span>
<span class="font-headline-md text-headline-md text-primary font-bold">Rp <?php echo number_format($checkout['total_bayar'], 0, ',', '.'); ?></span>
</div>
</div>
<!-- Action -->
<button class="w-full bg-[#f28e2b] hover:bg-[#d97c23] text-white font-headline-md font-semibold py-4 rounded-lg shadow-sm hover:shadow-md transition-all active:scale-95 flex justify-center items-center gap-2 mt-2" type="submit">
<span class="material-symbols-outlined">lock</span>
                        Bayar Sekarang
                    </button>
<p class="font-label-sm text-center text-secondary mt-2 flex items-center justify-center gap-1">
<span class="material-symbols-outlined" style="font-size: 14px;">verified_user</span>
                        Pembayaran diproses dengan aman.
                    </p>
</div>
</div>
</form>
</div>
</main>
<!-- Footer - Suppressed per logic: Linear/Transactional Checkout Page -->
<footer class="bg-surface border-t border-surface-variant py-6 mt-auto">
<div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop text-center">
<p class="font-label-sm text-secondary">© 2024 Sewa Perlengkapan Alaska Outdoor. Checkout Aman.</p>
</div>
</footer>
<script>
        function togglePaymentDetails(selectedId) {
            // Hide all details
            document.querySelectorAll('.payment-details').forEach(el => {
                el.classList.add('hidden');
            });
            // Show selected detail
            const selectedDetail = document.getElementById('details-' + selectedId);
            if (selectedDetail) {
                selectedDetail.classList.remove('hidden');
            }
        }
    </script>
</body></html>
