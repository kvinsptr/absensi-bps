<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    // ✅ TAMBAHKAN INI (REGISTER PAGE)
    public function register()
    {
        return view('auth/register');
    }

    public function proses()
    {
        $model = new UserModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $model->where('username', $username)->first();

        if (!$user) {
            return redirect()->to('/login')->with('error', 'User tidak ditemukan');
        }

        if (!password_verify($password, $user['password'])) {
            return redirect()->to('/login')->with('error', 'Password salah');
        }

        session()->set([
            'id' => $user['id'],
            'nama' => $user['nama'],
            'role' => $user['role'],
            'logged_in' => true
        ]);

        if ($user['role'] == 'admin') {
            return redirect()->to('/admin');
        } else {
            return redirect()->to('/dashboard');
        }
    }

    // ✅ TAMBAHKAN STORE REGISTER
    public function store()
    {
        $model = new UserModel();

        $data = [
            'nama'     => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'user'
        ];

        $model->insert($data);

        return redirect()->to('/login')->with('success', 'Register berhasil, silakan login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}