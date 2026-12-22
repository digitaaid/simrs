<?php

namespace App\Livewire\Bpjs\Antrian;

use App\Http\Controllers\AntrianController;
use App\Livewire\Concerns\HasMaskedCredentials;
use App\Models\PengaturanAntrian;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Pengaturan Antrian BPJS')]
class PengaturanAntrianIndex extends Component
{
    use HasMaskedCredentials;

    public string $activeTab = 'bridging';

    public string $nama = '';

    public string $kode = '';

    public string $baseUrl = '';

    public string $authUrl = '';

    public string $userKey = '';

    public string $secretKey = '';

    public bool $syncron_antrian = false;

    public ?array $testResult = null;

    protected function credentialModuleLabel(): string
    {
        return 'BPJS Antrian';
    }

    protected function resolveCredentialRecord(): ?Model
    {
        return PengaturanAntrian::first();
    }

    public function mount(): void
    {
        $pengaturan = PengaturanAntrian::first();
        if ($pengaturan) {
            $this->nama = (string) ($pengaturan->nama ?? '');
            $this->kode = (string) ($pengaturan->kode ?? '');
            $this->baseUrl = (string) ($pengaturan->baseUrl ?? '');
            $this->authUrl = (string) ($pengaturan->authUrl ?? '');
            $this->syncron_antrian = (bool) ($pengaturan->syncron_antrian ?? false);
        }

        $this->syncCredentialMasks($pengaturan);
    }

    public function syncAntrian(): void
    {
        $this->syncron_antrian = ! $this->syncron_antrian;
        $pengaturan = PengaturanAntrian::first();
        if ($pengaturan) {
            $pengaturan->syncron_antrian = $this->syncron_antrian;
            $pengaturan->save();
        }
        flash('Status syncron antrian diubah!', 'success');
    }

    public function save(): void
    {
        $pengaturan = PengaturanAntrian::first() ?? new PengaturanAntrian;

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

        activity('Update Pengaturan Antrian BPJS')
            ->causedBy($user)
            ->log('User '.$user->name.' telah memperbaharui pengaturan Antrian BPJS');

        flash('Pengaturan Antrian BPJS berhasil disimpan!', 'success');
    }

    public function testKoneksi(): void
    {
        $this->activeTab = 'koneksi';
        $start = microtime(true);

        try {
            $api = new AntrianController;
            $res = $api->ref_poli();
            $code = data_get($res, 'metadata.code', 500);
            $message = data_get($res, 'metadata.message', 'Tidak ada respons dari server BPJS');
        } catch (\Throwable $th) {
            $code = 500;
            $message = 'Gagal menghubungi Antrian BPJS: '.$th->getMessage();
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
