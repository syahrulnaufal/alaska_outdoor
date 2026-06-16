<?php
require_once '_guard.php';

// ── Stats ────────────────────────────────────────────────────────────────────
$total_users    = $conn->query("SELECT COUNT(*) FROM users WHERE role='pelanggan'")->fetchColumn();
$total_produk   = $conn->query("SELECT COUNT(*) FROM produk")->fetchColumn();
$pending_count  = $conn->query("SELECT COUNT(*) FROM transaksi WHERE status='pending'")->fetchColumn();
$aktif_count    = $conn->query("SELECT COUNT(*) FROM transaksi WHERE status='dikonfirmasi'")->fetchColumn();
$selesai_count  = $conn->query("SELECT COUNT(*) FROM transaksi WHERE status='selesai'")->fetchColumn();
$total_revenue  = (int) $conn->query("SELECT COALESCE(SUM(total_harga),0) FROM transaksi WHERE status IN ('dikonfirmasi','selesai')")->fetchColumn();

// ── Recent Transactions ───────────────────────────────────────────────────────
$recent = $conn->query("
    SELECT t.*, u.nama_lengkap, p.nama_barang
    FROM transaksi t
    JOIN users u ON t.id_user = u.id_user
    JOIN produk p ON t.id_produk = p.id_produk
    ORDER BY t.created_at DESC
    LIMIT 8
")->fetchAll();

$status_map = [
    'pending'      => ['PENDING',    'bg-yellow-100 text-yellow-800'],
    'dikonfirmasi' => ['AKTIF',      'bg-green-100 text-green-800'],
    'selesai'      => ['SELESAI',    'bg-gray-100 text-gray-600'],
    'dibatalkan'   => ['DIBATALKAN', 'bg-red-100 text-red-700'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Dashboard — Alaska Outdoor Admin</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <script src="../js/tailwind-config.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    </style>
</head>
<body class="bg-[#f3f4f5] min-h-screen">

<?php $current_page = 'index.php'; include '_nav.php'; ?>

<div class="min-h-screen flex flex-col pt-14 lg:pt-0 lg:ml-64">
    <header class="bg-white border-b border-gray-200 px-4 md:px-8 py-4 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 lg:sticky top-14 lg:top-0 z-10 shadow-sm">
        <div>
            <h1 class="text-lg md:text-xl font-bold text-gray-800">Dashboard</h1>
            <p class="text-xs text-gray-500">Ringkasan aktivitas Alaska Outdoor</p>
        </div>
        <span class="text-xs sm:text-sm text-gray-500"><?php echo date('l, j F Y'); ?></span>
    </header>

    <main class="flex-1 p-4 md:p-8 space-y-6">
        <!-- Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
            <?php
            $stats = [
                ['icon'=>'group',          'label'=>'Pelanggan',    'value'=>$total_users,  'color'=>'text-blue-600',   'bg'=>'bg-blue-50'],
                ['icon'=>'inventory_2',    'label'=>'Produk',       'value'=>$total_produk, 'color'=>'text-purple-600', 'bg'=>'bg-purple-50'],
                ['icon'=>'pending_actions','label'=>'Pending',      'value'=>$pending_count,'color'=>'text-yellow-600', 'bg'=>'bg-yellow-50'],
                ['icon'=>'task_alt',       'label'=>'Aktif',        'value'=>$aktif_count,  'color'=>'text-green-600',  'bg'=>'bg-green-50'],
                ['icon'=>'check_circle',   'label'=>'Selesai',      'value'=>$selesai_count,'color'=>'text-gray-600',   'bg'=>'bg-gray-100'],
                ['icon'=>'payments',       'label'=>'Revenue',      'value'=>'Rp '.number_format($total_revenue,0,',','.'),'color'=>'text-emerald-600','bg'=>'bg-emerald-50'],
            ];
            foreach($stats as $s): ?>
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                <div class="<?php echo $s['bg']; ?> w-10 h-10 rounded-xl flex items-center justify-center mb-3">
                    <span class="material-symbols-outlined <?php echo $s['color']; ?> text-[22px]"><?php echo $s['icon']; ?></span>
                </div>
                <div class="text-2xl font-bold text-gray-800 mb-0.5"><?php echo $s['value']; ?></div>
                <div class="text-xs text-gray-500"><?php echo $s['label']; ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <?php
            $quick = [
                ['href'=>'transaksi.php?status=pending','icon'=>'pending_actions','title'=>'Konfirmasi Pembayaran','desc'=>$pending_count.' pesanan menunggu','color'=>'bg-yellow-500'],
                ['href'=>'produk.php?action=add',       'icon'=>'add_box',        'title'=>'Tambah Produk Baru',  'desc'=>'Lengkapi katalog sewa',          'color'=>'bg-blue-500'],
                ['href'=>'transaksi.php',               'icon'=>'receipt_long',   'title'=>'Semua Transaksi',     'desc'=>'Kelola semua pesanan',           'color'=>'bg-[#2d6a4f]'],
            ];
            foreach($quick as $q): ?>
            <a href="<?php echo $q['href']; ?>" class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md hover:-translate-y-0.5 transition-all group">
                <div class="<?php echo $q['color']; ?> w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-white text-[24px]"><?php echo $q['icon']; ?></span>
                </div>
                <div>
                    <div class="font-semibold text-gray-800 group-hover:text-[#2d6a4f] transition-colors"><?php echo $q['title']; ?></div>
                    <div class="text-xs text-gray-500"><?php echo $q['desc']; ?></div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Recent Transactions -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="flex justify-between items-center px-4 md:px-6 py-4 border-b border-gray-100">
                <h2 class="font-bold text-gray-800">Transaksi Terbaru</h2>
                <a href="transaksi.php" class="text-xs text-[#2d6a4f] hover:underline font-medium">Lihat semua &rarr;</a>
            </div>
            <div class="overflow-x-auto admin-table-scroll lg:overflow-visible p-4 lg:p-0">
                <table class="admin-table w-full text-sm min-w-0 lg:min-w-[640px]">
                    <thead>
                        <tr class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                            <th class="text-left px-4 md:px-6 py-3">Kode</th>
                            <th class="text-left px-4 md:px-6 py-3">Pelanggan</th>
                            <th class="text-left px-4 md:px-6 py-3">Produk</th>
                            <th class="text-left px-4 md:px-6 py-3">Tipe</th>
                            <th class="text-left px-4 md:px-6 py-3">Total</th>
                            <th class="text-left px-4 md:px-6 py-3">Status</th>
                            <th class="text-left px-4 md:px-6 py-3">Tanggal</th>
                            <th class="px-4 md:px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 lg:divide-y">
                        <?php foreach ($recent as $r):
                            [$lbl,$cls] = $status_map[$r['status']] ?? [strtoupper($r['status']),'bg-gray-100 text-gray-600'];
                        ?>
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-4 md:px-6 py-4 font-mono font-semibold text-gray-700" data-label="Kode">#<?php echo $r['kode_transaksi']; ?></td>
                            <td class="px-4 md:px-6 py-4 text-gray-700" data-label="Pelanggan"><?php echo htmlspecialchars($r['nama_lengkap']); ?></td>
                            <td class="px-4 md:px-6 py-4 text-gray-600 lg:max-w-[160px] lg:truncate" data-label="Produk"><?php echo htmlspecialchars($r['nama_barang']); ?></td>
                            <td class="px-4 md:px-6 py-4 capitalize text-gray-600" data-label="Tipe"><?php echo $r['tipe_transaksi']; ?></td>
                            <td class="px-4 md:px-6 py-4 font-semibold text-gray-700" data-label="Total">Rp <?php echo number_format($r['total_harga'],0,',','.'); ?></td>
                            <td class="px-4 md:px-6 py-4" data-label="Status"><span class="<?php echo $cls; ?> px-2 py-1 rounded-full text-xs font-semibold"><?php echo $lbl; ?></span></td>
                            <td class="px-4 md:px-6 py-4 text-gray-500" data-label="Tanggal"><?php echo date('d M Y',strtotime($r['created_at'])); ?></td>
                            <td class="px-4 md:px-6 py-4" data-label=""><a href="transaksi.php?highlight=<?php echo urlencode($r['kode_transaksi']); ?>" class="text-[#2d6a4f] hover:underline text-xs font-medium">Kelola</a></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($recent)): ?>
                        <tr class="admin-table-empty"><td colspan="8" class="text-center py-12 text-gray-400">Belum ada transaksi</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>