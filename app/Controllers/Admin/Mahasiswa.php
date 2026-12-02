<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProgramStudyModel;
use App\Models\StudentModel;
use App\Models\UserModel;

class Mahasiswa extends BaseController
{
    protected StudentModel $studentModel;
    protected UserModel $userModel;
    protected ProgramStudyModel $prodiModel;

    public function __construct()
    {
        $this->studentModel = new StudentModel();
        $this->userModel    = new UserModel();
        $this->prodiModel   = new ProgramStudyModel();
    }

    public function index()
    {
        $filterProdi = trim((string)$this->request->getGet('prodi'));
        $search      = trim((string)$this->request->getGet('q'));

        $builder = $this->studentModel
            ->select('students.id as student_id, students.nim, students.phone, users.id as user_id, users.name, users.email, users.is_active, program_studies.name as prodi_name')
            ->join('users', 'users.id = students.user_id')
            ->join('program_studies', 'program_studies.id = students.program_study_id', 'left')
            ->where('users.role', 'mahasiswa')
            ->orderBy('students.nim', 'ASC');

        if ($filterProdi !== '') {
            $builder->where('students.program_study_id', (int)$filterProdi);
        }

        if ($search !== '') {
            $builder->groupStart()
                ->like('students.nim', $search)
                ->orLike('users.name', $search)
                ->orLike('users.email', $search)
                ->groupEnd();
        }

        $students = $builder->paginate(15);
        $pager    = $this->studentModel->pager;

        return view('admin/mahasiswa/index', [
            'title'        => 'Kelola Akun Mahasiswa',
            'students'     => $students,
            'pager'        => $pager,
            'total'        => $pager->getTotal(),
            'allProdis'    => $this->prodiModel->orderBy('name', 'ASC')->findAll(),
            'currentProdi' => $filterProdi,
            'search'       => $search,
        ]);
    }

    public function setPassword(int $studentId)
    {
        $student = $this->studentModel->find($studentId);
        $user    = $student ? $this->userModel->where('role', 'mahasiswa')->find($student['user_id']) : null;

        if (!$student || !$user) {
            return redirect()->back()->with('error', 'Data akun mahasiswa tidak ditemukan.');
        }

        $newPassword = trim((string)$this->request->getPost('password'));
        if (strlen($newPassword) < 6) {
            return redirect()->back()->with('error', 'Kata sandi baru minimal 6 karakter.');
        }

        $this->userModel->update($user['id'], [
            'password' => password_hash($newPassword, PASSWORD_BCRYPT),
        ]);

        return redirect()->back()->with(
            'success',
            'Kata sandi mahasiswa <strong>' . esc($user['name']) . '</strong> (NIM: ' . esc($student['nim']) . ') berhasil diubah menjadi: <code class="font-mono font-bold select-all">' . esc($newPassword) . '</code>'
        );
    }
}

