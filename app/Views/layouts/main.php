<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'SIMAGANG' ?></title>
    <!-- Tailwind CSS (Static / CDN fallback) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: {
                            50: '#f0f4f8',
                            100: '#d9e2ec',
                            500: '#334e68',
                            600: '#243b53',
                            700: '#102a43',
                            800: '#091e36',
                        },
                    }
                }
            }
        }
    </script>
    <style>
        #sidebar::-webkit-scrollbar {
            width: 4px;
        }
        #sidebar::-webkit-scrollbar-track {
            background: transparent;
        }
        #sidebar::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 4px;
        }
        #sidebar::-webkit-scrollbar-thumb:hover {
            background: #475569;
        }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased">
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Sidebar Navigation -->
        <aside id="sidebar" class="w-full md:w-64 bg-slate-900 text-slate-300 flex-shrink-0 md:sticky md:top-0 md:h-screen md:overflow-y-auto hidden md:flex md:flex-col border-r border-slate-800">
            <!-- Brand -->
            <div class="p-5 border-b border-slate-800 flex items-center justify-between sticky top-0 bg-slate-900 z-10 flex-shrink-0">
                <a href="<?= base_url('dashboard') ?>" class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center font-bold text-white shadow">S</div>
                    <span class="font-bold text-white tracking-tight text-lg">SIMAGANG</span>
                </a>
            </div>

            <?php
            $role       = session()->get('role');
            $isWadek    = ($role === 'wadek1' || session()->get('is_wadek') === true);
            $activeRole = session()->get('active_role') ?? ($role === 'dosen' ? 'dosen_pembimbing' : $role);
            $roleBadgeText = $activeRole === 'wadek1' ? 'Wakil Dekan 1' : str_replace('_', ' ', ($role === 'dosen' || $isWadek) ? $activeRole : $role);
            ?>

            <!-- Role Badge Banner -->
            <div class="mx-4 my-3 px-3 py-2 bg-slate-800 rounded-lg text-xs flex items-center space-x-2 border border-slate-700/50 flex-shrink-0">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="text-slate-300 capitalize font-medium">Role: <?= esc($roleBadgeText) ?></span>
            </div>

            <!-- Navigation Links -->
            <?php
            $currentUri = uri_string();
            $getNavItemClass = function(string $routePattern, bool $isDashboard = false) use ($currentUri): string {
                $isActive = false;
                if ($isDashboard) {
                    $isActive = ($currentUri === 'dashboard' || $currentUri === '' || $currentUri === '/');
                } else {
                    $isActive = url_is($routePattern . '*') || str_starts_with($currentUri, $routePattern);
                }

                if ($isActive) {
                    return 'bg-blue-600/20 text-blue-400 border border-blue-500/30 font-semibold shadow-sm';
                }
                return 'text-slate-300 hover:bg-slate-800 hover:text-white border border-transparent transition';
            };

            $getNavIconClass = function(string $routePattern, bool $isDashboard = false) use ($currentUri): string {
                $isActive = false;
                if ($isDashboard) {
                    $isActive = ($currentUri === 'dashboard' || $currentUri === '' || $currentUri === '/');
                } else {
                    $isActive = url_is($routePattern . '*') || str_starts_with($currentUri, $routePattern);
                }

                return $isActive ? 'text-blue-400' : 'text-slate-400';
            };
            ?>
            <nav class="p-4 space-y-1 text-sm font-medium">
                <a href="<?= base_url('dashboard') ?>" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg <?= $getNavItemClass('dashboard', true) ?>">
                    <svg class="w-5 h-5 <?= $getNavIconClass('dashboard', true) ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard</span>
                </a>

                <?php if ($role === 'mahasiswa'): ?>
                    <a href="<?= base_url('mahasiswa/pendaftaran') ?>" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg <?= $getNavItemClass('mahasiswa/pendaftaran') ?>">
                        <svg class="w-5 h-5 <?= $getNavIconClass('mahasiswa/pendaftaran') ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Pendaftaran Magang</span>
                    </a>
                    <a href="<?= base_url('mahasiswa/logbook') ?>" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg <?= $getNavItemClass('mahasiswa/logbook') ?>">
                        <svg class="w-5 h-5 <?= $getNavIconClass('mahasiswa/logbook') ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Jurnal & Logbook</span>
                    </a>
                    <a href="<?= base_url('mahasiswa/konversi') ?>" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg <?= $getNavItemClass('mahasiswa/konversi') ?>">
                        <svg class="w-5 h-5 <?= $getNavIconClass('mahasiswa/konversi') ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                        <span>Konversi MK Pilihan</span>
                    </a>
                    <a href="<?= base_url('mahasiswa/seminar') ?>" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg <?= $getNavItemClass('mahasiswa/seminar') ?>">
                        <svg class="w-5 h-5 <?= $getNavIconClass('mahasiswa/seminar') ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        <span>Seminar Magang</span>
                    </a>
                    <a href="<?= base_url('mahasiswa/penilaian') ?>" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg <?= $getNavItemClass('mahasiswa/penilaian') ?>">
                        <svg class="w-5 h-5 <?= $getNavIconClass('mahasiswa/penilaian') ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        <span>Pengumpulan & Nilai</span>
                    </a>
                <?php endif; ?>

                <?php if ($role === 'tu'): ?>
                    <a href="<?= base_url('tu/verifikasi-dokumen') ?>" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg <?= $getNavItemClass('tu/verifikasi-dokumen') ?>">
                        <svg class="w-5 h-5 <?= $getNavIconClass('tu/verifikasi-dokumen') ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        <span>Verifikasi Dokumen TU</span>
                    </a>
                <?php endif; ?>

                <?php if ($role === 'kaprodi'): ?>
                    <a href="<?= base_url('kaprodi/penentuan-pembimbing') ?>" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg <?= $getNavItemClass('kaprodi/penentuan-pembimbing') ?>">
                        <svg class="w-5 h-5 <?= $getNavIconClass('kaprodi/penentuan-pembimbing') ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <span>Penentuan Pembimbing</span>
                    </a>
                    <a href="<?= base_url('kaprodi/konversi') ?>" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg <?= $getNavItemClass('kaprodi/konversi') ?>">
                        <svg class="w-5 h-5 <?= $getNavIconClass('kaprodi/konversi') ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                        <span>Pemantauan Konversi</span>
                    </a>
                <?php endif; ?>

                <?php if ($activeRole === 'wadek1'): ?>
                    <a href="<?= base_url('wadek1/pemantauan-magang') ?>" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg <?= $getNavItemClass('wadek1/pemantauan-magang') ?>">
                        <svg class="w-5 h-5 <?= $getNavIconClass('wadek1/pemantauan-magang') ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                        <span>Pemantauan Magang</span>
                    </a>
                    <a href="<?= base_url('wadek1/konversi') ?>" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg <?= $getNavItemClass('wadek1/konversi') ?>">
                        <svg class="w-5 h-5 <?= $getNavIconClass('wadek1/konversi') ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Validasi Konversi MK</span>
                    </a>
                <?php endif; ?>

                <?php if ($role === 'dosen' || $isWadek): ?>
                    <?php if ($activeRole === 'dosen_pembimbing'): ?>
                        <!-- Menu Khusus Mode: Dosen Pembimbing -->
                        <div class="pt-3 pb-1">
                            <span class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400">Menu Pembimbing</span>
                        </div>
                        <a href="<?= base_url('dosen-pembimbing/pemantauan-logbook') ?>" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg <?= $getNavItemClass('dosen-pembimbing/pemantauan-logbook') ?>">
                            <svg class="w-5 h-5 <?= $getNavIconClass('dosen-pembimbing/pemantauan-logbook') ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            <span>Pemantauan Logbook</span>
                        </a>
                        <a href="<?= base_url('dosen-pembimbing/konversi') ?>" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg <?= $getNavItemClass('dosen-pembimbing/konversi') ?>">
                            <svg class="w-5 h-5 <?= $getNavIconClass('dosen-pembimbing/konversi') ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Verifikasi Konversi</span>
                        </a>
                    <?php elseif ($activeRole === 'dosen_mk'): ?>
                        <!-- Menu Khusus Mode: Dosen Pengampu MK -->
                        <div class="pt-3 pb-1">
                            <span class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400">Menu Pengampu MK</span>
                        </div>
                        <a href="<?= base_url('dosen-mk/konversi') ?>" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg <?= $getNavItemClass('dosen-mk/konversi') ?>">
                            <svg class="w-5 h-5 <?= $getNavIconClass('dosen-mk/konversi') ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            <span>Verifikasi MK Pengampu</span>
                        </a>
                        <a href="<?= base_url('dosen-mk/seminar') ?>" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg <?= $getNavItemClass('dosen-mk/seminar') ?>">
                            <svg class="w-5 h-5 <?= $getNavIconClass('dosen-mk/seminar') ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Seminar Magang</span>
                        </a>
                        <a href="<?= base_url('dosen-mk/penilaian') ?>" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg <?= $getNavItemClass('dosen-mk/penilaian') ?>">
                            <svg class="w-5 h-5 <?= $getNavIconClass('dosen-mk/penilaian') ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                            <span>Penilaian & Pengumpulan</span>
                        </a>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if ($role === 'instansi'): ?>
                    <a href="<?= base_url('instansi/penilaian') ?>" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg <?= $getNavItemClass('instansi/penilaian') ?>">
                        <svg class="w-5 h-5 <?= $getNavIconClass('instansi/penilaian') ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        <span>Penilaian Mahasiswa</span>
                    </a>
                <?php endif; ?>

                <?php if ($role === 'admin'): ?>
                    <a href="<?= base_url('admin/dosen') ?>" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg <?= $getNavItemClass('admin/dosen') ?>">
                        <svg class="w-5 h-5 <?= $getNavIconClass('admin/dosen') ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span>Kelola Role Dosen</span>
                    </a>
                    <a href="<?= base_url('admin/mahasiswa') ?>" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg <?= $getNavItemClass('admin/mahasiswa') ?>">
                        <svg class="w-5 h-5 <?= $getNavIconClass('admin/mahasiswa') ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                        <span>Kelola Mahasiswa</span>
                    </a>
                    <?php foreach (['kaprodi' => 'Kelola Kaprodi', 'instansi' => 'Kelola Instansi Magang'] as $t => $lbl): ?>
                        <a href="<?= base_url("admin/users/$t") ?>" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg <?= $getNavItemClass("admin/users/$t") ?>">
                            <svg class="w-5 h-5 <?= $getNavIconClass("admin/users/$t") ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            <span><?= $lbl ?></span>
                        </a>
                    <?php endforeach; ?>
                    <a href="<?= base_url('admin/kriteria-instansi') ?>" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg <?= $getNavItemClass('admin/kriteria-instansi') ?>">
                        <svg class="w-5 h-5 <?= $getNavIconClass('admin/kriteria-instansi') ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        <span>Kriteria Nilai Instansi</span>
                    </a>
                <?php endif; ?>
            </nav>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 bg-slate-50">
            <!-- Top Navbar -->
            <header class="bg-white border-b border-slate-200 px-6 py-3.5 flex items-center justify-between sticky top-0 z-10 shadow-sm">
                <div class="flex items-center space-x-3">
                    <button id="toggleSidebar" class="md:hidden text-slate-500 hover:text-slate-700 p-1.5 rounded-lg border border-slate-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h2 class="text-base font-semibold text-slate-800 hidden sm:block"><?= $title ?? 'SIMAGANG' ?></h2>
                </div>

                <div class="flex items-center space-x-3 sm:space-x-4">
                    <!-- Quick Role Switch Pill in Header -->
                    <?php if ($role === 'dosen' || $isWadek): ?>
                        <div class="hidden sm:inline-flex items-center bg-slate-100 p-1 rounded-lg border border-slate-200 text-xs">
                            <span class="text-slate-400 font-medium px-2 text-[11px] uppercase tracking-wider">Peran:</span>
                            <?php if ($isWadek): ?>
                                <a href="<?= base_url('switch-role/wadek1') ?>"
                                   class="px-2.5 py-1 rounded font-semibold transition <?= $activeRole === 'wadek1' ? 'bg-white text-purple-700 shadow-sm border border-slate-200/80' : 'text-slate-600 hover:text-slate-900' ?>">
                                    🏛️ Wadek 1
                                </a>
                            <?php endif; ?>
                            <a href="<?= base_url('switch-role/dosen_pembimbing') ?>"
                               class="px-2.5 py-1 rounded font-semibold transition <?= $activeRole === 'dosen_pembimbing' ? 'bg-white text-blue-700 shadow-sm border border-slate-200/80' : 'text-slate-600 hover:text-slate-900' ?>">
                                👨‍🏫 Pembimbing
                            </a>
                            <a href="<?= base_url('switch-role/dosen_mk') ?>"
                               class="px-2.5 py-1 rounded font-semibold transition <?= $activeRole === 'dosen_mk' ? 'bg-white text-blue-700 shadow-sm border border-slate-200/80' : 'text-slate-600 hover:text-slate-900' ?>">
                                📚 Pengampu MK
                            </a>
                        </div>
                    <?php endif; ?>

                    <!-- Notification Bell & Dropdown -->
                    <?php 
                        $currentUserId    = (int)session()->get('userId');
                        $unreadNotifCount = get_unread_notifications_count($currentUserId);
                        $recentNotifs     = get_user_notifications($currentUserId, 6);
                    ?>
                    <div class="relative">
                        <button id="notifMenuBtn" class="relative p-2 text-slate-600 hover:text-slate-900 bg-slate-50 hover:bg-slate-100 rounded-lg border border-slate-200 focus:outline-none transition" title="Notifikasi">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <?php if ($unreadNotifCount > 0): ?>
                                <span class="absolute -top-1 -right-1 flex h-4 min-w-[16px] px-1 items-center justify-center rounded-full bg-red-600 text-[10px] font-bold text-white shadow-sm ring-2 ring-white">
                                    <?= $unreadNotifCount > 9 ? '9+' : $unreadNotifCount ?>
                                </span>
                            <?php endif; ?>
                        </button>

                        <!-- Notification Dropdown Popover -->
                        <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 sm:w-96 bg-white border border-slate-200 rounded-xl shadow-xl z-50 overflow-hidden divide-y divide-slate-100">
                            <!-- Popover Header -->
                            <div class="px-4 py-3 bg-slate-50/80 flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <span class="font-bold text-slate-800 text-sm">Notifikasi</span>
                                    <?php if ($unreadNotifCount > 0): ?>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700">
                                            <?= $unreadNotifCount ?> baru
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($unreadNotifCount > 0): ?>
                                    <form action="<?= base_url('notifikasi/read-all') ?>" method="post" class="inline m-0">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="text-[11px] font-semibold text-blue-600 hover:text-blue-800 hover:underline">
                                            Tandai semua dibaca
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>

                            <!-- Notification Items List -->
                            <div class="max-h-80 overflow-y-auto divide-y divide-slate-100">
                                <?php if (!empty($recentNotifs)): ?>
                                    <?php foreach ($recentNotifs as $notif): ?>
                                        <?php $isUnread = empty($notif['read_at']); ?>
                                        <a href="<?= base_url('notifikasi/open/' . $notif['id']) ?>" 
                                           class="block px-4 py-3 hover:bg-slate-50 transition <?= $isUnread ? 'bg-blue-50/40' : '' ?>">
                                            <div class="flex items-start justify-between gap-2">
                                                <div class="flex items-start space-x-2.5 min-w-0">
                                                    <?php if ($isUnread): ?>
                                                        <span class="w-2 h-2 mt-1.5 rounded-full bg-blue-600 flex-shrink-0"></span>
                                                    <?php else: ?>
                                                        <span class="w-2 h-2 mt-1.5 rounded-full bg-transparent flex-shrink-0"></span>
                                                    <?php endif; ?>
                                                    <div class="min-w-0">
                                                        <p class="text-xs font-semibold <?= $isUnread ? 'text-slate-900 font-bold' : 'text-slate-700' ?> truncate">
                                                            <?= esc($notif['title']) ?>
                                                        </p>
                                                        <p class="text-xs text-slate-500 mt-0.5 line-clamp-2 leading-relaxed">
                                                            <?= esc($notif['message']) ?>
                                                        </p>
                                                    </div>
                                                </div>
                                                <span class="text-[10px] text-slate-400 whitespace-nowrap mt-0.5 flex-shrink-0">
                                                    <?= time_ago($notif['created_at']) ?>
                                                </span>
                                            </div>
                                        </a>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="p-8 text-center">
                                        <div class="w-10 h-10 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-2">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                        </div>
                                        <p class="text-xs font-medium text-slate-500">Belum ada notifikasi baru</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- User Profile Dropdown -->
                    <div class="relative">
                        <button id="userMenuBtn" class="flex items-center space-x-2.5 focus:outline-none bg-slate-50 hover:bg-slate-100 p-1.5 rounded-lg border border-slate-200 transition">
                            <div class="w-8 h-8 rounded-full bg-slate-800 text-white font-bold text-xs flex items-center justify-center">
                                <?= strtoupper(substr(session()->get('userName') ?? 'U', 0, 1)) ?>
                            </div>
                            <div class="text-left hidden sm:block">
                                <span class="text-xs font-semibold text-slate-800 block leading-tight"><?= session()->get('userName') ?></span>
                                <span class="text-[10px] text-slate-400 capitalize block leading-tight"><?= esc($roleBadgeText) ?></span>
                            </div>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div id="userMenuDropdown" class="hidden absolute right-0 mt-2 w-56 bg-white border border-slate-200 rounded-xl shadow-lg py-1.5 text-sm text-slate-700 z-50">
                            <div class="px-4 py-2 border-b border-slate-100">
                                <p class="font-bold text-slate-900 truncate"><?= session()->get('userName') ?></p>
                                <p class="text-xs text-slate-500 truncate"><?= session()->get('userEmail') ?></p>
                            </div>

                            <?php if ($role === 'dosen' || $isWadek): ?>
                                <div class="py-1.5 border-b border-slate-100 bg-slate-50/50">
                                    <span class="block px-4 py-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Ganti Mode Peran</span>
                                    <?php if ($isWadek): ?>
                                        <a href="<?= base_url('switch-role/wadek1') ?>" class="flex items-center justify-between px-4 py-1.5 text-xs hover:bg-slate-100 transition <?= $activeRole === 'wadek1' ? 'font-bold text-purple-600 bg-purple-50/50' : 'text-slate-700' ?>">
                                            <span>🏛️ Wakil Dekan 1</span>
                                            <?php if ($activeRole === 'wadek1'): ?><span class="text-purple-600 font-bold">✓</span><?php endif; ?>
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?= base_url('switch-role/dosen_pembimbing') ?>" class="flex items-center justify-between px-4 py-1.5 text-xs hover:bg-slate-100 transition <?= $activeRole === 'dosen_pembimbing' ? 'font-bold text-blue-600 bg-blue-50/50' : 'text-slate-700' ?>">
                                        <span>👨‍🏫 Dosen Pembimbing</span>
                                        <?php if ($activeRole === 'dosen_pembimbing'): ?><span class="text-blue-600 font-bold">✓</span><?php endif; ?>
                                    </a>
                                    <a href="<?= base_url('switch-role/dosen_mk') ?>" class="flex items-center justify-between px-4 py-1.5 text-xs hover:bg-slate-100 transition <?= $activeRole === 'dosen_mk' ? 'font-bold text-blue-600 bg-blue-50/50' : 'text-slate-700' ?>">
                                        <span>📚 Dosen Pengampu MK</span>
                                        <?php if ($activeRole === 'dosen_mk'): ?><span class="text-blue-600 font-bold">✓</span><?php endif; ?>
                                    </a>
                                </div>
                            <?php endif; ?>

                            <a href="<?= base_url('logout') ?>" class="block px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 transition">Keluar (Logout)</a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Page Content -->
            <main class="p-6 flex-1">
                <!-- Flash Messages -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="mb-5 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 text-sm rounded-r-lg shadow-sm flex justify-between items-center">
                        <div><?= session()->getFlashdata('success') ?></div>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="mb-5 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 text-sm rounded-r-lg shadow-sm flex justify-between items-center">
                        <div><?= session()->getFlashdata('error') ?></div>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
            </main>
        </div>
    </div>

    <!-- Vanilla JS Interactivity -->
    <script>
        // Toggle Sidebar Mobile
        const toggleSidebar = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');
        if (toggleSidebar && sidebar) {
            toggleSidebar.addEventListener('click', () => {
                sidebar.classList.toggle('hidden');
            });
        }

        // Toggle Notif Dropdown
        const notifMenuBtn = document.getElementById('notifMenuBtn');
        const notifDropdown = document.getElementById('notifDropdown');
        if (notifMenuBtn && notifDropdown) {
            notifMenuBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (userMenuDropdown) userMenuDropdown.classList.add('hidden');
                notifDropdown.classList.toggle('hidden');
            });
        }

        // Toggle User Menu Dropdown
        const userMenuBtn = document.getElementById('userMenuBtn');
        const userMenuDropdown = document.getElementById('userMenuDropdown');
        if (userMenuBtn && userMenuDropdown) {
            userMenuBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (notifDropdown) notifDropdown.classList.add('hidden');
                userMenuDropdown.classList.toggle('hidden');
            });
        }

        document.addEventListener('click', () => {
            if (userMenuDropdown) userMenuDropdown.classList.add('hidden');
            if (notifDropdown) notifDropdown.classList.add('hidden');
        });
    </script>

    <!-- Global PDF Preview Modal -->
    <?= view('components/pdf_preview_modal') ?>
</body>
</html>
