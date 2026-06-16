<?php
// _nav.php — shared responsive sidebar. Expects $current_page to highlight active link.
$nav_items = [
    ['href' => 'index.php',      'icon' => 'dashboard',       'label' => 'Dashboard'],
    ['href' => 'transaksi.php',  'icon' => 'receipt_long',    'label' => 'Transaksi'],
    ['href' => 'produk.php',     'icon' => 'inventory_2',     'label' => 'Produk'],
    ['href' => 'users.php',      'icon' => 'group',           'label' => 'Pengguna'],
];
$current_page = $current_page ?? basename($_SERVER['PHP_SELF']);
?>
<style>
    @media (max-width: 1023px) {
        .admin-table thead { display: none; }
        .admin-table tbody { display: block; }
        .admin-table tbody tr {
            display: block;
            margin-bottom: 0.75rem;
            border: 1px solid #f3f4f6;
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            background: #fff;
        }
        .admin-table tbody tr:hover { background: #fafafa; }
        .admin-table tbody td {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
            padding: 0.375rem 0;
            border: none;
            text-align: right;
        }
        .admin-table tbody td::before {
            content: attr(data-label);
            font-weight: 600;
            font-size: 0.6875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #6b7280;
            text-align: left;
            flex-shrink: 0;
        }
        .admin-table tbody td[data-label=""]::before,
        .admin-table tbody td:not([data-label])::before { display: none; }
        .admin-table tbody td[data-label=""] {
            justify-content: flex-end;
            padding-top: 0.5rem;
        }
        .admin-table .admin-table-empty td { display: block; text-align: center; }
        .admin-table .admin-table-empty td::before { display: none; }
    }
    .admin-table-scroll {
        -webkit-overflow-scrolling: touch;
    }
    @media (min-width: 1024px) {
        .admin-table-scroll { overflow: visible; }
    }
</style>

<!-- Mobile overlay -->
<div id="sidebar-overlay"
     class="fixed inset-0 bg-black/50 z-40 lg:hidden opacity-0 pointer-events-none transition-opacity duration-300"
     aria-hidden="true"></div>

<!-- Mobile top bar -->
<header class="lg:hidden fixed top-0 left-0 right-0 h-14 bg-white border-b border-gray-200 z-30 flex items-center px-4 gap-3 shadow-sm">
    <button type="button" id="sidebar-open"
            class="w-10 h-10 flex items-center justify-center rounded-lg text-gray-700 hover:bg-gray-100 transition-colors"
            aria-label="Buka menu">
        <span class="material-symbols-outlined">menu</span>
    </button>
    <div class="flex items-center gap-2 min-w-0">
        <span class="material-symbols-outlined text-[#2d6a4f] text-2xl flex-shrink-0" style="font-variation-settings:'FILL' 1;">landscape</span>
        <span class="font-bold text-sm text-gray-800 truncate">Alaska Outdoor Admin</span>
    </div>
</header>

<!-- Sidebar -->
<aside id="admin-sidebar"
       class="fixed inset-y-0 left-0 w-64 max-w-[85vw] bg-[#1b2f1b] text-white flex flex-col z-50 shadow-xl
              -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
    <!-- Brand -->
    <div class="flex items-center justify-between px-6 py-5 border-b border-white/10">
        <a href="index.php" class="flex items-center gap-3 hover:opacity-90 transition-opacity min-w-0">
            <span class="material-symbols-outlined text-3xl text-[#6fcf97] flex-shrink-0" style="font-variation-settings:'FILL' 1;">landscape</span>
            <div class="min-w-0">
                <div class="font-bold text-sm tracking-wider uppercase text-white truncate">Alaska Outdoor</div>
                <div class="text-[10px] text-white/40 uppercase tracking-widest">Admin Panel</div>
            </div>
        </a>
        <button type="button" id="sidebar-close"
                class="lg:hidden w-8 h-8 flex items-center justify-center rounded-lg text-white/60 hover:text-white hover:bg-white/10 transition-colors flex-shrink-0"
                aria-label="Tutup menu">
            <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
    </div>
    <!-- Nav Links -->
    <nav class="flex-1 py-6 px-3 space-y-1 overflow-y-auto">
        <?php foreach ($nav_items as $item):
            $active = ($current_page === $item['href']);
        ?>
        <a href="<?php echo $item['href']; ?>"
           class="admin-nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all
                  <?php echo $active
                    ? 'bg-[#2d6a4f] text-white shadow-md'
                    : 'text-white/60 hover:bg-white/8 hover:text-white'; ?>">
            <span class="material-symbols-outlined text-[20px]"><?php echo $item['icon']; ?></span>
            <?php echo $item['label']; ?>
        </a>
        <?php endforeach; ?>
    </nav>
    <!-- User info + logout -->
    <div class="border-t border-white/10 p-4">
        <div class="flex items-center gap-3 mb-3 px-2">
            <div class="w-8 h-8 rounded-full bg-[#2d6a4f] flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-[16px] text-white">person</span>
            </div>
            <div class="min-w-0">
                <div class="text-xs font-semibold text-white truncate"><?php echo htmlspecialchars($admin_nama); ?></div>
                <div class="text-[10px] text-white/40">Administrator</div>
            </div>
        </div>
        <a href="../user/logout.php"
           class="flex items-center gap-2 px-4 py-2 rounded-lg text-xs text-white/60 hover:text-red-400 hover:bg-red-900/20 transition-colors">
            <span class="material-symbols-outlined text-[16px]">logout</span> Keluar
        </a>
    </div>
</aside>

<script>
(function () {
    const sidebar  = document.getElementById('admin-sidebar');
    const overlay  = document.getElementById('sidebar-overlay');
    const openBtn  = document.getElementById('sidebar-open');
    const closeBtn = document.getElementById('sidebar-close');

    function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('opacity-0', 'pointer-events-none');
        overlay.classList.add('opacity-100');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('opacity-0', 'pointer-events-none');
        overlay.classList.remove('opacity-100');
        document.body.style.overflow = '';
    }

    openBtn?.addEventListener('click', openSidebar);
    closeBtn?.addEventListener('click', closeSidebar);
    overlay?.addEventListener('click', closeSidebar);

    document.querySelectorAll('.admin-nav-link').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 1024) closeSidebar();
        });
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) closeSidebar();
    });
})();
</script>
