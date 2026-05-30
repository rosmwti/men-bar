<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * @deprecated Stok keluar batch removed. Replaced by stok_keluar_alokasi.
 */
class StokKeluarBatchModel extends Model
{
    protected $table = 'stok_keluar_batch';
    protected $primaryKey = 'id_keluar_batch';
    protected $allowedFields = [];
}
