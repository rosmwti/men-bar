<?php

namespace App\Models;

use CodeIgniter\Model;

class PermintaanDetailModel extends Model
{
    protected $table = 'permintaan_detail';
    protected $primaryKey = 'id_permintaan_detail';
    protected $allowedFields = [
        'id_permintaan', 'id_barang', 'qty_diminta',
        'qty_disetujui', 'catatan'
    ];
    protected $useTimestamps = false;

    public function getWithBarang($idPermintaan)
    {
        return $this->select('permintaan_detail.*, barang.nama_barang, barang.kode_barang')
            ->join('barang', 'permintaan_detail.id_barang = barang.id_barang', 'left')
            ->where('permintaan_detail.id_permintaan', $idPermintaan)
            ->findAll();
    }
}
