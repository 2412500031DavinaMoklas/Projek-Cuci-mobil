<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Inventory extends BaseController
{
    public function index()
{
    $session = session();

    // ✅ Admin & Owner boleh
    if (!$session->get('logged_in') || !in_array($session->get('role'), ['owner', 'admin'])) {
        return redirect()->to('/dashboard');
    }

    $db = \Config\Database::connect();
    $items = $db->table('inventory')
                ->orderBy('stock', 'ASC')
                ->get()
                ->getResultArray();

    return view('owner/inventory_view', [
        'role'     => $session->get('role'),
        'username' => $session->get('username'),
        'items'    => $items
        ]);
    }


    public function store()
    {
        $session = session();
        if (!in_array($session->get('role'), ['owner', 'admin'])) return redirect()->to('/dashboard');

        $db = \Config\Database::connect();
        $data = [
            'name' => $this->request->getPost('name'),
            'stock' => $this->request->getPost('stock'),
            'unit' => $this->request->getPost('unit'),
            'threshold' => $this->request->getPost('threshold') ?: 5, // Default 5
            'created_at' => date('Y-m-d H:i:s')
        ];

        $db->table('inventory')->insert($data);
        return redirect()->to('/owner/inventory')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function update()
    {
        $session = session();
        if (!in_array($session->get('role'), ['owner', 'admin'])) return redirect()->to('/dashboard');

        $id = $this->request->getPost('id');
        $db = \Config\Database::connect();
        $data = [
            'name' => $this->request->getPost('name'),
            'stock' => $this->request->getPost('stock'),
            'unit' => $this->request->getPost('unit'),
            'threshold' => $this->request->getPost('threshold')
        ];

        $db->table('inventory')->where('id', $id)->update($data);
        return redirect()->to('/owner/inventory')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function delete($id)
    {
        $session = session();
        if (!in_array($session->get('role'), ['owner', 'admin'])) return redirect()->to('/dashboard');

        $db = \Config\Database::connect();
        $db->table('inventory')->where('id', $id)->delete();
        return redirect()->to('/owner/inventory')->with('success', 'Barang berhasil dihapus.');
    }
}