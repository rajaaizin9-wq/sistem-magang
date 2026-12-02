Dokumentasi Integrasi REST API Akademik Terpusat (Untuk Sistem Magang)

Dokumentasi ini dirancang khusus untuk memandu AI Agent maupun tim pengembang Sistem Magang (atau sistem klien kampus lainnya) agar dapat mengonsumsi dan mengintegrasikan layanan API Akademik Terpusat secara presisi, andal, dan aman.

1. Ringkasan Eksekutif & Karakteristik API
Tujuan Layanan: Menyediakan single source of truth data akademik kampus (Dosen & Mahasiswa).
Arsitektur: RESTful JSON API.
Base URL:
Pengembangan / Lokal: http://localhost:8000/api/v1 (atau port Apache aktif)
Produksi: https://[domain-kampus]/api/v1
Metode Autentikasi: Header X-API-Key pada setiap request yang diproteksi.
Standar Respon: Selalu menggunakan format JSON standar (application/json; charset=UTF-8).
Data Wajib & Fleksibilitas:
Data Dosen: Field utama yang wajib diproses adalah nidn dan nama_dosen. Field tambahan (program_studi, email) bersifat opsional bergantung konfigurasi whitelist.
Data Mahasiswa: Field utama yang wajib diproses adalah nim dan nama_mahasiswa. Field tambahan (program_studi, angkatan, email) bersifat opsional bergantung konfigurasi whitelist.
Izin Konsumsi Klien Sistem Magang: Khusus metode GET (Read-Only).
2. Autentikasi & Header Permintaan

Setiap request ke endpoint data wajib menyertakan header berikut:

Header	Nilai / Contoh	Keterangan
X-API-Key	akd_live_magang_abcdef1234567890	Kunci API unik Sistem Magang (diberikan oleh Admin)
Accept	application/json	Menegaskan bahwa klien mengharapkan output JSON
Content-Type	application/json	Header standar permintaan data

IMPORTANT

Jangan pernah membagikan atau menaruh X-API-Key di client-side frontend (misal: file JavaScript browser publik). Simpan API Key di file environment backend Sistem Magang (contoh: .env sebagai AKADEMIK_API_KEY).

3. Format Respons Standar

Semua respons server (baik sukses maupun gagal) mengembalikan format JSON konsisten:

A. Struktur Sukses (List / Koleksi dengan Paginasi)
json
{
  "success": true,
  "message": "Data mahasiswa berhasil diambil",
  "data": [
    {
      "nim": "210101001",
      "nama_mahasiswa": "Ahmad Rizky Pratama",
      "program_studi": "Teknik Informatika",
      "angkatan": 2021,
      "email": "ahmad.rizky@mhs.kampus.ac.id"
    }
  ],
  "meta": {
    "current_page": 1,
    "per_page": 20,
    "total_items": 150,
    "total_pages": 8,
    "has_next": true,
    "has_prev": false
  }
}
B. Struktur Sukses (Detail Single Item)
json
{
  "success": true,
  "message": "Detail data dosen berhasil ditemukan",
  "data": {
    "nidn": "0012058501",
    "nama_dosen": "Dr. Ir. Budi Santoso, M.Kom.",
    "program_studi": "Teknik Informatika",
    "email": "budi.santoso@kampus.ac.id"
  }
}
C. Struktur Error
json
{
  "success": false,
  "message": "Pesan deskripsi kesalahan",
  "errors": null
}
4. Katalog Endpoint Lengkap
4.1 Health Check / Monitoring

Endpoint publik untuk mengecek ketersediaan server (tidak memerlukan X-API-Key).

Endpoint: GET /ping
Full URL: http://localhost:8000/api/v1/ping
Contoh Respon:
json
{
  "success": true,
  "message": "API Akademik Terpusat aktif dan siap melayani request",
  "data": {
    "status": "healthy",
    "api_name": "Centralized Academic Data API",
    "version": "v1",
    "timestamp": "2026-11-24 10:30:00"
  }
}
4.2 Endpoint Data Mahasiswa
A. Mengambil Daftar Mahasiswa (List & Search)
Method: GET
Path: /mahasiswa
Full URL: http://localhost:8000/api/v1/mahasiswa
Query Parameters (Opsional):
page (int): Nomor halaman paginasi (default: 1).
limit (int): Jumlah baris per halaman (default: 20, maks: 100).
search (string): Pencarian parsial berdasarkan NIM atau Nama Mahasiswa.
prodi (string): Filter berdasarkan nama Program Studi (misal: Teknik Informatika).
angkatan (int): Filter 4 digit tahun angkatan (misal: 2023).
Contoh Request: GET /api/v1/mahasiswa?search=Ahmad&angkatan=2021&page=1&limit=10
Field Data yang Diterima:
nim (string, WAJIB): Nomor Induk Mahasiswa unik.
nama_mahasiswa (string, WAJIB): Nama lengkap mahasiswa.
program_studi (string, opsional): Nama program studi terdaftar.
angkatan (int, opsional): Tahun masuk mahasiswa.
email (string|null, opsional): Alamat email mahasiswa.
B. Mengambil Detail Mahasiswa Berdasarkan NIM
Method: GET
Path: /mahasiswa/{nim}
Full URL: http://localhost:8000/api/v1/mahasiswa/210101001
Path Parameter:
nim (string, wajib): NIM mahasiswa tanpa spasi.
Respon 200 OK: Mengembalikan objek tunggal data mahasiswa.
Respon 404 Not Found: Jika NIM tidak ditemukan atau berstatus soft-deleted.
4.3 Endpoint Data Dosen
A. Mengambil Daftar Dosen (List & Search)
Method: GET
Path: /dosen
Full URL: http://localhost:8000/api/v1/dosen
Query Parameters (Opsional):
page (int): Nomor halaman paginasi (default: 1).
limit (int): Jumlah baris per halaman (default: 20, maks: 100).
search (string): Pencarian parsial berdasarkan NIDN atau Nama Dosen.
prodi (string): Filter Program Studi dosen.
Contoh Request: GET /api/v1/dosen?prodi=Teknik+Informatika
Field Data yang Diterima:
nidn (string, WAJIB): Nomor Induk Dosen Nasional unik.
nama_dosen (string, WAJIB): Nama lengkap dosen beserta gelar.
program_studi (string, opsional): Homebase program studi dosen.
email (string|null, opsional): Email resmi dosen.
B. Mengambil Detail Dosen Berdasarkan NIDN
Method: GET
Path: /dosen/{nidn}
Full URL: http://localhost:8000/api/v1/dosen/0012058501
Path Parameter:
nidn (string, wajib): NIDN dosen target.
Respon 200 OK: Mengembalikan objek data dosen.
Respon 404 Not Found: Jika NIDN tidak ditemukan.
5. Status Code & Error Handling

AI Agent dan sistem pemanggil wajib menangani HTTP Status Code berikut:

Status Code	Arti	Penyebab	Tindakan Sistem Magang
200 OK	Sukses	Request valid dan data ditemukan	Olah atribut data dan meta
401 Unauthorized	Autentikasi Gagal	Header X-API-Key kosong atau nilai kunci salah	Periksa konfigurasi API Key di .env Sistem Magang
403 Forbidden	Akses Dilarang	Client dinonaktifkan atau mencoba method selain GET (misal POST/PUT)	Gunakan metode GET saja; hubungi admin API
404 Not Found	Tidak Ditemukan	NIM/NIDN tidak terdaftar di database akademik	Berikan pesan "Mahasiswa/Dosen tidak terdaftar" ke user magang
422 Unprocessable	Parameter Salah	Nilai path/query tidak memenuhi format validasi	Periksa parameter query yang dikirimkan
429 Too Many Req	Batas Kuota Habis	Request melampaui limit per menit (contoh: > 60 req/menit)	Berikan jeda (exponential backoff) 1-5 detik sebelum retry
500 Server Error	Masalah Server	Terjadi kendala internal server API	Catat ke error log dan tampilkan pesan umum
6. Contoh Implementasi Kode untuk Klien Sistem Magang
A. Contoh Pemanggilan dengan PHP (cURL Native)
php
<?php
class AkademikApiClient
{
    private string $baseUrl;
    private string $apiKey;
    public function __construct(string $baseUrl, string $apiKey)
    {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->apiKey = $apiKey;
    }
    /**
     * Cari mahasiswa berdasarkan NIM untuk validasi form pendaftaran magang.
     */
    public function getMahasiswaByNim(string $nim): ?array
    {
        $url = "{$this->baseUrl}/mahasiswa/" . urlencode($nim);
        $response = $this->request('GET', $url);
        if ($response && ($response['success'] ?? false) === true) {
            return $response['data'];
        }
        return null;
    }
    /**
     * Cari dosen pembimbing magang berdasarkan NIDN atau nama.
     */
    public function searchDosen(string $keyword): array
    {
        $url = "{$this->baseUrl}/dosen?search=" . urlencode($keyword);
        $response = $this->request('GET', $url);
        return $response['data'] ?? [];
    }
    private function request(string $method, string $url): ?array
    {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_HTTPHEADER     => [
                'X-API-Key: ' . $this->apiKey,
                'Accept: application/json',
                'User-Agent: SistemMagangClient/1.0',
            ],
            CURLOPT_TIMEOUT        => 10,
        ]);
        $rawBody = curl_exec($ch);
        $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($statusCode >= 200 && $statusCode < 300 && $rawBody) {
            return json_decode($rawBody, true);
        }
        return null;
    }
}
// Inisialisasi penggunaan di Sistem Magang:
$api = new AkademikApiClient('http://localhost:8000/api/v1', 'akd_live_magang_abcdef1234567890');
// 1. Verifikasi mahasiswa yang mendaftar magang:
$mhs = $api->getMahasiswaByNim('210101001');
if ($mhs) {
    echo "Mahasiswa Ditemukan: " . $mhs['nama_mahasiswa'] . " (" . $mhs['nim'] . ")\n";
} else {
    echo "Mahasiswa tidak terdaftar di sistem akademik pusat.\n";
}
B. Contoh Pemanggilan dengan JavaScript / Node.js (Fetch)
javascript
const AKADEMIK_BASE_URL = 'http://localhost:8000/api/v1';
const AKADEMIK_API_KEY = process.env.AKADEMIK_API_KEY || 'akd_live_magang_abcdef1234567890';
async function fetchMahasiswaByNim(nim) {
  try {
    const response = await fetch(`${AKADEMIK_BASE_URL}/mahasiswa/${encodeURIComponent(nim)}`, {
      method: 'GET',
      headers: {
        'X-API-Key': AKADEMIK_API_KEY,
        'Accept': 'application/json',
      },
    });
    if (!response.ok) {
      if (response.status === 404) return null;
      throw new Error(`API Error: ${response.status} ${response.statusText}`);
    }
    const payload = await response.json();
    return payload.data; // Objek berisi nim, nama_mahasiswa, dll
  } catch (err) {
    console.error('Gagal mengambil data mahasiswa:', err.message);
    return null;
  }
}
C. Contoh Perintah cURL (Terminal / Bash)
bash
# 1. Mengambil detail mahasiswa dengan NIM
curl -X GET "http://localhost:8000/api/v1/mahasiswa/210101001" \
  -H "X-API-Key: akd_live_magang_abcdef1234567890" \
  -H "Accept: application/json"
# 2. Mengambil daftar dosen prodi Teknik Informatika
curl -X GET "http://localhost:8000/api/v1/dosen?prodi=Teknik+Informatika&limit=10" \
  -H "X-API-Key: akd_live_magang_abcdef1234567890" \
  -H "Accept: application/json"
7. Instruksi Khusus untuk AI Agent Sistem Magang

Bagi AI Agent yang bertugas membangun atau memodifikasi fitur di Sistem Magang:

Aturan Ekstraksi Data Utama:
Selalu ekstrak dan simpan minimal pasangan atribut primer:
Mahasiswa: mhs.nim dan mhs.nama_mahasiswa.
Dosen: dosen.nidn dan dosen.nama_dosen.
Gunakan program_studi, angkatan, atau email sebagai data pelengkap jika tersedia di payload respons.
Desain Database Relasi di Sistem Magang:
Tabel pendaftaran magang cukup menyimpan nim (Foreign Reference) dan tidak perlu menduplikasi data dosen/mahasiswa secara manual. Data identitas mahasiswa divalidasi ke API Akademik saat pendaftaran dibuka.
Mekanisme Caching (Disarankan):
Data profil dosen dan mahasiswa jarang berubah setiap detik. Anda dapat menerapkan cache singkat (misal: 1 jam - 1 hari) di Sistem Magang berdasarkan NIM/NIDN untuk menghemat kuota rate limit request.
Respon Graceful saat API Offline:
Jika endpoint API mengembalikan status selain 200 (misal timeout atau 500), tangani dengan graceful degradation (beritahukan pengguna bahwa server verifikasi data pusat sedang dalam pemeliharaan).