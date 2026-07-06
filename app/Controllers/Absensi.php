<?php

namespace App\Controllers;

use App\Models\AbsensiModel;

class Absensi extends BaseController
{
    public function index()
    {
        return view('pegawai/index');
    }

    public function simpan()
    {
        $model = new AbsensiModel();

        $data = [
            'user_id'       => session()->get('id'),
            'nama'          => session()->get('nama'), // TAMBAH INI
            'tanggal'       => date('Y-m-d'),
            'jam_masuk'     => date('H:i:s'),
            'status'        => $this->request->getPost('status'),
            'nip'           => $this->request->getPost('nip'),
            'jabatan'       => $this->request->getPost('jabatan'),
            'divisi'        => $this->request->getPost('divisi'),
            'keterangan'    => $this->request->getPost('keterangan'),
            'tanda_tangan'  => $this->request->getPost('tanda_tangan')
        ];

        $model->insert($data);

        return redirect()->to('/absensi')->with('success', 'Absensi berhasil disimpan');
    }

    public function riwayat()
    {
        $db = \Config\Database::connect();

        $data['absensi'] = $db->table('absensi')
            ->select('absensi.*, users.nama')
            ->join('users', 'users.id = absensi.user_id')
            ->where('absensi.user_id', session()->get('id'))
            ->get()
            ->getResultArray();

        return view('pegawai/riwayat_absensi', $data);
    }
}