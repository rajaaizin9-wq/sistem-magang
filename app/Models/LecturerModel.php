<?php

namespace App\Models;

use CodeIgniter\Model;

class LecturerModel extends Model
{
    protected $table            = 'lecturers';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'user_id',
        'nidn',
        'program_study_id',
        'phone',
        'is_wadek',
    ];

    protected $useTimestamps = true;

    public function getLecturerWithDetails($userId)
    {
        return $this->select('lecturers.*, users.name, users.email, program_studies.name as prodi_name')
                    ->join('users', 'users.id = lecturers.user_id')
                    ->join('program_studies', 'program_studies.id = lecturers.program_study_id')
                    ->where('lecturers.user_id', $userId)
                    ->first();
    }

    /**
     * Sinkronisasi data dosen dari API Akademik secara aman (Non-Destructive Safe Upsert)
     * Tidak pernah menimpa password yang sudah ada, tidak pernah mengubah is_wadek, dan menjaga keutuhan ID relasi.
     *
     * @param array $apiDosen ['nidn' => '...', 'nama_dosen' => '...', 'email' => '...']
     * @param int $prodiId
     * @return array|null ['lecturer' => array, 'is_new' => bool, 'temp_password' => string|null]
     */
    public function safeUpsertFromApi(array $apiDosen, int $prodiId): ?array
    {
        $nidn = trim((string)($apiDosen['nidn'] ?? ''));
        $name = trim((string)($apiDosen['nama_dosen'] ?? ($apiDosen['name'] ?? '')));

        if ($nidn === '' || $name === '') {
            return null;
        }

        $email = !empty($apiDosen['email']) ? trim($apiDosen['email']) : ('dosen.' . $nidn . '@kampus.ac.id');
        $userModel = new UserModel();

        $existing = $this->where('nidn', $nidn)->first();

        if ($existing) {
            // Update nama tampilan jika ada revisi nama/gelar dari API pusat
            $user = $userModel->find($existing['user_id']);
            if ($user && $user['name'] !== $name) {
                $userModel->update($user['id'], ['name' => $name]);
            }

            // Perbarui prodi jika diperlukan
            if ((int)$existing['program_study_id'] !== $prodiId) {
                $this->update($existing['id'], ['program_study_id' => $prodiId]);
                $existing['program_study_id'] = $prodiId;
            }

            $existing['name']  = $name;
            $existing['email'] = $user['email'] ?? $email;

            return [
                'lecturer'      => $existing,
                'is_new'        => false,
                'temp_password' => null,
            ];
        }

        // Jika dosen baru di SIMAGANG: Auto-Provisioning akun dengan password acak kuat
        $tempPassword = 'Dsn!' . bin2hex(random_bytes(3)) . '#' . rand(100, 999);

        // Fallback jika email sudah dipakai akun lain
        $finalEmail = $email;
        if ($userModel->where('email', $finalEmail)->first()) {
            $finalEmail = 'dosen.' . $nidn . '@simagang.ac.id';
        }

        $userId = $userModel->insert([
            'name'      => $name,
            'email'     => $finalEmail,
            'password'  => password_hash($tempPassword, PASSWORD_BCRYPT),
            'role'      => 'dosen',
            'is_active' => 1,
        ]);

        $lecturerId = $this->insert([
            'user_id'          => $userId,
            'nidn'             => $nidn,
            'program_study_id' => $prodiId,
            'phone'            => null,
            'is_wadek'         => 0,
        ]);

        $newLecturer = $this->find($lecturerId);
        $newLecturer['name']  = $name;
        $newLecturer['email'] = $finalEmail;

        return [
            'lecturer'      => $newLecturer,
            'is_new'        => true,
            'temp_password' => $tempPassword,
        ];
    }
}
