<?php

namespace App\Models;

use CodeIgniter\Model;

class SatuanModel extends Model
{
    protected $table = 'satuan_barang';
    protected $primaryKey = 'id_satuan';
    protected $allowedFields = ['nama_satuan'];
    protected $useTimestamps = false;

    protected $validationRules = [
        'nama_satuan' => 'required|max_length[50]',
    ];

    public function getPaginated(int $page = 1, int $perPage = 10, string $search = ''): array
    {
        $builder = $this->builder();

        if ($search) {
            $builder->like('nama_satuan', $search);
        }

        $total = $builder->countAllResults(false);
        $data = $builder->orderBy('nama_satuan', 'ASC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResultArray();

        return ['data' => $data, 'total' => $total];
    }
}
