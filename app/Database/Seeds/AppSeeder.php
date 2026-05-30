<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AppSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // Users
        $users = [
            [
                'nama'       => 'Purchase',
                'username'   => 'purchase',
                'password'   => password_hash('purchase123', PASSWORD_DEFAULT),
                'role'       => 'purchase',
                'status'     => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama'       => 'Staff Operasional',
                'username'   => 'staff',
                'password'   => password_hash('staff123', PASSWORD_DEFAULT),
                'role'       => 'staff',
                'status'     => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama'       => 'Owner',
                'username'   => 'owner',
                'password'   => password_hash('owner123', PASSWORD_DEFAULT),
                'role'       => 'owner',
                'status'     => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($users as $user) {
            $exists = $this->db->table('users')
                ->where('username', $user['username'])
                ->countAllResults();

            if ($exists == 0) {
                $this->db->table('users')->insert($user);
            }
        }

        // Kategori Barang
        $kategori = [
            [
                'nama_kategori' => 'Bahan Baku',
                'keterangan'    => 'Barang utama yang digunakan sebagai bahan produksi atau kebutuhan utama operasional',
            ],
            [
                'nama_kategori' => 'Barang Operasional',
                'keterangan'    => 'Barang pendukung kegiatan operasional harian',
            ],
        ];

        foreach ($kategori as $item) {
            $exists = $this->db->table('kategori_barang')
                ->where('nama_kategori', $item['nama_kategori'])
                ->countAllResults();

            if ($exists == 0) {
                $this->db->table('kategori_barang')->insert($item);
            }
        }

        // Satuan Barang sesuai gambar
        $satuan = [
            'Kg',
            'Gram',
            'Liter',
            'Ml',
            'Pcs',
            'Pack',
            'Botol',
            'Kaleng',
        ];

        foreach ($satuan as $namaSatuan) {
            $exists = $this->db->table('satuan_barang')
                ->where('nama_satuan', $namaSatuan)
                ->countAllResults();

            if ($exists == 0) {
                $this->db->table('satuan_barang')->insert([
                    'nama_satuan' => $namaSatuan,
                ]);
            }
        }

        // Supplier
        $suppliers = [
            [
                'nama_supplier' => 'PT. Sumber Bahan Baku',
                'alamat'        => 'Jakarta',
                'no_telp'       => '021-12345678',
            ],
            [
                'nama_supplier' => 'CV. Mitra Operasional',
                'alamat'        => 'Bandung',
                'no_telp'       => '022-87654321',
            ],
            [
                'nama_supplier' => 'UD. Berkah Logistik',
                'alamat'        => 'Surabaya',
                'no_telp'       => '031-11223344',
            ],
        ];

        foreach ($suppliers as $supplier) {
            $exists = $this->db->table('supplier')
                ->where('nama_supplier', $supplier['nama_supplier'])
                ->countAllResults();

            if ($exists == 0) {
                $this->db->table('supplier')->insert($supplier);
            }
        }

        echo "Seeder berhasil dijalankan.\n";
        echo "- 3 users: purchase, staff, owner\n";
        echo "- 2 kategori: Bahan Baku, Barang Operasional\n";
        echo "- 8 satuan: Kg, Gram, Liter, Ml, Pcs, Pack, Botol, Kaleng\n";
        echo "- 3 supplier\n";
    }
}