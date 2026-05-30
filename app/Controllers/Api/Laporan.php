<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\BarangMasukModel;
use App\Models\StokKeluarModel;
use App\Services\StokService;
use CodeIgniter\API\ResponseTrait;

class Laporan extends BaseController
{
    use ResponseTrait;

    protected $stokService;

    public function __construct()
    {
        $this->stokService = new StokService();
    }

    public function stok()
    {
        helper('api');
        $filter = [];
        if ($this->request->getVar('status')) $filter['status'] = $this->request->getVar('status');

        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = (int) ($this->request->getGet('per_page') ?? 10);

        $data = $this->stokService->getStokPerBarang($filter);
        $total = count($data);
        $sliced = array_slice($data, ($page - 1) * $perPage, $perPage);

        return responsePaginated($sliced, $total, $page, $perPage, 'Laporan stok per barang.');
    }

    public function barangMasuk()
    {
        helper('api');
        $model = new BarangMasukModel();

        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = (int) ($this->request->getGet('per_page') ?? 10);
        $search = $this->request->getGet('search') ?? '';
        $filter = [];
        if ($this->request->getGet('tanggal_awal')) $filter['tanggal_awal'] = $this->request->getGet('tanggal_awal');
        if ($this->request->getGet('tanggal_akhir')) $filter['tanggal_akhir'] = $this->request->getGet('tanggal_akhir');

        $result = $model->getPaginated($page, $perPage, $search, $filter);
        return responsePaginated($result['data'], $result['total'], $page, $perPage, 'Laporan barang masuk.');
    }

    public function barangKeluar()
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
        return responsePaginated($result['data'], $result['total'], $page, $perPage, 'Laporan barang keluar.');
    }

    public function mutasi()
    {
        helper('api');
        $filter = [];
        if ($this->request->getVar('start_date')) $filter['start_date'] = $this->request->getVar('start_date');
        if ($this->request->getVar('end_date')) $filter['end_date'] = $this->request->getVar('end_date');

        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = (int) ($this->request->getGet('per_page') ?? 10);

        $data = $this->stokService->getMutasi($filter);
        $total = count($data);
        $sliced = array_slice($data, ($page - 1) * $perPage, $perPage);

        return responsePaginated($sliced, $total, $page, $perPage, 'Laporan mutasi stok.');
    }
}
