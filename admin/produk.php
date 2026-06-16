<?php
require_once '_guard.php';

$msg = ''; $msg_type = '';
$edit_produk = null;

// ── CRUD Actions ──────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // -- ADD / EDIT --
    if (isset($_POST['save_produk'])) {
        $id          = (int) ($_POST['id'] ?? 0);
        $nama        = trim($_POST['nama_barang'] ?? '');
        $kategori    = trim($_POST['kategori'] ?? '');
        $harga_sewa  = (int) ($_POST['harga_sewa'] ?? 0);
        $harga_beli  = (int) ($_POST['harga_beli'] ?? 0);
        $stok        = (int) ($_POST['stok'] ?? 0);
        $disposable  = isset($_POST['is_disposable']) ? 1 : 0;
        $deskripsi   = trim($_POST['deskripsi'] ?? '');
        $spesifikasi = trim($_POST['spesifikasi'] ?? '');
        
        json_decode($spesifikasi);
        if (json_last_error() !== JSON_ERROR_NONE && !empty($spesifikasi)) {
            $spesifikasi = json_encode(['Info' => $spesifikasi]);
        } elseif (empty($spesifikasi)) {
            $spesifikasi = '{}';
        }

        // Upload gambar
        $gambar = trim($_POST['gambar_existing'] ?? '');
        if (!empty($_FILES['gambar']['name'])) {
            $ext     = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','webp'];
            if (in_array($ext, $allowed) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
                $dest_dir = '../img/produk/';
                if (!is_dir($dest_dir)) mkdir($dest_dir, 0755, true);
                $filename = 'produk_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                move_uploaded_file($_FILES['gambar']['tmp_name'], $dest_dir . $filename);
                $gambar = 'img/produk/' . $filename;
            }
        }

        try {
            if ($id > 0) {
                $stmt = $conn->prepare("UPDATE produk SET nama_barang=?, kategori=?, harga_sewa=?, harga_beli=?, stok=?, is_disposable=?, deskripsi=?, spesifikasi=?, gambar=? WHERE id_produk=?");
                $stmt->execute([$nama, $kategori, $harga_sewa, $harga_beli, $stok, $disposable, $deskripsi, $spesifikasi, $gambar, $id]);
                $msg = "Produk berhasil diperbarui.";
            } else {
                $stmt = $conn->prepare("INSERT INTO produk (nama_barang, kategori, harga_sewa, harga_beli, stok, is_disposable, deskripsi, spesifikasi, gambar) VALUES (?,?,?,?,?,?,?,?,?)");
                $stmt->execute([$nama, $kategori, $harga_sewa, $harga_beli, $stok, $disposable, $deskripsi, $spesifikasi, $gambar]);
                $msg = "Produk baru berhasil ditambahkan.";
            }
            $msg_type = 'success';
            header("Location: produk.php?msg=" . urlencode($msg) . "&type=success");
            exit();
        } catch (PDOException $e) {
            $msg = "Error: " . $e->getMessage(); $msg_type = 'error';
        }
    }

    // -- DELETE --
    if (isset($_POST['delete_produk'])) {
        $id = (int) ($_POST['id'] ?? 0);
        try {
            $conn->prepare("DELETE FROM produk WHERE id_produk=?")->execute([$id]);
            header("Location: produk.php?msg=" . urlencode("Produk berhasil dihapus.") . "&type=success");
            exit();
        } catch (PDOException $e) {
            $msg = "Gagal menghapus: " . $e->getMessage(); $msg_type = 'error';
        }
    }
}

// Redirect message
if (isset($_GET['msg'])) { $msg = $_GET['msg']; $msg_type = $_GET['type'] ?? 'success'; }

// ── Fetch for edit ────────────────────────────────────────────────────────────
$action = $_GET['action'] ?? 'list';
if ($action === 'edit' && isset($_GET['id'])) {
    $stmt = $conn->prepare("SELECT * FROM produk WHERE id_produk=?");
    $stmt->execute([(int)$_GET['id']]);
    $edit_produk = $stmt->fetch();
    if (!$edit_produk) { $action = 'list'; }
}

// ── Fetch all products ────────────────────────────────────────────────────────
$search = trim($_GET['q'] ?? '');
$where  = $search ? "WHERE nama_barang LIKE ? OR kategori LIKE ?" : '';
$params = $search ? ["%$search%", "%$search%"] : [];
$stmt   = $conn->prepare("SELECT * FROM produk $where ORDER BY id_produk DESC");
$stmt->execute($params);
$produk_list = $stmt->fetchAll();

$kategori_list = ['Tenda', 'Tas', 'Alat Masak', 'Perlengkapan Navigasi', 'Perlengkapan Safety', 'Lainnya'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Produk — Alaska Outdoor Admin</title>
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

<?php $current_page = 'produk.php'; include '_nav.php'; ?>

<div class="min-h-screen flex flex-col pt-14 lg:pt-0 lg:ml-64">
    <!-- Topbar -->
    <header class="bg-white border-b border-gray-200 px-4 md:px-8 py-4 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 lg:sticky top-14 lg:top-0 z-10 shadow-sm">
        <div>
            <h1 class="text-lg md:text-xl font-bold text-gray-800">Manajemen Produk</h1>
            <p class="text-xs text-gray-500">Tambah, edit, dan hapus produk sewa</p>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full sm:w-auto">
            <form method="GET" class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>"
                       placeholder="Cari produk..." class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#2d6a4f] focus:border-transparent outline-none w-full sm:w-44"/>
                <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm transition-colors whitespace-nowrap">Cari</button>
            </form>
            <a href="?action=add" class="bg-[#2d6a4f] text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-[#1b4332] transition-colors flex items-center justify-center gap-1 whitespace-nowrap">
                <span class="material-symbols-outlined text-[18px]">add</span> Tambah Produk
            </a>
        </div>
    </header>

    <main class="flex-1 p-4 md:p-8 space-y-6">

        <!-- Alert -->
        <?php if ($msg): ?>
        <div class="rounded-xl px-5 py-4 flex items-center gap-3 text-sm font-medium
                    <?php echo $msg_type === 'success' ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-red-50 text-red-800 border border-red-200'; ?>">
            <span class="material-symbols-outlined text-[20px]"><?php echo $msg_type === 'success' ? 'check_circle' : 'error'; ?></span>
            <?php echo htmlspecialchars($msg); ?>
        </div>
        <?php endif; ?>

        <!-- Add / Edit Form -->
        <?php if ($action === 'add' || $action === 'edit'): ?>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="font-bold text-gray-800 text-lg mb-5 flex items-center gap-2">
                <span class="material-symbols-outlined text-[#2d6a4f]"><?php echo $action === 'edit' ? 'edit' : 'add_box'; ?></span>
                <?php echo $action === 'edit' ? 'Edit Produk: '.htmlspecialchars($edit_produk['nama_barang']) : 'Tambah Produk Baru'; ?>
            </h2>
            <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <?php if ($action === 'edit'): ?>
                <input type="hidden" name="id" value="<?php echo $edit_produk['id_produk']; ?>"/>
                <input type="hidden" name="gambar_existing" value="<?php echo htmlspecialchars($edit_produk['gambar'] ?? ''); ?>"/>
                <?php endif; ?>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Barang <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_barang" required value="<?php echo htmlspecialchars($edit_produk['nama_barang'] ?? ''); ?>"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-[#2d6a4f] outline-none"/>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                    <select name="kategori" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-[#2d6a4f] outline-none bg-white">
                        <?php foreach ($kategori_list as $k): ?>
                        <option value="<?php echo $k; ?>" <?php echo (($edit_produk['kategori'] ?? '') === $k) ? 'selected' : ''; ?>><?php echo $k; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Sewa / Hari (Rp)</label>
                    <input type="number" name="harga_sewa" min="0" value="<?php echo $edit_produk['harga_sewa'] ?? 0; ?>"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-[#2d6a4f] outline-none"/>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Beli (Rp)</label>
                    <input type="number" name="harga_beli" min="0" value="<?php echo $edit_produk['harga_beli'] ?? 0; ?>"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-[#2d6a4f] outline-none"/>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                    <input type="number" name="stok" min="0" value="<?php echo $edit_produk['stok'] ?? 0; ?>"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-[#2d6a4f] outline-none"/>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto Produk</label>
                    <input type="file" name="gambar" accept="image/*"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-[#2d6a4f] outline-none bg-white"/>
                    <?php if (!empty($edit_produk['gambar'])): ?>
                    <p class="text-xs text-gray-400 mt-1">Biarkan kosong untuk mempertahankan gambar saat ini</p>
                    <?php endif; ?>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="2" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-[#2d6a4f] outline-none resize-none"><?php echo htmlspecialchars($edit_produk['deskripsi'] ?? ''); ?></textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Spesifikasi</label>
                    <textarea name="spesifikasi" rows="2" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-[#2d6a4f] outline-none resize-none"><?php echo htmlspecialchars($edit_produk['spesifikasi'] ?? ''); ?></textarea>
                </div>
                <div class="md:col-span-2 flex items-center gap-2">
                    <input type="checkbox" name="is_disposable" id="disposable" value="1"
                           <?php echo (!empty($edit_produk['is_disposable'])) ? 'checked' : ''; ?>
                           class="w-4 h-4 text-[#2d6a4f] rounded border-gray-300 focus:ring-[#2d6a4f]"/>
                    <label for="disposable" class="text-sm text-gray-700">Barang habis pakai (tidak bisa disewa kembali)</label>
                </div>
                <div class="md:col-span-2 flex gap-3 pt-2">
                    <button type="submit" name="save_produk" value="1"
                            class="bg-[#2d6a4f] text-white px-6 py-2.5 rounded-xl font-medium text-sm hover:bg-[#1b4332] transition-colors">
                        <?php echo $action === 'edit' ? 'Simpan Perubahan' : 'Tambah Produk'; ?>
                    </button>
                    <a href="produk.php" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2.5 rounded-xl font-medium text-sm transition-colors">Batal</a>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <!-- Product Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-4 md:px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                <h2 class="font-bold text-gray-800">Daftar Produk (<?php echo count($produk_list); ?>)</h2>
            </div>
            <div class="overflow-x-auto admin-table-scroll lg:overflow-visible p-4 lg:p-0">
                <table class="admin-table w-full text-sm min-w-0 lg:min-w-[800px]">
                    <thead>
                        <tr class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100">
                            <th class="text-left px-4 md:px-5 py-3">Foto</th>
                            <th class="text-left px-4 md:px-5 py-3">Nama Barang</th>
                            <th class="text-left px-4 md:px-5 py-3">Kategori</th>
                            <th class="text-left px-4 md:px-5 py-3">Harga Sewa</th>
                            <th class="text-left px-4 md:px-5 py-3">Harga Beli</th>
                            <th class="text-left px-4 md:px-5 py-3">Stok</th>
                            <th class="text-left px-4 md:px-5 py-3">Disposable</th>
                            <th class="px-4 md:px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 lg:divide-y">
                        <?php foreach ($produk_list as $p):
                            $img = !empty($p['gambar'])
                                ? (str_starts_with($p['gambar'], 'http') ? $p['gambar'] : '../'.$p['gambar'])
                                : 'https://placehold.co/48x48/e8f5e9/2d6a4f?text=P';
                        ?>
                        <tr class="hover:bg-gray-50/40 transition-colors">
                            <td class="px-4 md:px-5 py-3" data-label="Foto">
                                <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($p['nama_barang']); ?>"
                                     onerror="this.src='https://placehold.co/48x48/e8f5e9/2d6a4f?text=P'"
                                     class="w-12 h-12 rounded-lg object-cover bg-gray-100 ml-auto lg:ml-0"/>
                            </td>
                            <td class="px-4 md:px-5 py-3 font-semibold text-gray-800" data-label="Nama"><?php echo htmlspecialchars($p['nama_barang']); ?></td>
                            <td class="px-4 md:px-5 py-3 text-gray-500" data-label="Kategori"><?php echo htmlspecialchars($p['kategori']); ?></td>
                            <td class="px-4 md:px-5 py-3 text-gray-700" data-label="Harga Sewa">
                                <?php echo $p['harga_sewa'] > 0 ? 'Rp '.number_format($p['harga_sewa'],0,',','.') : '<span class="text-gray-400">—</span>'; ?>
                            </td>
                            <td class="px-4 md:px-5 py-3 text-gray-700" data-label="Harga Beli">
                                <?php echo $p['harga_beli'] > 0 ? 'Rp '.number_format($p['harga_beli'],0,',','.') : '<span class="text-gray-400">—</span>'; ?>
                            </td>
                            <td class="px-4 md:px-5 py-3" data-label="Stok">
                                <span class="<?php echo $p['stok'] < 3 ? 'text-red-600 font-semibold' : 'text-gray-700'; ?>">
                                    <?php echo $p['stok']; ?>
                                </span>
                            </td>
                            <td class="px-4 md:px-5 py-3" data-label="Disposable">
                                <?php if ($p['is_disposable']): ?>
                                <span class="bg-orange-100 text-orange-700 text-xs px-2 py-1 rounded-full font-medium">Ya</span>
                                <?php else: ?>
                                <span class="text-gray-400 text-xs">Tidak</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 md:px-5 py-3 text-right" data-label="">
                                <div class="flex justify-end gap-2 flex-wrap">
                                    <a href="?action=edit&id=<?php echo $p['id_produk']; ?>"
                                       class="bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs px-3 py-1.5 rounded-lg transition-colors font-medium flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">edit</span> Edit
                                    </a>
                                    <form method="POST" onsubmit="return confirm('Hapus produk ini? Semua transaksi terkait tidak akan terhapus.')">
                                        <input type="hidden" name="id" value="<?php echo $p['id_produk']; ?>"/>
                                        <button type="submit" name="delete_produk" value="1"
                                                class="bg-red-50 hover:bg-red-100 text-red-700 text-xs px-3 py-1.5 rounded-lg transition-colors font-medium flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[14px]">delete</span> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($produk_list)): ?>
                        <tr class="admin-table-empty"><td colspan="8" class="text-center py-16 text-gray-400">
                            <span class="material-symbols-outlined text-4xl block mb-2">inventory_2</span>
                            Belum ada produk
                        </td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>
