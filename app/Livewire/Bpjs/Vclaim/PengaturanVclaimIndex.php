<?php

namespace App\Livewire\Bpjs\Vclaim;

use App\Livewire\Bpjs\Vclaim\Concerns\InteractsWithVclaim;
use App\Models\ActivityLog;
use App\Models\PengaturanVclaim;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Pengaturan VClaim BPJS')]
class PengaturanVclaimIndex extends Component
{
    use InteractsWithVclaim;

    public string $activeTab = 'bridging';
    public string $nama = '';
    public string $kode = '';
    public string $baseUrl = '';
    public string $authUrl = '';
    public string $userKey = '';
    public string $secretKey = '';

    public ?array $testResult = null;

    public function mount(): void
    {
        $pengaturan = PengaturanVclaim::first();
        if ($pengaturan) {
            $this->nama = (string) ($pengaturan->nama ?? '');
            $this->kode = (string) ($pengaturan->kode ?? '');
            $this->baseUrl = (string) ($pengaturan->baseUrl ?? '');
            $this->authUrl = (string) ($pengaturan->authUrl ?? '');
            $this->userKey = (string) ($pengaturan->userKey ?? '');
            $this->secretKey = (string) ($pengaturan->secretKey ?? '');
        }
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
        $pengaturan = PengaturanVclaim::first() ?? new PengaturanVclaim();
        $pengaturan->nama = trim($this->nama);
        $pengaturan->kode = trim($this->kode);
        $pengaturan->baseUrl = trim($this->baseUrl);
        $pengaturan->authUrl = trim($this->authUrl);
        $pengaturan->userKey = trim($this->userKey);
        $pengaturan->secretKey = trim($this->secretKey);
        $pengaturan->save();

        ActivityLog::create([
            'user_id' => $user->id,
            'activity' => 'Update Pengaturan Vclaim',
            'description' => 'User ' . $user->name . ' telah memperbaharui pengaturan vclaim',
        ]);

        flash('Pengaturan VClaim berhasil disimpan!', 'success');
    }

    public function testKoneksi(): void
    {
        $this->activeTab = 'koneksi';
        $start = microtime(true);
        $res = $this->callVclaim('ref_kelas_rawat', [], flashSuccess: false, flashError: false);
        $elapsedMs = round((microtime(true) - $start) * 1000, 1);

        $code = data_get($res, 'metadata.code', 500);
        $message = data_get($res, 'metadata.message', 'Tidak ada respons dari server BPJS');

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
        return view('livewire.bpjs.vclaim.pengaturan-vclaim-index');
    }
}
