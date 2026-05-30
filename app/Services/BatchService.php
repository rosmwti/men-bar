<?php

namespace App\Services;

class BatchService
{
    /**
     * @deprecated Batch system removed.
     */
    public function generateNoBatch(int $idBarang, string $tanggalMasuk): string
    {
        return '';
    }

    public function determineStatusStok(string $tanggalExpired): string
    {
        $today = strtotime(date('Y-m-d'));
        $expired = strtotime($tanggalExpired);
        $diffDays = ($expired - $today) / (60 * 60 * 24);

        if ($diffDays <= 0) {
            return 'expired';
        }
        if ($diffDays <= 30) {
            return 'hampir_expired';
        }
        return 'aktif';
    }
}
