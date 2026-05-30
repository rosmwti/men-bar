<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStokKeluarDetail extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_keluar_detail' => [
                'type' => 'INT',
                'auto_increment' => true,
            ],
            'id_stok_keluar' => [
                'type' => 'INT',
            ],
            'id_barang' => [
                'type' => 'INT',
            ],
            'qty_keluar' => [
                'type' => 'INT',
            ],
        ]);
        $this->forge->addKey('id_keluar_detail', true);
        $this->forge->addForeignKey('id_stok_keluar', 'stok_keluar', 'id_stok_keluar', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_barang', 'barang', 'id_barang', 'CASCADE', 'CASCADE');
        $this->forge->createTable('stok_keluar_detail');
    }

    public function down()
    {
        $this->forge->dropTable('stok_keluar_detail');
    }
}
