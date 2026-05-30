<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePermintaanDetail extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_permintaan_detail' => [
                'type' => 'INT',
                'auto_increment' => true,
            ],
            'id_permintaan' => [
                'type' => 'INT',
            ],
            'id_barang' => [
                'type' => 'INT',
            ],
            'qty_diminta' => [
                'type' => 'INT',
            ],
            'qty_disetujui' => [
                'type' => 'INT',
                'null' => true,
            ],
            'catatan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id_permintaan_detail', true);
        $this->forge->addForeignKey('id_permintaan', 'permintaan_barang', 'id_permintaan', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_barang', 'barang', 'id_barang', 'CASCADE', 'CASCADE');
        $this->forge->createTable('permintaan_detail');
    }

    public function down()
    {
        $this->forge->dropTable('permintaan_detail');
    }
}
