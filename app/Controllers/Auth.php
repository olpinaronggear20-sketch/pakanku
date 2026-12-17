<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        if (session('logged_in')) {
            return redirect()->to('/');
        }

        return view('auth/login');
    }

    public function attempt()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $user = db_connect()->table('users')->where('username', $username)->get()->getRowArray();

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        session()->regenerate();
        session()->set([
            'logged_in' => true,
            'user'      => [
                'id'       => $user['id_user'],
                'username' => $user['username'],
                'nama'     => $user['nama'],
                'role'     => $user['role'],
            ],
        ]);

        return redirect()->to('/')->with('success', 'Selamat datang, ' . $user['nama'] . '!');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('login')->with('success', 'Anda berhasil keluar.');
    }
}
