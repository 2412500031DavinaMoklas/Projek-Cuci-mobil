<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\LayananModel;

class Layanan extends BaseController
{
    public function index()
    {
        $session = session();
        // Only Owner can access
        if (!$session->get('logged_in') || $session->get('role') !== 'owner') {
            return redirect()->to('/dashboard');
        }

        $model = new LayananModel();
        $layanan = $model->findAll();

        return view('owner/layanan_view', [
            'role' => $session->get('role'),
            'username' => $session->get('username'),
            'layanan' => $layanan
        ]);
    }

    public function store()
    {
        $session = session();
        if ($session->get('role') !== 'owner') return redirect()->to('/dashboard');

        $model = new LayananModel();
        $data = [
            'nama_layanan' => $this->request->getPost('nama_layanan'),
            'harga' => $this->request->getPost('harga'),
            'deskripsi' => $this->request->getPost('deskripsi')
        ];

        $model->insert($data);
        return redirect()->to('/owner/layanan')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $session = session();
        if (!$session->get('logged_in') || $session->get('role') !== 'owner') {
            return redirect()->to('/dashboard');
        }

        $model = new LayananModel();
        $layanan = $model->find($id);

        if (!$layanan) {
            return redirect()->to('/owner/layanan')->with('error', 'Layanan tidak ditemukan.');
        }

        return view('owner/layanan_view', [
            'role' => $session->get('role'),
            'username' => $session->get('username'),
            'layanan' => $model->findAll(),
            'edit_layanan' => $layanan
        ]);
    }

    public function update()
    {
        $session = session();
        if ($session->get('role') !== 'owner') return redirect()->to('/dashboard');

        $id = $this->request->getPost('id');
        $model = new LayananModel();
        $data = [
            'nama_layanan' => $this->request->getPost('nama_layanan'),
            'harga' => $this->request->getPost('harga'),
            'deskripsi' => $this->request->getPost('deskripsi')
        ];

        $model->update($id, $data);
        return redirect()->to('/owner/layanan')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function delete($id)
    {
        $session = session();
        if ($session->get('role') !== 'owner') return redirect()->to('/dashboard');

        $model = new LayananModel();
        $model->delete($id);
        return redirect()->to('/owner/layanan')->with('success', 'Layanan berhasil dihapus.');
    }
}