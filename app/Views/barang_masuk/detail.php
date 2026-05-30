<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mb-6"><a href="/barang-masuk" class="text-primary hover:underline text-sm">&larr; Kembali</a><h2 class="text-2xl font-bold text-gray-800 mt-2">Detail Barang Masuk</h2></div>
<div id="detailContainer" class="text-center text-gray-400 py-8">Memuat data...</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
async function loadData(){try{const r=await apiFetch('/api/v1/barang_masuk/<?= $id ?>');const d=r.data;
let html=`<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6"><div class="grid grid-cols-2 md:grid-cols-4 gap-4"><div><p class="text-xs text-gray-500">No. Transaksi</p><p class="font-semibold font-mono text-sm">${d.no_transaksi_masuk}</p></div><div><p class="text-xs text-gray-500">Tanggal</p><p class="font-semibold text-sm">${formatDate(d.tanggal_masuk)}</p></div><div><p class="text-xs text-gray-500">Supplier</p><p class="font-semibold text-sm">${d.nama_supplier||'-'}</p></div><div><p class="text-xs text-gray-500">Input Oleh</p><p class="font-semibold text-sm">${d.nama_user||'-'}</p></div></div>${d.keterangan?`<div class="mt-4"><p class="text-xs text-gray-500">Keterangan</p><p class="text-sm">${d.keterangan}</p></div>`:''}</div>`;
html+=`<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden"><div class="overflow-x-auto"><table class="w-full text-sm"><thead><tr class="bg-gray-50 text-left text-gray-500"><th class="p-3 font-medium">Barang</th><th class="p-3 font-medium">No. Batch</th><th class="p-3 font-medium">Jumlah</th><th class="p-3 font-medium">Expired</th><th class="p-3 font-medium">Harga Beli</th></tr></thead><tbody>${d.detail.map(dt=>`<tr class="border-t border-gray-50"><td class="p-3">${dt.nama_barang}</td><td class="p-3 font-mono text-xs">${dt.no_batch}</td><td class="p-3">${dt.jumlah_masuk}</td><td class="p-3">${formatDate(dt.tanggal_expired)}</td><td class="p-3">Rp ${parseInt(dt.harga_beli).toLocaleString('id-ID')}</td></tr>`).join('')}</tbody></table></div></div>`;
document.getElementById('detailContainer').innerHTML=html}catch(e){document.getElementById('detailContainer').innerHTML='<div class="text-center text-red-500 py-8">Gagal memuat data</div>'}}
loadData();
</script>
<?= $this->endSection() ?>
