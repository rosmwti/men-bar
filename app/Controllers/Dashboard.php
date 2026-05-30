<?php

namespace App\Controllers;

use App\Models\NotifikasiModel;

class Dashboard extends BaseController
{
    protected $notifikasiModel;

    public function __construct()
    {
        $this->notifikasiModel = new NotifikasiModel();
    }

    private function baseData(): array
    {
        return [
            'role' => session('role'),
            'nama' => session('nama'),
            'unread_notif' => $this->notifikasiModel->countUnread(),
        ];
    }

    public function index()
    {
        return view('dashboard/index', array_merge($this->baseData(), ['title' => 'Dashboard']));
    }

    public function dashboardStaff()
    {
        return view('dashboard/staff', array_merge($this->baseData(), ['title' => 'Dashboard Staff']));
    }

    public function dashboardOwner()
    {
        return view('dashboard/owner', array_merge($this->baseData(), ['title' => 'Dashboard Owner']));
    }

    public function kategori()
    {
        return view('master/kategori', array_merge($this->baseData(), ['title' => 'Data Kategori']));
    }

    public function satuan()
    {
        return view('master/satuan', array_merge($this->baseData(), ['title' => 'Data Satuan']));
    }

    public function supplier()
    {
        return view('master/supplier', array_merge($this->baseData(), ['title' => 'Data Supplier']));
    }

    public function barangMasuk()
    {
        return view('barang_masuk/index', array_merge($this->baseData(), ['title' => 'Barang Masuk']));
    }

    public function barangMasukCreate()
    {
        return view('barang_masuk/create', array_merge($this->baseData(), ['title' => 'Input Barang Masuk']));
    }

    public function barangMasukDetail($id)
    {
        return view('barang_masuk/detail', array_merge($this->baseData(), ['title' => 'Detail Barang Masuk', 'id' => $id]));
    }

    public function permintaan()
    {
        return view('permintaan/index', array_merge($this->baseData(), ['title' => 'Permintaan Barang']));
    }

    public function permintaanCreate()
    {
        return view('permintaan/create', array_merge($this->baseData(), ['title' => 'Buat Permintaan']));
    }

    public function permintaanDetail($id)
    {
        return view('permintaan/detail', array_merge($this->baseData(), ['title' => 'Detail Permintaan', 'id' => $id]));
    }

    public function permintaanEdit($id)
    {
        return view('permintaan/edit', array_merge($this->baseData(), ['title' => 'Edit Permintaan', 'id' => $id]));
    }

    public function stokKeluar()
    {
        return view('stok_keluar/index', array_merge($this->baseData(), ['title' => 'Stok Keluar']));
    }

    public function stokKeluarDetail($id)
    {
        return view('stok_keluar/detail', array_merge($this->baseData(), ['title' => 'Detail Stok Keluar', 'id' => $id]));
    }

    public function stokTersedia()
    {
        return view('stok_tersedia/index', array_merge($this->baseData(), ['title' => 'Stok Tersedia']));
    }

    public function expired()
    {
        return view('expired/index', array_merge($this->baseData(), ['title' => 'Monitoring Expired']));
    }

    public function laporan()
    {
        return view('laporan/index', array_merge($this->baseData(), ['title' => 'Laporan']));
    }

    public function laporanMasuk()
    {
        return view('laporan/masuk', array_merge($this->baseData(), ['title' => 'Laporan Barang Masuk']));
    }

    public function laporanKeluar()
    {
        return view('laporan/keluar', array_merge($this->baseData(), ['title' => 'Laporan Barang Keluar']));
    }
}
