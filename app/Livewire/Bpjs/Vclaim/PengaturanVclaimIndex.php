<?php

namespace App\Livewire\Bpjs\Vclaim;

use App\Livewire\Bpjs\Vclaim\Concerns\InteractsWithVclaim;
use App\Livewire\Concerns\HasMaskedCredentials;
use App\Models\PengaturanVclaim;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Pengaturan VClaim BPJS')]
class PengaturanVclaimIndex extends Component
{
    use HasMaskedCredentials;
    use InteractsWithVclaim;

    public string $activeTab = 'bridging';

    public string $nama = '';

    public string $kode = '';

    public string $baseUrl = '';

    public string $authUrl = '';

    public string $userKey = '';

    public string $secretKey = '';

    public ?array $testResult = null;

    protected function credentialModuleLabel(): string
    {
        return 'BPJS VClaim';
    }

    protected function resolveCredentialRecord(): ?Model
    {
        return PengaturanVclaim::first();
    }

    public function mount(): void
    {
        $pengaturan = PengaturanVclaim::first();
        if ($pengaturan) {
            $this->nama = (string) ($pengaturan->nama ?? '');
            $this->kode = (string) ($pengaturan->kode ?? '');
            $this->baseUrl = (string) ($pengaturan->baseUrl ?? '');
            $this->authUrl = (string) ($pengaturan->authUrl ?? '');
        }

        $this->syncCredentialMasks($pengaturan);
    }

    public function save(): void
    {
        $pengaturan = PengaturanVclaim::first() ?? new PengaturanVclaim;

        $rules = [
            'nama' => 'required',
            'kode' => 'required',
            'baseUrl' => 'required|url',
        ];
        if (! $pengaturan->exists || blank($pengaturan->userKey)) {
            $rules['userKey'] = 'required';
        }
        if (! $pengaturan->exists || blank($pengaturan->secretKey)) {
            $rules['secretKey'] = 'required';
        }
        $this->validate($rules);

        $user = Auth::user();
        $pengaturan->nama = trim($this->nama);
        $pengaturan->kode = trim($this->kode);
        $pengaturan->baseUrl = trim($this->baseUrl);
        $pengaturan->authUrl = trim($this->authUrl);
        if (trim($this->userKey) !== '') {
            $pengaturan->userKey = trim($this->userKey);
        }
        if (trim($this->secretKey) !== '') {
            $pengaturan->secretKey = trim($this->secretKey);
        }
        $pengaturan->save();

        $this->userKey = '';
        $this->secretKey = '';
        $this->syncCredentialMasks($pengaturan);

        activity('Update Pengaturan Vclaim')
            ->causedBy($user)
            ->log('User '.$user->name.' telah memperbaharui pengaturan vclaim');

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
