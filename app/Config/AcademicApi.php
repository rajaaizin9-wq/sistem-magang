<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class AcademicApi extends BaseConfig
{
    /**
     * Base URL endpoint API Akademik Terpusat
     */
    public string $baseURL = 'http://localhost:8000/api/v1';

    /**
     * Kunci API unik untuk Sistem Magang
     */
    public string $apiKey = '';

    /**
     * Timeout request dalam detik
     */
    public int $timeout = 10;

    /**
     * Durasi cache data detail (NIM / NIDN) dalam detik (default: 1 jam)
     */
    public int $cacheTTL = 3600;

    public function __construct()
    {
        parent::__construct();

        $this->baseURL  = env('academic.baseURL', env('AcademicApi.baseURL', $this->baseURL));
        $this->apiKey   = env('academic.apiKey', env('AcademicApi.apiKey', env('AKADEMIK_API_KEY', $this->apiKey)));
        $this->timeout  = (int) env('academic.timeout', env('AcademicApi.timeout', $this->timeout));
        $this->cacheTTL = (int) env('academic.cacheTTL', env('AcademicApi.cacheTTL', $this->cacheTTL));
    }
}

