<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mb-6"><a href="/permintaan" class="text-primary hover:underline text-sm">&larr; Kembali</a><h2 class="text-2xl font-bold text-gray-800 mt-2">Ajukan Permintaan Barang</h2></div>
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <form id="permintaanForm">
        <div class="mb-4"><label class="block text-xs font-medium text-gray-600 mb-1">Catatan</label><textarea id="catatan" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-primary" placeholder="Alasan permintaan (opsional)"></textarea></div>
        <div class="flex items-center justify-between mb-4"><h3 class="font-semibold text-gray-800">Detail Barang</h3><button type="button" onclick="addRow()" class="px-3 py-1.5 bg-primary-50 text-primary rounded-xl text-xs font-medium hover:bg-primary-100 transition-colors">+ Tambah Baris</button></div>
        <div class="overflow-x-auto"><table class="w-full text-sm"><thead><tr class="bg-gray-50 text-left text-gray-500"><th class="p-2 font-medium">Barang</th><th class="p-2 font-medium">Jumlah Diminta</th><th class="p-2 font-medium">Stok Tersedia</th><th class="p-2 font-medium">Aksi</th></tr></thead><tbody id="detailTable"></tbody></table></div>
        <div class="flex justify-end mt-6"><button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-primary to-primary-600 text-white rounded-xl font-medium text-sm hover:shadow-lg hover:shadow-primary/25 transition-all">Ajukan Permintaan</button></div>
    </form>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
let barangList=[],rowCount=0;
async function init(){const r=await apiFetch('/api/v1/barang');barangList=r.data;addRow()}
function addRow(){const tbody=document.getElementById('detailTable');const i=rowCount++;
tbody.innerHTML+=`<tr class="border-t border-gray-50" id="row-${i}"><td class="p-2"><select id="barang-${i}" required onchange="updateStok(${i})" class="w-full px-2 py-1.5 border border-gray-300 rounded-xl text-xs"><option value="">Pilih Barang</option>${barangList.map(b=>`<option value="${b.id_barang}" data-stok="${b.total_stok||0}">${b.nama_barang}</option>`).join('')}</select></td><td class="p-2"><input type="number" id="qty-${i}" required min="1" class="w-24 px-2 py-1.5 border border-gray-300 rounded-xl text-xs"></td><td class="p-2" id="stokDisplay-${i}">-</td><td class="p-2"><button type="button" onclick="hapusRow(${i})" class="text-red-500 text-xs hover:underline font-medium">Hapus</button></td></tr>`}
function updateStok(i){const sel=document.getElementById('barang-'+i);const opt=sel.options[sel.selectedIndex];document.getElementById('stokDisplay-'+i).textContent=opt.dataset.stok||'-'}
function hapusRow(i){document.getElementById(`row-${i}`).remove()}
document.getElementById('permintaanForm').onsubmit=async(e)=>{e.preventDefault();const detail=[];let valid=true;
for(let r=0;r<rowCount;r++){const el=document.getElementById(`row-${r}`);if(!el)continue;const id_barang=document.getElementById(`barang-${r}`).value,qty_diminta=document.getElementById(`qty-${r}`).value;if(!id_barang||!qty_diminta){valid=false;continue}detail.push({id_barang:parseInt(id_barang),qty_diminta:parseInt(qty_diminta)})}
if(!valid||detail.length===0){Swal.fire({icon:'warning',title:'Perhatian',text:'Isi semua detail barang dengan benar!'});return}
const result=await Swal.fire({title:'Ajukan Permintaan?',text:'Permintaan akan dikirim ke purchase untuk diproses.',icon:'question',showCancelButton:true,confirmButtonColor:'#007979',cancelButtonColor:'#6b7280',confirmButtonText:'Ya, Ajukan',cancelButtonText:'Batal'});
if(result.isConfirmed){try{await apiFetch('/api/v1/permintaan',{method:'POST',body:JSON.stringify({catatan:document.getElementById('catatan').value,detail})});showSuccess('Permintaan berhasil diajukan.');setTimeout(()=>window.location.href='/permintaan',1000)}catch(e){showError(e.message)}}}
init();
</script>
<?= $this->endSection() ?>
