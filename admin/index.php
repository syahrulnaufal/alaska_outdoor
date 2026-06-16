<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Alaska Outdoor - Admin Dashboard</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&amp;family=Montserrat:wght@600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined';
            font-weight: normal;
            font-style: normal;
            font-size: 24px;
            line-height: 1;
            letter-spacing: normal;
            text-transform: none;
            display: inline-block;
            white-space: nowrap;
            word-wrap: normal;
            direction: ltr;
            -webkit-font-feature-settings: 'liga';
            -webkit-font-smoothing: antialiased;
        }
        
        /* Custom scrollbar for bento cards */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: #c2c9bb; /* outline-variant */
            border-radius: 10px;
        }
    </style>
<script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "on-secondary-container": "#646464",
                      "primary-fixed-dim": "#a1d494",
                      "on-primary-fixed": "#002201",
                      "secondary-container": "#e4e2e2",
                      "primary-fixed": "#bcf0ae",
                      "background": "#f8f9fa",
                      "surface-container-highest": "#e1e3e4",
                      "tertiary-fixed": "#ffddb9",
                      "error": "#ba1a1a",
                      "on-primary-container": "#9dd090",
                      "error-container": "#ffdad6",
                      "inverse-surface": "#2e3132",
                      "on-secondary-fixed-variant": "#474747",
                      "on-secondary-fixed": "#1b1c1c",
                      "surface": "#f8f9fa",
                      "primary-container": "#2d5a27",
                      "on-error-container": "#93000a",
                      "on-tertiary-fixed": "#2b1700",
                      "inverse-primary": "#a1d494",
                      "outline": "#72796e",
                      "surface-container": "#edeeef",
                      "surface-container-lowest": "#ffffff",
                      "on-primary-fixed-variant": "#23501e",
                      "tertiary": "#533200",
                      "on-primary": "#ffffff",
                      "surface-container-low": "#f3f4f5",
                      "surface-bright": "#f8f9fa",
                      "secondary-fixed": "#e4e2e2",
                      "tertiary-container": "#724600",
                      "secondary": "#5e5e5e",
                      "primary": "#154212",
                      "inverse-on-surface": "#f0f1f2",
                      "outline-variant": "#c2c9bb",
                      "on-tertiary-fixed-variant": "#663e00",
                      "secondary-fixed-dim": "#c8c6c6",
                      "on-tertiary-container": "#ffb351",
                      "on-surface-variant": "#42493e",
                      "surface-tint": "#3b6934",
                      "surface-container-high": "#e7e8e9",
                      "on-error": "#ffffff",
                      "on-tertiary": "#ffffff",
                      "tertiary-fixed-dim": "#ffb961",
                      "surface-variant": "#e1e3e4",
                      "on-surface": "#191c1d",
                      "surface-dim": "#d9dadb",
                      "on-secondary": "#ffffff",
                      "on-background": "#191c1d"
              },
              "borderRadius": {
                      "DEFAULT": "0.25rem",
                      "lg": "0.5rem",
                      "xl": "0.75rem",
                      "full": "9999px"
              },
              "spacing": {
                      "unit": "8px",
                      "margin-mobile": "16px",
                      "gutter": "24px",
                      "container-max": "1280px",
                      "margin-desktop": "40px"
              },
              "fontFamily": {
                      "label-sm": ["Inter"],
                      "body-md": ["Inter"],
                      "headline-md": ["Montserrat"],
                      "display-lg": ["Montserrat"],
                      "display-lg-mobile": ["Montserrat"],
                      "body-lg": ["Inter"]
              },
              "fontSize": {
                      "label-sm": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}],
                      "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                      "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                      "display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                      "display-lg-mobile": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                      "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}]
              }
            }
          }
        }
    </script>
</head>
<body class="bg-surface text-on-surface font-body-md text-body-md overflow-hidden flex">
<!-- SideNavBar -->
<nav class="bg-surface dark:bg-surface-dim flex flex-col h-full border-r border-outline-variant dark:border-outline h-screen w-64 fixed left-0 top-0 shadow-sm dark:shadow-none z-50">
<!-- Header -->
<div class="p-6 pb-8 flex flex-col items-start border-b border-outline-variant/30 mb-4">
<h1 class="text-headline-md font-headline-md font-bold text-primary dark:text-primary-fixed-dim tracking-tight">Alaska Outdoor</h1>
<span class="text-secondary font-label-sm text-label-sm mt-1">Kontrol Operasional</span>
</div>
<!-- Main Nav Links -->
<div class="flex-1 overflow-y-auto custom-scrollbar flex flex-col gap-2">
<!-- Active Tab: Daily Orders -->
<a class="flex items-center gap-3 bg-secondary-container dark:bg-secondary text-on-secondary-container dark:text-on-secondary rounded-lg px-4 py-2 mx-2 font-semibold hover:bg-surface-container-high dark:hover:bg-inverse-surface transition-colors duration-200 Active: scale-95 transition-transform" href="#">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">receipt_long</span>
                Pesanan Harian
            </a>
<!-- Inactive Tabs -->
<a class="flex items-center gap-3 text-secondary dark:text-secondary-fixed-dim px-4 py-2 mx-2 hover:bg-surface-container-highest dark:hover:bg-inverse-surface rounded-lg hover:bg-surface-container-high dark:hover:bg-inverse-surface transition-colors duration-200" href="#">
<span class="material-symbols-outlined">verified_user</span>
                Verifikasi Identitas
            </a>
<a class="flex items-center gap-3 text-secondary dark:text-secondary-fixed-dim px-4 py-2 mx-2 hover:bg-surface-container-highest dark:hover:bg-inverse-surface rounded-lg hover:bg-surface-container-high dark:hover:bg-inverse-surface transition-colors duration-200" href="#">
<span class="material-symbols-outlined">assignment_return</span>
                Manajemen Pengembalian
            </a>
</div>
<!-- CTA & Footer -->
<div class="p-4 mt-auto border-t border-outline-variant/30">
<button class="w-full bg-primary text-on-primary py-3 rounded-lg font-headline-md text-[14px] leading-tight mb-4 hover:bg-primary/90 transition-colors shadow-sm">
                Buat Laporan
            </button>
<div class="flex flex-col gap-2">
<a class="flex items-center gap-3 text-secondary dark:text-secondary-fixed-dim px-4 py-2 hover:bg-surface-container-highest dark:hover:bg-inverse-surface rounded-lg transition-colors" href="#">
<span class="material-symbols-outlined">settings</span>
<span class="font-label-sm text-label-sm">Pengaturan</span>
</a>
<a class="flex items-center gap-3 text-secondary dark:text-secondary-fixed-dim px-4 py-2 hover:bg-surface-container-highest dark:hover:bg-inverse-surface rounded-lg transition-colors" href="#">
<span class="material-symbols-outlined">help</span>
<span class="font-label-sm text-label-sm">Bantuan</span>
</a>
</div>
<!-- Admin Profile Avatar -->
<div class="mt-6 flex items-center gap-3 px-2">
<div class="w-10 h-10 rounded-full overflow-hidden border border-outline-variant">
<img alt="Admin profile photo" class="w-full h-full object-cover" data-alt="A professional headshot of a young, outdoor-enthusiast administrator wearing a high-quality forest green fleece jacket. The background is a bright, minimal office space with large windows letting in natural daylight. The mood is approachable yet reliable and efficient. The color palette leans on natural greens, crisp whites, and neutral grays, reflecting a modern alpine gear company's clean corporate identity." src="https://lh3.googleusercontent.com/aida-public/AB6AXuB6AzC1cMGSReQV_T40VikkLYY21QcfpKYGURRP9wlieWCCW-32wYoLGKbd4JrofiK9F_dyaQg6Q6YQFeq_rpFSoAn0vzyNKM5P-J28uUc-JUzkjmQxEWpCZhGgfl6uYDl9lz06FjWiuODqAltQBA1_TreCa8Z_y3pYQ3uZsGee7yjWyfD6QllnyLDcM58Oyx-Juvd7akcU9G2YnxkxiP1FHE0-E8ypxBt5u_PEF8dqoZ3XZpNcE0N-8lT2ZqjOhotmxHO2pyUvhFW4"/>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface font-semibold">Profil Admin</span>
<span class="font-label-sm text-[10px] text-secondary">Shift Aktif</span>
</div>
</div>
</div>
</nav>
<!-- TopNavBar & Main Content Wrapper -->
<div class="flex-1 ml-64 flex flex-col h-screen overflow-hidden bg-background">
<!-- TopNavBar -->
<header class="bg-surface-bright dark:bg-surface h-16 w-full fixed top-0 z-40 shadow-sm dark:shadow-none flex justify-between items-center pl-72 pr-10 w-full h-16 border-b border-outline-variant dark:border-outline">
<!-- Search Bar (on_left) -->
<div class="flex-1 max-w-md relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-secondary text-[20px]">search</span>
<input class="w-full bg-surface-container-low border border-outline-variant/50 rounded-full py-2 pl-10 pr-4 font-body-md text-[14px] text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all shadow-inner" placeholder="Cari pesanan, pengguna, alat..." type="text"/>
</div>
<!-- Trailing Actions -->
<div class="flex items-center gap-6">
<button class="text-secondary hover:text-primary transition-colors relative">
<span class="material-symbols-outlined">calendar_today</span>
</button>
<button class="text-secondary hover:text-primary transition-colors relative">
<span class="material-symbols-outlined">notifications</span>
<span class="absolute top-0 right-0 w-2 h-2 bg-error rounded-full ring-2 ring-surface-bright"></span>
</button>
</div>
</header>
<!-- Main Dashboard Canvas -->
<main class="mt-16 p-gutter pb-24 overflow-y-auto w-full h-full custom-scrollbar">
<!-- Header Section -->
<div class="mb-8 flex justify-between items-end">
<div>
<h2 class="font-headline-md text-headline-md text-on-surface mb-1">Dasbor Operasional</h2>
<p class="text-secondary font-body-md text-[14px]">Ikhtisar pengambilan, pengembalian, dan antrean verifikasi hari ini.</p>
</div>
<div class="font-label-sm text-label-sm text-secondary bg-surface-container-high px-4 py-2 rounded-lg border border-outline-variant/30 flex items-center gap-2">
<span class="material-symbols-outlined text-[16px]">sync</span>
                    Pembaruan Langsung Aktif
                </div>
</div>
<!-- Bento Grid Layout -->
<div class="grid grid-cols-12 gap-6">
<!-- Widget: Daily Orders List (Span 8) -->
<div class="col-span-12 xl:col-span-8 bg-surface-container-lowest rounded-xl shadow-[0_4px_20px_rgba(94,94,94,0.08)] border border-outline-variant/40 flex flex-col h-[500px] overflow-hidden">
<div class="p-6 border-b border-outline-variant/30 flex justify-between items-center bg-surface-bright/50">
<div class="flex items-center gap-3">
<div class="p-2 bg-primary-container/20 rounded-lg text-primary">
<span class="material-symbols-outlined">inventory_2</span>
</div>
<h3 class="font-headline-md text-[18px] text-on-surface font-semibold">Pengiriman &amp; Pengembalian Hari Ini</h3>
</div>
<button class="text-primary font-label-sm text-label-sm hover:underline">Lihat Semua</button>
</div>
<div class="flex-1 overflow-y-auto custom-scrollbar p-2">
<table class="w-full text-left border-collapse">
<thead>
<tr>
<th class="px-4 py-3 border-b border-outline-variant/30 font-label-sm text-label-sm text-secondary uppercase tracking-wider">ID PESANAN</th>
<th class="px-4 py-3 border-b border-outline-variant/30 font-label-sm text-label-sm text-secondary uppercase tracking-wider">PELANGGAN</th>
<th class="px-4 py-3 border-b border-outline-variant/30 font-label-sm text-label-sm text-secondary uppercase tracking-wider">PAKET ALAT</th>
<th class="px-4 py-3 border-b border-outline-variant/30 font-label-sm text-label-sm text-secondary uppercase tracking-wider">TIPE</th>
<th class="px-4 py-3 border-b border-outline-variant/30 font-label-sm text-label-sm text-secondary uppercase tracking-wider text-right">AKSI</th>
</tr>
</thead>
<tbody class="font-body-md text-[14px]">
<!-- Row 1 -->
<tr class="hover:bg-surface-container-lowest/80 transition-colors group">
<td class="px-4 py-4 border-b border-outline-variant/20 font-semibold text-on-surface">#AK-9021</td>
<td class="px-4 py-4 border-b border-outline-variant/20">
<div class="flex items-center gap-2">
<div class="w-6 h-6 rounded-full bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center font-label-sm text-[10px]">JD</div>
<span>Jaya Dharma</span>
</div>
</td>
<td class="px-4 py-4 border-b border-outline-variant/20 text-secondary">Summit Tent 2P + Stoves</td>
<td class="px-4 py-4 border-b border-outline-variant/20">
<span class="inline-flex items-center gap-1 bg-surface-tint/10 text-primary-container px-2 py-1 rounded font-label-sm text-[11px] border border-primary-container/20">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span> Ambil
                                        </span>
</td>
<td class="px-4 py-4 border-b border-outline-variant/20 text-right">
<button class="px-3 py-1.5 border border-primary text-primary rounded hover:bg-primary hover:text-on-primary transition-colors font-label-sm text-[12px]">Proses</button>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-surface-container-lowest/80 transition-colors group">
<td class="px-4 py-4 border-b border-outline-variant/20 font-semibold text-on-surface">#AK-9018</td>
<td class="px-4 py-4 border-b border-outline-variant/20">
<div class="flex items-center gap-2">
<div class="w-6 h-6 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center font-label-sm text-[10px]">BW</div>
<span>Bima W.</span>
</div>
</td>
<td class="px-4 py-4 border-b border-outline-variant/20 text-secondary">Pro Hiking Boots (42)</td>
<td class="px-4 py-4 border-b border-outline-variant/20">
<span class="inline-flex items-center gap-1 bg-tertiary-fixed/30 text-tertiary px-2 py-1 rounded font-label-sm text-[11px] border border-tertiary/20">
<span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span> Menunggu Kembali
                                        </span>
</td>
<td class="px-4 py-4 border-b border-outline-variant/20 text-right">
<button class="px-3 py-1.5 bg-primary text-on-primary rounded hover:bg-primary/90 transition-colors font-label-sm text-[12px] shadow-sm">Periksa</button>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-surface-container-lowest/80 transition-colors group">
<td class="px-4 py-4 border-b border-outline-variant/20 font-semibold text-on-surface">#AK-8995</td>
<td class="px-4 py-4 border-b border-outline-variant/20">
<div class="flex items-center gap-2">
<div class="w-6 h-6 rounded-full bg-surface-variant text-on-surface flex items-center justify-center font-label-sm text-[10px]">SR</div>
<span>Siti R.</span>
</div>
</td>
<td class="px-4 py-4 border-b border-outline-variant/20 text-secondary">Down Jacket Set (M)</td>
<td class="px-4 py-4 border-b border-outline-variant/20">
<span class="inline-flex items-center gap-1 bg-surface-tint/10 text-primary-container px-2 py-1 rounded font-label-sm text-[11px] border border-primary-container/20">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span> Ambil
                                        </span>
</td>
<td class="px-4 py-4 border-b border-outline-variant/20 text-right">
<button class="px-3 py-1.5 border border-primary text-primary rounded hover:bg-primary hover:text-on-primary transition-colors font-label-sm text-[12px]">Proses</button>
</td>
</tr>
</tbody>
</table>
</div>
</div>
<!-- Widget: ID Verification (Span 4) -->
<div class="col-span-12 xl:col-span-4 bg-surface-container-lowest rounded-xl shadow-[0_4px_20px_rgba(94,94,94,0.08)] border border-outline-variant/40 flex flex-col h-[500px]">
<div class="p-6 border-b border-outline-variant/30 flex justify-between items-center bg-surface-bright/50">
<div class="flex items-center gap-3">
<div class="p-2 bg-error-container/40 rounded-lg text-on-error-container">
<span class="material-symbols-outlined">policy</span>
</div>
<h3 class="font-headline-md text-[18px] text-on-surface font-semibold">Verifikasi Identitas</h3>
</div>
<span class="bg-error text-on-error px-2 py-0.5 rounded-full font-label-sm text-[10px]">3 Tertunda</span>
</div>
<div class="p-6 flex-1 flex flex-col">
<div class="mb-4">
<p class="font-label-sm text-label-sm text-secondary mb-2">Tinjau KTP/KTM yang Diunggah</p>
<div class="relative w-full h-40 rounded-lg border-2 border-dashed border-outline-variant overflow-hidden group bg-surface-container-lowest flex items-center justify-center">
<img alt="Uploaded ID Card" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" data-alt="A close-up, high-quality photograph of an official Indonesian identity card (KTP) resting on a clean, light wood surface. The lighting is bright and even, casting soft ambient shadows, typical of a professional document scan or a modern office environment. The style is sharp, corporate, and clean, fitting a secure administrative verification dashboard. Deep forest green accents are subtly visible in the background blur." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBEe9e_2uayHZGBBeSwnBmajb36wRD7OGm26Tvj6waCPG1G8_dmoXvjz82cgjRcTEdqjJPqFe35jMwtiXsk7s8rH-zUdrldO295_Sm9RCdfi1BWRsocThG3h7EO_ycRfyelTa06F98ImZ3kGmUxuiitOfLTSJRG7gtCA-lWIDMikf-8SVcBgaUW1zB2LZxL2SyzUxQvcIk8jmcugmlJP-ZMZSNOsxd1Z54moc2rUiPgPw1RYHjyftKsTtWZu4zC8dyXmhhFgFNvIkmS"/>
<div class="absolute inset-0 bg-surface-tint/10 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
<button class="bg-surface-container-lowest text-on-surface p-2 rounded-full shadow-md"><span class="material-symbols-outlined text-[20px]">zoom_in</span></button>
</div>
</div>
</div>
<div class="bg-surface-container-low rounded-lg p-4 mb-6 border border-outline-variant/30">
<div class="flex justify-between items-center mb-2">
<span class="font-label-sm text-[11px] text-secondary">Detail Pengguna</span>
<span class="font-label-sm text-[11px] text-primary">Tingkat Kecocokan: 92%</span>
</div>
<p class="font-body-md text-[14px] font-semibold text-on-surface">Bima W.</p>
<p class="font-body-md text-[12px] text-secondary">NIK: 327310203040001</p>
</div>
<div class="mt-auto flex gap-3">
<button class="flex-1 py-2.5 border border-error text-error rounded-lg font-headline-md text-[14px] hover:bg-error-container transition-colors flex items-center justify-center gap-2">
<span class="material-symbols-outlined text-[18px]">close</span> Tolak
                            </button>
<button class="flex-1 py-2.5 bg-primary text-on-primary rounded-lg font-headline-md text-[14px] hover:bg-primary/90 transition-colors shadow-sm flex items-center justify-center gap-2">
<span class="material-symbols-outlined text-[18px]">check</span> Setujui
                            </button>
</div>
</div>
</div>
<!-- Widget: Returns & Fine Calculator (Span 12) -->
<div class="col-span-12 bg-surface-container-lowest rounded-xl shadow-[0_4px_20px_rgba(94,94,94,0.08)] border border-outline-variant/40 flex flex-col mb-8">
<div class="p-6 border-b border-outline-variant/30 flex items-center gap-3 bg-surface-bright/50">
<div class="p-2 bg-tertiary-fixed/50 rounded-lg text-tertiary">
<span class="material-symbols-outlined">fact_check</span>
</div>
<h3 class="font-headline-md text-[18px] text-on-surface font-semibold">Pemeriksaan Pengembalian &amp; Kalkulator Denda</h3>
<div class="ml-auto flex items-center gap-2 text-secondary font-body-md text-[14px]">
<span>Pengembalian Aktif:</span> <strong class="text-on-surface">#AK-9018</strong>
</div>
</div>
<div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-10">
<!-- Inspection Form -->
<div class="flex flex-col gap-6">
<div>
<h4 class="font-label-sm text-label-sm text-secondary uppercase tracking-wide mb-3">DETAIL ITEM</h4>
<div class="flex items-start gap-4 p-4 border border-outline-variant/40 rounded-lg bg-surface">
<div class="w-16 h-16 rounded bg-surface-container-high overflow-hidden shrink-0">
<img alt="Pro Hiking Boots" class="w-full h-full object-cover" data-alt="A high-quality product photo of rugged, professional alpine hiking boots sitting on a pristine white surface. The lighting is studio-quality, highlighting the durable texture, thick soles, and sturdy laces of the gear. Soft, diffused shadows give a pliant, tactile feel to the object. The composition is clean, modern, and uncluttered, suitable for a premium outdoor equipment inventory system. Forest green branding is slightly visible on the side." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDRU085WhVDMbpdlpeUh1Eg5X_mCiQ_UPGPef_tOhUF3AUxWj6LMelJHpKiINGZ7cS1vfWd28w5rCO4cza03WOVqeF5G1KCSiitTJdVNWYMIqe0Xjbqbib_ThCiHY2kQ_HFvKAp0UeYW2mU6x09xkaYRCJ7SIwlDmOF7sWyVy1kWQi1UqWWd-kb9BPXr3lzCF6apezvOZq_xbLsmNAMLP7MFhwAqzY37V4ZEk6fTGQgdNZ9D5jNHs0aTDO0DbvSRrcGZgpCVKMbEr0m"/>
</div>
<div>
<p class="font-headline-md text-[16px] text-on-surface font-semibold mb-1">Pro Hiking Boots (Size 42)</p>
<p class="font-body-md text-[12px] text-secondary mb-2">Nilai Dasar: Rp 850.000</p>
<span class="inline-block px-2 py-0.5 bg-surface-container-highest text-secondary rounded font-label-sm text-[10px]">Tag: BT-42-X1</span>
</div>
</div>
</div>
<div>
<h4 class="font-label-sm text-label-sm text-secondary uppercase tracking-wide mb-3">PENILAIAN KONDISI</h4>
<div class="grid grid-cols-3 gap-3">
<!-- Good -->
<label class="cursor-pointer">
<input checked="" class="peer sr-only" name="condition" onchange="calculateFine(0)" type="radio" value="good"/>
<div class="p-4 border border-outline-variant/40 rounded-lg text-center peer-checked:border-primary peer-checked:bg-primary-container/10 peer-checked:text-primary transition-all hover:shadow-sm">
<span class="material-symbols-outlined mb-1 block mx-auto text-[28px]">sentiment_satisfied</span>
<span class="font-label-sm text-[12px] block font-semibold">Good / Clean</span>
<span class="font-body-md text-[10px] text-secondary block mt-1">No Fine</span>
</div>
</label>
<!-- Damaged -->
<label class="cursor-pointer">
<input class="peer sr-only" name="condition" onchange="calculateFine(0.5)" type="radio" value="damaged"/>
<div class="p-4 border border-outline-variant/40 rounded-lg text-center peer-checked:border-tertiary peer-checked:bg-tertiary-fixed/20 peer-checked:text-tertiary transition-all hover:shadow-sm">
<span class="material-symbols-outlined mb-1 block mx-auto text-[28px]">build</span>
<span class="font-label-sm text-[12px] block font-semibold">Damaged</span>
<span class="font-body-md text-[10px] text-secondary block mt-1">50% Base Price</span>
</div>
</label>
<!-- Lost -->
<label class="cursor-pointer">
<input class="peer sr-only" name="condition" onchange="calculateFine(1.0)" type="radio" value="lost"/>
<div class="p-4 border border-outline-variant/40 rounded-lg text-center peer-checked:border-error peer-checked:bg-error-container/30 peer-checked:text-error transition-all hover:shadow-sm">
<span class="material-symbols-outlined mb-1 block mx-auto text-[28px]">search_off</span>
<span class="font-label-sm text-[12px] block font-semibold">Lost / Destroyed</span>
<span class="font-body-md text-[10px] text-secondary block mt-1">100% Base Price</span>
</div>
</label>
</div>
</div>
<div>
<label class="font-label-sm text-label-sm text-secondary uppercase tracking-wide mb-2 block">Inspector Notes (Optional)</label>
<textarea class="w-full bg-surface border border-outline-variant rounded-lg p-3 font-body-md text-[14px] focus:ring-1 focus:ring-primary focus:border-primary resize-none h-20 placeholder-secondary/50" placeholder="Describe any mud, tears, or missing parts..."></textarea>
</div>
</div>
<!-- Fine Calculation Output -->
<div class="bg-surface-container-low rounded-xl p-8 border border-outline-variant/30 flex flex-col justify-center items-center text-center relative overflow-hidden">
<!-- Decorative background accent -->
<div class="absolute -top-10 -right-10 w-40 h-40 bg-surface-tint opacity-5 rounded-full blur-2xl"></div>
<span class="material-symbols-outlined text-[48px] text-secondary mb-4 opacity-50">payments</span>
<h4 class="font-headline-md text-[20px] text-on-surface mb-2">Denda Terhitung</h4>
<p class="font-body-md text-[14px] text-secondary max-w-xs mb-8">Pemotongan otomatis berdasarkan kondisi barang dan nilai sewa dasar.</p>
<div class="bg-surface-container-lowest px-8 py-6 rounded-2xl shadow-sm border border-outline-variant/20 mb-8 w-full max-w-sm">
<span class="font-label-sm text-[12px] text-secondary block mb-1 uppercase tracking-wider">Total Fine Due</span>
<div class="font-display-lg text-[40px] text-primary font-bold tracking-tight" id="fine-amount">Rp 0</div>
</div>
<button class="w-full max-w-sm bg-on-surface text-surface py-3.5 rounded-lg font-headline-md text-[14px] hover:bg-secondary transition-colors shadow-md flex justify-center items-center gap-2">
                                Complete Inspection <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
</div>
</div>
</div>
</div>
</main>
</div>
<!-- Micro-interaction Script for Fine Calculator -->
<script>
        const BASE_PRICE = 850000;
        const fineDisplay = document.getElementById('fine-amount');

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
        }

        function calculateFine(multiplier) {
            const totalFine = BASE_PRICE * multiplier;
            fineDisplay.textContent = formatRupiah(totalFine);
            
            // Visual feedback
            if(multiplier === 0) {
                fineDisplay.className = "font-display-lg text-[40px] text-primary font-bold tracking-tight transition-colors duration-300";
            } else if (multiplier === 0.5) {
                fineDisplay.className = "font-display-lg text-[40px] text-tertiary font-bold tracking-tight transition-colors duration-300";
            } else {
                fineDisplay.className = "font-display-lg text-[40px] text-error font-bold tracking-tight transition-colors duration-300";
            }
        }
    </script>
</body></html>