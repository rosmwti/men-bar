<?php

namespace App\Models;

use CodeIgniter\Model;

class NotifikasiModel extends Model
{
    protected $table = 'notifikasi_expired';
    protected $primaryKey = 'id_notifikasi';
    protected $allowedFields = [
        'id_masuk_detail', 'jenis_notifikasi', 'tanggal_notifikasi', 'status_baca'
    ];
    protected $useTimestamps = false;

    public function getWithDetail($id = null)
    {
        $this->select('notifikasi_expired.*, barang_masuk_detail.tanggal_expired, barang_masuk_detail.qty_sisa,
            barang.nama_barang, barang.kode_barang');
        $this->join('barang_masuk_detail', 'notifikasi_expired.id_masuk_detail = barang_masuk_detail.id_masuk_detail', 'left');
        $this->join('barang', 'barang_masuk_detail.id_barang = barang.id_barang', 'left');

        if ($id) {
            return $this->where('notifikasi_expired.id_notifikasi', $id)->first();
        }
        return $this->orderBy('notifikasi_expired.tanggal_notifikasi', 'DESC')
            ->orderBy('notifikasi_expired.status_baca', 'ASC')
            ->findAll();
    }

    public function getPaginated(int $page = 1, int $perPage = 10, string $search = '', array $filter = []): array
    {
        $builder = $this->builder();
        $builder->select('notifikasi_expired.*, barang_masuk_detail.tanggal_expired, barang_masuk_detail.qty_sisa,
            barang.nama_barang, barang.kode_barang');
        $builder->join('barang_masuk_detail', 'notifikasi_expired.id_masuk_detail = barang_masuk_detail.id_masuk_detail', 'left');
        $builder->join('barang', 'barang_masuk_detail.id_barang = barang.id_barang', 'left');

        if ($search) {
            $builder->groupStart();
            $builder->like('barang.nama_barang', $search);
            $builder->orLike('barang.kode_barang', $search);
            $builder->groupEnd();
        }

        if (!empty($filter['status_baca'])) {
            $builder->where('notifikasi_expired.status_baca', $filter['status_baca']);
        }

        $total = $builder->countAllResults(false);
        $data = $builder->orderBy('notifikasi_expired.tanggal_notifikasi', 'DESC')
            ->orderBy('notifikasi_expired.status_baca', 'ASC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResultArray();

        return ['data' => $data, 'total' => $total];
    }

    public function countUnread(): int
    {
        return $this->where('status_baca', 'belum_dibaca')->countAllResults();
    }
}
