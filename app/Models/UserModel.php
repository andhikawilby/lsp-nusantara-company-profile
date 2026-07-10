<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields = [
        'name', 'email', 'username', 'password_hash',
        'role', 'is_active', 'last_login_at',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'name'     => 'required|min_length[2]|max_length[100]',
        'email'    => 'required|valid_email|max_length[150]|is_unique[users.email,id,{id}]',
        'username' => 'required|alpha_numeric_punct|min_length[3]|max_length[50]|is_unique[users.username,id,{id}]',
        'role'     => 'required|in_list[superadmin,admin]',
    ];

    public function findByLogin(string $login): ?array
    {
        $row = $this->where('email', $login)
                    ->orWhere('username', $login)
                    ->where('is_active', 1)
                    ->first();
        return $row ?: null;
    }

    public function setPassword(int $id, string $plain): bool
    {
        return (bool) $this->update($id, [
            'password_hash' => password_hash($plain, PASSWORD_DEFAULT),
        ]);
    }

    public function verifyPassword(array $user, string $plain): bool
    {
        return password_verify($plain, $user['password_hash'] ?? '');
    }

    public function touchLogin(int $id): void
    {
        $this->update($id, ['last_login_at' => date('Y-m-d H:i:s')]);
    }
}