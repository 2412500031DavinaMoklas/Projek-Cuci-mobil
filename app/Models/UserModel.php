<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'user';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'password', 'role', 'nama_lengkap', 'status', 'created_at'];

    /**
     * Authenticate user by username and password
     */
    public function authenticate($username, $password)
    {
        log_message('info', 'Authenticating user: ' . $username);

        try {
            $user = $this->where('username', $username)->first();
            log_message('info', 'Query executed, user found: ' . ($user ? 'yes' : 'no'));
        } catch (\Exception $e) {
            log_message('error', 'DB query failed: ' . $e->getMessage());
            return false;
        }

        if ($user && $user['password'] === $password) {
            log_message('info', 'Authentication successful for: ' . $username);
            return $user;
        }

        log_message('info', 'Authentication failed for: ' . $username);
        return false;
    }
}
