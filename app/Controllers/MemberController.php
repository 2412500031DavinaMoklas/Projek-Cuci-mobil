<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class MemberController extends Controller
{
    public function search()
    {
        $keyword = $this->request->getGet('q');

        if (!$keyword) {
            return $this->response->setJSON([]);
        }

        $db = \Config\Database::connect();

        $members = $db->table('members')
            ->select('member_id, name, contact, visit, point')
            ->where('status', 'active')
            ->like('name', $keyword)
            ->orLike('contact', $keyword)
            ->limit(5)
            ->get()
            ->getResultArray();

        // Calculate free wash availability
        foreach ($members as &$member) {
            $member['free_wash_available'] = floor($member['visit'] / 7);
        }

        return $this->response->setJSON($members);
    }

    public function get($memberId)
    {
        $db = \Config\Database::connect();

        $member = $db->table('members')
            ->select('member_id, name, contact, visit, point')
            ->where('member_id', $memberId)
            ->where('status', 'active')
            ->get()
            ->getRowArray();

        if (!$member) {
            return $this->response->setJSON(['error' => 'Member not found'], 404);
        }

        // Calculate free wash availability
        $member['free_wash_available'] = floor($member['visit'] / 7);

        return $this->response->setJSON($member);
    }
}
