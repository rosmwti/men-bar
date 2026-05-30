<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/assets/images/LOGO_SUTA.png" type="image/png">
    <title><?= $title ?? 'Management Barang' ?> - SUTA Inventory</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { poppins: ['Poppins', 'sans-serif'] },
                    colors: {
                        primary: { DEFAULT: '#007979', 50: '#e6f3f3', 100: '#b3dfdf', 200: '#80cccc', 300: '#4db8b8', 400: '#26a5a5', 500: '#007979', 600: '#006161', 700: '#004949', 800: '#003030', 900: '#001818' }
                    }
                }
            }
        }
    </script>
    <style>
        * { font-family: 'Poppins', sans-serif; }
        .sidebar-transition { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .fade-in { animation: fadeIn 0.3s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        .slide-in { animation: slideIn 0.3s ease-in-out; }
        @keyframes slideIn { from { opacity: 0; transform: translateX(-20px); } to { opacity: 1; transform: translateX(0); } }
        .nav-link { transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); }
        .nav-link:hover { background-color: #e6f3f3; transform: translateX(4px); }
        .nav-link.active { background: linear-gradient(135deg, #007979, #006161); color: white; box-shadow: 0 4px 12px rgba(0,121,121,0.3); }
        .card-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 12px 25px -8px rgba(0,121,121,0.15); }
        .scrollbar-thin::-webkit-scrollbar { width: 4px; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 4px; }
        .scrollbar-thin::-webkit-scrollbar-track { background: transparent; }
        @media (max-width: 768px) {
            .sidebar-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 40; }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Mobile overlay -->
    <div id="sidebarOverlay" class="sidebar-overlay hidden" onclick="toggleSidebar()"></div>

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside id="sidebar" class="w-64 bg-white border-r border-gray-200 flex flex-col sidebar-transition fixed md:relative z-50 h-full -translate-x-full md:translate-x-0">
            <div class="p-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <img src="/assets/images/LOGO_SUTA.png" alt="SUTA" class="w-10 h-10 rounded-lg object-contain shadow-sm">
                    <div>
                        <h1 class="font-bold text-gray-800 text-sm">SUTA Inventory</h1>
                        <p class="text-[10px] text-gray-400">Management Barang</p>
                    </div>
                </div>
            </div>

            <div class="p-3 border-b border-gray-100 bg-gray-50/80">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary to-primary-600 text-white flex items-center justify-center text-xs font-bold shadow-sm">
                        <?= strtoupper(substr($nama ?? 'U', 0, 1)) ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-800 text-xs truncate"><?= $nama ?? 'User' ?></p>
                        <p class="text-[10px] capitalize text-gray-400"><?= $role ?? '-' ?></p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto p-3 space-y-1 text-sm scrollbar-thin">
                <?php if ($role === 'purchase'): ?>
                <!-- PURCHASE ROLE -->
                <a href="/dashboard" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 <?= ($title === 'Dashboard') ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard</span>
                </a>

                <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider mt-4 mb-1 px-3">Master Data</p>
                <a href="/master/kategori" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 <?= ($title === 'Data Kategori') ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    <span>Kategori</span>
                </a>
                <a href="/master/satuan" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 <?= ($title === 'Data Satuan') ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    <span>Satuan</span>
                </a>
                <a href="/master/supplier" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 <?= ($title === 'Data Supplier') ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span>Supplier</span>
                </a>
                <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider mt-4 mb-1 px-3">Transaksi</p>
                <a href="/barang-masuk" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 <?= ($title === 'Barang Masuk' || $title === 'Tambah Barang Masuk' || $title === 'Detail Barang Masuk') ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    <span>Barang Masuk</span>
                </a>
                <a href="/permintaan" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 <?= ($title === 'Permintaan Barang' || $title === 'Detail Permintaan') ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    <span>Permintaan</span>
                </a>
                <a href="/stok-keluar" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 <?= ($title === 'Stok Keluar' || $title === 'Detail Stok Keluar') ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                    <span>Stok Keluar</span>
                </a>

                <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider mt-4 mb-1 px-3">Monitoring</p>
                <a href="/stok-tersedia" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 <?= ($title === 'Stok Tersedia') ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>Stok Tersedia</span>
                </a>
                <a href="/expired" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 <?= ($title === 'Monitoring Expired') ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Monitoring Expired</span>
                    <?php if (isset($unread_notif) && $unread_notif > 0): ?>
                    <span class="ml-auto bg-red-500 text-white text-[10px] rounded-full w-5 h-5 flex items-center justify-center font-bold"><?= $unread_notif ?></span>
                    <?php endif; ?>
                </a>

                <?php elseif ($role === 'staff'): ?>
                <!-- STAFF ROLE -->
                <a href="/dashboard-staff" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 <?= ($title === 'Dashboard Staff') ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard</span>
                </a>

                <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider mt-4 mb-1 px-3">Stok</p>
                <a href="/stok-tersedia" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 <?= ($title === 'Stok Tersedia') ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>Lihat Stok</span>
                </a>

                <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider mt-4 mb-1 px-3">Permintaan</p>
                <a href="/permintaan" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 <?= ($title === 'Permintaan Barang' || $title === 'Detail Permintaan') ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    <span>Permintaan Saya</span>
                </a>
                <a href="/permintaan/create" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 <?= ($title === 'Buat Permintaan') ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    <span>Ajukan Permintaan</span>
                </a>

                <?php elseif ($role === 'owner'): ?>
                <!-- OWNER ROLE -->
                <a href="/dashboard-owner" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 <?= ($title === 'Dashboard Owner') ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard</span>
                </a>

                <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider mt-4 mb-1 px-3">Monitoring</p>
                <a href="/stok-tersedia" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 <?= ($title === 'Stok Tersedia') ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>Stok Tersedia</span>
                </a>
                <a href="/expired" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 <?= ($title === 'Monitoring Expired') ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Monitoring Expired</span>
                    <?php if (isset($unread_notif) && $unread_notif > 0): ?>
                    <span class="ml-auto bg-red-500 text-white text-[10px] rounded-full w-5 h-5 flex items-center justify-center font-bold"><?= $unread_notif ?></span>
                    <?php endif; ?>
                </a>

                <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider mt-4 mb-1 px-3">Laporan</p>
                <a href="/laporan/masuk" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 <?= ($title === 'Laporan Barang Masuk') ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    <span>Laporan Masuk</span>
                </a>
                <a href="/laporan/keluar" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 <?= ($title === 'Laporan Barang Keluar') ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                    <span>Laporan Keluar</span>
                </a>
                <?php endif; ?>
            </nav>

            <div class="p-3 border-t border-gray-200">
                <a href="/logout" onclick="return confirmLogout(event)" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-red-600 hover:bg-red-50 transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Logout</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto bg-gray-50">
            <!-- Top bar for mobile -->
            <div class="md:hidden sticky top-0 z-30 bg-white border-b border-gray-200 px-4 py-3 flex items-center gap-3">
                <button onclick="toggleSidebar()" class="text-gray-600 hover:text-gray-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <img src="/assets/images/LOGO_SUTA.png" alt="SUTA" class="w-8 h-8 rounded object-contain">
                <span class="font-semibold text-gray-800 text-sm">SUTA Inventory</span>
            </div>

            <div class="p-4 md:p-6 fade-in">
                <?php if (session()->getFlashdata('success')): ?>
                <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm slide-in flex items-center gap-2">
                    <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <?= session()->getFlashdata('success') ?>
                </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm slide-in flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <?= session()->getFlashdata('error') ?>
                </div>
                <?php endif; ?>
                <?= $this->renderSection('content') ?>
            </div>
        </main>
    </div>

    <script>
        const token = '<?= session('token') ?>';
        const role = '<?= $role ?? '' ?>';

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        function confirmLogout(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Logout?',
                text: 'Anda akan keluar dari sistem.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#007979',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) window.location.href = '/logout';
            });
        }

        async function apiFetch(url, options = {}) {
            const headers = {
                'Authorization': 'Bearer ' + token,
                'Content-Type': 'application/json',
                ...options.headers,
            };
            const res = await fetch(url, { ...options, headers });
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || 'Request failed');
            return data;
        }

        function formatDate(dateStr) {
            if (!dateStr) return '-';
            const d = new Date(dateStr);
            return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
        }

        function getBadge(status) {
            const map = {
                'aktif': '<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700 font-medium">Aktif</span>',
                'nonaktif': '<span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600 font-medium">Nonaktif</span>',
                'hampir_expired': '<span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700 font-medium">Hampir Expired</span>',
                'expired': '<span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700 font-medium">Expired</span>',
                'habis': '<span class="px-2 py-1 text-xs rounded-full bg-gray-200 text-gray-600 font-medium">Habis</span>',
                'pending': '<span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700 font-medium">Pending</span>',
                'diproses': '<span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700 font-medium">Diproses</span>',
                'disetujui': '<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700 font-medium">Disetujui</span>',
                'ditolak': '<span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700 font-medium">Ditolak</span>',
                'selesai': '<span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700 font-medium">Selesai</span>',
            };
            return map[status] || `<span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600 font-medium">${status}</span>`;
        }

        function showSuccess(msg) {
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: msg, showConfirmButton: false, timer: 3000 });
        }

        function showError(msg) {
            Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: msg, showConfirmButton: false, timer: 3000 });
        }
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
