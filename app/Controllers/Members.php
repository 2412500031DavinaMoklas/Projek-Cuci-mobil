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
        $model->insert($this->request->getPost());
        return redirect()->back();
    }

    public function update($id)
    {
        $model = new MemberModel();
        $model->update($id, $this->request->getPost());
        return redirect()->back();
    }

    public function delete($id)
    {
        $model = new MemberModel();
        $model->delete($id);
        return redirect()->back();
    }
}
