<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Users extends BaseController
{
    /* =========================
     * INDEX - LIST STAFF
     * ========================= */
    public function index()
    {
        $session = session();

        // Hanya OWNER
        if (!$session->get('logged_in') || $session->get('role') !== 'owner') {
            return redirect()->to('/dashboard');
        }

        $db = \Config\Database::connect();

        // ⚠️ PENTING: tabel = users (bukan user)
        $users = $db->table('user')
                    ->orderBy('role', 'ASC')
                    ->get()
                    ->getResultArray();

        return view('owner/users_view', [
            'role'     => $session->get('role'),
            'username' => $session->get('username'),
            'users'    => $users
        ]);
    }

    /* =========================
     * STORE - ADD STAFF
     * ========================= */
    public function store()
    {
        $session = session();
        if ($session->get('role') !== 'owner') {
            return redirect()->to('/dashboard');
        }

        $db = \Config\Database::connect();

        $username = $this->request->getPost('username');

        // Cek username unik
        $exists = $db->table('user')
                     ->where('username', $username)
                     ->countAllResults();

        if ($exists > 0) {
            return redirect()->to('/owner/users')
                ->with('error', 'Username sudah digunakan.');
        }

        $data = [
            'username'     => $username,
            'password'     => $this->request->getPost('password'), // (plain, sesuai sistemmu sekarang)
            'role'         => $this->request->getPost('role'),
            'status'       => $this->request->getPost('status'), // Active / Inactive
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'created_at'   => date('Y-m-d H:i:s')
        ];

        $db->table('user')->insert($data);

        return redirect()->to('/owner/users')
            ->with('success', 'User berhasil ditambahkan.');
    }

    /* =========================
     * UPDATE - EDIT STAFF
     * ========================= */
    public function update()
    {
        $session = session();
        if ($session->get('role') !== 'owner') {
            return redirect()->to('/dashboard');
        }

        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');

        $data = [
            'username'     => $this->request->getPost('username'),
            'role'         => $this->request->getPost('role'),
            'status'       => $this->request->getPost('status'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
        ];

        // Update password hanya jika diisi
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = $password;
        }

        $db->table('user')
           ->where('id', $id)
           ->update($data);

        return redirect()->to('/owner/users')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    /* =========================
     * DELETE - REMOVE STAFF
     * ========================= */
    public function delete($id)
    {
        $session = session();
        if ($session->get('role') !== 'owner') {
            return redirect()->to('/dashboard');
        }

        $db = \Config\Database::connect();
        $db->table('user')->where('id', $id)->delete();

        return redirect()->to('/owner/users')
            ->with('success', 'User berhasil dihapus.');
    }
}
