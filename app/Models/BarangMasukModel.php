<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangMasukModel extends Model
{
    protected $table = 'barang_masuk';
    protected $primaryKey = 'id_barang_masuk';
    protected $allowedFields = [
        'no_transaksi_masuk', 'tanggal_masuk', 'id_supplier',
        'id_user', 'keterangan'
    ];
    protected $useTimestamps = false;
    protected $createdField = 'created_at';

    public function getWithRelations($id = null)
    {
        $this->select('barang_masuk.*, supplier.nama_supplier, users.nama as nama_user');
        $this->join('supplier', 'barang_masuk.id_supplier = supplier.id_supplier', 'left');
        $this->join('users', 'barang_masuk.id_user = users.id_user', 'left');
        if ($id) {
            return $this->where('barang_masuk.id_barang_masuk', $id)->first();
        }
        return $this->orderBy('barang_masuk.created_at', 'DESC')->findAll();
    }

    public function getPaginated(int $page = 1, int $perPage = 10, string $search = '', array $filter = []): array
    {
        $builder = $this->builder();
        $builder->select('barang_masuk.*, supplier.nama_supplier, users.nama as nama_user');
        $builder->join('supplier', 'barang_masuk.id_supplier = supplier.id_supplier', 'left');
        $builder->join('users', 'barang_masuk.id_user = users.id_user', 'left');

        if ($search) {
            $builder->groupStart();
            $builder->like('barang_masuk.no_transaksi_masuk', $search);
            $builder->orLike('supplier.nama_supplier', $search);
            $builder->orLike('users.nama', $search);
            $builder->groupEnd();
        }

        if (!empty($filter['tanggal_awal'])) {
            $builder->where('barang_masuk.tanggal_masuk >=', $filter['tanggal_awal']);
        }
        if (!empty($filter['tanggal_akhir'])) {
            $builder->where('barang_masuk.tanggal_masuk <=', $filter['tanggal_akhir']);
        }
        if (!empty($filter['id_supplier'])) {
            $builder->where('barang_masuk.id_supplier', $filter['id_supplier']);
        }

        $total = $builder->countAllResults(false);
        $data = $builder->orderBy('barang_masuk.created_at', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResultArray();

        return ['data' => $data, 'total' => $total];
    }

    public function generateNoTransaksi(): string
    {
        $date = date('Ymd');
        $last = $this->select('no_transaksi_masuk')
            ->like('no_transaksi_masuk', "BM-$date-", 'after')
            ->orderBy('id_barang_masuk', 'DESC')
            ->first();
        if ($last) {
            $lastNum = (int) substr($last['no_transaksi_masuk'], -4);
            $newNum = $lastNum + 1;
        } else {
            $newNum = 1;
        }
        return 'BM-' . $date . '-' . str_pad($newNum, 4, '0', STR_PAD_LEFT);
    }
}
