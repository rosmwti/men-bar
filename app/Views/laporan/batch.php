<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mb-6"><a href="/laporan" class="text-primary hover:underline text-sm">&larr; Kembali ke Laporan</a><h2 class="text-2xl font-bold text-gray-800 mt-2">Laporan Detail Batch</h2></div>
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
    <div class="flex gap-4 flex-wrap items-end">
        <div class="flex-1"><input type="text" id="searchInput" placeholder="Cari batch/nama barang..." class="w-full px-4 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-primary" oninput="loadData()"></div>
        <div><label class="block text-[10px] font-medium text-gray-500 mb-1">Barang</label><select id="filterBarang" class="px-3 py-2 border border-gray-300 rounded-xl text-sm" onchange="loadData()"><option value="">Semua</option></select></div>
        <div><label class="block text-[10px] font-medium text-gray-500 mb-1">Status</label><select id="filterStatus" class="px-3 py-2 border border-gray-300 rounded-xl text-sm" onchange="loadData()"><option value="">Semua</option><option value="aktif">Aktif</option><option value="hampir_expired">Hampir Expired</option><option value="expired">Expired</option></select></div>
        <button onclick="printTable()" class="px-4 py-2 bg-gray-600 text-white rounded-xl text-sm font-medium hover:bg-gray-700 transition-all">Cetak</button>
    </div>
</div>
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" id="printArea">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="bg-gray-50 text-left text-gray-500"><th class="p-3 font-medium">Batch</th><th class="p-3 font-medium">Barang</th><th class="p-3 font-medium">Tgl Masuk</th><th class="p-3 font-medium">Expired</th><th class="p-3 font-medium">Qty Awal</th><th class="p-3 font-medium">Qty Sisa</th><th class="p-3 font-medium">Status</th></tr></thead>
            <tbody id="batchTable"><tr><td colspan="7" class="text-center text-gray-400 py-8">Memuat data...</td></tr></tbody>
        </table>
    </div>
    <div id="pagination" class="flex items-center justify-between p-4 border-t border-gray-100"></div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
let currentPage=1,perPage=10,totalItems=0;
async function loadData(page=1){currentPage=page;const search=document.getElementById('searchInput').value;const b=document.getElementById('filterBarang').value;const s=document.getElementById('filterStatus').value;
const params=new URLSearchParams({page,per_page:perPage});if(search)params.set('search',search);if(b)params.set('barang_id',b);if(s)params.set('status',s);
try{const r=await apiFetch('/api/v1/laporan/batch?'+params);totalItems=r.pagination.totalItems;
const t=document.getElementById('batchTable');t.innerHTML='';
if(r.data.length===0){t.innerHTML='<tr><td colspan="7" class="text-center text-gray-400 py-8">Tidak ada data</td></tr>'}else{r.data.forEach(d=>{t.innerHTML+=`<tr class="border-t border-gray-50 hover:bg-gray-50"><td class="p-3 font-mono text-xs font-medium">${d.no_batch}</td><td class="p-3">${d.nama_barang}</td><td class="p-3 text-xs">${formatDate(d.tanggal_masuk)}</td><td class="p-3 text-xs">${formatDate(d.tanggal_expired)}</td><td class="p-3">${d.qty_awal}</td><td class="p-3 font-semibold">${d.qty_sisa}</td><td class="p-3">${getBadge(d.status_batch)}</td></tr>`})}
renderPagination()}catch(e){console.error(e)}}
function renderPagination(){const tp=Math.ceil(totalItems/perPage);const s=(currentPage-1)*perPage+1;const e=Math.min(currentPage*perPage,totalItems);let h=`<span class="text-sm text-gray-500">${totalItems>0?s:0}-${e} dari ${totalItems}</span>`;if(tp>1){h+='<div class="flex gap-1">';for(let i=1;i<=tp;i++){h+=`<button onclick="loadData(${i})" class="px-3 py-1 rounded-lg text-xs ${i===currentPage?'bg-primary text-white':'border border-gray-300 hover:bg-gray-50'}">${i}</button>`}h+='</div>'}document.getElementById('pagination').innerHTML=h}
async function init(){const br=await apiFetch('/api/v1/barang');const s=document.getElementById('filterBarang');br.data.forEach(b=>{s.innerHTML+=`<option value="${b.id_barang}">${b.nama_barang}</option>`});loadData()}
function printTable(){const w=window.open('','_blank');w.document.write('<html><head><title>Laporan Batch</title><style>table{border-collapse:collapse;width:100%}th,td{border:1px solid #ddd;padding:8px;text-align:left}th{background:#007979;color:white}</style></head><body><h2>Laporan Detail Batch</h2><p>'+new Date().toLocaleDateString('id-ID')+'</p>'+document.getElementById('printArea').innerHTML+'</body></html>');w.document.close();w.print()}
init();
</script>
<?= $this->endSection() ?>
