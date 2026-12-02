<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Helper untuk autentikasi user
    public function findByEmail(string $email)
    {
        return $this->where('email', $email)->where('is_active', 1)->first();
    }

    // Helper untuk autentikasi user berdasarkan email, NIM mahasiswa, atau NIDN dosen
    public function findByEmailOrNim(string $login)
    {
        $login = trim($login);

        // 1. Coba cari berdasarkan email
        $user = $this->where('email', $login)->where('is_active', 1)->first();
        if ($user) {
            return $user;
        }

        // 2. Coba cari berdasarkan NIM via relasi students
        $user = $this->select('users.*')
            ->join('students', 'students.user_id = users.id')
            ->where('students.nim', $login)
            ->where('users.is_active', 1)
            ->first();
        if ($user) {
            return $user;
        }

        // 3. Coba cari berdasarkan NIDN via relasi lecturers
        return $this->select('users.*')
            ->join('lecturers', 'lecturers.user_id = users.id')
            ->where('lecturers.nidn', $login)
            ->where('users.is_active', 1)
            ->first();
    }
}
