<?php
require_once '_guard.php';

$status_map = [
    'pending'      => ['PENDING',    'bg-yellow-100 text-yellow-800'],
    'dikonfirmasi' => ['AKTIF',      'bg-green-100 text-green-800'],
    'selesai'      => ['SELESAI',    'bg-gray-100 text-gray-600'],
    'dibatalkan'   => ['DIBATALKAN', 'bg-red-100 text-red-700'],
];

$msg = '';
$msg_type = '';

// ── Handle Status Update ──────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $kode       = trim($_POST['kode'] ?? '');
    $new_status = trim($_POST['new_status'] ?? '');
    $allowed    = ['pending','dikonfirmasi','selesai','dibatalkan'];

    if ($kode && in_array($new_status, $allowed)) {
        try {
            $stmt = $conn->prepare("UPDATE transaksi SET status=? WHERE kode_transaksi=?");
            $stmt->execute([$new_status, $kode]);
            $msg = "Status pesanan #$kode berhasil diubah menjadi " . strtoupper($new_status) . ".";
            $msg_type = 'success';
        } catch (PDOException $e) {
            $msg = "Gagal mengubah status: " . $e->getMessage();
            $msg_type = 'error';
        }
    }
}

// ── Handle Delete ─────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_transaksi'])) {
    $kode = trim($_POST['kode'] ?? '');
    if ($kode) {
        try {
            $stmt = $conn->prepare("DELETE FROM transaksi WHERE kode_transaksi=?");
            $stmt->execute([$kode]);
            $msg = "Transaksi #$kode berhasil dihapus.";
            $msg_type = 'success';
        } catch (PDOException $e) {
            $msg = "Gagal menghapus: " . $e->getMessage();
            $msg_type = 'error';
        }
    }
}

// ── Filter & Fetch ────────────────────────────────────────────────────────────
$filter_status = $_GET['status'] ?? 'all';
$search        = trim($_GET['q'] ?? '');
$highlight     = $_GET['highlight'] ?? '';

$where = [];
$params = [];

if ($filter_status !== 'all' && array_key_exists($filter_status, $status_map)) {
    $where[] = "t.status = ?";
    $params[] = $filter_status;
}
if ($search) {
    $where[] = "(t.kode_transaksi LIKE ? OR u.nama_lengkap LIKE ? OR p.nama_barang LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt = $conn->prepare("
    SELECT t.*, u.nama_lengkap, u.email, p.nama_barang
    FROM transaksi t
    JOIN users u ON t.id_user = u.id_user
    JOIN produk p ON t.id_produk = p.id_produk
    $where_sql
    ORDER BY t.created_at DESC
");
$stmt->execute($params);
$transaksis = $stmt->fetchAll();

// counts per status
$counts = [];
foreach (['all','pending','dikonfirmasi','selesai','dibatalkan'] as $s) {
    $q = ($s === 'all')
        ? $conn->query("SELECT COUNT(*) FROM transaksi")->fetchColumn()
        : $conn->prepare("SELECT COUNT(*) FROM transaksi WHERE status=?");
    if ($s !== 'all') { $q->execute([$s]); $counts[$s] = $q->fetchColumn(); }
    else $counts[$s] = $q;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Transaksi — Alaska Outdoor Admin</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <script src="../js/tailwind-config.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .highlight-row { animation: highlightFade 3s ease forwards; }
        @keyframes highlightFade { 0%,20%{background:#fef9c3;} 100%{background:transparent;} }
    </style>
</head>
<body class="bg-[#f3f4f5] min-h-screen">

<?php $current_page = 'transaksi.php'; include '_nav.php'; ?>

<div class="min-h-screen flex flex-col pt-14 lg:pt-0 lg:ml-64">
    <!-- Topbar -->
    <header class="bg-white border-b border-gray-200 px-4 md:px-8 py-4 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 lg:sticky top-14 lg:top-0 z-10 shadow-sm">
        <div>
            <h1 class="text-lg md:text-xl font-bold text-gray-800">Manajemen Transaksi</h1>
            <p class="text-xs text-gray-500">Kelola status pesanan dan pembayaran</p>
        </div>
        <form method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
            <input type="hidden" name="status" value="<?php echo htmlspecialchars($filter_status); ?>"/>
            <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>"
                   placeholder="Cari kode, nama, produk..."
                   class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#2d6a4f] focus:border-transparent outline-none w-full sm:w-56"/>
            <button type="submit" class="bg-[#2d6a4f] text-white px-4 py-2 rounded-lg text-sm hover:bg-[#1b4332] transition-colors whitespace-nowrap">Cari</button>
        </form>
    </header>

    <main class="flex-1 p-4 md:p-8 space-y-5">

        <!-- Alert -->
        <?php if ($msg): ?>
        <div class="rounded-xl px-5 py-4 flex items-center gap-3 text-sm font-medium
                    <?php echo $msg_type === 'success' ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-red-50 text-red-800 border border-red-200'; ?>">
            <span class="material-symbols-outlined text-[20px]"><?php echo $msg_type === 'success' ? 'check_circle' : 'error'; ?></span>
            <?php echo htmlspecialchars($msg); ?>
        </div>
        <?php endif; ?>

        <!-- Filter Tabs -->
        <div class="flex flex-wrap gap-2">
            <?php
            $tabs = ['all'=>'Semua','pending'=>'Pending','dikonfirmasi'=>'Aktif','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'];
            foreach ($tabs as $val => $lbl):
                $isActive = ($filter_status === $val);
            ?>
            <a href="?status=<?php echo $val; ?><?php echo $search ? '&q='.urlencode($search) : ''; ?>"
               class="px-4 py-2 rounded-full text-sm font-medium transition-all
                      <?php echo $isActive
                        ? 'bg-[#2d6a4f] text-white shadow-sm'
                        : 'bg-white text-gray-600 border border-gray-200 hover:border-[#2d6a4f] hover:text-[#2d6a4f]'; ?>">
                <?php echo $lbl; ?>
                <span class="ml-1 text-xs opacity-75">(<?php echo $counts[$val] ?? 0; ?>)</span>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto admin-table-scroll lg:overflow-visible p-4 lg:p-0">
                <table class="admin-table w-full text-sm min-w-0 lg:min-w-[900px]">
                    <thead>
                        <tr class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100">
                            <th class="text-left px-4 md:px-5 py-3">Kode</th>
                            <th class="text-left px-4 md:px-5 py-3">Pelanggan</th>
                            <th class="text-left px-4 md:px-5 py-3">Produk</th>
                            <th class="text-left px-4 md:px-5 py-3">Tipe</th>
                            <th class="text-left px-4 md:px-5 py-3">Tanggal Sewa</th>
                            <th class="text-left px-4 md:px-5 py-3">Total</th>
                            <th class="text-left px-4 md:px-5 py-3">Status</th>
                            <th class="text-left px-4 md:px-5 py-3">Ubah Status</th>
                            <th class="px-4 md:px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 lg:divide-y">
                        <?php foreach ($transaksis as $t):
                            [$lbl,$cls] = $status_map[$t['status']] ?? [strtoupper($t['status']),'bg-gray-100 text-gray-600'];
                            $isHighlight = ($highlight === $t['kode_transaksi']);
                        ?>
                        <tr class="hover:bg-gray-50/40 transition-colors <?php echo $isHighlight ? 'highlight-row' : ''; ?>" id="row-<?php echo $t['kode_transaksi']; ?>">
                            <td class="px-4 md:px-5 py-4 font-mono font-bold text-gray-700 text-xs" data-label="Kode">#<?php echo $t['kode_transaksi']; ?></td>
                            <td class="px-4 md:px-5 py-4" data-label="Pelanggan">
                                <div class="font-medium text-gray-800"><?php echo htmlspecialchars($t['nama_lengkap']); ?></div>
                                <div class="text-xs text-gray-400"><?php echo htmlspecialchars($t['email']); ?></div>
                            </td>
                            <td class="px-4 md:px-5 py-4 text-gray-600 lg:max-w-[150px] lg:truncate" data-label="Produk"><?php echo htmlspecialchars($t['nama_barang']); ?></td>
                            <td class="px-4 md:px-5 py-4 capitalize text-gray-600" data-label="Tipe"><?php echo $t['tipe_transaksi']; ?></td>
                            <td class="px-4 md:px-5 py-4 text-gray-500 text-xs" data-label="Tanggal Sewa">
                                <?php if ($t['tanggal_mulai']): ?>
                                <?php echo date('d M Y', strtotime($t['tanggal_mulai'])); ?>
                                <?php echo $t['tanggal_selesai'] ? ' → '.date('d M Y', strtotime($t['tanggal_selesai'])) : ''; ?>
                                <?php else: ?>—<?php endif; ?>
                            </td>
                            <td class="px-4 md:px-5 py-4 font-semibold text-gray-700" data-label="Total">Rp <?php echo number_format($t['total_harga'],0,',','.'); ?></td>
                            <td class="px-4 md:px-5 py-4" data-label="Status">
                                <span class="<?php echo $cls; ?> px-2 py-1 rounded-full text-xs font-semibold whitespace-nowrap"><?php echo $lbl; ?></span>
                            </td>
                            <!-- Quick Status Change -->
                            <td class="px-4 md:px-5 py-4" data-label="Ubah Status">
                                <div class="flex gap-1 flex-wrap justify-end lg:justify-start">
                                    <?php if ($t['status'] === 'pending'): ?>
                                    <form method="POST">
                                        <input type="hidden" name="kode" value="<?php echo $t['kode_transaksi']; ?>"/>
                                        <input type="hidden" name="new_status" value="dikonfirmasi"/>
                                        <button type="submit" name="update_status" value="1"
                                                class="bg-green-600 hover:bg-green-700 text-white text-xs px-3 py-1.5 rounded-lg transition-colors font-medium">
                                            ✓ Konfirmasi
                                        </button>
                                    </form>
                                    <form method="POST" onsubmit="return confirm('Batalkan transaksi ini?')">
                                        <input type="hidden" name="kode" value="<?php echo $t['kode_transaksi']; ?>"/>
                                        <input type="hidden" name="new_status" value="dibatalkan"/>
                                        <button type="submit" name="update_status" value="1"
                                                class="bg-red-100 hover:bg-red-200 text-red-700 text-xs px-3 py-1.5 rounded-lg transition-colors font-medium">
                                            ✕ Batalkan
                                        </button>
                                    </form>
                                    <?php elseif ($t['status'] === 'dikonfirmasi'): ?>
                                    <form method="POST">
                                        <input type="hidden" name="kode" value="<?php echo $t['kode_transaksi']; ?>"/>
                                        <input type="hidden" name="new_status" value="selesai"/>
                                        <button type="submit" name="update_status" value="1"
                                                class="bg-gray-600 hover:bg-gray-700 text-white text-xs px-3 py-1.5 rounded-lg transition-colors font-medium">
                                            Tandai Selesai
                                        </button>
                                    </form>
                                    <?php else: ?>
                                    <span class="text-xs text-gray-400 italic">Tidak ada aksi</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <!-- Delete -->
                            <td class="px-4 md:px-5 py-4" data-label="">
                                <form method="POST" onsubmit="return confirm('Hapus transaksi #<?php echo $t['kode_transaksi']; ?>? Tindakan ini tidak dapat dibatalkan.')">
                                    <input type="hidden" name="kode" value="<?php echo $t['kode_transaksi']; ?>"/>
                                    <button type="submit" name="delete_transaksi" value="1"
                                            class="text-gray-400 hover:text-red-600 transition-colors" title="Hapus">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($transaksis)): ?>
                        <tr class="admin-table-empty"><td colspan="9" class="text-center py-16 text-gray-400">
                            <span class="material-symbols-outlined text-4xl block mb-2">receipt_long</span>
                            Tidak ada transaksi ditemukan
                        </td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<?php if ($highlight): ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('row-<?php echo htmlspecialchars($highlight); ?>')?.scrollIntoView({behavior:'smooth',block:'center'});
    });
</script>
<?php endif; ?>
</body>
</html>
