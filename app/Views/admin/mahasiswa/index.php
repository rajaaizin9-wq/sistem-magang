<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        <div>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100">Manajemen Mahasiswa</span>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight mt-1.5">Kelola Akun Mahasiswa</h1>
            <p class="text-sm text-slate-500 mt-0.5">Cari mahasiswa terdaftar dan atur ulang kata sandi akun SIMAGANG.</p>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
        <form method="GET" action="<?= base_url('admin/mahasiswa') ?>" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 flex-1">
            <div class="relative flex-1 max-w-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="q" value="<?= esc($search) ?>" placeholder="Cari NIM, nama, atau email..."
                       class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
            </div>

            <?php if (!empty($allProdis)): ?>
                <div class="sm:w-52">
                    <select name="prodi" onchange="this.form.submit()" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white font-medium">
                        <option value="">Semua Program Studi</option>
                        <?php foreach ($allProdis as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= ((string)$currentProdi === (string)$p['id']) ? 'selected' : '' ?>>
                                <?= esc($p['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <div class="flex items-center space-x-2">
                <button type="submit" class="px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                    Cari
                </button>
                <?php if ($search !== '' || $currentProdi !== ''): ?>
                    <a href="<?= base_url('admin/mahasiswa') ?>" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold rounded-lg transition">
                        Reset
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <div class="text-xs text-slate-500 self-end sm:self-center">
            Total: <strong class="text-slate-800"><?= (int)$total ?></strong> mahasiswa
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs divide-y divide-slate-200">
                <thead class="bg-slate-50/80 text-slate-500 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4 w-12 text-center">No</th>
                        <th class="py-3.5 px-4">Nama Mahasiswa & Kontak</th>
                        <th class="py-3.5 px-4">NIM</th>
                        <th class="py-3.5 px-4">Program Studi</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    <?php if (empty($students)): ?>
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                Tidak ada data mahasiswa yang ditemukan.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $startNo = (($pager->getCurrentPage() - 1) * $pager->getPerPage()) + 1; ?>
                        <?php foreach ($students as $i => $mhs): ?>
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3.5 px-4 text-center text-slate-400 font-semibold"><?= $startNo + $i ?></td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-900 text-sm"><?= esc($mhs['name']) ?></div>
                                    <div class="text-xs text-slate-500 mt-0.5">
                                        <?= esc($mhs['email']) ?>
                                        <?php if (!empty($mhs['phone'])): ?>
                                            &bull; <?= esc($mhs['phone']) ?>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-slate-700 font-semibold"><?= esc($mhs['nim']) ?></td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                        <?= esc($mhs['prodi_name'] ?? '-') ?>
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2 py-0.5 rounded text-[11px] font-semibold <?= $mhs['is_active'] ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
                                        <?= $mhs['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <button type="button"
                                            onclick="openMhsPasswordModal(this)"
                                            data-id="<?= (int)$mhs['student_id'] ?>"
                                            data-name="<?= esc($mhs['name']) ?>"
                                            data-nim="<?= esc($mhs['nim']) ?>"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 rounded-lg text-xs font-semibold shadow-sm transition">
                                        <span>🔑</span>
                                        <span>Ubah Password</span>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($pager->getPageCount() > 1): ?>
            <?php
                $currPage  = $pager->getCurrentPage();
                $pageCount = $pager->getPageCount();
                $qParams   = array_filter(['q' => $search, 'prodi' => $currentProdi], fn($v) => $v !== '');
                $buildUrl  = fn(int $p) => base_url('admin/mahasiswa') . '?' . http_build_query(array_merge($qParams, ['page' => $p]));
            ?>
            <div class="px-4 py-3 bg-slate-50/70 border-t border-slate-200 flex items-center justify-between text-xs text-slate-600">
                <span>Halaman <strong><?= $currPage ?></strong> dari <strong><?= $pageCount ?></strong></span>
                <div class="flex items-center gap-1.5">
                    <?php if ($currPage > 1): ?>
                        <a href="<?= esc($buildUrl($currPage - 1)) ?>" class="px-3 py-1.5 bg-white border border-slate-300 hover:bg-slate-100 rounded-lg font-semibold transition">&larr; Sebelumnya</a>
                    <?php endif; ?>
                    <?php if ($currPage < $pageCount): ?>
                        <a href="<?= esc($buildUrl($currPage + 1)) ?>" class="px-3 py-1.5 bg-white border border-slate-300 hover:bg-slate-100 rounded-lg font-semibold transition">Berikutnya &rarr;</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Ubah Kata Sandi Mahasiswa -->
<div id="mhsPasswordModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl border border-slate-200 max-w-md w-full overflow-hidden">
        <div class="bg-slate-900 text-white px-5 py-4 flex items-center justify-between">
            <h3 class="font-bold text-sm flex items-center gap-2">
                <span>🔑</span> Ubah Kata Sandi Mahasiswa
            </h3>
            <button type="button" onclick="closeMhsPasswordModal()" class="text-slate-400 hover:text-white text-lg leading-none">&times;</button>
        </div>
        <form id="mhsPasswordForm" method="POST" action="" class="p-5 space-y-4">
            <?= csrf_field() ?>
            <div class="bg-slate-50 p-3 rounded-lg border border-slate-200 text-xs space-y-0.5">
                <div class="font-bold text-slate-800 text-sm" id="modalMhsName">-</div>
                <div class="text-slate-500 font-mono" id="modalMhsNim">-</div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="modalMhsPasswordInput" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">
                        Kata Sandi Baru
                    </label>
                    <button type="button" onclick="fillRandomMhsPassword()" class="text-[11px] text-blue-600 hover:text-blue-800 font-semibold hover:underline">
                        🎲 Buat Acak
                    </button>
                </div>
                <input type="text" id="modalMhsPasswordInput" name="password" required minlength="6" placeholder="Minimal 6 karakter..."
                       class="w-full px-3.5 py-2 font-mono text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeMhsPasswordModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                    Simpan Kata Sandi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openMhsPasswordModal(btn) {
        document.getElementById('mhsPasswordForm').action = '<?= base_url('admin/mahasiswa/set-password') ?>/' + btn.dataset.id;
        document.getElementById('modalMhsName').innerText = btn.dataset.name;
        document.getElementById('modalMhsNim').innerText = 'NIM: ' + (btn.dataset.nim || '-');
        const input = document.getElementById('modalMhsPasswordInput');
        input.value = '';
        document.getElementById('mhsPasswordModal').classList.remove('hidden');
        input.focus();
    }

    function closeMhsPasswordModal() {
        document.getElementById('mhsPasswordModal').classList.add('hidden');
    }

    function fillRandomMhsPassword() {
        const chars = 'abcdefghjkmnpqrstuvwxyz23456789';
        let rand = '';
        for (let i = 0; i < 5; i++) {
            rand += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('modalMhsPasswordInput').value = 'Mhs!' + rand + '#' + Math.floor(100 + Math.random() * 900);
    }
</script>
<?= $this->endSection() ?>

