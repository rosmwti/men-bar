<?php

namespace App\Models;

use CodeIgniter\Model;

class PermintaanModel extends Model
{
    protected $table = 'permintaan_barang';
    protected $primaryKey = 'id_permintaan';
    protected $allowedFields = [
        'no_permintaan', 'tanggal_permintaan', 'id_user_staff',
        'status', 'catatan'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getWithRelations($id = null, $userId = null)
    {
        $this->select('permintaan_barang.*, users.nama as nama_staff');
        $this->join('users', 'permintaan_barang.id_user_staff = users.id_user', 'left');

        if ($id) {
            return $this->where('permintaan_barang.id_permintaan', $id)->first();
        }
        if ($userId) {
            $this->where('permintaan_barang.id_user_staff', $userId);
        }
        return $this->orderBy('permintaan_barang.created_at', 'DESC')->findAll();
    }

    public function getPaginated(int $page = 1, int $perPage = 10, string $search = '', array $filter = [], ?int $userId = null): array
    {
        $builder = $this->builder();
        $builder->select('permintaan_barang.*, users.nama as nama_staff');
        $builder->join('users', 'permintaan_barang.id_user_staff = users.id_user', 'left');

        if ($userId) {
            $builder->where('permintaan_barang.id_user_staff', $userId);
        }

        if ($search) {
            $builder->groupStart();
            $builder->like('permintaan_barang.no_permintaan', $search);
            $builder->orLike('users.nama', $search);
            $builder->groupEnd();
        }

        if (!empty($filter['status'])) {
            $builder->where('permintaan_barang.status', $filter['status']);
        }

        $total = $builder->countAllResults(false);
        $data = $builder->orderBy('permintaan_barang.created_at', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResultArray();

        return ['data' => $data, 'total' => $total];
    }

    public function generateNoPermintaan(): string
    {
        $date = date('Ymd');
        $last = $this->select('no_permintaan')
            ->like('no_permintaan', "PR-$date-", 'after')
            ->orderBy('id_permintaan', 'DESC')
            ->first();
        if ($last) {
            $lastNum = (int) substr($last['no_permintaan'], -4);
            $newNum = $lastNum + 1;
        } else {
            $newNum = 1;
        }
        return 'PR-' . $date . '-' . str_pad($newNum, 4, '0', STR_PAD_LEFT);
    }
}
