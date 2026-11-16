<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Sapa extends BaseController
{
    public function index()
    {
        return view('sapa', ['prodi' => 'Sistem Informasi']);
    }
}
