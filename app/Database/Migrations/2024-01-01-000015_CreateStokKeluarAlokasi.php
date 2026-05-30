<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStokKeluarAlokasi extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_alokasi' => [
                'type' => 'INT',
                'auto_increment' => true,
            ],
            'id_keluar_detail' => [
                'type' => 'INT',
            ],
            'id_masuk_detail' => [
                'type' => 'INT',
            ],
            'qty_diambil' => [
                'type' => 'INT',
            ],
        ]);
        $this->forge->addKey('id_alokasi', true);
        $this->forge->addForeignKey('id_keluar_detail', 'stok_keluar_detail', 'id_keluar_detail', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_masuk_detail', 'barang_masuk_detail', 'id_masuk_detail', 'CASCADE', 'CASCADE');
        $this->forge->createTable('stok_keluar_alokasi');
    }

    public function down()
    {
        $this->forge->dropTable('stok_keluar_alokasi');
    }
}
