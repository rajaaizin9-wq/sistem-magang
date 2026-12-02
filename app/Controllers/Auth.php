<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\LecturerModel;
use App\Models\StudentModel;
use App\Models\ProgramStudyModel;
use App\Services\AkademikApiService;

class Auth extends BaseController
{
    protected $userModel;
    protected $lecturerModel;

    public function __construct()
    {
        $this->userModel     = new UserModel();
        $this->lecturerModel = new LecturerModel();
    }

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function attemptLogin()
    {
        $rules = [
            'login'    => 'required|min_length[3]',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $loginInput = $this->request->getPost('login') ?? $this->request->getPost('email');
        $password   = (string)$this->request->getPost('password');

        $user = $this->userModel->findByEmailOrNim((string)$loginInput);

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'NIM/Email atau password yang Anda masukkan salah.');
        }

        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'NIM/Email atau password yang Anda masukkan salah.');
        }

        // Cek apakah user adalah dosen dan memiliki tugas struktural sebagai wadek 1
        $isWadek = false;
        if ($user['role'] === 'dosen') {
            $lecturer = $this->lecturerModel->where('user_id', $user['id'])->first();
            if ($lecturer && !empty($lecturer['is_wadek'])) {
                $isWadek = true;
            }
        } elseif ($user['role'] === 'wadek1') {
            $isWadek = true;
        }

        $activeRole = ($user['role'] === 'dosen') ? 'dosen_pembimbing' : $user['role'];

        session()->set([
            'userId'      => $user['id'],
            'userName'    => $user['name'],
            'userEmail'   => $user['email'],
            'role'        => $user['role'],
            'active_role' => $activeRole,
            'is_wadek'    => $isWadek,
            'isLoggedIn'  => true,
        ]);

        return redirect()->to('/dashboard')->with('success', 'Selamat datang kembali, ' . $user['name'] . '!');
    }

    public function switchRole($targetRole)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $baseRole = session()->get('role');
        $isWadek  = ($baseRole === 'wadek1' || session()->get('is_wadek') === true);

        // Hanya dosen dan akun wadek yang dapat melakukan pergantian peran
        if ($baseRole !== 'dosen' && !$isWadek) {
            return redirect()->to('/dashboard');
        }

        $allowedRoles = ['dosen_pembimbing', 'dosen_mk'];
        if ($isWadek) {
            $allowedRoles[] = 'wadek1';
        }

        if (!in_array($targetRole, $allowedRoles)) {
            return redirect()->to('/dashboard')->with('error', 'Peran yang dipilih tidak valid.');
        }

        session()->set('active_role', $targetRole);

        $labels = [
            'wadek1'           => 'Wakil Dekan 1',
            'dosen_pembimbing' => 'Dosen Pembimbing',
            'dosen_mk'         => 'Dosen Pengampu MK',
        ];
        $roleLabel = $labels[$targetRole] ?? $targetRole;

        return redirect()->to('/dashboard')->with('success', 'Berhasil beralih ke peran ' . $roleLabel . '.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah berhasil keluar dari sistem.');
    }

    /**
     * Halaman Aktivasi Akun Mahasiswa Mandiri berbasis API Akademik (Skenario B)
     */
    public function aktivasi()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/aktivasi', [
            'title' => 'Aktivasi Akun Mahasiswa - SIMAGANG',
        ]);
    }

    /**
     * Endpoint AJAX untuk verifikasi NIM ke API Akademik Pusat
     */
    public function cekNimAktivasi()
    {
        $nim = trim((string)$this->request->getPost('nim'));
        if ($nim === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'NIM wajib diisi.',
            ]);
        }

        // 1. Cek apakah NIM sudah terdaftar di SIMAGANG
        $studentModel = new StudentModel();
        $existing = $studentModel->where('nim', $nim)->first();
        if ($existing) {
            return $this->response->setJSON([
                'success'            => false,
                'already_registered' => true,
                'message'            => 'NIM ' . esc($nim) . ' sudah terdaftar dan aktif di SIMAGANG. Silakan langsung login.',
            ]);
        }

        // 2. Hubungi API Akademik Pusat
        $api = new AkademikApiService();
        $mhs = $api->getMahasiswaByNim($nim);

        if (!$mhs) {
            $lastRes = $api->getLastResponse();
            $msg = $lastRes['message'] ?? 'NIM tidak ditemukan di Pangkalan Data Akademik Kampus.';
            return $this->response->setJSON([
                'success' => false,
                'message' => $msg,
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Data mahasiswa terverifikasi dari Akademik Pusat.',
            'data'    => [
                'nim'            => $mhs['nim'],
                'nama_mahasiswa' => $mhs['nama_mahasiswa'],
                'program_studi'  => $mhs['program_studi'] ?? 'Teknik Informatika',
                'angkatan'       => $mhs['angkatan'] ?? '-',
                'email'          => $mhs['email'] ?? ($mhs['nim'] . '@mhs.kampus.ac.id'),
            ],
        ]);
    }

    /**
     * Memproses penyimpanan akun mahasiswa baru hasil aktivasi API
     */
    public function prosesAktivasi()
    {
        $rules = [
            'nim'              => 'required|min_length[4]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nim      = trim((string)$this->request->getPost('nim'));
        $password = (string)$this->request->getPost('password');
        $phone    = trim((string)$this->request->getPost('phone'));

        $studentModel = new StudentModel();
        if ($studentModel->where('nim', $nim)->first()) {
            return redirect()->to('/login')->with('info', 'Akun dengan NIM tersebut sudah aktif. Silakan masuk.');
        }

        // Verifikasi ke API Akademik Pusat
        $api = new AkademikApiService();
        $mhs = $api->getMahasiswaByNim($nim);

        if (!$mhs) {
            return redirect()->back()->withInput()->with('error', 'Verifikasi gagal: NIM tidak ditemukan di API Akademik Pusat.');
        }

        // Tentukan Program Studi di tabel SIMAGANG
        $prodiModel = new ProgramStudyModel();
        $prodiName  = $mhs['program_studi'] ?? 'Teknik Informatika';
        $prodi      = $prodiModel->like('name', $prodiName)->first() ?? $prodiModel->first();
        $prodiId    = $prodi['id'] ?? 1;

        $email = !empty($mhs['email']) ? $mhs['email'] : ($nim . '@mhs.kampus.ac.id');
        
        // Jika email kebetulan duplikat di tabel users, gunakan email format NIM
        if ($this->userModel->where('email', $email)->first()) {
            $email = $nim . '@student.simagang.ac.id';
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $userId = $this->userModel->insert([
            'name'      => $mhs['nama_mahasiswa'],
            'email'     => $email,
            'password'  => password_hash($password, PASSWORD_BCRYPT),
            'role'      => 'mahasiswa',
            'is_active' => 1,
        ]);

        $studentModel->insert([
            'user_id'          => $userId,
            'nim'              => $mhs['nim'],
            'program_study_id' => $prodiId,
            'phone'            => $phone ?: null,
            'address'          => null,
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Gagal memproses aktivasi akun. Silakan coba kembali.');
        }

        return redirect()->to('/login')->with('success', "Aktivasi berhasil untuk {$mhs['nama_mahasiswa']}! Silakan masuk menggunakan NIM dan kata sandi Anda.");
    }
}
