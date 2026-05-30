<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mb-6"><h2 class="text-2xl font-bold text-gray-800">Stok Keluar</h2><p class="text-gray-500 text-sm mt-1">Riwayat transaksi stok keluar (FIFO)</p></div>
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-4 border-b border-gray-100 flex flex-col sm:flex-row gap-3">
        <input type="text" id="searchInput" placeholder="Cari no. transaksi/permintaan..." class="flex-1 px-4 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-primary" oninput="loadData()">
        <input type="date" id="filterTglAwal" class="px-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none" onchange="loadData()">
        <input type="date" id="filterTglAkhir" class="px-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none" onchange="loadData()">
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="bg-gray-50 text-left text-gray-500"><th class="p-3 font-medium">No. Transaksi</th><th class="p-3 font-medium">Tanggal</th><th class="p-3 font-medium">No. Permintaan</th><th class="p-3 font-medium">Diproses Oleh</th><th class="p-3 font-medium">Keterangan</th><th class="p-3 font-medium">Aksi</th></tr></thead>
            <tbody id="skTable"><tr><td colspan="6" class="text-center text-gray-400 py-8">Memuat data...</td></tr></tbody>
        </table>
    </div>
    <div id="pagination" class="flex items-center justify-between p-4 border-t border-gray-100"></div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
let currentPage=1,perPage=10,totalItems=0;
async function loadData(page=1){currentPage=page;const search=document.getElementById('searchInput').value;const tglAwal=document.getElementById('filterTglAwal').value;const tglAkhir=document.getElementById('filterTglAkhir').value;
const params=new URLSearchParams({page,per_page:perPage});if(search)params.set('search',search);if(tglAwal)params.set('tanggal_awal',tglAwal);if(tglAkhir)params.set('tanggal_akhir',tglAkhir);
const r=await apiFetch('/api/v1/stok_keluar?'+params);totalItems=r.pagination.totalItems;
const t=document.getElementById('skTable');t.innerHTML='';
if(r.data.length===0){t.innerHTML='<tr><td colspan="6" class="text-center text-gray-400 py-8">Tidak ada data</td></tr>'}else{r.data.forEach(d=>{t.innerHTML+=`<tr class="border-t border-gray-50 hover:bg-gray-50 transition-colors"><td class="p-3 font-mono text-xs font-medium">${d.no_transaksi_keluar}</td><td class="p-3 text-sm">${formatDate(d.tanggal_keluar)}</td><td class="p-3 font-mono text-xs">${d.no_permintaan||'-'}</td><td class="p-3 text-xs">${d.nama_purchase||'-'}</td><td class="p-3 text-xs text-gray-500">${d.keterangan||'-'}</td><td class="p-3"><a href="/stok-keluar/${d.id_stok_keluar}" class="text-primary hover:underline text-xs font-medium">Detail</a></td></tr>`})}
renderPagination()}
function renderPagination(){const tp=Math.ceil(totalItems/perPage);const s=(currentPage-1)*perPage+1;const e=Math.min(currentPage*perPage,totalItems);let h=`<span class="text-sm text-gray-500">${totalItems>0?s:0}-${e} dari ${totalItems}</span>`;if(tp>1){h+='<div class="flex gap-1">';for(let i=1;i<=tp;i++){h+=`<button onclick="loadData(${i})" class="px-3 py-1 rounded-lg text-xs ${i===currentPage?'bg-primary text-white':'border border-gray-300 hover:bg-gray-50'}">${i}</button>`}h+='</div>'}document.getElementById('pagination').innerHTML=h}
loadData();
</script>
<?= $this->endSection() ?>
