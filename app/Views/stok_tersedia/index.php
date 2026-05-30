<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Stok Tersedia</h2>
    <p class="text-gray-500 text-sm mt-1">Data stok barang dari barang masuk detail (sumber FIFO)</p>
</div>
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
    <div class="flex gap-4 flex-wrap items-end">
        <div class="flex-1"><input type="text" id="searchInput" placeholder="Cari barang..." class="w-full px-4 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-primary" oninput="loadData()"></div>
        <div><label class="block text-[10px] font-medium text-gray-500 mb-1">Status</label><select id="filterStatus" class="px-3 py-2 border border-gray-300 rounded-xl text-sm" onchange="loadData()"><option value="">Semua</option><option value="aktif">Aktif</option><option value="hampir_expired">Hampir Expired</option><option value="expired">Expired</option><option value="habis">Habis</option></select></div>
    </div>
</div>
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="bg-gray-50 text-left text-gray-500"><th class="p-3 font-medium">Barang</th><th class="p-3 font-medium">Tgl Masuk</th><th class="p-3 font-medium">Tgl Expired</th><th class="p-3 font-medium">Qty Awal</th><th class="p-3 font-medium">Qty Sisa</th><th class="p-3 font-medium">Harga</th><th class="p-3 font-medium">Status</th><th class="p-3 font-medium">Aksi</th></tr></thead>
            <tbody id="stokTable"><tr><td colspan="8" class="text-center text-gray-400 py-8">Memuat data...</td></tr></tbody>
        </table>
    </div>
    <div id="pagination" class="flex items-center justify-between p-4 border-t border-gray-100"></div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl">
        <h3 class="text-lg font-bold mb-4 text-gray-800">Edit Data Barang</h3>
        <form id="editForm">
            <input type="hidden" id="edit_id_barang">
            <input type="hidden" id="edit_nama_barang">
            <div class="mb-3">
                <label class="block text-xs font-medium text-gray-600 mb-1">Nama Barang</label>
                <input type="text" id="edit_nama_display" disabled class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm bg-gray-50">
            </div>
            <div class="grid grid-cols-2 gap-3 mb-3">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Kategori</label>
                    <select id="edit_id_kategori" class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm"></select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Satuan</label>
                    <select id="edit_id_satuan" class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm"></select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3 mb-3">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Stok Minimum</label>
                    <input type="number" id="edit_stok_minimum" class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Warning Expired (hari)</label>
                    <input type="number" id="edit_batas_warning" class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm">
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
                <select id="edit_status" class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="hideEditModal()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-xl text-sm hover:bg-gray-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-gradient-to-r from-primary to-primary-600 text-white rounded-xl text-sm font-medium">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let currentPage=1,perPage=10,totalItems=0;
let kategoriList=[], satuanList=[];

async function loadData(page=1){currentPage=page;const search=document.getElementById('searchInput').value;const s=document.getElementById('filterStatus').value;
const params=new URLSearchParams({page,per_page:perPage});if(search)params.set('search',search);if(s)params.set('status',s);
try{const r=await apiFetch('/api/v1/stok?'+params);totalItems=r.pagination.totalItems;
const t=document.getElementById('stokTable');t.innerHTML='';
if(r.data.length===0){t.innerHTML='<tr><td colspan="8" class="text-center text-gray-400 py-8">Tidak ada data</td></tr>'}else{r.data.forEach(d=>{const today=new Date();const exp=new Date(d.tanggal_expired);const diff=Math.ceil((exp-today)/(1000*60*60*24));
t.innerHTML+=`<tr class="border-t border-gray-50 hover:bg-gray-50"><td class="p-3 font-medium">${d.nama_barang}</td><td class="p-3 text-xs">${formatDate(d.tanggal_masuk)}</td><td class="p-3 text-xs">${formatDate(d.tanggal_expired)} ${diff>=0?`(${diff}h)`:'<span class="text-red-500">(lewat)</span>'}</td><td class="p-3">${d.jumlah_masuk}</td><td class="p-3 font-semibold ${parseInt(d.qty_sisa)===0?'text-red-500':''}">${d.qty_sisa}</td><td class="p-3 text-xs">Rp ${parseInt(d.harga_beli).toLocaleString('id-ID')}</td><td class="p-3">${getBadge(d.status_stok)}</td><td class="p-3"><button onclick='editBarang(${JSON.stringify({id_barang:d.id_barang,nama_barang:d.nama_barang})})' class="text-primary hover:underline text-xs font-medium">Edit</button></td></tr>`})}
renderPagination()}catch(e){console.error(e)}}

function renderPagination(){const tp=Math.ceil(totalItems/perPage);const s=(currentPage-1)*perPage+1;const e=Math.min(currentPage*perPage,totalItems);let h=`<span class="text-sm text-gray-500">${totalItems>0?s:0}-${e} dari ${totalItems}</span>`;if(tp>1){h+='<div class="flex gap-1">';for(let i=1;i<=tp;i++){h+=`<button onclick="loadData(${i})" class="px-3 py-1 rounded-lg text-xs ${i===currentPage?'bg-primary text-white':'border border-gray-300 hover:bg-gray-50'}">${i}</button>`}h+='</div>'}document.getElementById('pagination').innerHTML=h}

async function loadDropdowns(){
const[k,s]=await Promise.all([apiFetch('/api/v1/kategori'),apiFetch('/api/v1/satuan')]);
kategoriList=k.data;satuanList=s.data}

function editBarang(d){
document.getElementById('editModal').classList.remove('hidden');
document.getElementById('edit_id_barang').value=d.id_barang;
document.getElementById('edit_nama_barang').value=d.nama_barang;
document.getElementById('edit_nama_display').value=d.nama_barang;
const ks=document.getElementById('edit_id_kategori');ks.innerHTML='';kategoriList.forEach(k=>{ks.innerHTML+=`<option value="${k.id_kategori}">${k.nama_kategori}</option>`});
const ss=document.getElementById('edit_id_satuan');ss.innerHTML='';satuanList.forEach(s=>{ss.innerHTML+=`<option value="${s.id_satuan}">${s.nama_satuan}</option>`});

// Fetch current data
apiFetch('/api/v1/barang/'+d.id_barang).then(r=>{
const b=r.data;
ks.value=b.id_kategori||'';ss.value=b.id_satuan||'';
document.getElementById('edit_stok_minimum').value=b.stok_minimum||0;
document.getElementById('edit_batas_warning').value=b.batas_warning_expired||30;
document.getElementById('edit_status').value=b.status||'aktif';
})}
function hideEditModal(){document.getElementById('editModal').classList.add('hidden')}

document.getElementById('editForm').onsubmit=async(e)=>{e.preventDefault();
const id=document.getElementById('edit_id_barang').value;
const data={kode_barang:'',nama_barang:document.getElementById('edit_nama_barang').value,id_kategori:document.getElementById('edit_id_kategori').value,id_satuan:document.getElementById('edit_id_satuan').value,stok_minimum:document.getElementById('edit_stok_minimum').value,batas_warning_expired:document.getElementById('edit_batas_warning').value,status:document.getElementById('edit_status').value};
// Need kode_barang
try{const r=await apiFetch('/api/v1/barang/'+id);data.kode_barang=r.data.kode_barang}catch(e){}
const result=await Swal.fire({title:'Simpan Perubahan?',icon:'question',showCancelButton:true,confirmButtonColor:'#007979',confirmButtonText:'Ya',cancelButtonText:'Batal'});
if(result.isConfirmed){try{await apiFetch('/api/v1/barang/'+id,{method:'PUT',body:JSON.stringify(data)});showSuccess('Barang berhasil diupdate.');hideEditModal();loadData(currentPage)}catch(e){showError(e.message)}}}

loadDropdowns();loadData();
</script>
<?= $this->endSection() ?>
