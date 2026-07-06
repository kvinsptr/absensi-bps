<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\AbsensiModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if(session()->get('role') != 'admin')
        {
            return redirect()->to('/pegawai/dashboard');
        }

        $userModel = new UserModel();
        $absensiModel = new AbsensiModel();

        $data = [

            'totalPegawai' => $userModel
                                ->where('role','user')
                                ->countAllResults(),

            'hadir' => $absensiModel
                            ->where('status','hadir')
                            ->countAllResults(),

            'terlambat' => $absensiModel
                            ->where('status','terlambat')
                            ->countAllResults(),

            'alpha' => $absensiModel
                            ->where('status','alpha')
                            ->countAllResults(),
        ];

        return view('admin/dashboard', $data);
    }
}