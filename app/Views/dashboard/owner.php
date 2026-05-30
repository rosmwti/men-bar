<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Dashboard Owner</h2>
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
                <p class="text-gray-500 text-sm">Total Laporan</p>
                <p class="text-3xl font-bold text-blue-600 mt-1">-</p>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Monitoring Expired</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="text-left text-gray-500 border-b"><th class="pb-2">Barang</th><th class="pb-2">Batch</th><th class="pb-2">Expired</th><th class="pb-2">Sisa</th></tr></thead>
                <tbody id="expiringTable"><tr><td colspan="4" class="text-center text-gray-400 py-4">Memuat data...</td></tr></tbody>
            </table>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-800">Laporan</h3>
            <a href="/laporan" class="text-sm text-primary hover:underline">Lihat Semua</a>
        </div>
        <div class="space-y-3">
            <a href="/laporan/stok" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors border border-gray-100">
                <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center"><svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg></div>
                <div><p class="font-medium text-sm text-gray-800">Laporan Stok</p><p class="text-xs text-gray-500">Rekap stok per barang</p></div>
            </a>
            <a href="/laporan/batch" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors border border-gray-100">
                <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center"><svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg></div>
                <div><p class="font-medium text-sm text-gray-800">Laporan Batch</p><p class="text-xs text-gray-500">Detail batch barang</p></div>
            </a>
            <a href="/laporan/mutasi" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors border border-gray-100">
                <div class="w-10 h-10 bg-yellow-50 rounded-lg flex items-center justify-center"><svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg></div>
                <div><p class="font-medium text-sm text-gray-800">Laporan Mutasi</p><p class="text-xs text-gray-500">Mutasi barang masuk/keluar</p></div>
            </a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
async function loadDashboard() {
    try {
        const [barang, batches] = await Promise.all([
            apiFetch('/api/v1/barang'),
            apiFetch('/api/v1/stok_batch'),
        ]);
        document.getElementById('totalBarang').textContent = barang.data.length;
        let totalStok = 0, expiredCount = 0;
        batches.data.forEach(b => { if (b.status_batch !== 'habis' && b.status_batch !== 'expired') totalStok += parseInt(b.qty_sisa || 0); if (b.status_batch === 'expired') expiredCount++; });
        document.getElementById('totalStok').textContent = totalStok;
        document.getElementById('totalExpired').textContent = expiredCount;

        const today = new Date();
        const expiringTbody = document.getElementById('expiringTable');
        expiringTbody.innerHTML = '';
        const soon = batches.data.filter(b => { if (b.status_batch === 'habis' || b.status_batch === 'expired') return false; const exp = new Date(b.tanggal_expired); const diff = (exp - today) / (1000 * 60 * 60 * 24); return diff <= 30 && diff >= 0; }).sort((a, b) => new Date(a.tanggal_expired) - new Date(b.tanggal_expired)).slice(0, 10);
        if (soon.length === 0) { expiringTbody.innerHTML = '<tr><td colspan="4" class="text-center text-gray-400 py-4">Tidak ada batch mendekati expired</td></tr>'; return; }
        soon.forEach(b => { const tr = document.createElement('tr'); tr.className = 'border-t border-gray-50'; const exp = new Date(b.tanggal_expired); const diff = Math.ceil((exp - today) / (1000 * 60 * 60 * 24)); tr.innerHTML = `<td class="py-2 font-medium">${b.nama_barang}</td><td class="py-2 text-xs font-mono">${b.no_batch}</td><td class="py-2 ${diff <= 7 ? 'text-red-600 font-semibold' : 'text-yellow-600'}">${formatDate(b.tanggal_expired)} (${diff}h)</td><td class="py-2">${b.qty_sisa}</td>`; expiringTbody.appendChild(tr); });
    } catch (e) { console.error(e); }
}
loadDashboard();
</script>
<?= $this->endSection() ?>
