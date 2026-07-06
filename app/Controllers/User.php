<?php

namespace App\Controllers;

use App\Models\UserModel;

class User extends BaseController
{
    protected $user;

    public function __construct()
    {
        $this->user = new UserModel();
    }

    public function index()
    {
        $data['users'] = $this->user->findAll();

        return view('admin/user/index', $data);
    }

    public function create()
    {
        return view('admin/user/create');
    }

    public function store()
    {
        $this->user->save([
            'nama'     => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'role'     => $this->request->getPost('role')
        ]);

        return redirect()->to('/admin/user')
                         ->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data['user'] = $this->user->find($id);

        return view('admin/user/edit', $data);
    }

    public function update($id)
    {
        $data = [
            'nama'     => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'role'     => $this->request->getPost('role')
        ];

        if ($this->request->getPost('password') != '') {
            $data['password'] = password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            );
        }

        $this->user->update($id, $data);

        return redirect()->to('/admin/user')
                         ->with('success', 'User berhasil diupdate');
    }

    public function delete($id)
    {
        $this->user->delete($id);

        return redirect()->to('/admin/user')
                         ->with('success', 'User berhasil dihapus');
    }
}