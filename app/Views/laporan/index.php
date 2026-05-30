<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mb-6"><h2 class="text-2xl font-bold text-gray-800">Laporan</h2><p class="text-gray-500 text-sm mt-1">Pilih jenis laporan</p></div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <a href="/laporan/masuk" class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 card-hover block">
        <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center mb-4"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg></div>
        <h3 class="font-semibold text-gray-800">Laporan Barang Masuk</h3>
        <p class="text-sm text-gray-500 mt-1">Riwayat transaksi barang masuk</p>
    </a>
    <a href="/laporan/keluar" class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 card-hover block">
        <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center mb-4"><svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg></div>
        <h3 class="font-semibold text-gray-800">Laporan Barang Keluar</h3>
        <p class="text-sm text-gray-500 mt-1">Riwayat transaksi barang keluar (FIFO)</p>
    </a>
</div>
<?= $this->endSection() ?>
