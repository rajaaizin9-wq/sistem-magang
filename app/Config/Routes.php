<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', function() {
    return session()->get('isLoggedIn') ? redirect()->to('/dashboard') : redirect()->to('/login');
});

// Authentication Routes
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');
$routes->get('aktivasi', 'Auth::aktivasi');
$routes->post('aktivasi/cek-nim', 'Auth::cekNimAktivasi');
$routes->post('aktivasi/proses', 'Auth::prosesAktivasi');

// Protected Routes (Memerlukan Filter Auth)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('switch-role/(:segment)', 'Auth::switchRole/$1');

    // Fitur Notifikasi Global
    $routes->get('notifikasi/open/(:num)', 'Notification::open/$1');
    $routes->post('notifikasi/read-all', 'Notification::readAll');

    // Berkas & Template Proposal Konversi
    $routes->get('konversi/template-default', 'KonversiFile::defaultTemplate');
    $routes->get('konversi/template-mk/(:num)', 'KonversiFile::courseTemplate/$1');
    $routes->get('konversi/proposal/(:num)', 'KonversiFile::studentProposal/$1');
    $routes->get('konversi/lirs/(:num)', 'KonversiFile::studentLirs/$1');

    // Modul 2 & 4: Mahasiswa (Role: mahasiswa)
    $routes->group('mahasiswa', ['filter' => 'role:mahasiswa'], static function ($routes) {
        // Pendaftaran
        $routes->get('pendaftaran', 'Mahasiswa\Pendaftaran::index');
        $routes->get('pendaftaran/baru', 'Mahasiswa\Pendaftaran::create');
        $routes->post('pendaftaran/simpan', 'Mahasiswa\Pendaftaran::store');
        $routes->get('pendaftaran/detail/(:num)', 'Mahasiswa\Pendaftaran::detail/$1');

        // Modul 4: Konversi MK Pilihan
        $routes->get('konversi', 'Mahasiswa\Konversi::index');
        $routes->get('konversi/baru', 'Mahasiswa\Konversi::create');
        $routes->post('konversi/parse-lirs', 'Mahasiswa\Konversi::parseLirs');
        $routes->post('konversi/simpan', 'Mahasiswa\Konversi::store');
        $routes->get('konversi/detail/(:num)', 'Mahasiswa\Konversi::detail/$1');

        // Modul 5: Jurnal & Logbook Aktivitas (Opsional & Pemantauan)
        $routes->get('logbook', 'Mahasiswa\Logbook::index');
        $routes->post('logbook/simpan', 'Mahasiswa\Logbook::store');
        $routes->post('logbook/hapus/(:num)', 'Mahasiswa\Logbook::delete/$1');
        $routes->get('logbook/file/(:num)', 'Mahasiswa\Logbook::serveAttachment/$1');

        // Modul 6: Seminar Magang (Opsional)
        $routes->get('seminar', 'Mahasiswa\Seminar::index');

        // Modul 7: Pengumpulan Berkas & Penilaian Magang
        $routes->get('penilaian', 'Mahasiswa\Penilaian::index');
        $routes->get('penilaian/detail/(:num)', 'Mahasiswa\Penilaian::detail/$1');
        $routes->post('penilaian/submit-drive/(:num)', 'Mahasiswa\Penilaian::submitDrive/$1');
        $routes->get('penilaian/instansi/(:num)', 'Mahasiswa\Penilaian::cetakInstansi/$1');
        $routes->post('penilaian/request-instansi-account', 'Mahasiswa\Penilaian::requestInstansiAccount');
    });

    // Modul 2: TU Verifikasi Dokumen (Role: tu)
    $routes->group('tu', ['filter' => 'role:tu'], static function ($routes) {
        $routes->get('verifikasi-dokumen', 'Tu\VerifikasiDokumen::index');
        $routes->get('verifikasi-dokumen/detail/(:num)', 'Tu\VerifikasiDokumen::detail/$1');
        $routes->post('verifikasi-dokumen/proses/(:num)', 'Tu\VerifikasiDokumen::process/$1');
        $routes->get('verifikasi-dokumen/file/(:num)', 'Tu\VerifikasiDokumen::serveDocument/$1');
    });

    // Modul 3 & 4: Kaprodi (Role: kaprodi)
    $routes->group('kaprodi', ['filter' => 'role:kaprodi'], static function ($routes) {
        $routes->get('penentuan-pembimbing', 'Kaprodi\PenentuanPembimbing::index');
        $routes->get('penentuan-pembimbing/search-dosen', 'Kaprodi\PenentuanPembimbing::searchDosen');
        $routes->get('penentuan-pembimbing/detail/(:num)', 'Kaprodi\PenentuanPembimbing::detail/$1');
        $routes->post('penentuan-pembimbing/assign/(:num)', 'Kaprodi\PenentuanPembimbing::assign/$1');

        // Modul 4: Monitoring Konversi
        $routes->get('konversi', 'Kaprodi\Konversi::index');
        $routes->get('konversi/detail/(:num)', 'Kaprodi\Konversi::detail/$1');

        // Modul Kelola Role Dosen
    });

    // Modul 3, 4 & 5: Dosen Pembimbing (Role: dosen / dosen_pembimbing)
    $routes->group('dosen-pembimbing', ['filter' => 'role:dosen,dosen_pembimbing'], static function ($routes) {
        $routes->get('pemantauan-logbook', 'DosenPembimbing\Logbook::index');
        $routes->get('pemantauan-logbook/detail/(:num)', 'DosenPembimbing\Logbook::detail/$1');
        $routes->post('pemantauan-logbook/catatan/(:num)', 'DosenPembimbing\Logbook::addNote/$1');
        $routes->get('pemantauan-logbook/file/(:num)', 'DosenPembimbing\Logbook::serveAttachment/$1');
        $routes->post('respon-penugasan/(:num)', 'DosenPembimbing\Logbook::responAssignment/$1');

        // Modul 4: Verifikasi Konversi Mahasiswa Bimbingan
        $routes->get('konversi', 'DosenPembimbing\Konversi::index');
        $routes->get('konversi/detail/(:num)', 'DosenPembimbing\Konversi::detail/$1');
        $routes->post('konversi/proses/(:num)', 'DosenPembimbing\Konversi::process/$1');
    });

    // Modul 4 & 6: Dosen Pengampu MK (Role: dosen / dosen_mk)
    $routes->group('dosen-mk', ['filter' => 'role:dosen,dosen_mk,dosen_pembimbing'], static function ($routes) {
        $routes->get('konversi', 'DosenMk\Konversi::index');
        $routes->get('konversi/detail/(:num)', 'DosenMk\Konversi::detail/$1');
        $routes->post('konversi/proses/(:num)', 'DosenMk\Konversi::process/$1');
        $routes->post('konversi/template-upload/(:num)', 'DosenMk\Konversi::uploadTemplate/$1');
        $routes->post('konversi/template-hapus/(:num)', 'DosenMk\Konversi::deleteTemplate/$1');

        // Modul 6: Seminar Magang (Opsional)
        $routes->get('seminar', 'DosenMk\Seminar::index');
        $routes->post('seminar/keputusan', 'DosenMk\Seminar::setDecision');
        $routes->post('seminar/nilai/(:num)', 'DosenMk\Seminar::submitScore/$1');

        // Modul 7: Penilaian & Pengumpulan Magang
        $routes->get('penilaian', 'DosenMk\Penilaian::index');
        $routes->get('penilaian/komponen/(:num)', 'DosenMk\Penilaian::components/$1');
        $routes->post('penilaian/komponen/(:num)/store', 'DosenMk\Penilaian::storeComponent/$1');
        $routes->post('penilaian/komponen/update/(:num)', 'DosenMk\Penilaian::updateComponent/$1');
        $routes->post('penilaian/komponen/delete/(:num)', 'DosenMk\Penilaian::deleteComponent/$1');
        $routes->get('penilaian/mahasiswa/(:num)/(:num)', 'DosenMk\Penilaian::student/$1/$2');
        $routes->post('penilaian/review-submission/(:num)', 'DosenMk\Penilaian::reviewSubmission/$1');
        $routes->post('penilaian/save-grade/(:num)/(:num)', 'DosenMk\Penilaian::saveGrade/$1/$2');
    });

    // Modul 3 & 4: Wadek 1 (Role: wadek1)
    $routes->group('wadek1', ['filter' => 'role:wadek1'], static function ($routes) {
        $routes->get('pemantauan-magang', 'Wadek1\PemantauanMagang::index');
        $routes->get('pemantauan-magang/detail/(:num)', 'Wadek1\PemantauanMagang::detail/$1');

        // Modul 4: Pengesahan Konversi MK Fakultas
        $routes->get('konversi', 'Wadek1\Konversi::index');
        $routes->get('konversi/detail/(:num)', 'Wadek1\Konversi::detail/$1');
        $routes->post('konversi/proses/(:num)', 'Wadek1\Konversi::process/$1');
    });

    // Role: Instansi (Penilaian Mahasiswa Magang oleh Pembimbing Lapangan)
    $routes->group('instansi', ['filter' => 'role:instansi'], static function ($routes) {
        $routes->get('penilaian', 'Instansi\Penilaian::index');
        $routes->get('penilaian/form/(:num)', 'Instansi\Penilaian::form/$1');
        $routes->post('penilaian/save/(:num)', 'Instansi\Penilaian::save/$1');
        $routes->get('penilaian/cetak/(:num)', 'Instansi\Penilaian::print/$1');
    });

    // Admin: CRUD akun Kaprodi & Instansi Magang ((:segment) = kaprodi|instansi)
    $routes->group('admin/users', ['filter' => 'role:admin'], static function ($routes) {
        $routes->get('instansi/search-students', 'Admin\Users::searchStudents');
        $routes->get('(:segment)', 'Admin\Users::index/$1');
        $routes->get('(:segment)/form', 'Admin\Users::form/$1');
        $routes->get('(:segment)/form/(:num)', 'Admin\Users::form/$1/$2');
        $routes->post('(:segment)/save', 'Admin\Users::save/$1');
        $routes->post('(:segment)/save/(:num)', 'Admin\Users::save/$1/$2');
        $routes->post('(:segment)/delete/(:num)', 'Admin\Users::delete/$1/$2');
    });

    // Admin: Kelola Role & Akun Dosen
    $routes->group('admin/dosen', ['filter' => 'role:admin'], static function ($routes) {
        $routes->get('/', 'Admin\Dosen::index');
        $routes->post('update-role/(:num)', 'Admin\Dosen::updateRole/$1');
        $routes->post('set-password/(:num)', 'Admin\Dosen::setPassword/$1');
        $routes->post('sync', 'Admin\Dosen::sync');
    });

    // Admin: Kelola Akun Mahasiswa (Ubah Password)
    $routes->group('admin/mahasiswa', ['filter' => 'role:admin'], static function ($routes) {
        $routes->get('/', 'Admin\Mahasiswa::index');
        $routes->post('set-password/(:num)', 'Admin\Mahasiswa::setPassword/$1');
    });

    // Admin: Kelola Komponen Penilaian Instansi
    $routes->group('admin/kriteria-instansi', ['filter' => 'role:admin'], static function ($routes) {
        $routes->get('/', 'Admin\KriteriaInstansi::index');
        $routes->post('save', 'Admin\KriteriaInstansi::save');
        $routes->post('save/(:num)', 'Admin\KriteriaInstansi::save/$1');
        $routes->post('delete/(:num)', 'Admin\KriteriaInstansi::delete/$1');
        $routes->post('reset-default', 'Admin\KriteriaInstansi::resetDefault');
    });
});

