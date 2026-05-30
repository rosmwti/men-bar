<?php

namespace App\Services;

use App\Models\BarangMasukDetailModel;
use App\Models\BarangModel;

class StokService
{
    protected $detailModel;
    protected $barangModel;

    public function __construct()
    {
        $this->detailModel = new BarangMasukDetailModel();
        $this->barangModel = new BarangModel();
    }

    public function getStokPerBarang(array $filter = []): array
    {
        $barangList = $this->barangModel->getWithRelations();

        $result = [];
        foreach ($barangList as $barang) {
            $totalStok = $this->detailModel->getTotalStokByBarang($barang['id_barang']);

            $details = $this->detailModel
                ->where('id_barang', $barang['id_barang'])
                ->where('qty_sisa >', 0)
                ->findAll();

            $expiredCount = 0;
            $hampirExpiredCount = 0;
            $aktifCount = 0;

            foreach ($details as $detail) {
                switch ($detail['status_stok']) {
                    case 'expired': $expiredCount++; break;
                    case 'hampir_expired': $hampirExpiredCount++; break;
                    case 'aktif': $aktifCount++; break;
                }
            }

            if (!empty($filter['status'])) {
                $hasStatus = false;
                foreach ($details as $detail) {
                    if ($detail['status_stok'] === $filter['status']) {
                        $hasStatus = true;
                        break;
                    }
                }
                if (!$hasStatus) continue;
            }

            $result[] = [
                'id_barang' => $barang['id_barang'],
                'kode_barang' => $barang['kode_barang'],
                'nama_barang' => $barang['nama_barang'],
                'kategori' => $barang['nama_kategori'],
                'satuan' => $barang['nama_satuan'],
                'stok_minimum' => $barang['stok_minimum'],
                'total_stok' => $totalStok,
                'total_aktif' => $aktifCount,
                'total_hampir_expired' => $hampirExpiredCount,
                'total_expired' => $expiredCount,
                'total_detail' => count($details),
            ];
        }

        return $result;
    }

    public function getMutasi(array $filter = []): array
    {
        $db = \Config\Database::connect();

        $startDate = $filter['start_date'] ?? date('Y-m-d', strtotime('-30 days'));
        $endDate = $filter['end_date'] ?? date('Y-m-d');

        $sql = "
            SELECT 'MASUK' as tipe, bm.tanggal_masuk as tanggal, bm.no_transaksi_masuk as no_transaksi,
                   b.nama_barang, bmd.jumlah_masuk as qty, s.nama_supplier as relasi
            FROM barang_masuk bm
            JOIN barang_masuk_detail bmd ON bm.id_barang_masuk = bmd.id_barang_masuk
            JOIN barang b ON bmd.id_barang = b.id_barang
            LEFT JOIN supplier s ON bm.id_supplier = s.id_supplier
            WHERE bm.tanggal_masuk BETWEEN ? AND ?

            UNION ALL

            SELECT 'KELUAR' as tipe, sk.tanggal_keluar as tanggal, sk.no_transaksi_keluar as no_transaksi,
                   b.nama_barang, skd.qty_keluar as qty, pb.no_permintaan as relasi
            FROM stok_keluar sk
            JOIN stok_keluar_detail skd ON sk.id_stok_keluar = skd.id_stok_keluar
            JOIN barang b ON skd.id_barang = b.id_barang
            LEFT JOIN permintaan_barang pb ON sk.id_permintaan = pb.id_permintaan
            WHERE sk.tanggal_keluar BETWEEN ? AND ?

            ORDER BY tanggal DESC
        ";

        $query = $db->query($sql, [$startDate, $endDate, $startDate, $endDate]);
        return $query->getResultArray();
    }
}
