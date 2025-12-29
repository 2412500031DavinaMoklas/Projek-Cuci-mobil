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
            ->like('name', $keyword)
            ->orLike('contact', $keyword)
            ->limit(5)
            ->get()
            ->getResultArray();

        return $this->response->setJSON($members);
    }
}
