<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MemberModel;

class Members extends BaseController
{
    public function index()
    {
        $model = new MemberModel();

        return view('owner/members', [
            'members'  => $model->findAll(),
            'username' => session()->get('username'),
            'role'     => session()->get('role'),
        ]);
    }

    public function store()
    {
        $model = new MemberModel();
        $data = $this->request->getPost();

        // Validate input
        if (empty($data['name']) || empty($data['contact'])) {
            return redirect()->back()->with('error', 'Name and contact are required.');
        }

        // Only allow name and contact from input, set system fields to defaults
        $memberData = [
            'name' => $data['name'],
            'contact' => $data['contact'],
            'visit' => 0, // Always start at 0
            'point' => 0, // Always start at 0
            'free_wash_available' => 0, // New members don't have free wash
            'status' => 'active' // New members are active by default
        ];

        $model->insert($memberData);
        return redirect()->back();
    }

    public function update($id)
    {
        // Role validation: Only owner can update members
        if (session()->get('role') !== 'owner') {
            return redirect()->back()->with('error', 'Access Denied');
        }

        $model = new MemberModel();
        $data = $this->request->getPost();

        // Validate input
        if (empty($data['name']) || empty($data['contact'])) {
            return redirect()->back()->with('error', 'Name and contact are required.');
        }

        $visit = (int)($data['visit'] ?? 0);
        $point = (int)($data['point'] ?? 0);

        if ($visit < 0 || $point < 0) {
            return redirect()->back()->with('error', 'Visit and point cannot be negative.');
        }

        $status = $data['status'] ?? 'active';
        if (!in_array($status, ['active', 'inactive'])) {
            return redirect()->back()->with('error', 'Invalid status.');
        }

        // Calculate free_wash_available based on visit
        $freeWash = floor($visit / 7);

        // Allow updating name, contact, visit, point, status, and auto-calculate free_wash_available
        $allowedData = [
            'name' => $data['name'],
            'contact' => $data['contact'],
            'visit' => $visit,
            'point' => $point,
            'free_wash_available' => $freeWash,
            'status' => $status
        ];

        $model->update($id, $allowedData);
        return redirect()->back()->with('success', 'Member berhasil diupdate.');
    }

    public function delete($id)
    {
        // Role validation: Only owner can delete members
        if (session()->get('role') !== 'owner') {
            return redirect()->back()->with('error', 'Access Denied');
        }

        $model = new MemberModel();
        $model->softDelete($id);
        return redirect()->back()->with('success', 'Member berhasil dihapus (soft delete).');
    }
}
