# Deskripsi Aplikasi SIMAGANG

## 1. Gambaran Umum Aplikasi

**SIMAGANG** (*Sistem Informasi Magang*) adalah aplikasi berbasis web yang dirancang untuk mengelola seluruh rangkaian kegiatan magang mahasiswa di lingkungan Fakultas Teknik dan Teknologi Kemaritiman (FTTK) Universitas Maritim Raja Ali Haji (UMRAH), mencakup Program Studi Teknik Informatika dan Sistem Informasi.

Aplikasi ini menghubungkan seluruh pihak yang terlibat dalam penyelenggaraan magang—mulai dari Mahasiswa, Staf Tata Usaha (TU), Ketua Program Studi (Kaprodi), Dosen Pembimbing, Dosen Pengampu Mata Kuliah, Wakil Dekan 1, Pembimbing Lapangan di Instansi Mitra, hingga Administrator Sistem—ke dalam satu alur kerja digital yang terpadu dan transparan.

Selain mengelola administrasi magang reguler, SIMAGANG secara khusus menangani proses **konversi kegiatan magang ke Mata Kuliah (MK) Pilihan** sesuai rencana studi mahasiswa (LIRS), pemantauan kegiatan lapangan melalui logbook, pelaksanaan seminar magang (bila diperlukan), hingga penilaian akhir dari pihak kampus maupun instansi tempat magang.

---

## 2. Permasalahan Operasional & Tujuan Sistem

### 2.1 Kondisi dan Permasalahan Sebelumnya
1. **Pengurusan Berkas Tidak Terpusat:** Pengajuan surat pengantar dan penyerahan surat balasan instansi dilakukan secara manual melalui berkas fisik atau pesan singkat, sehingga mahasiswa kesulitan mengetahui posisi dan status pengajuannya, sementara Staf TU kesulitan merekap dokumen yang perlu diperbaiki.
2. **Alur Persetujuan Konversi SKS Berlapis dan Lambat:** Pengajuan konversi magang ke mata kuliah pilihan membutuhkan persetujuan dari masing-masing Dosen Pengampu MK, dilanjutkan Dosen Pembimbing Magang, hingga pengesahan Wakil Dekan 1. Secara manual, proses ini memakan waktu lama dan rawan kehilangan berkas proposal maupun lembar rencana studi.
3. **Pemantauan Aktivitas Magang Kurang Terdokumentasi:** Progres mingguan mahasiswa selama di instansi sulit dipantau secara berkala oleh dosen pembimbing sebelum masa magang berakhir.
4. **Penilaian Terpisah antara Instansi dan Kampus:** Evaluasi dari pembimbing lapangan di perusahaan masih menggunakan lembar kertas manual, sedangkan penilaian mata kuliah konversi di kampus memiliki komponen dan bobot yang berbeda-beda tiap mata kuliah.
5. **Ketidaksinkronan Data Mahasiswa dan Dosen:** Perubahan gelar dosen, penambahan dosen baru, atau data mahasiswa angkatan baru di pangkalan data pusat kampus tidak otomatis tercermin pada sistem layanan magang apabila dikelola secara terpisah.

### 2.2 Tujuan Pengembangan SIMAGANG
1. Menyediakan layanan satu pintu bagi administrasi pendaftaran, pelaksanaan, konversi SKS, pelaporan, dan penilaian magang mahasiswa.
2. Memberikan transparansi status proses secara langsung (*real-time*) bagi mahasiswa, pimpinan prodi/fakultas, dosen, dan staf administrasi.
3. Memangkas waktu birokrasi persetujuan berjenjang melalui alur verifikasi digital dan notifikasi otomatis antarperan.
4. Menjaga keakuratan identitas mahasiswa dan dosen dengan menghubungkan sistem ke layanan **API Akademik Terpusat** kampus.
5. Memudahkan keterlibatan mitra industri/instansi dalam memberikan evaluasi kinerja mahasiswa secara langsung dan terstandar.

---

## 3. Manfaat Sistem bagi Pemangku Kepentingan

* **Bagi Mahasiswa:** Kemudahan aktivasi akun mandiri menggunakan NIM, kejelasan tahapan magang dari awal hingga nilai keluar, kemudahan pengajuan konversi MK berbasis berkas LIRS resmi, serta fleksibilitas pengumpulan laporan akhir tanpa kendala batas ukuran unggahan.
* **Bagi Staf Tata Usaha (TU):** Pemeriksaan kelengkapan dokumen surat pengantar dan surat balasan menjadi rapi, terdokumentasi, dan mudah ditelusuri apabila memerlukan revisi.
* **Bagi Ketua Program Studi (Kaprodi):** Kemudahan menunjuk dosen pembimbing dengan data dosen terkini dari pusat serta memantau rekapitulasi konversi SKS mahasiswa di program studinya.
* **Bagi Dosen (Pembimbing & Pengampu MK):** Satu akun terpadu untuk memantau logbook bimbingan, memvalidasi proposal konversi sesuai bidang mata kuliah, mengatur jadwal seminar, serta menyusun komponen dan bobot penilaian secara mandiri.
* **Bagi Wakil Dekan 1 (Pimpinan Fakultas):** Kemudahan memantau sebaran mahasiswa magang aktif lintas program studi serta mengesahkan permohonan konversi SKS tingkat fakultas secara cepat.
* **Bagi Instansi / Mitra Magang:** Kemudahan mengisi formulir penilaian kinerja mahasiswa secara daring dan mencetak lembar penilaian resmi berformat tanda tangan tanpa perlu mengirim berkas fisik lebih dulu.

---

## 4. Peran Pengguna & Pembagian Wewenang

SIMAGANG melibatkan **8 peran pengguna** sesuai struktur organisasi akademik dan mitra eksternal:

| Peran Pengguna | Ruang Lingkup Tugas dan Wewenang |
| :--- | :--- |
| **1. Mahasiswa** | Mengaktifkan akun menggunakan NIM, mengajukan pendaftaran magang beserta dokumen pendukung, mengajukan konversi MK pilihan, mencatat jurnal kegiatan (logbook), melihat informasi seminar, mengumpulkan tautan berkas akhir, mengajukan pembuatan akun bagi pembimbing lapangan, dan mencetak lembar nilai instansi. |
| **2. Staf Tata Usaha (TU)** | Memeriksa pengajuan pendaftaran magang mahasiswa, meninjau keabsahan surat pengantar dan surat balasan instansi, menyetujui administrasi untuk diteruskan ke Kaprodi, atau mengembalikan pengajuan disertai catatan perbaikan. |
| **3. Ketua Program Studi (Kaprodi)** | Menunjuk atau mengganti Dosen Pembimbing bagi mahasiswa yang berkasnya telah disetujui TU, serta memantau seluruh pengajuan dan progres konversi mata kuliah mahasiswa di program studinya. |
| **4. Dosen Pembimbing** | Memberikan konfirmasi kesediaan membimbing (menerima atau menolak disertai alasan), memantau dan memverifikasi catatan logbook mahasiswa bimbingan, melihat hasil penilaian dari pembimbing instansi, serta memverifikasi pengajuan konversi SKS mahasiswa bimbingannya. |
| **5. Dosen Pengampu MK** | Menyediakan format template proposal khusus mata kuliah (bila diperlukan), menyetujui atau menolak pengajuan konversi untuk mata kuliah yang diampunya, menentukan perlu tidaknya seminar magang beserta jadwal dan nilainya, mengatur komponen serta persentase bobot penilaian MK, memeriksa berkas akhir mahasiswa, dan menerbitkan nilai akhir mata kuliah. |
| **6. Wakil Dekan 1** | Memantau data pendaftaran dan pelaksanaan magang aktif di tingkat fakultas (lintas program studi) serta memberikan pengesahan akhir terhadap pengajuan konversi SKS yang telah disetujui Dosen MK dan Dosen Pembimbing. |
| **7. Pembimbing Instansi** | Mengisi penilaian kinerja lapangan mahasiswa yang magang di instansinya berdasarkan kriteria evaluasi yang ditetapkan kampus, memberikan catatan umpan balik, serta mencetak lembar penilaian instansi. |
| **8. Administrator** | Mengelola akun Kaprodi dan akun Instansi Mitra (termasuk memproses permintaan akun instansi dari mahasiswa), mengatur penugasan struktural Wakil Dekan 1 pada akun dosen, menyinkronkan data dosen dari pangkalan data akademik pusat, mengatur ulang kata sandi dosen, serta mengelola daftar kriteria penilaian instansi. |

### Fleksibilitas Peran Ganda Dosen (*Role Switching*)
Dalam praktik akademik, seorang dosen dapat sekaligus berperan sebagai **Dosen Pembimbing**, **Dosen Pengampu Mata Kuliah**, maupun menjabat sebagai **Wakil Dekan 1** (satu pejabat aktif di tingkat fakultas). SIMAGANG mengakomodasi kondisi ini melalui fitur **Peralihan Peran (*Switch Role*)** dalam satu akun yang sama, sehingga dosen tidak perlu keluar-masuk menggunakan akun berbeda untuk menjalankan masing-masing tugasnya.

---

## 5. Alur Proses Bisnis Utama (*End-to-End*)

### 5.1 Alur Pendaftaran hingga Magang Aktif
1. **Aktivasi Akun:** Mahasiswa yang belum memiliki akun melakukan aktivasi mandiri dengan memasukkan NIM. Sistem mencocokkan NIM ke data akademik pusat kampus, menampilkan identitas resmi mahasiswa, lalu mahasiswa membuat kata sandi untuk masuk ke sistem.
2. **Pengajuan Pendaftaran:** Mahasiswa mengisi informasi instansi tujuan, posisi magang, bentuk pelaksanaan (*Online* atau *Offline*), periode tanggal mulai–selesai, tahun akademik, dan semester, serta mengunggah **Surat Pengantar** dan **Surat Balasan Instansi**. Sistem mendukung lebih dari satu riwayat periode magang bagi setiap mahasiswa.
3. **Verifikasi Administrasi TU:** Staf TU memeriksa kelengkapan berkas. Apabila terdapat kekurangan, TU memberikan status **Perlu Revisi** beserta catatan perbaikan. Apabila lengkap dan sesuai, TU memberikan status **Disetujui TU** dan pengajuan diteruskan ke Kaprodi.
4. **Penunjukan Dosen Pembimbing:** Kaprodi mencari dan menunjuk Dosen Pembimbing untuk mahasiswa tersebut. Status pengajuan menjadi menunggu konfirmasi pembimbing.
5. **Konfirmasi Kesediaan Pembimbing:** Dosen yang ditunjuk menerima notifikasi penugasan. Jika dosen menolak (wajib menyertakan alasan), pengajuan kembali ke daftar Kaprodi untuk dialihkan ke dosen lain. Jika dosen menerima, maka status magang resmi menjadi **Magang Aktif** dan seluruh fitur pelaksanaan magang terbuka bagi mahasiswa.

```mermaid
flowchart LR
    A["Mahasiswa Daftar & Unggah Berkas"] --> B{"Verifikasi Staf TU"}
    B -- "Kurang / Salah" --> C["Perlu Revisi"]
    B -- "Lengkap & Valid" --> D["Kaprodi Tunjuk Pembimbing"]
    D --> E{"Konfirmasi Dosen"}
    E -- "Menolak (Isi Alasan)" --> D
    E -- "Menerima" --> F["Magang Aktif"]
```

### 5.2 Alur Pengajuan dan Pengesahan Konversi Mata Kuliah Pilihan
1. **Unggah LIRS & Pembacaan Otomatis:** Mahasiswa yang berstatus *Magang Aktif* mengunggah berkas PDF Lembar Isian Rencana Studi (LIRS) resmi. Sistem membaca isi dokumen secara otomatis untuk mengenali identitas mahasiswa, memastikan NIM pada LIRS sesuai dengan akun mahasiswa yang sedang masuk, dan menampilkan daftar mata kuliah beserta SKS dan dosen pengampunya.
2. **Pemilihan MK & Unggah Proposal:** Mahasiswa memilih mata kuliah pilihan yang relevan dengan pekerjaan magangnya, menuliskan penjelasan keterkaitan aktivitas magang per mata kuliah, memilih/memastikan dosen pengampu, serta mengunggah berkas proposal konversi untuk masing-masing mata kuliah (mengacu pada template umum atau template khusus dari dosen pengampu).
3. **Verifikasi Tahap 1 – Dosen Pengampu MK:** Setiap Dosen Pengampu memeriksa proposal dan LIRS untuk mata kuliah yang menjadi tanggung jawabnya, lalu memutuskan **Menerima** atau **Menolak** (disertai alasan). Pengajuan menunggu hingga seluruh mata kuliah dalam permohonan tersebut selesai diperiksa oleh masing-masing dosen pengampunya. Jika seluruhnya ditolak, pengajuan konversi dinyatakan ditolak. Jika minimal satu mata kuliah disetujui, pengajuan otomatis lanjut ke tahap berikutnya.
4. **Verifikasi Tahap 2 – Dosen Pembimbing:** Dosen Pembimbing magang meninjau daftar mata kuliah yang lolos dari tahap pertama dan memverifikasi kesesuaiannya dengan pelaksanaan bimbingan magang, lalu meneruskan pengajuan ke tingkat fakultas.
5. **Pengesahan Tahap 3 – Wakil Dekan 1:** Wakil Dekan 1 memeriksa rekam jejak persetujuan sebelumnya dan memberikan pengesahan akhir tingkat fakultas (**Disetujui**). Kaprodi dapat memantau perkembangan proses ini di setiap tahap.

```mermaid
flowchart LR
    M["Mahasiswa Unggah LIRS & Proposal"] --> D1["Tahap 1: Verifikasi Tiap Dosen Pengampu MK"]
    D1 -- "Ada MK Diterima" --> D2["Tahap 2: Verifikasi Dosen Pembimbing"]
    D1 -- "Semua MK Ditolak" --> R["Konversi Ditolak"]
    D2 --> W["Tahap 3: Pengesahan Wakil Dekan 1"]
    W --> S["Konversi Disahkan"]
```

### 5.3 Alur Pelaksanaan, Seminar, Pelaporan, dan Penilaian
1. **Pencatatan & Pemantauan Logbook:** Selama masa magang aktif, mahasiswa mengisi jurnal kegiatan (minggu ke-, tanggal, uraian aktivitas, hasil yang dicapai, kendala di lapangan, serta lampiran foto/dokumen pendukung). Dosen Pembimbing memantau catatan tersebut, memberikan tanggapan/arahan, dan menandainya sebagai **Terverifikasi**.
2. **Keputusan & Pelaksanaan Seminar (Opsional):** Untuk setiap mata kuliah konversi yang disetujui, Dosen Pengampu MK berwenang memutuskan apakah mahasiswa **Bebas Seminar (Tidak Diperlukan)** atau **Perlu Seminar**. Bila perlu seminar, dosen menetapkan jadwal tanggal, jam, dan ruangan/lokasi, lalu menginput nilai seminar setelah pelaksanaan selesai.
3. **Penilaian Pembimbing Instansi:** Mahasiswa dapat mengajukan permohonan pembuatan akun bagi pembimbing lapangannya di perusahaan kepada Admin. Setelah akun aktif, pembimbing lapangan masuk ke portal instansi, menilai kinerja mahasiswa pada aspek-aspek evaluasi lapangan, memberikan catatan umpan balik, dan menerbitkan Lembar Penilaian Instansi yang dapat dicetak oleh pihak instansi maupun mahasiswa.
4. **Pengumpulan Berkas Akhir & Penilaian Dosen MK:** Mahasiswa mengumpulkan seluruh luaran magang untuk tiap mata kuliah konversi melalui satu tautan folder Google Drive disertai keterangan. Dosen Pengampu MK memeriksa kelengkapan isi tautan tersebut (dapat menyetujui atau meminta revisi berkas), kemudian memberikan skor pada masing-masing komponen rubrik mata kuliah hingga menerbitkan nilai angka akhir dan huruf mutu resmi.

---

## 6. Kebijakan & Aturan Bisnis dalam Sistem

1. **Ketentuan Dokumen Pendaftaran:** Pendaftaran mewajibkan 2 berkas utama (Surat Pengantar dan Surat Balasan/Pendukung Instansi) berformat PDF/JPG/PNG dengan ukuran maksimal masing-masing 2 MB.
2. **Validasi Kepemilikan LIRS:** Sistem menolak pengajuan konversi apabila NIM yang tertera di dalam dokumen PDF LIRS berbeda dengan NIM pemilik akun, serta mencegah pengajuan konversi ganda yang masih berjalan pada periode magang yang sama.
3. **Ketentuan Berkas Konversi:** Berkas LIRS berformat PDF (maksimal 5 MB) dan berkas proposal tiap mata kuliah berformat PDF/DOC/DOCX (maksimal 5 MB per mata kuliah).
4. **Ketertiban Jurnal Logbook:** Mahasiswa hanya dapat mencatat satu entri logbook untuk satu tanggal kalender yang sama (tidak boleh duplikat tanggal dalam satu periode magang), dengan lampiran bukti opsional maksimal 3 MB.
5. **Komponen dan Rumus Penilaian Mata Kuliah:**
   * Setiap Dosen Pengampu MK dapat menyusun sendiri komponen penilaian beserta bobot persentasenya dengan batas total bobot maksimal **100%** per mata kuliah.
   * Nilai akhir mata kuliah dihitung berdasarkan jumlah tertimbang dari skor tiap komponen ($0-100$) dikalikan persentase bobotnya:
     $$\text{Nilai Akhir MK} = \sum_{i=1}^{n} \left( \text{Skor}_i \times \frac{\text{Bobot}_i}{100} \right)$$
6. **Kriteria dan Rumus Penilaian Instansi:**
   * Secara bawaan terdapat **5 kriteria standar evaluasi lapangan**: (1) *Aktifitas di Lapangan / Kehadiran & Disiplin*, (2) *Kerajinan & Keterampilan*, (3) *Inisiatif*, (4) *Kemampuan Mengemukakan Ide & Adaptasi*, serta (5) *Kemampuan Menganalisa Persoalan & Kerja Sama*. Admin dapat menyesuaikan daftar kriteria ini bila diperlukan.
   * Nilai akhir instansi dihitung dari rata-rata seluruh kriteria aktif yang dinilai (skala $0-100$).
7. **Standar Konversi Huruf Mutu:**
   Baik penilaian mata kuliah maupun penilaian instansi menggunakan skala konversi huruf mutu standar UMRAH:
   * **A** ($85{,}00 - 100$) | **A-** ($80{,}00 - 84{,}99$) | **B+** ($75{,}00 - 79{,}99$) | **B** ($70{,}00 - 74{,}99$) | **B-** ($65{,}00 - 69{,}99$) | **C+** ($60{,}00 - 64{,}99$) | **C** ($55{,}00 - 59{,}99$) | **D** ($40{,}00 - 54{,}99$) | **E** ($< 40{,}00$).

---

## 7. Konsep Integrasi Pangkalan Data Akademik Pusat

SIMAGANG terhubung dengan **Layanan API Akademik Terpusat** kampus yang berperan sebagai rujukan tunggal (*Single Source of Truth*) data induk dosen dan mahasiswa dengan pendekatan berikut:

1. **Verifikasi Mandiri Mahasiswa Tanpa Input Manual Admin:** Mahasiswa angkatan baru tidak perlu didaftarkan satu per satu oleh staf/admin. Selama NIM mahasiswa tercatat aktif di sistem akademik pusat kampus, mahasiswa dapat langsung memverifikasi dirinya sendiri melalui halaman Aktivasi Akun SIMAGANG.
2. **Pencarian Dosen Terkini & Penyelarasan Otomatis:** Saat Kaprodi mencari calon dosen pembimbing atau saat Admin menyinkronkan daftar dosen program studi, sistem mengambil data terbaru dari server akademik pusat. Apabila terdapat dosen baru atau pembaruan gelar akademik dosen di pusat, data tampilan di SIMAGANG ikut diperbarui secara otomatis.
3. **Perlindungan Akun & Riwayat Magang Lokal:** Integrasi dirancang bersifat aman (*non-destruktif*). Pembaruan profil dari pusat hanya menyelaraskan nama dan informasi akademik, tanpa pernah menghapus riwayat bimbingan, nilai magang masa lalu, kata sandi dosen, maupun jabatan struktural Wakil Dekan 1 yang telah diatur di dalam SIMAGANG. Apabila server pusat sedang dalam pemeliharaan, sistem tetap dapat berjalan menggunakan data lokal yang telah tersimpan beserta penyimpanan sementara (*caching*) untuk menghemat beban jaringan.

---

## 8. Ringkasan Spesifikasi Teknis & Keamanan

Sebagai pendukung operasional di lingkungan server kampus (seperti layanan berbasis *cPanel* / Linux Hosting), aplikasi dibangun dengan spesifikasi ringkas berikut:

* **Fondasi Perangkat Lunak:** Dibangun menggunakan bahasa pemrograman **PHP 8.2** dengan kerangka kerja **CodeIgniter 4**, basis data relasional **MySQL/MariaDB** (terdiri atas 20 tabel terelasi yang mencakup entitas pengguna, program studi, mahasiswa, dosen, mata kuliah, pendaftaran magang, dokumen, penugasan pembimbing, logbook, konversi SKS, seminar, pengumpulan tugas, penilaian dosen, penilaian instansi, dan notifikasi), serta antarmuka responsif berbasis **Tailwind CSS** dan **JavaScript murni** tanpa ketergantungan layanan tambahan di sisi server.
* **Pemrosesan Dokumen Cerdas:** Menggunakan pustaka pembaca PDF untuk mengekstrak informasi rencana studi dari dokumen LIRS SIPA UMRAH secara otomatis dan menyediakan fitur pratinjau dokumen PDF langsung di layar peramban (*inline preview modal*) tanpa harus mengunduh berkas.
* **Perlindungan Data & Dokumen:**
  * Kata sandi pengguna dienkripsi satu arah (*Bcrypt*), dan akun dosen baru hasil sinkronisasi dilengkapi pembangkit kata sandi acak yang kuat agar tidak mudah ditebak pihak lain.
  * Seluruh berkas unggahan (surat pengantar, surat balasan, LIRS, proposal, lampiran logbook) disimpan di ruang penyimpanan tertutup di luar folder publik dan hanya disajikan setelah sistem memeriksa hak akses pengguna yang sedang masuk.
  * Setiap formulir dilindungi dari pemalsuan permintaan lintas situs (*CSRF Protection*), dan pembatasan halaman ditegakkan berdasarkan peran masing-masing pengguna.

---

## 9. Ruang Lingkup & Batasan Sistem Saat Ini

1. **Sifat Akses Data Akademik Pusat:** Koneksi ke sistem akademik pusat bersifat baca-saja (*read-only*) untuk keperluan verifikasi identitas mahasiswa dan dosen; perubahan data induk akademik maupun pelaporan nilai akhir ke sistem KRS/KHS pusat tetap mengikuti wewenang sistem akademik kampus.
2. **Mekanisme Perbaikan Pendaftaran:** Apabila pendaftaran magang dikembalikan oleh Staf TU dengan status *Perlu Revisi*, mahasiswa menerima rincian catatan perbaikan melalui notifikasi dan melakukan pengajuan ulang berkas yang telah diperbaiki melalui formulir pendaftaran baru.
3. **Kedudukan Nilai Instansi dan Nilai Mata Kuliah:** Lembar penilaian dari Pembimbing Instansi dikelola sebagai dokumen evaluasi kinerja lapangan tersendiri (dapat dilihat oleh mahasiswa serta dosen pembimbing dan dicetak secara resmi), sedangkan nilai akhir tiap mata kuliah konversi ditetapkan oleh masing-masing Dosen Pengampu MK sesuai rubrik mata kuliahnya.
4. **Media Pengumpulan Laporan Akhir & Notifikasi:** Pengumpulan berkas akhir mata kuliah konversi menggunakan tautan penyimpanan awan (Google Drive) untuk menjaga efisiensi ruang penyimpanan server kampus, sementara pemberitahuan perubahan status berjalan melalui fitur notifikasi di dalam aplikasi (*in-app notification*).
