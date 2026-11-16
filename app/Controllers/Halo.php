<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Halo extends BaseController
{
    public function index()
    {
        return view('halo', ['nama' => 'Budi']);
    }

    public function profil()
    {
        $data = [
            'nama' => 'Budi',
            'prodi' => 'Sistem Informasi',
            'hobi' => ['Membaca', 'Menulis', 'Coding']
        ];
        return view('profil', $data);
    }
}
