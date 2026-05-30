<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mb-6"><a href="/laporan" class="text-primary hover:underline text-sm">&larr; Kembali ke Laporan</a>
    <h2 class="text-2xl font-bold text-gray-800 mt-2">Laporan Mutasi Stok</h2>
</div>
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
    <div class="flex gap-4 flex-wrap items-end">
        <div class="flex-1"><input type="text" id="searchInput" placeholder="Cari no. transaksi/nama barang..."
                class="w-full px-4 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-primary"
                oninput="loadData()"></div>
        <div><label class="block text-[10px] font-medium text-gray-500 mb-1">Dari Tanggal</label><input type="date"
                id="startDate" value="<?= date('Y-m-d', strtotime('-30 days')) ?>"
                class="px-3 py-2 border border-gray-300 rounded-xl text-sm" onchange="loadData()"></div>
        <div><label class="block text-[10px] font-medium text-gray-500 mb-1">Sampai Tanggal</label><input type="date"
                id="endDate" value="<?= date('Y-m-d') ?>" class="px-3 py-2 border border-gray-300 rounded-xl text-sm"
                onchange="loadData()"></div>
        <button onclick="loadData()"
            class="px-4 py-2 bg-gradient-to-r from-primary to-primary-600 text-white rounded-xl text-sm font-medium hover:shadow-lg transition-all">Tampilkan</button>
        <button onclick="printTable()"
            class="px-4 py-2 bg-gray-600 text-white rounded-xl text-sm font-medium hover:bg-gray-700 transition-all">Cetak</button>
    </div>
</div>
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" id="printArea">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-left text-gray-500">
                    <th class="p-3 font-medium">Tanggal</th>
                    <th class="p-3 font-medium">Tipe</th>
                    <th class="p-3 font-medium">No. Transaksi</th>
                    <th class="p-3 font-medium">Barang</th>
                    <th class="p-3 font-medium">Qty</th>
                    <th class="p-3 font-medium">Relasi</th>
                </tr>
            </thead>
            <tbody id="mutasiTable">
                <tr>
                    <td colspan="6" class="text-center text-gray-400 py-8">Memuat data...</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div id="pagination" class="flex items-center justify-between p-4 border-t border-gray-100"></div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
    let currentPage = 1, perPage = 10, totalItems = 0;
    async function loadData(page = 1) {
        currentPage = page; const search = document.getElementById('searchInput').value;
        const params = new URLSearchParams({ page, per_page: perPage, start_date: document.getElementById('startDate').value, end_date: document.getElementById('endDate').value }); if (search) params.set('search', search);
        try {
            const r = await apiFetch('/api/v1/laporan/mutasi?' + params); totalItems = r.pagination.totalItems;
            const t = document.getElementById('mutasiTable'); t.innerHTML = '';
            if (r.data.length === 0) { t.innerHTML = '<tr><td colspan="6" class="text-center text-gray-400 py-8">Tidak ada data mutasi</td></tr>' } else {
                r.data.forEach(d => {
                    const tipe = d.tipe === 'MASUK' ? '<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700 font-medium">MASUK</span>' : '<span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700 font-medium">KELUAR</span>';
                    t.innerHTML += `<tr class="border-t border-gray-50 hover:bg-gray-50"><td class="p-3 text-xs">${formatDate(d.tanggal)}</td><td class="p-3">${tipe}</td><td class="p-3 font-mono text-xs">${d.no_transaksi}</td><td class="p-3">${d.nama_barang}</td><td class="p-3 font-semibold ${d.tipe === 'MASUK' ? 'text-green-600' : 'text-red-600'}">${d.tipe === 'MASUK' ? '+' : '-'}${d.qty}</td><td class="p-3 text-xs">${d.relasi || '-'}</td></tr>`
                })
            }
            renderPagination()
        } catch (e) { console.error(e) }
    }
    function renderPagination() { const tp = Math.ceil(totalItems / perPage); const s = (currentPage - 1) * perPage + 1; const e = Math.min(currentPage * perPage, totalItems); let h = `<span class="text-sm text-gray-500">${totalItems > 0 ? s : 0}-${e} dari ${totalItems}</span>`; if (tp > 1) { h += '<div class="flex gap-1">'; for (let i = 1; i <= tp; i++) { h += `<button onclick="loadData(${i})" class="px-3 py-1 rounded-lg text-xs ${i === currentPage ? 'bg-primary text-white' : 'border border-gray-300 hover:bg-gray-50'}">${i}</button>` } h += '</div>' } document.getElementById('pagination').innerHTML = h }
    function printTable() { const w = window.open('', '_blank'); w.document.write('<html><head><title>Laporan Mutasi Stok</title><style>table{border-collapse:collapse;width:100%}th,td{border:1px solid #ddd;padding:8px;text-align:left}th{background:#007979;color:white}</style></head><body><h2>Laporan Mutasi Stok</h2><p>' + document.getElementById('startDate').value + ' s/d ' + document.getElementById('endDate').value + '</p>' + document.getElementById('printArea').innerHTML + '</body></html>'); w.document.close(); w.print() }
    loadData();
</script>
<?= $this->endSection() ?>