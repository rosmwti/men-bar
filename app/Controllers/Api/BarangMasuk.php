<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\BarangMasukModel;
use App\Models\BarangMasukDetailModel;
use App\Models\BarangModel;
use App\Services\BatchService;
use CodeIgniter\API\ResponseTrait;

class BarangMasuk extends BaseController
{
    use ResponseTrait;

    public function index()
    {
        helper('api');
        $model = new BarangMasukModel();

        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = (int) ($this->request->getGet('per_page') ?? 10);
        $search = $this->request->getGet('search') ?? '';
        $filter = [];
        if ($this->request->getGet('tanggal_awal')) $filter['tanggal_awal'] = $this->request->getGet('tanggal_awal');
        if ($this->request->getGet('tanggal_akhir')) $filter['tanggal_akhir'] = $this->request->getGet('tanggal_akhir');
        if ($this->request->getGet('id_supplier')) $filter['id_supplier'] = $this->request->getGet('id_supplier');

        $result = $model->getPaginated($page, $perPage, $search, $filter);
        return responsePaginated($result['data'], $result['total'], $page, $perPage, 'Daftar barang masuk.');
    }

    public function show($id = null)
    {
        helper('api');
        $model = new BarangMasukModel();
        $data = $model->getWithRelations($id);

        if (!$data) {
            return responseError('Transaksi barang masuk tidak ditemukan.', 404);
        }

        $detailModel = new BarangMasukDetailModel();
        $data['detail'] = $detailModel->getWithBarang($id);

        return responseJSON($data, 200, 'Detail barang masuk.');
    }

    public function create()
    {
        helper('api');
        $batchService = new BatchService();
        $barangModel = new BarangModel();

        $rules = [
            'nama_bahan' => 'required|max_length[100]',
            'id_supplier' => 'required|is_natural_no_zero',
            'jumlah_masuk' => 'required|is_natural_no_zero',
            'harga_beli' => 'required|numeric',
            'tanggal_masuk' => 'required|valid_date',
            'tanggal_expired' => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return responseError('Validasi gagal.', 400, $this->validator->getErrors());
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            helper('auth');
            $userData = getUserData();

            $namaBahan = trim($this->request->getVar('nama_bahan'));
            $idBarang = null;
            $barangBaru = false;

            // Cari barang yang sudah ada
            $existing = $barangModel->where('nama_barang', $namaBahan)->first();

            if ($existing) {
                $idBarang = $existing['id_barang'];
            } else {
                // Buat barang baru
                $kodeBarang = $this->generateKodeBarang($namaBahan);
                $idKategori = $this->request->getVar('id_kategori');
                $idSatuan = $this->request->getVar('id_satuan');

                if (!$idKategori || !$idSatuan) {
                    throw new \Exception('Kategori dan Satuan wajib diisi untuk barang baru.');
                }

                $idBarang = $barangModel->insert([
                    'kode_barang' => $kodeBarang,
                    'nama_barang' => $namaBahan,
                    'id_kategori' => $idKategori,
                    'id_satuan' => $idSatuan,
                    'stok_minimum' => 0,
                    'batas_warning_expired' => 30,
                    'status' => 'aktif',
                ]);

                if (!$idBarang) {
                    throw new \Exception('Gagal membuat barang baru.');
                }
                $barangBaru = true;
            }

            // Buat header barang masuk
            $model = new BarangMasukModel();
            $noTransaksi = $model->generateNoTransaksi();

            $headerId = $model->insert([
                'no_transaksi_masuk' => $noTransaksi,
                'tanggal_masuk' => $this->request->getVar('tanggal_masuk'),
                'id_supplier' => $this->request->getVar('id_supplier'),
                'id_user' => $userData->id_user,
                'keterangan' => $this->request->getVar('keterangan'),
            ]);

            if (!$headerId) {
                throw new \Exception('Gagal membuat transaksi barang masuk.');
            }

            // Buat detail barang masuk
            $detailModel = new BarangMasukDetailModel();
            $jumlahMasuk = (int) $this->request->getVar('jumlah_masuk');
            $tanggalExpired = $this->request->getVar('tanggal_expired');
            $statusStok = $batchService->determineStatusStok($tanggalExpired);

            $detailId = $detailModel->insert([
                'id_barang_masuk' => $headerId,
                'id_barang' => $idBarang,
                'jumlah_masuk' => $jumlahMasuk,
                'qty_sisa' => $jumlahMasuk,
                'status_stok' => $statusStok,
                'tanggal_expired' => $tanggalExpired,
                'harga_beli' => $this->request->getVar('harga_beli'),
            ]);

            if (!$detailId) {
                throw new \Exception('Gagal menyimpan detail barang masuk.');
            }

            if ($db->transStatus() === false) {
                $db->transRollback();
                return responseError('Transaksi gagal, rollback dilakukan.', 500);
            }

            $db->transCommit();

            return responseJSON([
                'id_barang_masuk' => $headerId,
                'no_transaksi_masuk' => $noTransaksi,
                'id_barang' => $idBarang,
                'barang_baru' => $barangBaru,
            ], 201, 'Barang masuk berhasil ditambahkan.');
        } catch (\Exception $e) {
            $db->transRollback();
            return responseError($e->getMessage(), 500);
        }
    }

    private function generateKodeBarang(string $nama): string
    {
        $prefix = 'BRG';
        $date = date('ymd');
        $barangModel = new BarangModel();
        $last = $barangModel->like('kode_barang', "$prefix-$date-", 'after')
            ->orderBy('id_barang', 'DESC')
            ->first();

        if ($last) {
            $lastNum = (int) substr($last['kode_barang'], -4);
            $newNum = $lastNum + 1;
        } else {
            $newNum = 1;
        }

        return $prefix . '-' . $date . '-' . str_pad($newNum, 4, '0', STR_PAD_LEFT);
    }
}
