<?php

namespace App\Controllers;

class Profil extends BaseController
{
    public function index()
    {
        $data = [
            'username' => session()->get('username'),
            'role' => session()->get('role'),
            'email' => session()->get('email'),
            'waktu_login' => session()->get('waktu_login'),
            'status_login' => session()->get('isLoggedIn') ? 'Aktif / Sudah Login' : 'Belum Login'
        ];

        return view('profil', $data);
    }
}