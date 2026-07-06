<?php

namespace App\Controllers;

use App\Models\AbsensiModel;

class AdminAbsensi extends BaseController
{
    public function index()
    {
        $model = new AbsensiModel();

        $keyword = $this->request->getGet('keyword');

        $builder = $model
            ->select('absensi.*, users.nama')
            ->join('users', 'users.id = absensi.user_id', 'left');

        if ($keyword) {
            $builder->groupStart()
                    ->like('users.nama', $keyword)
                    ->orLike('absensi.nip', $keyword)
                    ->groupEnd();
        }

        $data['absensi'] = $builder
                            ->orderBy('absensi.id', 'DESC')
                            ->findAll();

        return view('admin/absensi/index', $data);
    }

    public function delete($id)
    {
        $model = new AbsensiModel();
        $model->delete($id);

        return redirect()->to('/admin/absensi')
                         ->with('success', 'Data berhasil dihapus');
    }
}