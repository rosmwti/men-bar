<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\SupplierModel;
use CodeIgniter\API\ResponseTrait;

class Supplier extends BaseController
{
    use ResponseTrait;

    public function index()
    {
        helper('api');
        $model = new SupplierModel();

        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = (int) ($this->request->getGet('per_page') ?? 10);
        $search = $this->request->getGet('search') ?? '';

        $result = $model->getPaginated($page, $perPage, $search);

        return responsePaginated($result['data'], $result['total'], $page, $perPage, 'Daftar supplier.');
    }

    public function show($id = null)
    {
        helper('api');
        $model = new SupplierModel();
        $data = $model->find($id);

        if (!$data) {
            return responseError('Supplier tidak ditemukan.', 404);
        }

        return responseJSON($data, 200, 'Detail supplier.');
    }

    public function create()
    {
        helper('api');
        $model = new SupplierModel();

        $rules = [
            'nama_supplier' => 'required|max_length[100]',
            'alamat' => 'permit_empty',
            'no_telp' => 'permit_empty|max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return responseError('Validasi gagal.', 400, $this->validator->getErrors());
        }

        $data = [
            'nama_supplier' => $this->request->getVar('nama_supplier'),
            'alamat' => $this->request->getVar('alamat'),
            'no_telp' => $this->request->getVar('no_telp'),
        ];

        if ($model->insert($data)) {
            return responseJSON(['id_supplier' => $model->insertID], 201, 'Supplier berhasil ditambahkan.');
        }

        return responseError('Gagal menambahkan supplier.', 500);
    }

    public function update($id = null)
    {
        helper('api');
        $model = new SupplierModel();

        if (!$model->find($id)) {
            return responseError('Supplier tidak ditemukan.', 404);
        }

        $rules = [
            'nama_supplier' => 'required|max_length[100]',
            'alamat' => 'permit_empty',
            'no_telp' => 'permit_empty|max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return responseError('Validasi gagal.', 400, $this->validator->getErrors());
        }

        $data = [
            'nama_supplier' => $this->request->getVar('nama_supplier'),
            'alamat' => $this->request->getVar('alamat'),
            'no_telp' => $this->request->getVar('no_telp'),
        ];

        if ($model->update($id, $data)) {
            return responseJSON(null, 200, 'Supplier berhasil diupdate.');
        }

        return responseError('Gagal mengupdate supplier.', 500);
    }

    public function delete($id = null)
    {
        helper('api');
        $model = new SupplierModel();

        if (!$model->find($id)) {
            return responseError('Supplier tidak ditemukan.', 404);
        }

        if ($model->delete($id)) {
            return responseJSON(null, 200, 'Supplier berhasil dihapus.');
        }

        return responseError('Gagal menghapus supplier.', 500);
    }
}
