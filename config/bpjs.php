<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Konfigurasi BPJS Kesehatan (Aplicares / VClaim)
    |--------------------------------------------------------------------------
    */
    'kode_ppk' => env('BPJS_KODE_PPK', ''),
    'aplicares_base_url' => env('BPJS_APLICARES_BASE_URL'),
    'icare_jkn' => filter_var(env('ICARE_JKN', false), FILTER_VALIDATE_BOOLEAN),
];
