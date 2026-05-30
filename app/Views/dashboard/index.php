<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
        <p class="text-gray-500 text-sm mt-1">Selamat datang, <?= $nama ?>! Berikut ringkasan hari ini.</p>
    </div>
    <div class="text-sm text-gray-500"><?= date('d F Y') ?></div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 card-hover">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Barang</p>
                <p class="text-3xl font-bold text-gray-800 mt-1" id="totalBarang">-</p>
            </div>
            <div class="w-12 h-12 bg-primary-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 card-hover">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Stok</p>
                <p class="text-3xl font-bold text-gray-800 mt-1" id="totalStok">-</p>
            </div>
            <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 card-hover">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Expired Alert</p>
                <p class="text-3xl font-bold text-red-500 mt-1" id="totalExpired">-</p>
            </div>
            <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 card-hover">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Permintaan Pending</p>
                <p class="text-3xl font-bold text-yellow-600 mt-1" id="totalPending">-</p>
            </div>
            <div class="w-12 h-12 bg-yellow-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Stok Menipis</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="text-left text-gray-500 border-b"><th class="pb-2">Barang</th><th class="pb-2">Stok</th><th class="pb-2">Minimal</th><th class="pb-2">Status</th></tr></thead>
                <tbody id="lowStockTable"><tr><td colspan="4" class="text-center text-gray-400 py-4">Memuat data...</td></tr></tbody>
            </table>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Barang Hampir Expired</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="text-left text-gray-500 border-b"><th class="pb-2">Barang</th><th class="pb-2">Expired</th><th class="pb-2">Sisa</th><th class="pb-2">Status</th></tr></thead>
                <tbody id="expiringTable"><tr><td colspan="4" class="text-center text-gray-400 py-4">Memuat data...</td></tr></tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
async function loadDashboard() {
    try {
        const [barang, stok, permintaan] = await Promise.all([
            apiFetch('/api/v1/barang'),
            apiFetch('/api/v1/stok?per_page=100'),
            apiFetch('/api/v1/permintaan'),
        ]);

        document.getElementById('totalBarang').textContent = barang.data.length;

        let totalStok = 0;
        let expiredCount = 0;
        stok.data.forEach(s => {
            if (s.status_stok !== 'habis' && s.status_stok !== 'expired') totalStok += parseInt(s.qty_sisa || 0);
            if (s.status_stok === 'expired') expiredCount++;
        });
        document.getElementById('totalStok').textContent = totalStok;
        document.getElementById('totalExpired').textContent = expiredCount;

        const pending = permintaan.data.filter(p => p.status === 'pending').length;
        document.getElementById('totalPending').textContent = pending;

        const lowStockTbody = document.getElementById('lowStockTable');
        lowStockTbody.innerHTML = '';
        barang.data.forEach(b => {
            const stok_val = parseInt(b.total_stok || 0);
            if (stok_val <= (b.stok_minimum || 0)) {
                const tr = document.createElement('tr');
                tr.className = 'border-t border-gray-50';
                tr.innerHTML = `<td class="py-2 font-medium">${b.nama_barang}</td>
                    <td class="py-2 ${stok_val === 0 ? 'text-red-600 font-semibold' : 'text-yellow-600'}">${stok_val}</td>
                    <td class="py-2">${b.stok_minimum || 0}</td>
                    <td class="py-2">${getBadge(stok_val === 0 ? 'habis' : 'hampir_expired')}</td>`;
                lowStockTbody.appendChild(tr);
            }
        });
        if (lowStockTbody.children.length === 0) {
            lowStockTbody.innerHTML = '<tr><td colspan="4" class="text-center text-gray-400 py-4">Semua stok aman</td></tr>';
        }

        const expiringTbody = document.getElementById('expiringTable');
        expiringTbody.innerHTML = '';
        const today = new Date();
        const soon = stok.data.filter(s => {
            if (s.status_stok === 'habis' || s.status_stok === 'expired') return false;
            const exp = new Date(s.tanggal_expired);
            const diff = (exp - today) / (1000 * 60 * 60 * 24);
            return diff <= 30 && diff >= 0;
        }).sort((a, b) => new Date(a.tanggal_expired) - new Date(b.tanggal_expired)).slice(0, 10);

        soon.forEach(s => {
            const tr = document.createElement('tr');
            tr.className = 'border-t border-gray-50';
            const exp = new Date(s.tanggal_expired);
            const diff = Math.ceil((exp - today) / (1000 * 60 * 60 * 24));
            tr.innerHTML = `<td class="py-2 font-medium">${s.nama_barang}</td>
                <td class="py-2 ${diff <= 7 ? 'text-red-600 font-semibold' : 'text-yellow-600'}">${formatDate(s.tanggal_expired)} (${diff} hari)</td>
                <td class="py-2">${s.qty_sisa}</td>
                <td class="py-2">${getBadge(s.status_stok)}</td>`;
            expiringTbody.appendChild(tr);
        });
        if (expiringTbody.children.length === 0) {
            expiringTbody.innerHTML = '<tr><td colspan="4" class="text-center text-gray-400 py-4">Tidak ada barang mendekati expired</td></tr>';
        }
    } catch (e) { console.error(e); }
}
loadDashboard();
</script>
<?= $this->endSection() ?>
