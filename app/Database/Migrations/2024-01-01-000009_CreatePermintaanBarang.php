<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePermintaanBarang extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_permintaan' => [
                'type' => 'INT',
                'auto_increment' => true,
            ],
            'no_permintaan' => [
                'type' => 'VARCHAR',
                'constraint' => 30,
                'unique' => true,
            ],
            'tanggal_permintaan' => [
                'type' => 'DATE',
            ],
            'id_user_staff' => [
                'type' => 'INT',
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['pending', 'diproses', 'disetujui', 'ditolak', 'selesai'],
                'default' => 'pending',
            ],
            'catatan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'default' => null,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'default' => null,
            ],
        ]);
        $this->forge->addKey('id_permintaan', true);
        $this->forge->addForeignKey('id_user_staff', 'users', 'id_user', 'CASCADE', 'CASCADE');
        $this->forge->createTable('permintaan_barang');
    }

    public function down()
    {
        $this->forge->dropTable('permintaan_barang');
    }
}
