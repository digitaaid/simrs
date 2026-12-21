<?php

return [
    /*
    |--------------------------------------------------------------------------
    | IP Allowlist Configuration
    |--------------------------------------------------------------------------
    */
    'ip_allowlist' => [
        'enabled' => filter_var(env('SECURITY_IP_ALLOWLIST_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
        'allowed_ips' => array_values(array_filter(array_map('trim', explode(',', (string) env('SECURITY_IP_ALLOWLIST', '127.0.0.1,::1,118.97.98.130'))))),
        'admin_enabled' => filter_var(env('SECURITY_ADMIN_IP_ALLOWLIST_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
        'admin_allowed_ips' => array_values(array_filter(array_map('trim', explode(',', (string) env('SECURITY_ADMIN_IP_ALLOWLIST', '127.0.0.1,::1'))))),
    ],

    /*
    |--------------------------------------------------------------------------
    | Multi-Factor Authentication (MFA / TOTP)
    |--------------------------------------------------------------------------
    */
    'mfa' => [
        'enforce_for_privileged_roles' => filter_var(env('SECURITY_MFA_ENFORCE_ADMIN', false), FILTER_VALIDATE_BOOLEAN),
        'privileged_roles' => ['Admin', 'Admin Super', 'Super Admin'],
        'issuer' => env('APP_NAME', 'SIMRS'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Idle Timeout / Kunci Layar Workstation (Roadmap 1.3)
    |--------------------------------------------------------------------------
    |
    | Setelah tidak ada aktivitas selama batas waktu, layar dikunci (wajib
    | memasukkan password kembali). Jika tidak dibuka dalam masa tenggang
    | (lock_grace_minutes), sesi di-logout penuh. Bila user memiliki beberapa
    | role, batas waktu terpendek yang dipakai.
    |
    */
    'idle_timeout' => [
        'enabled' => filter_var(env('SECURITY_IDLE_TIMEOUT_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
        'default_minutes' => (int) env('SECURITY_IDLE_TIMEOUT_DEFAULT_MINUTES', 30),
        'clinical_minutes' => (int) env('SECURITY_IDLE_TIMEOUT_CLINICAL_MINUTES', 15),
        'clinical_roles' => array_values(array_filter(array_map('trim', explode(',', (string) env(
            'SECURITY_IDLE_TIMEOUT_CLINICAL_ROLES',
            'Perawat,Dokter,Farmasi,Apoteker,Pendaftaran,Kasir'
        ))))),
        'warning_seconds' => (int) env('SECURITY_IDLE_TIMEOUT_WARNING_SECONDS', 60),
        'lock_grace_minutes' => (int) env('SECURITY_IDLE_TIMEOUT_LOCK_GRACE_MINUTES', 15),
        'heartbeat_seconds' => (int) env('SECURITY_IDLE_TIMEOUT_HEARTBEAT_SECONDS', 60),
        // Nama route yang dikecualikan dari idle timeout (mis. layar monitoring yang memang dibiarkan terbuka).
        'except_routes' => array_values(array_filter(array_map('trim', explode(',', (string) env('SECURITY_IDLE_TIMEOUT_EXCEPT_ROUTES', ''))))),
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Monitoring & Anomaly Detection
    |--------------------------------------------------------------------------
    */
    'monitoring' => [
        'anomaly_failed_login_threshold' => (int) env('SECURITY_ANOMALY_FAILED_LOGIN_THRESHOLD', 5),
        'anomaly_failed_login_window_minutes' => (int) env('SECURITY_ANOMALY_FAILED_LOGIN_WINDOW_MINUTES', 10),
        'anomaly_sensitive_read_threshold' => (int) env('SECURITY_ANOMALY_SENSITIVE_READ_THRESHOLD', 60),
    ],

    /*
    |--------------------------------------------------------------------------
    | SATUSEHAT Secret Configuration (Env / Secret Manager Priority)
    |--------------------------------------------------------------------------
    */
    'satusehat' => [
        'organization_id' => env('SATUSEHAT_ORGANIZATION_ID'),
        'auth_url' => env('SATUSEHAT_AUTH_URL'),
        'base_url' => env('SATUSEHAT_BASE_URL'),
        'client_id' => env('SATUSEHAT_CLIENT_ID'),
        'client_secret' => env('SATUSEHAT_CLIENT_SECRET'),
    ],
];
