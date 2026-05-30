<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\KategoriModel;
use CodeIgniter\API\ResponseTrait;

class Kategori extends BaseController
{
    use ResponseTrait;

    public function index()
    {
        helper('api');
        $model = new KategoriModel();

        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = (int) ($this->request->getGet('per_page') ?? 10);
        $search = $this->request->getGet('search') ?? '';

        $result = $model->getPaginated($page, $perPage, $search);

        return responsePaginated($result['data'], $result['total'], $page, $perPage, 'Daftar kategori barang.');
    }

    public function show($id = null)
    {
        helper('api');
        $model = new KategoriModel();
        $data = $model->find($id);

        if (!$data) {
            return responseError('Kategori tidak ditemukan.', 404);
        }

        return responseJSON($data, 200, 'Detail kategori.');
    }

    public function create()
    {
        helper('api');
        $model = new KategoriModel();

        $rules = [
            'nama_kategori' => 'required|max_length[100]',
            'keterangan' => 'permit_empty',
        ];

        if (!$this->validate($rules)) {
            return responseError('Validasi gagal.', 400, $this->validator->getErrors());
        }

        $data = [
            'nama_kategori' => $this->request->getVar('nama_kategori'),
            'keterangan' => $this->request->getVar('keterangan'),
        ];

        if ($model->insert($data)) {
            return responseJSON(['id_kategori' => $model->insertID], 201, 'Kategori berhasil ditambahkan.');
        }

        return responseError('Gagal menambahkan kategori.', 500);
    }

    public function update($id = null)
    {
        helper('api');
        $model = new KategoriModel();

        if (!$model->find($id)) {
            return responseError('Kategori tidak ditemukan.', 404);
        }

        $rules = [
            'nama_kategori' => 'required|max_length[100]',
            'keterangan' => 'permit_empty',
        ];

        if (!$this->validate($rules)) {
            return responseError('Validasi gagal.', 400, $this->validator->getErrors());
        }

        $data = [
            'nama_kategori' => $this->request->getVar('nama_kategori'),
            'keterangan' => $this->request->getVar('keterangan'),
        ];

        if ($model->update($id, $data)) {
            return responseJSON(null, 200, 'Kategori berhasil diupdate.');
        }

        return responseError('Gagal mengupdate kategori.', 500);
    }

    public function delete($id = null)
    {
        helper('api');
        $model = new KategoriModel();

        if (!$model->find($id)) {
            return responseError('Kategori tidak ditemukan.', 404);
        }

        if ($model->delete($id)) {
            return responseJSON(null, 200, 'Kategori berhasil dihapus.');
        }

        return responseError('Gagal menghapus kategori.', 500);
    }
}
