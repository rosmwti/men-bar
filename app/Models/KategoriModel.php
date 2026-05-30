<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table = 'kategori_barang';
    protected $primaryKey = 'id_kategori';
    protected $allowedFields = ['nama_kategori', 'keterangan'];
    protected $useTimestamps = false;

    protected $validationRules = [
        'nama_kategori' => 'required|max_length[100]',
    ];

    public function getPaginated(int $page = 1, int $perPage = 10, string $search = ''): array
    {
        $builder = $this->builder();

        if ($search) {
            $builder->groupStart();
            $builder->like('nama_kategori', $search);
            $builder->orLike('keterangan', $search);
            $builder->groupEnd();
        }

        $total = $builder->countAllResults(false);
        $data = $builder->orderBy('nama_kategori', 'ASC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResultArray();

        return ['data' => $data, 'total' => $total];
    }
}
