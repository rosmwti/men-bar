<?php

namespace App\Models;

use CodeIgniter\Model;

class SupplierModel extends Model
{
    protected $table = 'supplier';
    protected $primaryKey = 'id_supplier';
    protected $allowedFields = ['nama_supplier', 'alamat', 'no_telp'];
    protected $useTimestamps = false;

    protected $validationRules = [
        'nama_supplier' => 'required|max_length[100]',
        'no_telp' => 'permit_empty|max_length[20]',
    ];

    public function getPaginated(int $page = 1, int $perPage = 10, string $search = ''): array
    {
        $builder = $this->builder();

        if ($search) {
            $builder->groupStart();
            $builder->like('nama_supplier', $search);
            $builder->orLike('no_telp', $search);
            $builder->groupEnd();
        }

        $total = $builder->countAllResults(false);
        $data = $builder->orderBy('nama_supplier', 'ASC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResultArray();

        return ['data' => $data, 'total' => $total];
    }
}
