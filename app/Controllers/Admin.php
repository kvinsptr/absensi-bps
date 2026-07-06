<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\AbsensiModel;
use App\Models\BeritaModel;

class Admin extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $absensiModel = new AbsensiModel();
        $beritaModel = new BeritaModel();

        $data = [
            'totalUser' => $userModel->countAll(),
            'totalAbsensi' => $absensiModel->countAll(),
            'totalBerita' => $beritaModel->countAll()
        ];

        return view('admin/dashboard', $data);
    }
}