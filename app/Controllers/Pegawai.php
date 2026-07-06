<?php

namespace App\Controllers;

use App\Models\UserModel;

class Pegawai extends BaseController
{
    public function index()
    {
        $model = new UserModel();

        $data['pegawai'] = $model
            ->where('role', 'user')
            ->findAll();

        return view('pegawai/index', $data);
    }
}