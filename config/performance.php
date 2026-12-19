<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Aktifkan Monitoring Performa Halaman
    |--------------------------------------------------------------------------
    */
    'enabled' => env('PERFORMANCE_MONITOR_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Ambang Batas Minimum Pencatatan (ms)
    |--------------------------------------------------------------------------
    | Set 0 untuk mencatat seluruh akses halaman/Livewire agar rata-rata dan
    | jumlah hit akurat. Naikkan (mis. 300) jika traffic sangat tinggi.
    */
    'min_duration_ms' => (int) env('PERFORMANCE_MONITOR_MIN_MS', 0),

    /*
    |--------------------------------------------------------------------------
    | Ambang Batas Kategori Kecepatan & Query
    |--------------------------------------------------------------------------
    */
    'warning_threshold_ms' => (int) env('PERFORMANCE_MONITOR_WARNING_MS', 500),
    'slow_threshold_ms' => (int) env('PERFORMANCE_MONITOR_SLOW_MS', 1000),
    'high_query_threshold' => (int) env('PERFORMANCE_MONITOR_HIGH_QUERY', 30),

    /*
    |--------------------------------------------------------------------------
    | Retensi Log Default (Hari)
    |--------------------------------------------------------------------------
    */
    'retention_days' => (int) env('PERFORMANCE_MONITOR_RETENTION_DAYS', 14),

    /*
    |--------------------------------------------------------------------------
    | Daftar Path yang Dikecualikan dari Pencatatan
    |--------------------------------------------------------------------------
    */
    'ignored_paths' => [
        'monitoring-performa',
        'monitoring-performa/*',
        'log-viewer',
        'log-viewer/*',
        '_debugbar/*',
        'livewire/livewire.js',
        'livewire/livewire.min.js',
        'livewire/livewire.min.js.map',
        'livewire/preview-file/*',
        'vendor/*',
        'storage/*',
        'build/*',
        'css/*',
        'js/*',
        'img/*',
        'images/*',
        'favicon.ico',
        'up',
    ],
];
