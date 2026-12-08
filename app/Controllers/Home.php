<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return view('pages/dashboard', [
            'title' => 'Dashboard Mahasiswa'
        ]);
    }

    public function profil()
    {
        return view('pages/profil', [
            'title' => 'Profil Mahasiswa'
        ]);
    }
}