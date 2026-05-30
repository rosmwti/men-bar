<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mb-6"><a href="/stok-keluar" class="text-primary hover:underline text-sm">&larr; Kembali</a><h2 class="text-2xl font-bold text-gray-800 mt-2">Detail Stok Keluar</h2></div>
<div id="detailContainer" class="text-center text-gray-400 py-8">Memuat data...</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
async function loadData(){try{const r=await apiFetch('/api/v1/stok_keluar/<?= $id ?>');const d=r.data;
let html=`<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6"><div class="grid grid-cols-2 md:grid-cols-4 gap-4"><div><p class="text-xs text-gray-500">No. Transaksi</p><p class="font-semibold font-mono text-sm">${d.no_transaksi_keluar}</p></div><div><p class="text-xs text-gray-500">Tanggal</p><p class="font-semibold text-sm">${formatDate(d.tanggal_keluar)}</p></div><div><p class="text-xs text-gray-500">Permintaan</p><p class="font-semibold font-mono text-sm">${d.no_permintaan||'-'}</p></div><div><p class="text-xs text-gray-500">Diproses Oleh</p><p class="font-semibold text-sm">${d.nama_purchase||'-'}</p></div></div>${d.keterangan?`<div class="mt-4"><p class="text-xs text-gray-500">Keterangan</p><p class="text-sm">${d.keterangan}</p></div>`:''}</div>`;
d.detail.forEach(dt=>{html+=`<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-4"><h4 class="font-semibold text-gray-800 mb-3">${dt.nama_barang} (${dt.qty_keluar} unit)</h4>`;
if(dt.alokasi && dt.alokasi.length>0){html+=`<div class="overflow-x-auto"><table class="w-full text-sm"><thead><tr class="bg-gray-50 text-left text-gray-500"><th class="p-2 font-medium">Diambil Dari</th><th class="p-2 font-medium">Tgl Expired</th><th class="p-2 font-medium">Qty Diambil</th></tr></thead><tbody>${dt.alokasi.map(a=>`<tr class="border-t border-gray-50"><td class="p-2 text-xs">Detail #${a.id_masuk_detail}</td><td class="p-2 text-xs">${formatDate(a.tanggal_expired)}</td><td class="p-2 font-semibold">${a.qty_diambil}</td></tr>`).join('')}</tbody></table></div>`}
html+=`</div>`});
document.getElementById('detailContainer').innerHTML=html}catch(e){document.getElementById('detailContainer').innerHTML='<div class="text-center text-red-500 py-8">Gagal memuat data</div>'}}
loadData();
</script>
<?= $this->endSection() ?>
