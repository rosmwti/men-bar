<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="flex items-center justify-between mb-6">
    <div><h2 class="text-2xl font-bold text-gray-800">Permintaan Barang</h2><p class="text-gray-500 text-sm mt-1">Daftar permintaan barang staff</p></div>
    <?php if ($role === 'staff'): ?>
    <a href="/permintaan/create" class="px-4 py-2 bg-gradient-to-r from-primary to-primary-600 text-white rounded-xl text-sm font-medium hover:shadow-lg hover:shadow-primary/25 transition-all">+ Ajukan Permintaan</a>
    <?php endif; ?>
</div>
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-3 border-b border-gray-100 flex gap-2 flex-wrap">
        <button onclick="filterStatus('')" class="px-3 py-1.5 rounded-xl text-xs font-medium bg-primary text-white" id="btnAll">Semua</button>
        <button onclick="filterStatus('pending')" class="px-3 py-1.5 rounded-xl text-xs font-medium bg-gray-100 text-gray-600 hover:bg-yellow-100">Pending</button>
        <button onclick="filterStatus('diproses')" class="px-3 py-1.5 rounded-xl text-xs font-medium bg-gray-100 text-gray-600 hover:bg-blue-100">Diproses</button>
        <button onclick="filterStatus('disetujui')" class="px-3 py-1.5 rounded-xl text-xs font-medium bg-gray-100 text-gray-600 hover:bg-green-100">Disetujui</button>
        <button onclick="filterStatus('selesai')" class="px-3 py-1.5 rounded-xl text-xs font-medium bg-gray-100 text-gray-600 hover:bg-blue-100">Selesai</button>
        <button onclick="filterStatus('ditolak')" class="px-3 py-1.5 rounded-xl text-xs font-medium bg-gray-100 text-gray-600 hover:bg-red-100">Ditolak</button>
    </div>
    <div class="p-4 border-b border-gray-100"><input type="text" id="searchInput" placeholder="Cari no. permintaan/staff..." class="w-full px-4 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-primary" oninput="loadData()"></div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="bg-gray-50 text-left text-gray-500"><th class="p-3 font-medium">No. Permintaan</th><th class="p-3 font-medium">Tanggal</th><th class="p-3 font-medium">Staff</th><th class="p-3 font-medium">Status</th><th class="p-3 font-medium">Catatan</th><th class="p-3 font-medium">Aksi</th></tr></thead>
            <tbody id="permintaanTable"><tr><td colspan="6" class="text-center text-gray-400 py-8">Memuat data...</td></tr></tbody>
        </table>
    </div>
    <div id="pagination" class="flex items-center justify-between p-4 border-t border-gray-100"></div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
let currentPage=1,perPage=10,totalItems=0,currentFilter='';
async function loadData(page=1){currentPage=page;const search=document.getElementById('searchInput').value;
const params=new URLSearchParams({page,per_page:perPage});if(search)params.set('search',search);if(currentFilter)params.set('status',currentFilter);
const r=await apiFetch('/api/v1/permintaan?'+params);totalItems=r.pagination.totalItems;
const t=document.getElementById('permintaanTable');t.innerHTML='';
if(r.data.length===0){t.innerHTML='<tr><td colspan="6" class="text-center text-gray-400 py-8">Tidak ada data</td></tr>'}else{r.data.forEach(d=>{t.innerHTML+=`<tr class="border-t border-gray-50 hover:bg-gray-50 transition-colors"><td class="p-3 font-mono text-xs font-medium">${d.no_permintaan}</td><td class="p-3 text-sm">${formatDate(d.tanggal_permintaan)}</td><td class="p-3">${d.nama_staff||'-'}</td><td class="p-3">${getBadge(d.status)}</td><td class="p-3 text-xs text-gray-500 max-w-[150px] truncate">${d.catatan||'-'}</td><td class="p-3"><a href="/permintaan/${d.id_permintaan}" class="text-primary hover:underline text-xs font-medium">Detail</a></td></tr>`})}
renderPagination()}
function renderPagination(){const tp=Math.ceil(totalItems/perPage);const s=(currentPage-1)*perPage+1;const e=Math.min(currentPage*perPage,totalItems);let h=`<span class="text-sm text-gray-500">${totalItems>0?s:0}-${e} dari ${totalItems}</span>`;if(tp>1){h+='<div class="flex gap-1">';for(let i=1;i<=tp;i++){h+=`<button onclick="loadData(${i})" class="px-3 py-1 rounded-lg text-xs ${i===currentPage?'bg-primary text-white':'border border-gray-300 hover:bg-gray-50'}">${i}</button>`}h+='</div>'}document.getElementById('pagination').innerHTML=h}
function filterStatus(s){currentFilter=s;loadData(1)}
loadData();
</script>
<?= $this->endSection() ?>
