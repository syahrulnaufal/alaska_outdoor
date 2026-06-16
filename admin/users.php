<?php
session_start();
require_once '_guard.php';

$msg = ''; $msg_type = '';

// ── Handle Edit Role ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_role'])) {
    $id_user = (int) ($_POST['id_user'] ?? 0);
    $role    = in_array($_POST['role'] ?? '', ['admin','pelanggan']) ? $_POST['role'] : 'pelanggan';
    // Jangan hapus role diri sendiri
    if ($id_user === (int) $_SESSION['user_id'] && $role !== 'admin') {
        $msg = "Anda tidak bisa mengubah role akun Anda sendiri."; $msg_type = 'error';
    } else {
        try {
            $conn->prepare("UPDATE users SET role=? WHERE id_user=?")->execute([$role, $id_user]);
            $msg = "Role user berhasil diperbarui."; $msg_type = 'success';
        } catch (PDOException $e) {
            $msg = $e->getMessage(); $msg_type = 'error';
        }
    }
}

// ── Handle Add User ───────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $nama        = trim($_POST['nama_lengkap'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $whatsapp    = trim($_POST['whatsapp'] ?? '');
    $role        = in_array($_POST['role'] ?? '', ['admin','pelanggan']) ? $_POST['role'] : 'pelanggan';
    $password    = trim($_POST['password'] ?? '');
    
    if (empty($password)) {
        $msg = "Password wajib diisi untuk pengguna baru."; $msg_type = 'error';
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $conn->prepare("INSERT INTO users (nama_lengkap, email, whatsapp, role, password) VALUES (?, ?, ?, ?, ?)")
                 ->execute([$nama, $email, $whatsapp, $role, $hash]);
            $msg = "Pengguna baru berhasil ditambahkan."; $msg_type = 'success';
            header("Location: users.php?msg=".urlencode($msg)."&type=success"); exit();
        } catch (PDOException $e) {
            $msg = $e->getMessage(); $msg_type = 'error';
        }
    }
}

// ── Handle Edit User ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_user'])) {
    $id_user     = (int) ($_POST['id_user'] ?? 0);
    $nama        = trim($_POST['nama_lengkap'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $whatsapp    = trim($_POST['whatsapp'] ?? '');
    $role        = in_array($_POST['role'] ?? '', ['admin','pelanggan']) ? $_POST['role'] : 'pelanggan';
    $new_pass    = trim($_POST['password'] ?? '');

    try {
        if ($new_pass) {
            $hash = password_hash($new_pass, PASSWORD_DEFAULT);
            $conn->prepare("UPDATE users SET nama_lengkap=?, email=?, whatsapp=?, role=?, password=? WHERE id_user=?")
                 ->execute([$nama, $email, $whatsapp, $role, $hash, $id_user]);
        } else {
            $conn->prepare("UPDATE users SET nama_lengkap=?, email=?, whatsapp=?, role=? WHERE id_user=?")
                 ->execute([$nama, $email, $whatsapp, $role, $id_user]);
        }
        $msg = "Data user berhasil diperbarui."; $msg_type = 'success';
        header("Location: users.php?msg=".urlencode($msg)."&type=success"); exit();
    } catch (PDOException $e) {
        $msg = $e->getMessage(); $msg_type = 'error';
    }
}

// ── Handle Delete ─────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    $id_user = (int) ($_POST['id_user'] ?? 0);
    if ($id_user === (int) $_SESSION['user_id']) {
        $msg = "Anda tidak bisa menghapus akun Anda sendiri."; $msg_type = 'error';
    } else {
        try {
            $conn->prepare("DELETE FROM users WHERE id_user=?")->execute([$id_user]);
            header("Location: users.php?msg=".urlencode("User berhasil dihapus.")."&type=success"); exit();
        } catch (PDOException $e) {
            $msg = $e->getMessage(); $msg_type = 'error';
        }
    }
}

if (isset($_GET['msg'])) { $msg = $_GET['msg']; $msg_type = $_GET['type'] ?? 'success'; }

// ── Fetch for edit ────────────────────────────────────────────────────────────
$edit_user = null;
$action = $_GET['action'] ?? 'list';
if ($action === 'edit' && isset($_GET['id'])) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id_user=?");
    $stmt->execute([(int)$_GET['id']]);
    $edit_user = $stmt->fetch();
    if (!$edit_user) $action = 'list';
}

// ── Fetch all users with tx count ─────────────────────────────────────────────
$search = trim($_GET['q'] ?? '');
$where  = $search ? "WHERE u.nama_lengkap LIKE ? OR u.email LIKE ?" : '';
$params = $search ? ["%$search%", "%$search%"] : [];
$stmt   = $conn->prepare("
    SELECT u.*, COUNT(t.id_transaksi) as total_transaksi
    FROM users u
    LEFT JOIN transaksi t ON u.id_user = t.id_user
    $where
    GROUP BY u.id_user
    ORDER BY u.id_user DESC
");
$stmt->execute($params);
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Pengguna — Alaska Outdoor Admin</title>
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

<?php $current_page = 'users.php'; include '_nav.php'; ?>

<div class="min-h-screen flex flex-col pt-14 lg:pt-0 lg:ml-64">
    <!-- Topbar -->
    <header class="bg-white border-b border-gray-200 px-4 md:px-8 py-4 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 lg:sticky top-14 lg:top-0 z-10 shadow-sm">
        <div>
            <h1 class="text-lg md:text-xl font-bold text-gray-800">Manajemen Pengguna</h1>
            <p class="text-xs text-gray-500">Kelola data dan role pengguna</p>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full sm:w-auto">
            <form method="GET" class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>"
                       placeholder="Cari nama atau email..."
                       class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#2d6a4f] focus:border-transparent outline-none w-full sm:w-52"/>
                <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm whitespace-nowrap">Cari</button>
            </form>
            <a href="?action=add" class="bg-[#2d6a4f] text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-[#1b4332] transition-colors flex items-center justify-center gap-1 whitespace-nowrap">
                <span class="material-symbols-outlined text-[18px]">add</span> Tambah Pengguna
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
        <?php if ($action === 'add' || ($action === 'edit' && $edit_user)): ?>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="font-bold text-gray-800 text-lg mb-5 flex items-center gap-2">
                <span class="material-symbols-outlined text-[#2d6a4f]"><?php echo $action === 'edit' ? 'edit' : 'add_box'; ?></span>
                <?php echo $action === 'edit' ? 'Edit Pengguna: '.htmlspecialchars($edit_user['nama_lengkap']) : 'Tambah Pengguna Baru'; ?>
            </h2>
            <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <?php if ($action === 'edit'): ?>
                <input type="hidden" name="id_user" value="<?php echo $edit_user['id_user']; ?>"/>
                <?php endif; ?>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="<?php echo htmlspecialchars($edit_user['nama_lengkap'] ?? ''); ?>" required
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-[#2d6a4f] outline-none"/>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($edit_user['email'] ?? ''); ?>" required
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-[#2d6a4f] outline-none"/>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. WhatsApp</label>
                    <input type="text" name="whatsapp" value="<?php echo htmlspecialchars($edit_user['whatsapp'] ?? ''); ?>"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-[#2d6a4f] outline-none"/>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                    <select name="role" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-[#2d6a4f] outline-none bg-white">
                        <option value="pelanggan" <?php echo ($edit_user['role'] ?? '') === 'pelanggan' ? 'selected' : ''; ?>>Pelanggan</option>
                        <option value="admin" <?php echo ($edit_user['role'] ?? '') === 'admin' ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Password <?php echo $action === 'edit' ? 'Baru <span class="text-gray-400">(kosongkan jika tidak ingin mengubah)</span>' : ''; ?>
                    </label>
                    <input type="password" name="password" placeholder="••••••••" <?php echo $action === 'add' ? 'required' : ''; ?>
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-[#2d6a4f] outline-none"/>
                </div>
                <div class="md:col-span-2 flex gap-3 pt-2">
                    <?php if ($action === 'edit'): ?>
                    <button type="submit" name="save_user" value="1"
                            class="bg-[#2d6a4f] text-white px-6 py-2.5 rounded-xl font-medium text-sm hover:bg-[#1b4332] transition-colors">
                        Simpan Perubahan
                    </button>
                    <?php else: ?>
                    <button type="submit" name="add_user" value="1"
                            class="bg-[#2d6a4f] text-white px-6 py-2.5 rounded-xl font-medium text-sm hover:bg-[#1b4332] transition-colors">
                        Tambah Pengguna
                    </button>
                    <?php endif; ?>
                    <a href="users.php" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2.5 rounded-xl font-medium text-sm transition-colors">Batal</a>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <!-- Users Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-4 md:px-6 py-4 border-b border-gray-100">
                <h2 class="font-bold text-gray-800">Semua Pengguna (<?php echo count($users); ?>)</h2>
            </div>
            <div class="overflow-x-auto admin-table-scroll lg:overflow-visible p-4 lg:p-0">
                <table class="admin-table w-full text-sm min-w-0 lg:min-w-[700px]">
                    <thead>
                        <tr class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100">
                            <th class="text-left px-4 md:px-5 py-3">Pengguna</th>
                            <th class="text-left px-4 md:px-5 py-3">Email</th>
                            <th class="text-left px-4 md:px-5 py-3">WhatsApp</th>
                            <th class="text-left px-4 md:px-5 py-3">Role</th>
                            <th class="text-left px-4 md:px-5 py-3">Transaksi</th>
                            <th class="text-left px-4 md:px-5 py-3">Bergabung</th>
                            <th class="px-4 md:px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 lg:divide-y">
                        <?php foreach ($users as $u): $isSelf = ($u['id_user'] == $_SESSION['user_id']); ?>
                        <tr class="hover:bg-gray-50/40 transition-colors <?php echo $isSelf ? 'bg-green-50/30' : ''; ?>">
                            <td class="px-4 md:px-5 py-4" data-label="Pengguna">
                                <div class="flex items-center gap-3 justify-end lg:justify-start">
                                    <div class="w-9 h-9 rounded-full bg-[#2d6a4f]/10 flex items-center justify-center flex-shrink-0 text-[#2d6a4f] font-bold text-sm">
                                        <?php echo strtoupper(substr($u['nama_lengkap'], 0, 1)); ?>
                                    </div>
                                    <div class="text-right lg:text-left">
                                        <div class="font-semibold text-gray-800"><?php echo htmlspecialchars($u['nama_lengkap']); ?></div>
                                        <?php if ($isSelf): ?><div class="text-xs text-[#2d6a4f]">Akun Anda</div><?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 md:px-5 py-4 text-gray-600" data-label="Email"><?php echo htmlspecialchars($u['email']); ?></td>
                            <td class="px-4 md:px-5 py-4 text-gray-500" data-label="WhatsApp"><?php echo htmlspecialchars($u['whatsapp'] ?? '—'); ?></td>
                            <td class="px-4 md:px-5 py-4" data-label="Role">
                                <!-- Inline role toggle -->
                                <form method="POST" class="flex items-center gap-2 justify-end lg:justify-start">
                                    <input type="hidden" name="id_user" value="<?php echo $u['id_user']; ?>"/>
                                    <select name="role" onchange="this.form.submit()"
                                            class="text-xs border border-gray-200 rounded-lg px-2 py-1 focus:ring-1 focus:ring-[#2d6a4f] outline-none bg-white
                                                   <?php echo $u['role'] === 'admin' ? 'text-purple-700 border-purple-200 bg-purple-50' : 'text-gray-600'; ?>">
                                        <option value="pelanggan" <?php echo $u['role'] === 'pelanggan' ? 'selected' : ''; ?>>Pelanggan</option>
                                        <option value="admin" <?php echo $u['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                    </select>
                                    <input type="hidden" name="update_role" value="1"/>
                                </form>
                            </td>
                            <td class="px-4 md:px-5 py-4 text-center" data-label="Transaksi">
                                <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full font-medium">
                                    <?php echo $u['total_transaksi']; ?>
                                </span>
                            </td>
                            <td class="px-4 md:px-5 py-4 text-gray-500 text-xs" data-label="Bergabung">
                                <?php echo isset($u['created_at']) ? date('d M Y', strtotime($u['created_at'])) : '—'; ?>
                            </td>
                            <td class="px-4 md:px-5 py-4 text-right" data-label="">
                                <div class="flex justify-end gap-2 flex-wrap">
                                    <a href="?action=edit&id=<?php echo $u['id_user']; ?>"
                                       class="bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs px-3 py-1.5 rounded-lg transition-colors font-medium flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">edit</span> Edit
                                    </a>
                                    <?php if (!$isSelf): ?>
                                    <form method="POST" onsubmit="return confirm('Hapus user <?php echo htmlspecialchars($u['nama_lengkap']); ?>?')">
                                        <input type="hidden" name="id_user" value="<?php echo $u['id_user']; ?>"/>
                                        <button type="submit" name="delete_user" value="1"
                                                class="bg-red-50 hover:bg-red-100 text-red-700 text-xs px-3 py-1.5 rounded-lg transition-colors font-medium flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[14px]">delete</span> Hapus
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($users)): ?>
                        <tr class="admin-table-empty"><td colspan="7" class="text-center py-16 text-gray-400">
                            <span class="material-symbols-outlined text-4xl block mb-2">group</span>
                            Tidak ada pengguna ditemukan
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
