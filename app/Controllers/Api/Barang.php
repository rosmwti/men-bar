<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Models\BarangMasukDetailModel;
use CodeIgniter\API\ResponseTrait;

class Barang extends BaseController
{
    use ResponseTrait;

    public function index()
    {
        helper('api');
        $model = new BarangModel();
        $detailModel = new BarangMasukDetailModel();

        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = (int) ($this->request->getGet('per_page') ?? 10);
        $search = $this->request->getGet('search') ?? '';
        $filter = [];
        if ($this->request->getGet('status')) $filter['status'] = $this->request->getGet('status');

        $result = $model->getPaginated($page, $perPage, $search, $filter);

        foreach ($result['data'] as &$item) {
            $item['total_stok'] = $detailModel->getTotalStokByBarang($item['id_barang']);
        }

        return responsePaginated($result['data'], $result['total'], $page, $perPage, 'Daftar barang.');
    }

    public function show($id = null)
    {
        helper('api');
        $model = new BarangModel();
        $detailModel = new BarangMasukDetailModel();
        $data = $model->getWithRelations($id);

        if (!$data) {
            return responseError('Barang tidak ditemukan.', 404);
        }

        $data['total_stok'] = $detailModel->getTotalStokByBarang($id);
        return responseJSON($data, 200, 'Detail barang.');
    }

    public function update($id = null)
    {
        helper('api');
        $model = new BarangModel();

        if (!$model->find($id)) {
            return responseError('Barang tidak ditemukan.', 404);
        }

        $rules = [
            'kode_barang' => "required|max_length[30]|is_unique[barang.kode_barang,id_barang,$id]",
            'nama_barang' => 'required|max_length[100]',
            'id_kategori' => 'required|is_natural_no_zero',
            'id_satuan' => 'required|is_natural_no_zero',
            'stok_minimum' => 'permit_empty|integer',
            'batas_warning_expired' => 'permit_empty|integer',
            'status' => 'permit_empty|in_list[aktif,nonaktif]',
        ];

        if (!$this->validate($rules)) {
            return responseError('Validasi gagal.', 400, $this->validator->getErrors());
        }

        $data = [
            'kode_barang' => $this->request->getVar('kode_barang'),
            'nama_barang' => $this->request->getVar('nama_barang'),
            'id_kategori' => $this->request->getVar('id_kategori'),
            'id_satuan' => $this->request->getVar('id_satuan'),
            'stok_minimum' => $this->request->getVar('stok_minimum') ?? 0,
            'batas_warning_expired' => $this->request->getVar('batas_warning_expired') ?? 30,
            'status' => $this->request->getVar('status') ?? 'aktif',
        ];

        if ($model->update($id, $data)) {
            return responseJSON(null, 200, 'Barang berhasil diupdate.');
        }

        return responseError('Gagal mengupdate barang.', 500);
    }
}
