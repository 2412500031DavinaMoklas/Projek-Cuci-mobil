<?php

namespace App\Models;

use CodeIgniter\Model;

class MemberModel extends Model
{
    protected $table      = 'members';
    protected $primaryKey = 'member_id';

    protected $allowedFields = [
        'name',
        'contact',
        'visit',
        'point',
        'free_wash_available',
        'status'
    ];

    protected $useSoftDeletes = false;

    protected $useTimestamps = false;

    // Override findAll to only return active members
    public function findAll(?int $limit = null, int $offset = 0)
    {
        $this->where('status', 'active');
        return parent::findAll($limit, $offset);
    }

    // Override find to only return active members
    public function find($id = null)
    {
        if ($id === null) {
            return $this->findAll();
        }

        $this->where('status', 'active');
        return parent::find($id);
    }

    // Custom soft delete method using status
    public function softDelete($id = null, bool $purge = false)
    {
        if ($id === null) {
            $id = $this->tempUseSoftDeletes;
        }

        if ($id === null) {
            return false;
        }

        return $this->update($id, ['status' => 'inactive']);
    }
}
