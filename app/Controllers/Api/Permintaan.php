<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\PermintaanModel;
use App\Models\PermintaanDetailModel;
use App\Models\BarangMasukDetailModel;
use CodeIgniter\API\ResponseTrait;

class Permintaan extends BaseController
{
    use ResponseTrait;

    public function index()
    {
        helper('api');
        $model = new PermintaanModel();
        helper('auth');
        $userData = getUserData();

        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = (int) ($this->request->getGet('per_page') ?? 10);
        $search = $this->request->getGet('search') ?? '';
        $filter = [];
        if ($this->request->getGet('status')) $filter['status'] = $this->request->getGet('status');

        $userId = null;
        if ($userData->role === 'staff') {
            $userId = (int) $userData->id_user;
        }

        $result = $model->getPaginated($page, $perPage, $search, $filter, $userId);
        return responsePaginated($result['data'], $result['total'], $page, $perPage, 'Daftar permintaan barang.');
    }

    public function show($id = null)
    {
        helper('api');
        $model = new PermintaanModel();
        $data = $model->getWithRelations($id);

        if (!$data) {
            return responseError('Permintaan tidak ditemukan.', 404);
        }

        $detailModel = new PermintaanDetailModel();
        $data['detail'] = $detailModel->getWithBarang($id);

        return responseJSON($data, 200, 'Detail permintaan.');
    }

    public function create()
    {
        helper('api');
        $model = new PermintaanModel();
        helper('auth');
        $userData = getUserData();

        $rules = [
            'catatan' => 'permit_empty',
            'detail' => 'required|is_array',
            'detail.*.id_barang' => 'required|is_natural_no_zero',
            'detail.*.qty_diminta' => 'required|is_natural_no_zero',
        ];

        if (!$this->validate($rules)) {
            return responseError('Validasi gagal.', 400, $this->validator->getErrors());
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $noPermintaan = $model->generateNoPermintaan();

            $permintaanId = $model->insert([
                'no_permintaan' => $noPermintaan,
                'tanggal_permintaan' => date('Y-m-d'),
                'id_user_staff' => $userData->id_user,
                'status' => 'pending',
                'catatan' => $this->request->getVar('catatan'),
            ]);

            if (!$permintaanId) {
                throw new \Exception('Gagal membuat permintaan.');
            }

            $detailModel = new PermintaanDetailModel();
            $stokModel = new BarangMasukDetailModel();
            $detailItems = $this->request->getVar('detail');

            foreach ($detailItems as $item) {
                $idBarang = is_array($item) ? $item['id_barang'] : $item->id_barang;
                $qtyDiminta = is_array($item) ? $item['qty_diminta'] : $item->qty_diminta;
                $availableStok = $stokModel->getTotalStokByBarang($idBarang);

                $detailModel->insert([
                    'id_permintaan' => $permintaanId,
                    'id_barang' => $idBarang,
                    'qty_diminta' => $qtyDiminta,
                    'qty_disetujui' => min($qtyDiminta, $availableStok),
                    'catatan' => is_array($item) ? ($item['catatan'] ?? null) : ($item->catatan ?? null),
                ]);
            }

            if ($db->transStatus() === false) {
                $db->transRollback();
                return responseError('Transaksi gagal.', 500);
            }

            $db->transCommit();
            return responseJSON([
                'id_permintaan' => $permintaanId,
                'no_permintaan' => $noPermintaan,
            ], 201, 'Permintaan berhasil diajukan.');
        } catch (\Exception $e) {
            $db->transRollback();
            return responseError($e->getMessage(), 500);
        }
    }

    public function edit($id = null)
    {
        helper('api');
        $model = new PermintaanModel();
        helper('auth');
        $userData = getUserData();

        $permintaan = $model->find($id);
        if (!$permintaan) {
            return responseError('Permintaan tidak ditemukan.', 404);
        }

        if ($permintaan['status'] !== 'ditolak') {
            return responseError('Hanya permintaan dengan status "ditolak" yang bisa diedit.', 400);
        }

        if ((int)$permintaan['id_user_staff'] !== (int)$userData->id_user) {
            return responseError('Anda tidak memiliki akses untuk mengedit permintaan ini.', 403);
        }

        $rules = [
            'catatan' => 'permit_empty',
            'detail' => 'required|is_array',
            'detail.*.id_barang' => 'required|is_natural_no_zero',
            'detail.*.qty_diminta' => 'required|is_natural_no_zero',
        ];

        if (!$this->validate($rules)) {
            return responseError('Validasi gagal.', 400, $this->validator->getErrors());
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $detailModel = new PermintaanDetailModel();
            $stokModel = new BarangMasukDetailModel();

            // Delete old details
            $detailModel->where('id_permintaan', $id)->delete();

            $detailItems = $this->request->getVar('detail');
            foreach ($detailItems as $item) {
                $idBarang = is_array($item) ? $item['id_barang'] : $item->id_barang;
                $qtyDiminta = is_array($item) ? $item['qty_diminta'] : $item->qty_diminta;
                $availableStok = $stokModel->getTotalStokByBarang($idBarang);

                $detailModel->insert([
                    'id_permintaan' => $id,
                    'id_barang' => $idBarang,
                    'qty_diminta' => $qtyDiminta,
                    'qty_disetujui' => min($qtyDiminta, $availableStok),
                    'catatan' => is_array($item) ? ($item['catatan'] ?? null) : ($item->catatan ?? null),
                ]);
            }

            $model->update($id, [
                'status' => 'pending',
                'catatan' => $this->request->getVar('catatan') ?? $permintaan['catatan'],
            ]);

            if ($db->transStatus() === false) {
                $db->transRollback();
                return responseError('Gagal mengupdate permintaan.', 500);
            }

            $db->transCommit();
            return responseJSON(null, 200, 'Permintaan berhasil diupdate dan dikirim ulang.');
        } catch (\Exception $e) {
            $db->transRollback();
            return responseError($e->getMessage(), 500);
        }
    }

    public function proses($id = null)
    {
        helper('api');
        $model = new PermintaanModel();
        $permintaan = $model->find($id);

        if (!$permintaan) return responseError('Permintaan tidak ditemukan.', 404);
        if ($permintaan['status'] !== 'pending') return responseError('Hanya permintaan "pending" yang bisa diproses.', 400);

        $model->update($id, ['status' => 'diproses']);
        return responseJSON(null, 200, 'Permintaan sedang diproses.');
    }

    public function setuju($id = null)
    {
        helper('api');
        $model = new PermintaanModel();
        $permintaan = $model->find($id);

        if (!$permintaan) return responseError('Permintaan tidak ditemukan.', 404);
        if ($permintaan['status'] !== 'diproses') return responseError('Hanya permintaan "diproses" yang bisa disetujui.', 400);

        $model->update($id, ['status' => 'disetujui']);
        return responseJSON(null, 200, 'Permintaan disetujui.');
    }

    public function tolak($id = null)
    {
        helper('api');
        $model = new PermintaanModel();
        $permintaan = $model->find($id);

        if (!$permintaan) return responseError('Permintaan tidak ditemukan.', 404);
        if (!in_array($permintaan['status'], ['pending', 'diproses'])) return responseError('Status ini tidak bisa ditolak.', 400);

        $model->update($id, [
            'status' => 'ditolak',
            'catatan' => $this->request->getVar('alasan_ditolak') ?? $permintaan['catatan'],
        ]);
        return responseJSON(null, 200, 'Permintaan ditolak.');
    }
}
