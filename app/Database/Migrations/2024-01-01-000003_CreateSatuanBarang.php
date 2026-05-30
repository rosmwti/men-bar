<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSatuanBarang extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_satuan' => [
                'type' => 'INT',
                'auto_increment' => true,
            ],
            'nama_satuan' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
        ]);
        $this->forge->addKey('id_satuan', true);
        $this->forge->createTable('satuan_barang');
    }

    public function down()
    {
        $this->forge->dropTable('satuan_barang');
    }
}
