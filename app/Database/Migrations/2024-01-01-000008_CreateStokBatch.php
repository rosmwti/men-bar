<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStokBatch extends Migration
{
    public function up()
    {
        // DEPRECATED: stok_batch table removed. FIFO now uses barang_masuk_detail directly.
    }

    public function down()
    {
    }
}
