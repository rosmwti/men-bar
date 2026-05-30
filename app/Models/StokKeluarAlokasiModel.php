<?php

namespace App\Models;

use CodeIgniter\Model;

class StokKeluarAlokasiModel extends Model
{
    protected $table = 'stok_keluar_alokasi';
    protected $primaryKey = 'id_alokasi';
    protected $allowedFields = ['id_keluar_detail', 'id_masuk_detail', 'qty_diambil'];
    protected $useTimestamps = false;

    public function getWithDetail($idKeluarDetail)
    {
        return $this->select('stok_keluar_alokasi.*, barang_masuk_detail.tanggal_expired, barang_masuk_detail.no_transaksi_masuk')
            ->join('barang_masuk_detail', 'stok_keluar_alokasi.id_masuk_detail = barang_masuk_detail.id_masuk_detail', 'left')
            ->join('barang_masuk bm', 'barang_masuk_detail.id_barang_masuk = bm.id_barang_masuk', 'left')
            ->where('stok_keluar_alokasi.id_keluar_detail', $idKeluarDetail)
            ->findAll();
    }
}
