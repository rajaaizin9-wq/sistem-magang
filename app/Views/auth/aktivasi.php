<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="w-full max-w-lg bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <!-- Header Logo & Title -->
    <div class="bg-slate-900 px-6 py-6 text-center text-white">
        <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-600 rounded-lg text-white font-bold text-xl mb-3 shadow">
            🎓
        </div>
        <h1 class="text-xl font-bold tracking-tight">Aktivasi Akun Mahasiswa</h1>
        <p class="text-xs text-slate-400 mt-1">Verifikasi mandiri data mahasiswa via API Akademik Pusat</p>
    </div>

    <div class="p-6">
        <!-- Flash Alert Messages -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="mb-4 p-3 bg-red-50 border-l-4 border-red-500 text-red-700 text-xs rounded">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="mb-4 p-3 bg-red-50 border-l-4 border-red-500 text-red-700 text-xs rounded">
                <ul class="list-disc pl-4 space-y-1">
                    <?php foreach (session()->getFlashdata('errors') as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Step 1: Input NIM & Cek API -->
        <div id="stepCheckNim" class="space-y-4">
            <div>
                <label for="check_nim" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                    Nomor Induk Mahasiswa (NIM)
                </label>
                <div class="flex gap-2">
                    <input type="text" id="check_nim" placeholder="Contoh: 210101001" 
                        class="flex-1 px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-colors">
                    <button type="button" id="btnCekNim" onclick="verifikasiNim()" 
                        class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg shadow-sm transition-all flex items-center gap-1.5 whitespace-nowrap">
                        <span id="btnCekText">Periksa NIM</span>
                        <span id="btnCekSpinner" class="hidden animate-spin">⏳</span>
                    </button>
                </div>
                <p class="text-[11px] text-slate-500 mt-1.5">
                    Data nama dan program studi Anda akan otomatis diambil dari pangkalan data akademik pusat kampus.
                </p>
            </div>

            <!-- Dynamic Alert Box for Step 1 -->
            <div id="alertNimBox" class="hidden p-3.5 rounded-lg text-xs"></div>
        </div>

        <!-- Step 2: Form Pembuatan Password (Akan Muncul setelah NIM Terverifikasi) -->
        <form id="formAktivasi" action="<?= base_url('aktivasi/proses') ?>" method="POST" class="hidden mt-5 pt-5 border-t border-slate-200 space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" id="final_nim" name="nim" value="">

            <!-- Kartu Info Mahasiswa Terverifikasi -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-3.5 text-xs text-blue-900 space-y-1.5">
                <div class="flex justify-between items-center font-bold text-blue-950 pb-1 border-b border-blue-200/60">
                    <span>Data Terverifikasi dari Pusat</span>
                    <span class="text-[10px] bg-emerald-100 text-emerald-800 font-semibold px-2 py-0.5 rounded-full">✓ Aktif</span>
                </div>
                <div class="grid grid-cols-3 gap-1 pt-1">
                    <span class="text-slate-500">Nama Lengkap</span>
                    <span class="col-span-2 font-semibold text-slate-800" id="resNama">-</span>
                    <span class="text-slate-500">NIM</span>
                    <span class="col-span-2 font-mono font-semibold text-slate-800" id="resNim">-</span>
                    <span class="text-slate-500">Program Studi</span>
                    <span class="col-span-2 font-semibold text-slate-800" id="resProdi">-</span>
                    <span class="text-slate-500">Email Resmi</span>
                    <span class="col-span-2 text-slate-700" id="resEmail">-</span>
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                    Buat Kata Sandi Baru
                </label>
                <input type="password" id="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                    class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-colors">
            </div>

            <div>
                <label for="password_confirm" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                    Konfirmasi Kata Sandi
                </label>
                <input type="password" id="password_confirm" name="password_confirm" required minlength="6" placeholder="Ulangi kata sandi"
                    class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-colors">
            </div>

            <div>
                <label for="phone" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                    Nomor WhatsApp / HP (Opsional)
                </label>
                <input type="text" id="phone" name="phone" placeholder="Contoh: 081234567890"
                    class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-colors">
            </div>

            <button type="submit" class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-medium text-sm rounded-lg shadow-sm transition-all focus:ring-2 focus:ring-emerald-600">
                Simpan & Aktifkan Akun
            </button>
        </form>

        <!-- Back to Login Link -->
        <div class="mt-6 pt-4 text-center border-t border-slate-100">
            <a href="<?= base_url('login') ?>" class="text-xs text-slate-600 hover:text-slate-900 font-medium">
                &larr; Sudah punya akun? Kembali ke Halaman Masuk
            </a>
        </div>
    </div>
</div>

<script>
    async function verifikasiNim() {
        const nimInput = document.getElementById('check_nim');
        const nim = nimInput.value.trim();
        const alertBox = document.getElementById('alertNimBox');
        const btnText = document.getElementById('btnCekText');
        const btnSpinner = document.getElementById('btnCekSpinner');
        const formAktivasi = document.getElementById('formAktivasi');

        if (!nim) {
            alertBox.className = 'p-3.5 rounded-lg text-xs bg-amber-50 border border-amber-200 text-amber-800';
            alertBox.innerHTML = 'Silakan masukkan NIM terlebih dahulu.';
            alertBox.classList.remove('hidden');
            return;
        }

        // Tampilkan loading spinner
        btnText.innerText = 'Memeriksa...';
        btnSpinner.classList.remove('hidden');
        alertBox.classList.add('hidden');
        formAktivasi.classList.add('hidden');

        try {
            const formData = new FormData();
            formData.append('nim', nim);
            formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

            const res = await fetch('<?= base_url('aktivasi/cek-nim') ?>', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData
            });

            const data = await res.json();

            if (data.success && data.data) {
                // Tampilkan data mahasiswa ke Step 2
                document.getElementById('final_nim').value = data.data.nim;
                document.getElementById('resNama').innerText = data.data.nama_mahasiswa;
                document.getElementById('resNim').innerText = data.data.nim;
                document.getElementById('resProdi').innerText = data.data.program_studi;
                document.getElementById('resEmail').innerText = data.data.email;

                alertBox.className = 'p-3.5 rounded-lg text-xs bg-emerald-50 border border-emerald-200 text-emerald-800';
                alertBox.innerHTML = '<strong>Data Ditemukan!</strong> Silakan buat kata sandi untuk akun SIMAGANG Anda pada form di bawah ini.';
                alertBox.classList.remove('hidden');

                formAktivasi.classList.remove('hidden');
            } else {
                if (data.already_registered) {
                    alertBox.className = 'p-3.5 rounded-lg text-xs bg-blue-50 border border-blue-200 text-blue-800';
                    alertBox.innerHTML = `<strong>Informasi:</strong> ${data.message} <br><a href="<?= base_url('login') ?>" class="underline font-bold mt-1 inline-block">Klik di sini untuk Masuk</a>`;
                } else {
                    alertBox.className = 'p-3.5 rounded-lg text-xs bg-red-50 border border-red-200 text-red-800';
                    alertBox.innerHTML = `<strong>Verifikasi Gagal:</strong> ${data.message || 'NIM tidak terdaftar di sistem akademik pusat.'}`;
                }
                alertBox.classList.remove('hidden');
            }
        } catch (err) {
            alertBox.className = 'p-3.5 rounded-lg text-xs bg-red-50 border border-red-200 text-red-800';
            alertBox.innerHTML = 'Terjadi kesalahan koneksi saat memeriksa data ke server pusat.';
            alertBox.classList.remove('hidden');
        } finally {
            btnText.innerText = 'Periksa NIM';
            btnSpinner.classList.add('hidden');
        }
    }
</script>
<?= $this->endSection() ?>

