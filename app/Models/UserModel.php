<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';
    protected $allowedFields = ['nama', 'username', 'password', 'role', 'status'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $useSoftDeletes = false;

    protected $validationRules = [
        'nama' => 'required|max_length[100]',
        'username' => 'required|max_length[50]|is_unique[users.username,id_user,{id_user}]',
        'password' => 'required|min_length[6]',
        'role' => 'required|in_list[purchase,staff,owner]',
    ];

    public function getUserByUsername(string $username)
    {
        return $this->where('username', $username)->first();
    }
}
