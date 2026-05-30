<?php

namespace App\Models;

use CodeIgniter\Model;

class StokKeluarDetailModel extends Model
{
    protected $table = 'stok_keluar_detail';
    protected $primaryKey = 'id_keluar_detail';
    protected $allowedFields = ['id_stok_keluar', 'id_barang', 'qty_keluar'];
    protected $useTimestamps = false;

    public function getWithBarang($idStokKeluar)
    {
        return $this->select('stok_keluar_detail.*, barang.nama_barang, barang.kode_barang')
            ->join('barang', 'stok_keluar_detail.id_barang = barang.id_barang', 'left')
            ->where('stok_keluar_detail.id_stok_keluar', $idStokKeluar)
            ->findAll();
    }
}
