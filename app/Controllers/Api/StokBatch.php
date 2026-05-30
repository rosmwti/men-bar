<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\BarangMasukDetailModel;
use CodeIgniter\API\ResponseTrait;

class StokBatch extends BaseController
{
    use ResponseTrait;

    public function index()
    {
        helper('api');
        $model = new BarangMasukDetailModel();

        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = (int) ($this->request->getGet('per_page') ?? 10);
        $search = $this->request->getGet('search') ?? '';
        $filter = [];
        if ($this->request->getGet('barang_id')) $filter['barang_id'] = $this->request->getGet('barang_id');
        if ($this->request->getGet('status')) $filter['status'] = $this->request->getGet('status');

        $result = $model->getWithRelationsPaginated($page, $perPage, $search, $filter);
        return responsePaginated($result['data'], $result['total'], $page, $perPage, 'Daftar stok (barang masuk detail).');
    }

    public function show($id = null)
    {
        helper('api');
        $model = new BarangMasukDetailModel();
        $data = $model->find($id);

        if (!$data) {
            return responseError('Data stok tidak ditemukan.', 404);
        }

        return responseJSON($data, 200, 'Detail stok.');
    }
}
