<?php

namespace App\Controllers\Kaprodi;

use App\Controllers\BaseController;
use App\Models\LecturerModel;
use App\Models\InternshipModel;
use App\Models\InternshipDocumentModel;
use App\Models\SupervisorAssignmentModel;

class PenentuanPembimbing extends BaseController
{
    protected $lecturerModel;
    protected $internshipModel;
    protected $documentModel;
    protected $assignmentModel;

    public function __construct()
    {
        $this->lecturerModel   = new LecturerModel();
        $this->internshipModel = new InternshipModel();
        $this->documentModel   = new InternshipDocumentModel();
        $this->assignmentModel = new SupervisorAssignmentModel();
    }

    public function index()
    {
        $userId   = session()->get('userId');
        $kaprodi  = $this->lecturerModel->where('user_id', $userId)->first();
        $tab      = $this->request->getGet('tab') ?? 'pending';

        if (!$kaprodi) {
            return redirect()->to('/dashboard')->with('error', 'Profil Kaprodi tidak ditemukan.');
        }

        $prodiId = $kaprodi['program_study_id'];

        $builder = $this->internshipModel->select('internships.*, students.nim, users.name as student_name, lecturers_user.name as supervisor_name, supervisor_assignments.status as assignment_status, supervisor_assignments.rejection_reason')
                                          ->join('students', 'students.id = internships.student_id')
                                          ->join('users', 'users.id = students.user_id')
                                          ->join('program_studies', 'program_studies.id = students.program_study_id')
                                          ->join('supervisor_assignments', 'supervisor_assignments.internship_id = internships.id', 'left')
                                          ->join('lecturers', 'lecturers.id = supervisor_assignments.lecturer_id', 'left')
                                          ->join('users as lecturers_user', 'lecturers_user.id = lecturers.user_id', 'left')
                                          ->where('students.program_study_id', $prodiId)
                                          ->orderBy('internships.id', 'DESC');

        if ($tab === 'pending') {
            // Hanya pengajuan yang SUDAH DISERUJUI TU yang muncul untuk penentuan pembimbing
            $builder->whereIn('internships.status', ['ADMIN_APPROVED', 'SUPERVISOR_ASSIGNED']);
        }

        $internships = $builder->findAll();

        $data = [
            'title'       => 'Penentuan Dosen Pembimbing & Pemantauan (Kaprodi)',
            'internships' => $internships,
            'tab'         => $tab,
        ];

        return view('kaprodi/pembimbing/index', $data);
    }

    public function detail($id)
    {
        $userId  = session()->get('userId');
        $kaprodi = $this->lecturerModel->where('user_id', $userId)->first();

        $internship = $this->internshipModel->getInternshipWithDetails($id);

        if (!$internship) {
            return redirect()->to('/kaprodi/penentuan-pembimbing')->with('error', 'Data magang tidak ditemukan.');
        }

        $documents = $this->documentModel->where('internship_id', $id)->findAll();

        $assignment = $this->assignmentModel->select('supervisor_assignments.*, users.name as lecturer_name, lecturers.nidn')
                                            ->join('lecturers', 'lecturers.id = supervisor_assignments.lecturer_id')
                                            ->join('users', 'users.id = lecturers.user_id')
                                            ->where('internship_id', $id)
                                            ->orderBy('id', 'DESC')
                                            ->first();

        // Pengecekan apakah status sudah diverifikasi TU sehingga Dosen Pembimbing boleh ditentukan
        $canAssign = in_array($internship['status'], ['ADMIN_APPROVED', 'SUPERVISOR_ASSIGNED', 'INTERNSHIP_ACTIVE', 'INTERNSHIP_COMPLETED', 'REPORT_SUBMITTED', 'ASSESSMENT', 'COMPLETED']);

        $data = [
            'title'      => 'Detail Pengajuan & Penentuan Pembimbing',
            'internship' => $internship,
            'documents'  => $documents,
            'assignment' => $assignment,
            'canAssign'  => $canAssign,
        ];

        return view('kaprodi/pembimbing/detail', $data);
    }

    /**
     * Endpoint live search pencarian dosen on-demand (kode minimal & efisien)
     * Mengambil langsung dari API Akademik Pusat (Real-time Single Source of Truth)
     * dengan fallback otomatis ke database lokal jika API offline.
     */
    public function searchDosen()
    {
        $userId  = session()->get('userId');
        $kaprodi = $this->lecturerModel->where('user_id', $userId)->first();
        if (!$kaprodi) {
            return $this->response->setJSON([]);
        }

        $query = trim((string)$this->request->getGet('q'));
        if (strlen($query) < 2) {
            return $this->response->setJSON([]);
        }

        $prodiModel = new \App\Models\ProgramStudyModel();
        $prodi = $prodiModel->find($kaprodi['program_study_id']);
        $prodiName = $prodi['name'] ?? '';

        // 1. Prioritaskan Live Search langsung ke API Akademik Pusat
        $api = new \App\Services\AkademikApiService();
        $response = $api->getDosen([
            'prodi'  => $prodiName,
            'search' => $query,
            'limit'  => 8,
        ]);

        if (!empty($response['success']) && isset($response['data']) && is_array($response['data'])) {
            $results = [];
            foreach ($response['data'] as $item) {
                $nidn = trim((string)($item['nidn'] ?? ''));
                $name = trim((string)($item['nama_dosen'] ?? ''));
                if ($nidn !== '' && $name !== '') {
                    // Cari ID lokal jika sudah ada di database SIMAGANG
                    $existing = $this->lecturerModel->where('nidn', $nidn)->first();
                    $results[] = [
                        'id'    => $existing['id'] ?? '',
                        'nidn'  => $nidn,
                        'name'  => $name,
                        'email' => $item['email'] ?? '',
                    ];
                }
            }
            if (!empty($results)) {
                return $this->response->setJSON($results);
            }
        }

        // 2. Graceful Fallback: Jika API offline atau kosong, cari ke DB lokal
        $prodiId = (int)$kaprodi['program_study_id'];
        $localLecturers = $this->lecturerModel
            ->select('lecturers.id, users.name, lecturers.nidn, users.email')
            ->join('users', 'users.id = lecturers.user_id')
            ->where('lecturers.program_study_id', $prodiId)
            ->whereIn('users.role', ['dosen', 'wadek1'])
            ->where('users.is_active', 1)
            ->groupStart()
                ->like('users.name', $query)
                ->orLike('lecturers.nidn', $query)
            ->groupEnd()
            ->orderBy('users.name', 'ASC')
            ->limit(8)
            ->findAll();

        return $this->response->setJSON($localLecturers);
    }

    public function assign($id)
    {
        $userId  = session()->get('userId');
        $kaprodi = $this->lecturerModel->where('user_id', $userId)->first();
        $internship = $this->internshipModel->getInternshipWithDetails($id);

        if (!$internship || !$kaprodi) {
            return redirect()->back()->with('error', 'Data magang atau profil Kaprodi tidak valid.');
        }

        // Pengecekan backend strict: Jika belum diverifikasi TU, tolak penunjukan Dospem
        if (!in_array($internship['status'], ['ADMIN_APPROVED', 'SUPERVISOR_ASSIGNED'])) {
            return redirect()->back()->with('error', 'Penetapan Dosen Pembimbing hanya dapat dilakukan jika permohonan magang telah diverifikasi dan disetujui oleh Staf TU.');
        }

        $lecturerId = $this->request->getPost('lecturer_id');
        $nidn       = trim((string)$this->request->getPost('nidn'));

        // Jika dosen dipilih dari API pusat (memiliki NIDN), sinkronkan/buatkan akun lokal via Safe Upsert
        if (!empty($nidn)) {
            $api = new \App\Services\AkademikApiService();
            $dosenApi = $api->getDosenByNidn($nidn);
            if ($dosenApi) {
                $upsertRes = $this->lecturerModel->safeUpsertFromApi($dosenApi, (int)$kaprodi['program_study_id']);
                if ($upsertRes && isset($upsertRes['lecturer']['id'])) {
                    $lecturerId = $upsertRes['lecturer']['id'];
                }
            }
        }

        if (empty($lecturerId)) {
            return redirect()->back()->with('error', 'Silakan pilih Dosen Pembimbing terlebih dahulu.');
        }

        $selectedLecturer = $this->lecturerModel->select('lecturers.*, users.role, users.name as lecturer_name')
                                               ->join('users', 'users.id = lecturers.user_id')
                                               ->where('lecturers.id', $lecturerId)
                                               ->whereIn('users.role', ['dosen', 'wadek1'])
                                               ->where('users.is_active', 1)
                                               ->first();

        if (!$selectedLecturer) {
            return redirect()->back()->with('error', 'Dosen yang dipilih tidak valid atau belum aktif.');
        }

        // Hapus penugasan lama jika ada, buat penugasan baru
        $this->assignmentModel->where('internship_id', $id)->delete();

        $this->assignmentModel->insert([
            'internship_id' => $id,
            'lecturer_id'   => $lecturerId,
            'assigned_by'   => $userId,
            'status'        => 'PENDING',
        ]);

        // Update status magang menjadi SUPERVISOR_ASSIGNED
        $this->internshipModel->update($id, [
            'status' => 'SUPERVISOR_ASSIGNED',
        ]);

        // Notifikasi ke Dosen Pembimbing & Mahasiswa
        send_notification($selectedLecturer['user_id'], 'Penugasan Pembimbing Magang', 'Anda ditugaskan oleh Kaprodi membimbing mahasiswa ' . $internship['student_name'] . ' (' . $internship['nim'] . ') di ' . $internship['company_name'] . '.', 'dosen-pembimbing/pemantauan-logbook');
        send_notification($internship['user_id'], 'Dosen Pembimbing Ditetapkan', 'Dosen pembimbing magang Anda telah ditetapkan: ' . $selectedLecturer['lecturer_name'] . '. Menunggu konfirmasi kesediaan.', 'mahasiswa/pendaftaran');

        return redirect()->to('/kaprodi/penentuan-pembimbing')->with('success', 'Dosen Pembimbing (' . $selectedLecturer['lecturer_name'] . ') berhasil ditetapkan.');
    }
}
