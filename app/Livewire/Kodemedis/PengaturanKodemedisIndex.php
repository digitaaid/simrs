<?php

namespace App\Livewire\Kodemedis;

use App\Http\Controllers\KodemedisController;
use App\Models\ActivityLog;
use App\Models\PengaturanKodemedis;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Pengaturan Kode Medis')]
class PengaturanKodemedisIndex extends Component
{
    public string $activeTab = 'bridging';
    public string $nama = '';
    public string $kode = '';
    public string $baseUrl = '';
    public string $authUrl = '';
    public string $apiKeyFaskes = '';
    public string $email = '';
    public string $apiKeyEmail = '';

    public ?array $testResult = null;

    public function mount(): void
    {
        $pengaturan = PengaturanKodemedis::first();
        if ($pengaturan) {
            $this->nama = (string) ($pengaturan->nama ?? '');
            $this->kode = (string) ($pengaturan->kode ?? '');
            $this->baseUrl = (string) ($pengaturan->baseUrl ?? '');
            $this->authUrl = (string) ($pengaturan->authUrl ?? '');
            $this->apiKeyFaskes = (string) ($pengaturan->apiKeyFaskes ?? '');
            $this->email = (string) ($pengaturan->email ?? '');
            $this->apiKeyEmail = (string) ($pengaturan->apiKeyEmail ?? '');
        }
    }

    public function save(): void
    {
        $this->validate([
            'nama' => 'required',
            'kode' => 'required',
            'baseUrl' => 'required|url',
            'authUrl' => 'nullable|url',
            'apiKeyFaskes' => 'required',
        ]);

        $user = Auth::user();
        $pengaturan = PengaturanKodemedis::first() ?? new PengaturanKodemedis();
        $pengaturan->nama = trim($this->nama);
        $pengaturan->kode = trim($this->kode);
        $pengaturan->baseUrl = rtrim(trim($this->baseUrl), '/') . '/';
        $pengaturan->authUrl = $this->authUrl ? rtrim(trim($this->authUrl), '/') . '/' : null;
        $pengaturan->apiKeyFaskes = trim($this->apiKeyFaskes);
        $pengaturan->email = trim($this->email) ?: null;
        $pengaturan->apiKeyEmail = trim($this->apiKeyEmail) ?: null;
        $pengaturan->save();

        Cache::forget('kodemedis_token');
        Cache::forget('kodemedis_username');

        ActivityLog::create([
            'user_id' => $user->id,
            'activity' => 'Update Pengaturan Kode Medis',
            'description' => 'User ' . $user->name . ' telah memperbaharui pengaturan Kode Medis',
        ]);

        flash('Pengaturan Kode Medis berhasil disimpan!', 'success');
    }

    public function testKoneksi(): void
    {
        $this->activeTab = 'koneksi';
        $start = microtime(true);

        $pengaturan = PengaturanKodemedis::first();
        if (!$pengaturan) {
            $this->testResult = [
                'ok' => false,
                'code' => 422,
                'message' => 'Pengaturan Kode Medis belum disimpan.',
                'latency_ms' => 0,
                'checked_at' => now()->format('Y-m-d H:i:s'),
            ];
            return;
        }

        try {
            $controller = new KodemedisController();
            $api = $controller->api();
            $authBase = rtrim((string) ($api->auth_url ?: $api->base_url), '/') . '/';
            $response = Http::acceptJson()->timeout(15)->post($authBase . 'api/v1/auth/token', [
                'tenantCode' => $api->tenant_code,
                'apiKey' => $api->api_key_faskes,
            ]);

            $code = $response->status();
            $json = $response->json();
            $ok = $response->successful() && !empty($json['token']);

            if ($ok) {
                Cache::put('kodemedis_token', $json['token'], now()->addHours(3));
                if (!empty($json['username'])) {
                    Cache::put('kodemedis_username', $json['username'], now()->addHours(3));
                }
                $message = 'Berhasil terhubung dan mendapatkan token Kode Medis' . (!empty($json['username']) ? ' (Username: ' . $json['username'] . ')' : '') . '.';
            } else {
                $message = data_get($json, 'message') ?? data_get($json, 'error') ?? 'Gagal mendapatkan token dari server Kode Medis.';
            }
        } catch (\Throwable $th) {
            $ok = false;
            $code = 500;
            $message = 'Gagal menghubungi server Kode Medis: ' . $th->getMessage();
        }

        $elapsedMs = round((microtime(true) - $start) * 1000, 1);

        $this->testResult = [
            'ok' => $ok,
            'code' => $code,
            'message' => $message,
            'latency_ms' => $elapsedMs,
            'checked_at' => now()->format('Y-m-d H:i:s'),
        ];
    }

    public function render()
    {
        return view('livewire.kodemedis.pengaturan-kodemedis-index');
    }
}
