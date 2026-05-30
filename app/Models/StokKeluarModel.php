<?php

namespace App\Models;

use CodeIgniter\Model;

class StokKeluarModel extends Model
{
    protected $table = 'stok_keluar';
    protected $primaryKey = 'id_stok_keluar';
    protected $allowedFields = [
        'no_transaksi_keluar', 'tanggal_keluar', 'id_permintaan',
        'id_user_purchase', 'keterangan'
    ];
    protected $useTimestamps = false;
    protected $createdField = 'created_at';

    public function getWithRelations($id = null)
    {
        $this->select('stok_keluar.*, permintaan_barang.no_permintaan, users.nama as nama_purchase');
        $this->join('permintaan_barang', 'stok_keluar.id_permintaan = permintaan_barang.id_permintaan', 'left');
        $this->join('users', 'stok_keluar.id_user_purchase = users.id_user', 'left');
        if ($id) {
            return $this->where('stok_keluar.id_stok_keluar', $id)->first();
        }
        return $this->orderBy('stok_keluar.created_at', 'DESC')->findAll();
    }

    public function getPaginated(int $page = 1, int $perPage = 10, string $search = '', array $filter = []): array
    {
        $builder = $this->builder();
        $builder->select('stok_keluar.*, permintaan_barang.no_permintaan, users.nama as nama_purchase');
        $builder->join('permintaan_barang', 'stok_keluar.id_permintaan = permintaan_barang.id_permintaan', 'left');
        $builder->join('users', 'stok_keluar.id_user_purchase = users.id_user', 'left');

        if ($search) {
            $builder->groupStart();
            $builder->like('stok_keluar.no_transaksi_keluar', $search);
            $builder->orLike('permintaan_barang.no_permintaan', $search);
            $builder->orLike('users.nama', $search);
            $builder->groupEnd();
        }

        if (!empty($filter['tanggal_awal'])) {
            $builder->where('stok_keluar.tanggal_keluar >=', $filter['tanggal_awal']);
        }
        if (!empty($filter['tanggal_akhir'])) {
            $builder->where('stok_keluar.tanggal_keluar <=', $filter['tanggal_akhir']);
        }

        $total = $builder->countAllResults(false);
        $data = $builder->orderBy('stok_keluar.created_at', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResultArray();

        return ['data' => $data, 'total' => $total];
    }

    public function generateNoTransaksi(): string
    {
        $date = date('Ymd');
        $last = $this->select('no_transaksi_keluar')
            ->like('no_transaksi_keluar', "SK-$date-", 'after')
            ->orderBy('id_stok_keluar', 'DESC')
            ->first();
        if ($last) {
            $lastNum = (int) substr($last['no_transaksi_keluar'], -4);
            $newNum = $lastNum + 1;
        } else {
            $newNum = 1;
        }
        return 'SK-' . $date . '-' . str_pad($newNum, 4, '0', STR_PAD_LEFT);
    }
}
