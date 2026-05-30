<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNotifikasiExpired extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_notifikasi' => [
                'type' => 'INT',
                'auto_increment' => true,
            ],
            'id_masuk_detail' => [
                'type' => 'INT',
            ],
            'jenis_notifikasi' => [
                'type' => "ENUM('hampir_expired','expired')",
            ],
            'tanggal_notifikasi' => [
                'type' => 'DATE',
            ],
            'status_baca' => [
                'type' => "ENUM('belum_dibaca','sudah_dibaca')",
                'default' => 'belum_dibaca',
            ],
        ]);
        $this->forge->addKey('id_notifikasi', true);
        $this->forge->addForeignKey('id_masuk_detail', 'barang_masuk_detail', 'id_masuk_detail', 'CASCADE', 'CASCADE');
        $this->forge->createTable('notifikasi_expired');
    }

    public function down()
    {
        $this->forge->dropTable('notifikasi_expired');
    }
}
