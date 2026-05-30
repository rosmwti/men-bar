<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBarangMasukDetail extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_masuk_detail' => [
                'type' => 'INT',
                'auto_increment' => true,
            ],
            'id_barang_masuk' => [
                'type' => 'INT',
            ],
            'id_barang' => [
                'type' => 'INT',
            ],
            'jumlah_masuk' => [
                'type' => 'INT',
            ],
            'qty_sisa' => [
                'type' => 'INT',
            ],
            'status_stok' => [
                'type' => "ENUM('aktif','hampir_expired','expired','habis')",
                'default' => 'aktif',
            ],
            'tanggal_expired' => [
                'type' => 'DATE',
            ],
            'harga_beli' => [
                'type' => 'DECIMAL',
                'constraint' => '12,2',
            ],
        ]);
        $this->forge->addKey('id_masuk_detail', true);
        $this->forge->addForeignKey('id_barang_masuk', 'barang_masuk', 'id_barang_masuk', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_barang', 'barang', 'id_barang', 'CASCADE', 'CASCADE');
        $this->forge->createTable('barang_masuk_detail');
    }

    public function down()
    {
        $this->forge->dropTable('barang_masuk_detail');
    }
}
