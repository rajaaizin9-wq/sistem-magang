<?php

namespace App\Services;

use Config\AcademicApi;
use CodeIgniter\HTTP\CURLRequest;

class AkademikApiService
{
    protected AcademicApi $config;
    protected CURLRequest $client;
    protected ?array $lastResponse = null;

    public function __construct(?AcademicApi $config = null)
    {
        $this->config = $config ?? config('AcademicApi');
        
        $this->client = \Config\Services::curlrequest([
            'timeout'     => $this->config->timeout,
            'http_errors' => false,
            'headers'     => [
                'X-API-Key'    => $this->config->apiKey,
                'Accept'       => 'application/json',
                'Content-Type' => 'application/json',
                'User-Agent'   => 'SistemMagangClient/1.0',
            ],
        ]);
    }

    /**
     * Health check endpoint untuk memastikan konektivitas API Akademik
     */
    public function ping(): array
    {
        return $this->request('GET', 'ping');
    }

    /**
     * Mengambil daftar mahasiswa dengan filter dan paginasi
     *
     * @param array $params ['page' => 1, 'limit' => 20, 'search' => '', 'prodi' => '', 'angkatan' => 2023]
     */
    public function getMahasiswa(array $params = []): array
    {
        return $this->request('GET', 'mahasiswa', $params);
    }

    /**
     * Mengambil detail mahasiswa berdasarkan NIM
     */
    public function getMahasiswaByNim(string $nim, bool $useCache = true): ?array
    {
        $nim = trim($nim);
        if ($nim === '') {
            return null;
        }

        $cacheKey = 'akademik_mhs_' . $nim;
        if ($useCache && $cached = cache($cacheKey)) {
            return $cached;
        }

        $res = $this->request('GET', 'mahasiswa/' . rawurlencode($nim));
        if (!empty($res['success']) && isset($res['data'])) {
            if ($useCache && $this->config->cacheTTL > 0) {
                cache()->save($cacheKey, $res['data'], $this->config->cacheTTL);
            }
            return $res['data'];
        }

        return null;
    }

    /**
     * Mengambil daftar dosen dengan filter dan paginasi
     *
     * @param array $params ['page' => 1, 'limit' => 20, 'search' => '', 'prodi' => '']
     */
    public function getDosen(array $params = []): array
    {
        return $this->request('GET', 'dosen', $params);
    }

    /**
     * Mengambil detail dosen berdasarkan NIDN
     */
    public function getDosenByNidn(string $nidn, bool $useCache = true): ?array
    {
        $nidn = trim($nidn);
        if ($nidn === '') {
            return null;
        }

        $cacheKey = 'akademik_dosen_' . $nidn;
        if ($useCache && $cached = cache($cacheKey)) {
            return $cached;
        }

        $res = $this->request('GET', 'dosen/' . rawurlencode($nidn));
        if (!empty($res['success']) && isset($res['data'])) {
            if ($useCache && $this->config->cacheTTL > 0) {
                cache()->save($cacheKey, $res['data'], $this->config->cacheTTL);
            }
            return $res['data'];
        }

        return null;
    }

    /**
     * Mengambil respons mentah terakhir dari request API
     */
    public function getLastResponse(): ?array
    {
        return $this->lastResponse;
    }

    /**
     * Helper request universal dengan error handling yang aman (graceful)
     */
    protected function request(string $method, string $path, array $queryParams = []): array
    {
        $url = rtrim($this->config->baseURL, '/') . '/' . ltrim($path, '/');

        $options = [];
        if (!empty($queryParams)) {
            $options['query'] = $queryParams;
        }

        try {
            $response = $this->client->request($method, $url, $options);
            $statusCode = $response->getStatusCode();
            $body = $response->getBody();

            $decoded = json_decode($body, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $this->lastResponse = $decoded;
                return $decoded;
            }

            $this->lastResponse = [
                'success' => false,
                'message' => 'Format respons dari API Akademik tidak valid',
                'status'  => $statusCode,
                'data'    => null,
            ];
            return $this->lastResponse;
        } catch (\Throwable $e) {
            log_message('error', '[AkademikApiService] Request gagal: ' . $e->getMessage());

            $this->lastResponse = [
                'success' => false,
                'message' => 'Layanan API Akademik Terpusat sedang tidak dapat dijangkau',
                'error'   => $e->getMessage(),
                'data'    => null,
            ];
            return $this->lastResponse;
        }
    }
}

