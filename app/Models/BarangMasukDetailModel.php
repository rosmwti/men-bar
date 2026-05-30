<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangMasukDetailModel extends Model
{
    protected $table = 'barang_masuk_detail';
    protected $primaryKey = 'id_masuk_detail';
    protected $allowedFields = [
        'id_barang_masuk', 'id_barang', 'jumlah_masuk',
        'qty_sisa', 'status_stok', 'tanggal_expired', 'harga_beli'
    ];
    protected $useTimestamps = false;

    public function getWithBarang($idBarangMasuk)
    {
        return $this->select('barang_masuk_detail.*, barang.nama_barang, barang.kode_barang')
            ->join('barang', 'barang_masuk_detail.id_barang = barang.id_barang', 'left')
            ->where('barang_masuk_detail.id_barang_masuk', $idBarangMasuk)
            ->findAll();
    }

    public function getActiveDetailsByBarang(int $idBarang): array
    {
        return $this->where('id_barang', $idBarang)
            ->whereIn('status_stok', ['aktif', 'hampir_expired'])
            ->where('qty_sisa >', 0)
            ->orderBy('tanggal_expired', 'ASC')
            ->orderBy('id_masuk_detail', 'ASC')
            ->findAll();
    }

    public function getWithRelationsPaginated(int $page = 1, int $perPage = 10, string $search = '', array $filter = []): array
    {
        $builder = $this->builder();
        $builder->select('barang_masuk_detail.*, barang.nama_barang, barang.kode_barang, bm.tanggal_masuk');
        $builder->join('barang', 'barang_masuk_detail.id_barang = barang.id_barang', 'left');
        $builder->join('barang_masuk bm', 'barang_masuk_detail.id_barang_masuk = bm.id_barang_masuk', 'left');

        if ($search) {
            $builder->groupStart();
            $builder->like('barang.nama_barang', $search);
            $builder->orLike('barang.kode_barang', $search);
            $builder->groupEnd();
        }

        if (!empty($filter['barang_id'])) {
            $builder->where('barang_masuk_detail.id_barang', $filter['barang_id']);
        }
        if (!empty($filter['status'])) {
            $builder->where('barang_masuk_detail.status_stok', $filter['status']);
        }

        $total = $builder->countAllResults(false);
        $data = $builder->orderBy('barang_masuk_detail.tanggal_expired', 'ASC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResultArray();

        return ['data' => $data, 'total' => $total];
    }

    public function getTotalStokByBarang(int $idBarang): int
    {
        $row = $this->selectSum('qty_sisa')
            ->where('id_barang', $idBarang)
            ->where('status_stok !=', 'habis')
            ->where('status_stok !=', 'expired')
            ->first();
        return $row['qty_sisa'] ?? 0;
    }
}
