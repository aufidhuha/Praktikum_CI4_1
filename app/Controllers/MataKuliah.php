<?php

namespace App\Controllers;

use App\Models\MataKuliahModel;

class MataKuliah extends BaseController
{
    protected $matakuliahModel;

    public function __construct()
    {
        $this->matakuliahModel = new MataKuliahModel();
    }

    // READ: Menampilkan seluruh data
    public function index()
    {
        $data = [
            'title' => 'Data Mata Kuliah',
            'matakuliah' => $this->matakuliahModel->findAll()
        ];

        return view('matakuliah/index', $data);
    }

    // Menampilkan formulir tambah
    public function create()
    {
        helper('form');

        return view('matakuliah/create', [
            'title' => 'Tambah Mata Kuliah'
        ]);
    }

    // CREATE: Menyimpan data baru
    public function store()
    {
        $data = [
            'kode' => trim($this->request->getPost('kode') ?? ''),
            'nama' => trim($this->request->getPost('nama') ?? ''),
            'sks' => trim($this->request->getPost('sks') ?? '')
        ];

        if (
            $data['kode'] === '' ||
            $data['nama'] === '' ||
            $data['sks'] === ''
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        $this->matakuliahModel->insert($data);

        return redirect()->to('/matakuliah')
            ->with('success', 'Data mata kuliah berhasil ditambahkan.');
    }

    // Menampilkan formulir edit
    public function edit($id)
    {
        helper('form');

        $mk = $this->matakuliahModel->find($id);

        if (!$mk) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data mata kuliah tidak ditemukan.'
            );
        }

        return view('matakuliah/edit', [
            'title' => 'Edit Mata Kuliah',
            'mk' => $mk
        ]);
    }

    // UPDATE: Memperbarui data
    public function update($id)
    {
        $mk = $this->matakuliahModel->find($id);

        if (!$mk) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data mata kuliah tidak ditemukan.'
            );
        }

        $data = [
            'kode' => trim($this->request->getPost('kode') ?? ''),
            'nama' => trim($this->request->getPost('nama') ?? ''),
            'sks' => trim($this->request->getPost('sks') ?? '')
        ];

        if (
            $data['kode'] === '' ||
            $data['nama'] === '' ||
            $data['sks'] === ''
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        $this->matakuliahModel->update($id, $data);

        return redirect()->to('/matakuliah')
            ->with('success', 'Data mata kuliah berhasil diperbarui.');
    }

    // DELETE: Menghapus data
    public function delete($id)
    {
        $mk = $this->matakuliahModel->find($id);

        if (!$mk) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data mata kuliah tidak ditemukan.'
            );
        }

        $this->matakuliahModel->delete($id);

        return redirect()->to('/matakuliah')
            ->with('success', 'Data mata kuliah berhasil dihapus.');
    }
}
