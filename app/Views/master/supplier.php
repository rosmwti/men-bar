<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="flex items-center justify-between mb-6">
    <div><h2 class="text-2xl font-bold text-gray-800">Data Supplier</h2><p class="text-gray-500 text-sm mt-1">Kelola data supplier</p></div>
    <?php if ($role === 'purchase'): ?>
    <button onclick="showModal()" class="px-4 py-2 bg-gradient-to-r from-primary to-primary-600 text-white rounded-xl text-sm font-medium hover:shadow-lg hover:shadow-primary/25 transition-all">+ Tambah Supplier</button>
    <?php endif; ?>
</div>
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-4 border-b border-gray-100"><input type="text" id="searchInput" placeholder="Cari supplier..." class="w-full px-4 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-primary" oninput="loadData()"></div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="bg-gray-50 text-left text-gray-500"><th class="p-3 font-medium">Nama Supplier</th><th class="p-3 font-medium">Alamat</th><th class="p-3 font-medium">No. Telp</th><?php if ($role === 'purchase'): ?><th class="p-3 font-medium">Aksi</th><?php endif; ?></tr></thead>
            <tbody id="table"><tr><td colspan="4" class="text-center text-gray-400 py-8">Memuat...</td></tr></tbody>
        </table>
    </div>
    <div id="pagination" class="flex items-center justify-between p-4 border-t border-gray-100"></div>
</div>
<div id="modal" class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-2xl p-6 w-full max-w-lg shadow-2xl">
        <h3 class="text-lg font-bold mb-4" id="modalTitle">Tambah Supplier</h3>
        <form id="form"><input type="hidden" id="editId">
            <div class="mb-4"><label class="block text-xs font-medium text-gray-600 mb-1">Nama Supplier</label><input type="text" id="nama_supplier" required class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-primary"></div>
            <div class="mb-4"><label class="block text-xs font-medium text-gray-600 mb-1">Alamat</label><input type="text" id="alamat" class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-primary"></div>
            <div class="mb-4"><label class="block text-xs font-medium text-gray-600 mb-1">No. Telp</label><input type="text" id="no_telp" class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-primary"></div>
            <div class="flex gap-3 justify-end"><button type="button" onclick="hideModal()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-xl text-sm">Batal</button><button type="submit" class="px-4 py-2 bg-gradient-to-r from-primary to-primary-600 text-white rounded-xl text-sm font-medium">Simpan</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
let currentPage=1,perPage=10,totalItems=0;
async function loadData(page=1){currentPage=page;const search=document.getElementById('searchInput').value;const params=new URLSearchParams({page,per_page:perPage});if(search)params.set('search',search);const r=await apiFetch('/api/v1/supplier?'+params);totalItems=r.pagination.totalItems;const t=document.getElementById('table');t.innerHTML='';if(r.data.length===0){t.innerHTML='<tr><td colspan="4" class="text-center text-gray-400 py-8">Tidak ada data</td></tr>'}else{r.data.forEach(d=>{t.innerHTML+=`<tr class="border-t border-gray-50 hover:bg-gray-50"><td class="p-3 font-medium">${d.nama_supplier}</td><td class="p-3 text-xs text-gray-500">${d.alamat||'-'}</td><td class="p-3 text-xs">${d.no_telp||'-'}</td><?php if ($role==='purchase'): ?><td class="p-3"><button onclick='edit(${JSON.stringify(d)})' class="text-primary hover:underline text-xs font-medium">Edit</button><button onclick="hapus(${d.id_supplier})" class="text-red-500 hover:underline text-xs ml-3 font-medium">Hapus</button></td><?php endif; ?></tr>`})}renderPagination()}
function renderPagination(){const tp=Math.ceil(totalItems/perPage);const s=(currentPage-1)*perPage+1;const e=Math.min(currentPage*perPage,totalItems);let h=`<span class="text-sm text-gray-500">${totalItems>0?s:0}-${e} dari ${totalItems}</span>`;if(tp>1){h+='<div class="flex gap-1">';for(let i=1;i<=tp;i++){h+=`<button onclick="loadData(${i})" class="px-3 py-1 rounded-lg text-xs ${i===currentPage?'bg-primary text-white':'border border-gray-300 hover:bg-gray-50'}">${i}</button>`}h+='</div>'}document.getElementById('pagination').innerHTML=h}
function showModal(d){document.getElementById('modal').classList.remove('hidden');document.getElementById('modalTitle').textContent=d?'Edit Supplier':'Tambah Supplier';document.getElementById('editId').value=d?d.id_supplier:'';document.getElementById('nama_supplier').value=d?d.nama_supplier:'';document.getElementById('alamat').value=d?d.alamat:'';document.getElementById('no_telp').value=d?d.no_telp:''}
function hideModal(){document.getElementById('modal').classList.add('hidden')}
function edit(d){showModal(d)}
async function hapus(id){const result=await Swal.fire({title:'Hapus Supplier?',text:'Data akan dihapus permanen.',icon:'warning',showCancelButton:true,confirmButtonColor:'#dc2626',cancelButtonColor:'#6b7280',confirmButtonText:'Ya, Hapus',cancelButtonText:'Batal'});if(result.isConfirmed){await apiFetch('/api/v1/supplier/'+id,{method:'DELETE'});showSuccess('Supplier berhasil dihapus.');loadData(currentPage)}}
document.getElementById('form').onsubmit=async(e)=>{e.preventDefault();const id=document.getElementById('editId').value;const d={nama_supplier:document.getElementById('nama_supplier').value,alamat:document.getElementById('alamat').value,no_telp:document.getElementById('no_telp').value};if(id){await apiFetch('/api/v1/supplier/'+id,{method:'PUT',body:JSON.stringify(d)});showSuccess('Supplier berhasil diupdate.')}else{await apiFetch('/api/v1/supplier',{method:'POST',body:JSON.stringify(d)});showSuccess('Supplier berhasil ditambahkan.')}hideModal();loadData(currentPage)};
loadData();
</script>
<?= $this->endSection() ?>
