<?php

namespace App\Controllers;

use App\Models\BeritaModel;
use App\Models\AbsensiModel;

class PegawaiDashboard extends BaseController
{
    public function index()
    {
        $beritaModel = new BeritaModel();
        $absensiModel = new AbsensiModel();

        $idUser = session()->get('id');

        $data = [
            'hadir' => $absensiModel->where('user_id', $idUser)
                                    ->where('status', 'hadir')
                                    ->countAllResults(),

            'terlambat' => $absensiModel->where('user_id', $idUser)
                                        ->where('status', 'terlambat')
                                        ->countAllResults(),

            'alpha' => $absensiModel->where('user_id', $idUser)
                                    ->where('status', 'alpha')
                                    ->countAllResults(),

            'berita' => $beritaModel->findAll()
        ];

        return view('pegawai/dashboard', $data);
    }
}