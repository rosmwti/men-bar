<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * @deprecated Stok batch system removed. FIFO now uses barang_masuk_detail directly.
 */
class StokBatchModel extends Model
{
    protected $table = 'stok_batch';
    protected $primaryKey = 'id_batch';
    protected $allowedFields = [];
}
