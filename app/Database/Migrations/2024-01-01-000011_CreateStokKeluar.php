<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStokKeluar extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_stok_keluar' => [
                'type' => 'INT',
                'auto_increment' => true,
            ],
            'no_transaksi_keluar' => [
                'type' => 'VARCHAR',
                'constraint' => 30,
                'unique' => true,
            ],
            'tanggal_keluar' => [
                'type' => 'DATE',
            ],
            'id_permintaan' => [
                'type' => 'INT',
            ],
            'id_user_purchase' => [
                'type' => 'INT',
            ],
            'keterangan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'default' => null,
            ],
        ]);
        $this->forge->addKey('id_stok_keluar', true);
        $this->forge->addForeignKey('id_permintaan', 'permintaan_barang', 'id_permintaan', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_user_purchase', 'users', 'id_user', 'CASCADE', 'CASCADE');
        $this->forge->createTable('stok_keluar');
    }

    public function down()
    {
        $this->forge->dropTable('stok_keluar');
    }
}
