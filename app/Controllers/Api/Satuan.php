<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\SatuanModel;
use CodeIgniter\API\ResponseTrait;

class Satuan extends BaseController
{
    use ResponseTrait;

    public function index()
    {
        helper('api');
        $model = new SatuanModel();

        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = (int) ($this->request->getGet('per_page') ?? 10);
        $search = $this->request->getGet('search') ?? '';

        $result = $model->getPaginated($page, $perPage, $search);

        return responsePaginated($result['data'], $result['total'], $page, $perPage, 'Daftar satuan barang.');
    }

    public function show($id = null)
    {
        helper('api');
        $model = new SatuanModel();
        $data = $model->find($id);

        if (!$data) {
            return responseError('Satuan tidak ditemukan.', 404);
        }

        return responseJSON($data, 200, 'Detail satuan.');
    }

    public function create()
    {
        helper('api');
        $model = new SatuanModel();

        $rules = [
            'nama_satuan' => 'required|max_length[50]',
        ];

        if (!$this->validate($rules)) {
            return responseError('Validasi gagal.', 400, $this->validator->getErrors());
        }

        $data = ['nama_satuan' => $this->request->getVar('nama_satuan')];

        if ($model->insert($data)) {
            return responseJSON(['id_satuan' => $model->insertID], 201, 'Satuan berhasil ditambahkan.');
        }

        return responseError('Gagal menambahkan satuan.', 500);
    }

    public function update($id = null)
    {
        helper('api');
        $model = new SatuanModel();

        if (!$model->find($id)) {
            return responseError('Satuan tidak ditemukan.', 404);
        }

        $rules = [
            'nama_satuan' => 'required|max_length[50]',
        ];

        if (!$this->validate($rules)) {
            return responseError('Validasi gagal.', 400, $this->validator->getErrors());
        }

        $data = ['nama_satuan' => $this->request->getVar('nama_satuan')];

        if ($model->update($id, $data)) {
            return responseJSON(null, 200, 'Satuan berhasil diupdate.');
        }

        return responseError('Gagal mengupdate satuan.', 500);
    }

    public function delete($id = null)
    {
        helper('api');
        $model = new SatuanModel();

        if (!$model->find($id)) {
            return responseError('Satuan tidak ditemukan.', 404);
        }

        if ($model->delete($id)) {
            return responseJSON(null, 200, 'Satuan berhasil dihapus.');
        }

        return responseError('Gagal menghapus satuan.', 500);
    }
}
