<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="flex items-center justify-between mb-6">
    <div><h2 class="text-2xl font-bold text-gray-800">Monitoring Expired</h2><p class="text-gray-500 text-sm mt-1">Notifikasi barang yang mendekati atau sudah expired</p></div>
    <?php if ($role === 'purchase'): ?>
    <button onclick="bacaSemua()" class="px-4 py-2 bg-gradient-to-r from-primary to-primary-600 text-white rounded-xl text-sm font-medium hover:shadow-lg hover:shadow-primary/25 transition-all">Tandai Semua Dibaca</button>
    <?php endif; ?>
</div>
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="bg-gray-50 text-left text-gray-500"><th class="p-3 font-medium">Barang</th><th class="p-3 font-medium">Kode</th><th class="p-3 font-medium">Jenis</th><th class="p-3 font-medium">Expired</th><th class="p-3 font-medium">Qty Sisa</th><th class="p-3 font-medium">Status</th><th class="p-3 font-medium">Aksi</th></tr></thead>
            <tbody id="notifTable"><tr><td colspan="7" class="text-center text-gray-400 py-8">Memuat data...</td></tr></tbody>
        </table>
    </div>
    <div id="pagination" class="flex items-center justify-between p-4 border-t border-gray-100"></div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
let currentPage=1,perPage=10,totalItems=0;
async function loadData(page=1){currentPage=page;
const params=new URLSearchParams({page,per_page:perPage});
const r=await apiFetch('/api/v1/notifikasi?'+params);totalItems=r.pagination.totalItems;
const t=document.getElementById('notifTable');t.innerHTML='';
if(r.data.length===0){t.innerHTML='<tr><td colspan="7" class="text-center text-gray-400 py-8">Tidak ada notifikasi</td></tr>'}else{r.data.forEach(d=>{const bg=d.status_baca==='belum_dibaca'?'bg-yellow-50 font-semibold':'';
t.innerHTML+=`<tr class="border-t border-gray-50 hover:bg-gray-50 transition-colors ${bg}"><td class="p-3 font-medium">${d.nama_barang||'-'}</td><td class="p-3 text-xs font-mono">${d.kode_barang||'-'}</td><td class="p-3"><span class="${d.jenis_notifikasi==='expired'?'text-red-600':'text-yellow-600'}">${d.jenis_notifikasi==='expired'?'Expired':'Hampir Expired'}</span></td><td class="p-3 text-xs">${formatDate(d.tanggal_expired)}</td><td class="p-3">${d.qty_sisa||0}</td><td class="p-3">${d.status_baca==='belum_dibaca'?'<span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Belum Dibaca</span>':'<span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-full">Dibaca</span>'}</td><td class="p-3">${d.status_baca==='belum_dibaca'&&role==='purchase'?`<button onclick="baca(${d.id_notifikasi})" class="text-primary hover:underline text-xs font-medium">Tandai</button>`:''}</td></tr>`})}
renderPagination()}
function renderPagination(){const tp=Math.ceil(totalItems/perPage);const s=(currentPage-1)*perPage+1;const e=Math.min(currentPage*perPage,totalItems);let h=`<span class="text-sm text-gray-500">${totalItems>0?s:0}-${e} dari ${totalItems}</span>`;if(tp>1){h+='<div class="flex gap-1">';for(let i=1;i<=tp;i++){h+=`<button onclick="loadData(${i})" class="px-3 py-1 rounded-lg text-xs ${i===currentPage?'bg-primary text-white':'border border-gray-300 hover:bg-gray-50'}">${i}</button>`}h+='</div>'}document.getElementById('pagination').innerHTML=h}
async function baca(id){await apiFetch('/api/v1/notifikasi/'+id+'/baca',{method:'PUT'});showSuccess('Notifikasi ditandai sudah dibaca.');loadData(currentPage)}
async function bacaSemua(){const result=await Swal.fire({title:'Tandai Semua Dibaca?',text:'Semua notifikasi akan ditandai sudah dibaca.',icon:'question',showCancelButton:true,confirmButtonColor:'#007979',confirmButtonText:'Ya',cancelButtonText:'Batal'});if(result.isConfirmed){await apiFetch('/api/v1/notifikasi/baca-semua',{method:'PUT'});showSuccess('Semua notifikasi ditandai sudah dibaca.');loadData(currentPage)}}
loadData();
</script>
<?= $this->endSection() ?>
