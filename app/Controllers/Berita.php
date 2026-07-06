<?php

namespace App\Controllers;

use App\Models\BeritaModel;

class Berita extends BaseController
{
    public function index()
    {
        $model = new BeritaModel();

        return view('berita/index', [
            'berita' => $model->orderBy('id', 'DESC')->findAll()
        ]);
    }

    // ADMIN LIST
    public function adminIndex()
    {
        $model = new BeritaModel();

        return view('admin/berita/index', [
            'berita' => $model->orderBy('id', 'DESC')->findAll()
        ]);
    }

    // FORM CREATE
    public function create()
    {
        return view('admin/berita/create');
    }

    // SIMPAN
    public function simpan()
    {
        $model = new BeritaModel();

        $model->save([
            'judul' => $this->request->getPost('judul'),
            'isi'   => $this->request->getPost('isi')
        ]);

        return redirect()->to('/admin/berita');
    }

    // EDIT
    public function edit($id)
    {
        $model = new BeritaModel();

        return view('admin/berita/edit', [
            'berita' => $model->find($id)
        ]);
    }

    // UPDATE
    public function update($id)
    {
        $model = new BeritaModel();

        $model->update($id, [
            'judul' => $this->request->getPost('judul'),
            'isi'   => $this->request->getPost('isi')
        ]);

        return redirect()->to('/admin/berita');
    }

    // DELETE
    public function delete($id)
    {
        $model = new BeritaModel();

        $model->delete($id);

        return redirect()->to('/admin/berita');
    }
}