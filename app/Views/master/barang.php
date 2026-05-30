<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Data Barang</h2>
    <p class="text-gray-500 text-sm mt-1">Data barang sudah dipindahkan ke <a href="/stok-tersedia" class="text-primary hover:underline">Stok Tersedia</a></p>
</div>
<script>window.location.href='/stok-tersedia';</script>
<?= $this->endSection() ?>
