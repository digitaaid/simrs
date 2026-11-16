<?php

namespace App\Livewire\Bpjs\Antrian;

use App\Http\Controllers\AntrianController;
use App\Models\ActivityLog;
use App\Models\PengaturanAntrian;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Pengaturan Antrian BPJS')]
class PengaturanAntrianIndex extends Component
{
    public string $activeTab = 'bridging';
    public string $nama = '';
    public string $kode = '';
    public string $baseUrl = '';
    public string $authUrl = '';
    public string $userKey = '';
    public string $secretKey = '';
    public bool $syncron_antrian = false;

    public ?array $testResult = null;

    public function mount(): void
    {
        $pengaturan = PengaturanAntrian::first();
        if ($pengaturan) {
            $this->nama = (string) ($pengaturan->nama ?? '');
            $this->kode = (string) ($pengaturan->kode ?? '');
            $this->baseUrl = (string) ($pengaturan->baseUrl ?? '');
            $this->authUrl = (string) ($pengaturan->authUrl ?? '');
            $this->userKey = (string) ($pengaturan->userKey ?? '');
            $this->secretKey = (string) ($pengaturan->secretKey ?? '');
            $this->syncron_antrian = (bool) ($pengaturan->syncron_antrian ?? false);
        }
    }

    public function syncAntrian(): void
    {
        $this->syncron_antrian = !$this->syncron_antrian;
        $pengaturan = PengaturanAntrian::first();
        if ($pengaturan) {
            $pengaturan->syncron_antrian = $this->syncron_antrian;
            $pengaturan->save();
        }
        flash('Status syncron antrian diubah!', 'success');
    }

    public function save(): void
    {
        $this->validate([
            'nama' => 'required',
            'kode' => 'required',
            'baseUrl' => 'required|url',
            'userKey' => 'required',
            'secretKey' => 'required',
        ]);

        $user = Auth::user();
        $pengaturan = PengaturanAntrian::first() ?? new PengaturanAntrian();
        $pengaturan->nama = trim($this->nama);
        $pengaturan->kode = trim($this->kode);
        $pengaturan->baseUrl = trim($this->baseUrl);
        $pengaturan->authUrl = trim($this->authUrl);
        $pengaturan->userKey = trim($this->userKey);
        $pengaturan->secretKey = trim($this->secretKey);
        $pengaturan->save();

        ActivityLog::create([
            'user_id' => $user->id,
            'activity' => 'Update Pengaturan Antrian BPJS',
            'description' => 'User ' . $user->name . ' telah memperbaharui pengaturan Antrian BPJS',
        ]);

        flash('Pengaturan Antrian BPJS berhasil disimpan!', 'success');
    }

    public function testKoneksi(): void
    {
        $this->activeTab = 'koneksi';
        $start = microtime(true);

        try {
            $api = new AntrianController();
            $res = $api->ref_poli();
            $code = data_get($res, 'metadata.code', 500);
            $message = data_get($res, 'metadata.message', 'Tidak ada respons dari server BPJS');
        } catch (\Throwable $th) {
            $code = 500;
            $message = 'Gagal menghubungi Antrian BPJS: ' . $th->getMessage();
        }

        $elapsedMs = round((microtime(true) - $start) * 1000, 1);

        $this->testResult = [
            'ok' => $code == 200,
            'code' => $code,
            'message' => $message,
            'latency_ms' => $elapsedMs,
            'checked_at' => now()->format('Y-m-d H:i:s'),
        ];
    }

    public function render()
    {
        return view('livewire.bpjs.antrian.pengaturan-antrian-index');
    }
}
