<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\StokKeluarModel;
use App\Models\StokKeluarDetailModel;
use App\Models\StokKeluarAlokasiModel;
use App\Services\FIFOService;
use CodeIgniter\API\ResponseTrait;

class StokKeluar extends BaseController
{
    use ResponseTrait;

    protected $fifoService;

    public function __construct()
    {
        $this->fifoService = new FIFOService();
    }

    public function index()
    {
        helper('api');
        $model = new StokKeluarModel();

        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = (int) ($this->request->getGet('per_page') ?? 10);
        $search = $this->request->getGet('search') ?? '';
        $filter = [];
        if ($this->request->getGet('tanggal_awal')) $filter['tanggal_awal'] = $this->request->getGet('tanggal_awal');
        if ($this->request->getGet('tanggal_akhir')) $filter['tanggal_akhir'] = $this->request->getGet('tanggal_akhir');

        $result = $model->getPaginated($page, $perPage, $search, $filter);
        return responsePaginated($result['data'], $result['total'], $page, $perPage, 'Daftar stok keluar.');
    }

    public function show($id = null)
    {
        helper('api');
        $model = new StokKeluarModel();
        $data = $model->getWithRelations($id);

        if (!$data) {
            return responseError('Transaksi stok keluar tidak ditemukan.', 404);
        }

        $detailModel = new StokKeluarDetailModel();
        $detailItems = $detailModel->getWithBarang($id);

        $alokasiModel = new StokKeluarAlokasiModel();
        foreach ($detailItems as &$item) {
            $item['alokasi'] = $alokasiModel->getWithDetail($item['id_keluar_detail']);
        }

        $data['detail'] = $detailItems;
        return responseJSON($data, 200, 'Detail stok keluar.');
    }

    public function create()
    {
        helper('api');
        helper('auth');
        $userData = getUserData();

        $rules = [
            'id_permintaan' => 'required|is_natural_no_zero',
        ];

        if (!$this->validate($rules)) {
            return responseError('Validasi gagal.', 400, $this->validator->getErrors());
        }

        $idPermintaan = $this->request->getVar('id_permintaan');
        $keterangan = $this->request->getVar('keterangan');

        $result = $this->fifoService->prosesFIFO(
            $idPermintaan,
            $userData->id_user,
            $keterangan
        );

        if (!$result['success']) {
            return responseError($result['message'], 400);
        }

        return responseJSON($result['data'], 201, $result['message']);
    }
}
