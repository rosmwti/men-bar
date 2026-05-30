<?php

namespace App\Services;

use App\Models\BarangMasukDetailModel;
use App\Models\NotifikasiModel;

class ExpiredService
{
    protected $detailModel;
    protected $notifikasiModel;

    public function __construct()
    {
        $this->detailModel = new BarangMasukDetailModel();
        $this->notifikasiModel = new NotifikasiModel();
    }

    public function updateExpiredDetails(): array
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $today = date('Y-m-d');
            $thirtyDaysLater = date('Y-m-d', strtotime('+30 days'));
            $updatedCount = 0;
            $notifikasiCount = 0;

            // Update expired
            $expiredItems = $this->detailModel
                ->where('tanggal_expired <=', $today)
                ->where('status_stok !=', 'habis')
                ->where('status_stok !=', 'expired')
                ->where('qty_sisa >', 0)
                ->findAll();

            foreach ($expiredItems as $item) {
                $this->detailModel->update($item['id_masuk_detail'], [
                    'status_stok' => 'expired',
                ]);

                $existingNotif = $this->notifikasiModel
                    ->where('id_masuk_detail', $item['id_masuk_detail'])
                    ->where('jenis_notifikasi', 'expired')
                    ->first();

                if (!$existingNotif) {
                    $this->notifikasiModel->insert([
                        'id_masuk_detail' => $item['id_masuk_detail'],
                        'jenis_notifikasi' => 'expired',
                        'tanggal_notifikasi' => $today,
                        'status_baca' => 'belum_dibaca',
                    ]);
                    $notifikasiCount++;
                }
                $updatedCount++;
            }

            // Update hampir expired
            $hampirExpiredItems = $this->detailModel
                ->where('tanggal_expired >', $today)
                ->where('tanggal_expired <=', $thirtyDaysLater)
                ->where('status_stok', 'aktif')
                ->where('qty_sisa >', 0)
                ->findAll();

            foreach ($hampirExpiredItems as $item) {
                $this->detailModel->update($item['id_masuk_detail'], [
                    'status_stok' => 'hampir_expired',
                ]);

                $existingNotif = $this->notifikasiModel
                    ->where('id_masuk_detail', $item['id_masuk_detail'])
                    ->where('jenis_notifikasi', 'hampir_expired')
                    ->first();

                if (!$existingNotif) {
                    $this->notifikasiModel->insert([
                        'id_masuk_detail' => $item['id_masuk_detail'],
                        'jenis_notifikasi' => 'hampir_expired',
                        'tanggal_notifikasi' => $today,
                        'status_baca' => 'belum_dibaca',
                    ]);
                    $notifikasiCount++;
                }
                $updatedCount++;
            }

            if ($db->transStatus() === false) {
                $db->transRollback();
                return ['success' => false, 'message' => 'Gagal update expired.'];
            }

            $db->transCommit();

            return [
                'success' => true,
                'message' => "Berhasil update $updatedCount item. $notifikasiCount notifikasi baru.",
                'data' => [
                    'updated_items' => $updatedCount,
                    'new_notifications' => $notifikasiCount,
                ],
            ];
        } catch (\Exception $e) {
            $db->transRollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}
