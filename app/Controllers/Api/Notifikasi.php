<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\NotifikasiModel;
use CodeIgniter\API\ResponseTrait;

class Notifikasi extends BaseController
{
    use ResponseTrait;

    public function index()
    {
        helper('api');
        $model = new NotifikasiModel();

        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = (int) ($this->request->getGet('per_page') ?? 10);
        $search = $this->request->getGet('search') ?? '';
        $filter = [];
        if ($this->request->getGet('status_baca')) {
            $filter['status_baca'] = $this->request->getGet('status_baca');
        }

        $result = $model->getPaginated($page, $perPage, $search, $filter);

        return responsePaginated($result['data'], $result['total'], $page, $perPage, 'Daftar notifikasi expired.');
    }

    public function baca($id = null)
    {
        helper('api');
        $model = new NotifikasiModel();

        if (!$model->find($id)) {
            return responseError('Notifikasi tidak ditemukan.', 404);
        }

        $model->update($id, ['status_baca' => 'sudah_dibaca']);

        return responseJSON(null, 200, 'Notifikasi ditandai sudah dibaca.');
    }

    public function bacaSemua()
    {
        helper('api');
        $model = new NotifikasiModel();

        $model->where('status_baca', 'belum_dibaca')
            ->set(['status_baca' => 'sudah_dibaca'])
            ->update();

        return responseJSON(null, 200, 'Semua notifikasi ditandai sudah dibaca.');
    }
}
