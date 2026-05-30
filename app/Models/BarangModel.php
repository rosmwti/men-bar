<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';
    protected $allowedFields = [
        'kode_barang', 'nama_barang', 'id_kategori', 'id_satuan',
        'stok_minimum', 'batas_warning_expired', 'status'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'kode_barang' => 'required|max_length[30]|is_unique[barang.kode_barang,id_barang,{id_barang}]',
        'nama_barang' => 'required|max_length[100]',
        'id_kategori' => 'required|is_natural_no_zero',
        'id_satuan' => 'required|is_natural_no_zero',
    ];

    public function getWithRelations($id = null)
    {
        $this->select('barang.*, kategori_barang.nama_kategori, satuan_barang.nama_satuan');
        $this->join('kategori_barang', 'barang.id_kategori = kategori_barang.id_kategori', 'left');
        $this->join('satuan_barang', 'barang.id_satuan = satuan_barang.id_satuan', 'left');
        if ($id) {
            return $this->where('barang.id_barang', $id)->first();
        }
        return $this->findAll();
    }

    public function getPaginated(int $page = 1, int $perPage = 10, string $search = '', array $filter = []): array
    {
        $builder = $this->builder();
        $builder->select('barang.*, kategori_barang.nama_kategori, satuan_barang.nama_satuan');
        $builder->join('kategori_barang', 'barang.id_kategori = kategori_barang.id_kategori', 'left');
        $builder->join('satuan_barang', 'barang.id_satuan = satuan_barang.id_satuan', 'left');

        if ($search) {
            $builder->groupStart();
            $builder->like('barang.kode_barang', $search);
            $builder->orLike('barang.nama_barang', $search);
            $builder->orLike('kategori_barang.nama_kategori', $search);
            $builder->groupEnd();
        }

        if (!empty($filter['status'])) {
            $builder->where('barang.status', $filter['status']);
        }

        $total = $builder->countAllResults(false);
        $data = $builder->orderBy('barang.nama_barang', 'ASC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResultArray();

        return ['data' => $data, 'total' => $total];
    }
}
