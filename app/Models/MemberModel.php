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
        'point'
    ];

    protected $useTimestamps = false;
}
