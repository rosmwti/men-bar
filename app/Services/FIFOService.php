<?php

namespace App\Services;

use App\Models\BarangMasukDetailModel;
use App\Models\StokKeluarModel;
use App\Models\StokKeluarDetailModel;
use App\Models\StokKeluarAlokasiModel;
use App\Models\PermintaanModel;
use App\Models\PermintaanDetailModel;

class FIFOService
{
    protected $detailModel;
    protected $stokKeluarModel;
    protected $stokKeluarDetailModel;
    protected $alokasiModel;
    protected $permintaanModel;
    protected $permintaanDetailModel;

    public function __construct()
    {
        $this->detailModel = new BarangMasukDetailModel();
        $this->stokKeluarModel = new StokKeluarModel();
        $this->stokKeluarDetailModel = new StokKeluarDetailModel();
        $this->alokasiModel = new StokKeluarAlokasiModel();
        $this->permintaanModel = new PermintaanModel();
        $this->permintaanDetailModel = new PermintaanDetailModel();
    }

    public function prosesFIFO(int $idPermintaan, int $idUserPurchase, string $keterangan = null): array
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $permintaan = $this->permintaanModel->find($idPermintaan);
            if (!$permintaan) {
                throw new \Exception('Permintaan tidak ditemukan.');
            }
            if ($permintaan['status'] !== 'disetujui') {
                throw new \Exception('Status permintaan harus "disetujui" untuk diproses FIFO.');
            }

            $detailPermintaan = $this->permintaanDetailModel->getWithBarang($idPermintaan);
            if (empty($detailPermintaan)) {
                throw new \Exception('Detail permintaan tidak ditemukan.');
            }

            $noTransaksi = $this->stokKeluarModel->generateNoTransaksi();
            $tanggalKeluar = date('Y-m-d');

            $idStokKeluar = $this->stokKeluarModel->insert([
                'no_transaksi_keluar' => $noTransaksi,
                'tanggal_keluar' => $tanggalKeluar,
                'id_permintaan' => $idPermintaan,
                'id_user_purchase' => $idUserPurchase,
                'keterangan' => $keterangan,
            ]);

            if (!$idStokKeluar) {
                throw new \Exception('Gagal membuat transaksi stok keluar.');
            }

            $alokasiDetails = [];

            foreach ($detailPermintaan as $detail) {
                $idBarang = $detail['id_barang'];
                $qtyDibutuhkan = $detail['qty_disetujui'] ?? $detail['qty_diminta'];

                if ($qtyDibutuhkan <= 0) {
                    continue;
                }

                $activeDetails = $this->detailModel->getActiveDetailsByBarang($idBarang);

                if (empty($activeDetails)) {
                    throw new \Exception("Stok tidak tersedia untuk barang: {$detail['nama_barang']}");
                }

                $totalAvailable = array_sum(array_column($activeDetails, 'qty_sisa'));
                if ($totalAvailable < $qtyDibutuhkan) {
                    throw new \Exception("Stok tidak mencukupi untuk barang: {$detail['nama_barang']}. Tersedia: $totalAvailable, dibutuhkan: $qtyDibutuhkan");
                }

                $idKeluarDetail = $this->stokKeluarDetailModel->insert([
                    'id_stok_keluar' => $idStokKeluar,
                    'id_barang' => $idBarang,
                    'qty_keluar' => $qtyDibutuhkan,
                ]);

                if (!$idKeluarDetail) {
                    throw new \Exception('Gagal membuat detail stok keluar.');
                }

                $sisaKebutuhan = $qtyDibutuhkan;
                $alokasiUsed = [];

                foreach ($activeDetails as $item) {
                    if ($sisaKebutuhan <= 0) {
                        break;
                    }

                    $ambil = min($sisaKebutuhan, $item['qty_sisa']);

                    $this->alokasiModel->insert([
                        'id_keluar_detail' => $idKeluarDetail,
                        'id_masuk_detail' => $item['id_masuk_detail'],
                        'qty_diambil' => $ambil,
                    ]);

                    $newQtySisa = $item['qty_sisa'] - $ambil;
                    $newStatus = $newQtySisa <= 0 ? 'habis' : $this->determineStatus($item['tanggal_expired']);

                    $this->detailModel->update($item['id_masuk_detail'], [
                        'qty_sisa' => $newQtySisa,
                        'status_stok' => $newStatus,
                    ]);

                    $alokasiUsed[] = [
                        'id_masuk_detail' => $item['id_masuk_detail'],
                        'tanggal_expired' => $item['tanggal_expired'],
                        'qty_diambil' => $ambil,
                    ];

                    $sisaKebutuhan -= $ambil;
                }

                $alokasiDetails[] = [
                    'id_barang' => $idBarang,
                    'nama_barang' => $detail['nama_barang'],
                    'qty_keluar' => $qtyDibutuhkan,
                    'alokasi' => $alokasiUsed,
                ];
            }

            $this->permintaanModel->update($idPermintaan, ['status' => 'selesai']);

            if ($db->transStatus() === false) {
                $db->transRollback();
                throw new \Exception('Transaksi FIFO gagal, rollback dilakukan.');
            }

            $db->transCommit();

            return [
                'success' => true,
                'message' => 'Stok keluar berhasil diproses dengan metode FIFO.',
                'data' => [
                    'id_stok_keluar' => $idStokKeluar,
                    'no_transaksi_keluar' => $noTransaksi,
                    'tanggal_keluar' => $tanggalKeluar,
                    'detail' => $alokasiDetails,
                ],
            ];
        } catch (\Exception $e) {
            $db->transRollback();
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    private function determineStatus(string $tanggalExpired): string
    {
        $today = strtotime(date('Y-m-d'));
        $expired = strtotime($tanggalExpired);
        $diffDays = ($expired - $today) / (60 * 60 * 24);

        if ($diffDays <= 0) return 'expired';
        if ($diffDays <= 30) return 'hampir_expired';
        return 'aktif';
    }
}
