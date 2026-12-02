<?php

namespace App\Commands;

use App\Services\AkademikApiService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class TestAkademikApi extends BaseCommand
{
    protected $group       = 'Integration';
    protected $name        = 'akademik:test';
    protected $description = 'Uji coba konektivitas dan konsumsi REST API Akademik Terpusat.';
    protected $usage       = 'akademik:test [ping|mhs|dosen] [identifier]';
    protected $arguments   = [
        'action'     => 'Aksi yang ingin dijalankan: ping (default), mhs, dosen',
        'identifier' => 'NIM mahasiswa atau NIDN dosen (opsional)',
    ];

    public function run(array $params)
    {
        $action     = $params[0] ?? 'ping';
        $identifier = $params[1] ?? null;

        $service = new AkademikApiService();

        CLI::write("=== PENGUJIAN API AKADEMIK TERPUSAT ===", 'yellow');

        switch ($action) {
            case 'ping':
                CLI::write("Mengirim health-check ke /ping...", 'cyan');
                $res = $service->ping();
                CLI::write(json_encode($res, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
                break;

            case 'mhs':
                if ($identifier) {
                    CLI::write("Mencari Mahasiswa dengan NIM: {$identifier}...", 'cyan');
                    $mhs = $service->getMahasiswaByNim($identifier);
                    if ($mhs) {
                        CLI::write("Data Ditemukan:", 'green');
                        CLI::write(json_encode($mhs, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
                    } else {
                        CLI::write("Mahasiswa dengan NIM {$identifier} tidak ditemukan / API tidak merespons.", 'red');
                        $lastRes = $service->getLastResponse();
                        if ($lastRes) {
                            CLI::write("Detail Respons Server:", 'yellow');
                            CLI::write(json_encode($lastRes, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
                        }
                    }
                } else {
                    CLI::write("Mengambil daftar mahasiswa (limit: 5)...", 'cyan');
                    $list = $service->getMahasiswa(['limit' => 5]);
                    CLI::write(json_encode($list, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
                }
                break;

            case 'dosen':
                if ($identifier) {
                    CLI::write("Mencari Dosen dengan NIDN: {$identifier}...", 'cyan');
                    $dosen = $service->getDosenByNidn($identifier);
                    if ($dosen) {
                        CLI::write("Data Ditemukan:", 'green');
                        CLI::write(json_encode($dosen, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
                    } else {
                        CLI::write("Dosen dengan NIDN {$identifier} tidak ditemukan / API tidak merespons.", 'red');
                        $lastRes = $service->getLastResponse();
                        if ($lastRes) {
                            CLI::write("Detail Respons Server:", 'yellow');
                            CLI::write(json_encode($lastRes, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
                        }
                    }
                } else {
                    CLI::write("Mengambil daftar dosen (limit: 5)...", 'cyan');
                    $list = $service->getDosen(['limit' => 5]);
                    CLI::write(json_encode($list, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
                }
                break;

            default:
                CLI::error("Aksi tidak dikenali: {$action}. Gunakan 'ping', 'mhs', atau 'dosen'.");
                break;
        }

        CLI::newLine();
    }
}

