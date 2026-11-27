<?php

$localConfig = __DIR__ . '/koneksi.local.php';

if (!file_exists($localConfig)) {
    http_response_code(500);
    exit('File konfigurasi database lokal tidak ditemukan.');
}

require_once $localConfig;