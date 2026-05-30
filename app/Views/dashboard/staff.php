<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Dashboard Staff</h2>
        <p class="text-gray-500 text-sm mt-1">Selamat datang, <?= $nama ?>!</p>
    </div>
    <div class="text-sm text-gray-500"><?= date('d F Y') ?></div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 card-hover">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Stok Tersedia</p>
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
                <p class="text-gray-500 text-sm">Permintaan Pending</p>
                <p class="text-3xl font-bold text-yellow-600 mt-1" id="totalPending">-</p>
            </div>
            <div class="w-12 h-12 bg-yellow-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 card-hover">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Permintaan Disetujui</p>
                <p class="text-3xl font-bold text-green-600 mt-1" id="totalDisetujui">-</p>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h3 class="font-semibold text-gray-800">Stok Tersedia</h3>
        <a href="/stok-batch" class="text-sm text-primary hover:underline">Lihat Semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="text-left text-gray-500 border-b"><th class="pb-2">Barang</th><th class="pb-2">Batch</th><th class="pb-2">Expired</th><th class="pb-2">Sisa</th></tr></thead>
            <tbody id="stokTable"><tr><td colspan="4" class="text-center text-gray-400 py-4">Memuat data...</td></tr></tbody>
        </table>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div class="flex items-center justify-between mb-4">
        <h3 class="font-semibold text-gray-800">Permintaan Saya</h3>
        <a href="/permintaan/create" class="px-4 py-2 bg-primary text-white rounded-lg text-xs font-medium hover:bg-primary-600 transition-all">+ Ajukan</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="text-left text-gray-500 border-b"><th class="pb-2">No. Permintaan</th><th class="pb-2">Tanggal</th><th class="pb-2">Status</th><th class="pb-2">Aksi</th></tr></thead>
            <tbody id="permintaanTable"><tr><td colspan="4" class="text-center text-gray-400 py-4">Memuat data...</td></tr></tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
async function loadDashboard() {
    try {
        const [batches, permintaan] = await Promise.all([
            apiFetch('/api/v1/stok_batch'),
            apiFetch('/api/v1/permintaan'),
        ]);
        let totalStok = 0;
        batches.data.forEach(b => { if (b.status_batch !== 'habis' && b.status_batch !== 'expired') totalStok += parseInt(b.qty_sisa || 0); });
        document.getElementById('totalStok').textContent = totalStok;

        const pending = permintaan.data.filter(p => p.status === 'pending').length;
        const disetujui = permintaan.data.filter(p => p.status === 'disetujui').length;
        document.getElementById('totalPending').textContent = pending;
        document.getElementById('totalDisetujui').textContent = disetujui;

        const stokTbody = document.getElementById('stokTable');
        stokTbody.innerHTML = '';
        batches.data.filter(b => b.status_batch !== 'habis' && b.status_batch !== 'expired').slice(0, 5).forEach(b => {
            const tr = document.createElement('tr');
            tr.className = 'border-t border-gray-50';
            tr.innerHTML = `<td class="py-2 font-medium">${b.nama_barang}</td><td class="py-2 text-xs font-mono">${b.no_batch}</td><td class="py-2 text-xs">${formatDate(b.tanggal_expired)}</td><td class="py-2 font-semibold">${b.qty_sisa}</td>`;
            stokTbody.appendChild(tr);
        });

        const pmTbody = document.getElementById('permintaanTable');
        pmTbody.innerHTML = '';
        if (permintaan.data.length === 0) { pmTbody.innerHTML = '<tr><td colspan="4" class="text-center text-gray-400 py-4">Belum ada permintaan</td></tr>'; return; }
        permintaan.data.slice(0, 5).forEach(p => {
            const tr = document.createElement('tr');
            tr.className = 'border-t border-gray-50';
            tr.innerHTML = `<td class="py-2 font-mono text-xs">${p.no_permintaan}</td><td class="py-2 text-sm">${formatDate(p.tanggal_permintaan)}</td><td class="py-2">${getBadge(p.status)}</td><td class="py-2"><a href="/permintaan/${p.id_permintaan}" class="text-primary hover:underline text-xs">Detail</a></td>`;
            pmTbody.appendChild(tr);
        });
    } catch (e) { console.error(e); }
}
loadDashboard();
</script>
<?= $this->endSection() ?>
