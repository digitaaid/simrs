<?php

namespace App\Livewire\Satusehat;

use App\Livewire\Concerns\HasMaskedCredentials;
use App\Models\PengaturanSatuSehat;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Laravolt\Indonesia\Models\Kabupaten;
use Laravolt\Indonesia\Models\Kecamatan;
use Laravolt\Indonesia\Models\Kelurahan;
use Laravolt\Indonesia\Models\Provinsi;
use Livewire\Component;

class PengaturanSatusehatIndex extends Component
{
    use HasMaskedCredentials;

    public $pengaturan;

    protected function credentialModuleLabel(): string
    {
        return 'SATUSEHAT';
    }

    protected function resolveCredentialRecord(): ?Model
    {
        return PengaturanSatuSehat::first();
    }

    public $id;

    public $nama;

    public $kode;

    public $baseUrl;

    public $authUrl;

    public $userKey;

    public $secretKey;

    public $phone;

    public $email;

    public $url;

    public $address;

    public $postalCode;

    public $province;

    public $city;

    public $district;

    public $village;

    public $provinsis = [];

    public $kabupatens = [];

    public $kecamatans = [];

    public $desas = [];

    public $token;

    public $activeTab = 'briding';

    public $testNik = '9271060312000001';

    public $testStatus; // 'success' | 'danger' | null

    public $testTitle;

    public $testMessage;

    public $testResponse;

    public function render()
    {
        $this->token = Cache::get('satusehat_access_token');

        return view('livewire.satusehat.pengaturan-satusehat-index')
            ->title('Pengaturan Satu Sehat');
    }

    public function save()
    {
        try {
            $user = Auth::user();
            $pengaturan = PengaturanSatuSehat::first();
            if (! $pengaturan) {
                $pengaturan = new PengaturanSatuSehat;
            }
            $pengaturan->nama = $this->nama;
            $pengaturan->kode = $this->kode;
            $pengaturan->baseUrl = $this->baseUrl;
            $pengaturan->authUrl = $this->authUrl;
            if (trim((string) $this->userKey) !== '') {
                $pengaturan->userKey = trim((string) $this->userKey);
            }
            if (trim((string) $this->secretKey) !== '') {
                $pengaturan->secretKey = trim((string) $this->secretKey);
            }
            $pengaturan->phone = $this->phone;
            $pengaturan->email = $this->email;
            $pengaturan->url = $this->url;
            $pengaturan->address = $this->address;
            $pengaturan->postalCode = $this->postalCode;
            $pengaturan->province = $this->province;
            $pengaturan->city = $this->city;
            $pengaturan->district = $this->district;
            $pengaturan->village = $this->village;
            $pengaturan->save();

            $this->pengaturan = $pengaturan;
            $this->userKey = '';
            $this->secretKey = '';
            $this->syncCredentialMasks($pengaturan);

            activity('Update Pengaturan Satu Sehat')->causedBy($user->id)->log('User '.$user->name.' telah memperbaharui pengaturan Satu Sehat');
            flash('Pengaturan Satu Sehat berhasil disimpan!', 'success');
        } catch (\Throwable $th) {
            flash('Gagal menyimpan Pengaturan Satu Sehat: '.$th->getMessage(), 'danger');
        }
    }

    public function testToken()
    {
        $this->activeTab = 'koneksi';
        $saved = PengaturanSatuSehat::first();
        $clientId = trim((string) $this->userKey) !== ''
            ? trim((string) $this->userKey)
            : trim((string) ($saved?->userKey ?? ''));
        $clientSecret = trim((string) $this->secretKey) !== ''
            ? trim((string) $this->secretKey)
            : trim((string) ($saved?->secretKey ?? ''));

        $this->validate([
            'authUrl' => 'required|url',
        ], [
            'authUrl.required' => 'Auth Url wajib diisi.',
            'authUrl.url' => 'Format Auth Url tidak valid.',
        ]);

        if ($clientId === '' || $clientSecret === '') {
            flash('User Key (Client ID) dan Secret Key wajib diisi atau tersimpan terlebih dahulu.', 'danger');

            return;
        }

        try {
            $url = rtrim($this->authUrl, '/').'/accesstoken?grant_type=client_credentials';
            $response = Http::timeout(15)->asForm()->post($url, [
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
            ]);

            $json = $response->json();

            if ($response->successful() && isset($json['access_token'])) {
                $expiresIn = isset($json['expires_in']) ? (int) $json['expires_in'] : 3600;
                Cache::put('satusehat_access_token', $json['access_token'], $expiresIn);
                Cache::put('satusehat_client_id', $json['client_id'] ?? $this->userKey, $expiresIn);
                Cache::put('satusehat_application_name', $json['application_name'] ?? '', $expiresIn);

                $this->token = $json['access_token'];
                $this->testStatus = 'success';
                $this->testTitle = 'Test Token Berhasil (HTTP '.$response->status().')';
                $this->testMessage = 'Token OAuth2 berhasil didapatkan dari server SATUSEHAT untuk organisasi: '.($json['organization_name'] ?? '-').' (App: '.($json['application_name'] ?? '-').').';
                $this->testResponse = $json;

                Log::channel('security')->info('SATUSEHAT OAuth2 Test Token Berhasil', [
                    'timestamp' => now()->toIso8601String(),
                    'method' => 'POST',
                    'endpoint' => '/accesstoken',
                    'status_code' => $response->status(),
                ]);
                flash('Test Token Satu Sehat Berhasil! Token aktif telah disimpan di cache.', 'success');
            } else {
                $this->testStatus = 'danger';
                $this->testTitle = 'Test Token Gagal (HTTP '.$response->status().')';
                $errMsg = $json['issue'][0]['details']['text']
                    ?? $json['Error']
                    ?? $json['error_description']
                    ?? $response->body();
                $this->testMessage = 'Gagal mendapatkan token: '.$errMsg;
                $this->testResponse = $json ?? ['raw' => $response->body()];
                flash('Test Token Gagal: '.$errMsg, 'danger');
            }
        } catch (\Throwable $th) {
            $this->testStatus = 'danger';
            $this->testTitle = 'Error Koneksi Saat Test Token';
            $this->testMessage = $th->getMessage();
            $this->testResponse = ['error' => $th->getMessage()];
            flash('Terjadi kesalahan koneksi: '.$th->getMessage(), 'danger');
        }
    }

    public function testKoneksi()
    {
        $this->activeTab = 'koneksi';
        $this->validate([
            'baseUrl' => 'required|url',
            'kode' => 'required',
        ], [
            'baseUrl.required' => 'Base Url wajib diisi.',
            'baseUrl.url' => 'Format Base Url tidak valid.',
            'kode.required' => 'Kode Faskes (Organization ID) wajib diisi.',
        ]);

        try {
            $token = Cache::get('satusehat_access_token');
            if (! $token) {
                $this->testToken();
                $token = Cache::get('satusehat_access_token');
                if (! $token) {
                    return;
                }
            }

            $url = rtrim($this->baseUrl, '/').'/Organization/'.trim($this->kode);
            $response = Http::timeout(15)->withToken($token)->get($url);
            $json = $response->json();

            // Jika token expired (401 / invalid-access-token), coba generate ulang sekali
            if ($response->status() === 401 || (isset($json['issue'][0]['code']) && $json['issue'][0]['code'] === 'invalid-access-token')) {
                $this->testToken();
                $token = Cache::get('satusehat_access_token');
                if ($token) {
                    $response = Http::timeout(15)->withToken($token)->get($url);
                    $json = $response->json();
                }
            }

            if ($response->successful() && isset($json['resourceType']) && $json['resourceType'] === 'Organization') {
                $this->testStatus = 'success';
                $this->testTitle = 'Terhubung ke SATUSEHAT FHIR API (HTTP '.$response->status().')';
                $orgName = $json['name'] ?? $this->nama;
                $active = isset($json['active']) ? ($json['active'] ? 'Aktif' : 'Nonaktif') : '-';
                $this->testMessage = "Koneksi Berhasil! Data Organization ditemukan: {$orgName} (ID: {$json['id']}, Status: {$active}).";
                $this->testResponse = $json;
                flash("Terhubung dengan SATUSEHAT! Organization: {$orgName}", 'success');
            } else {
                $this->testStatus = 'danger';
                $this->testTitle = 'Gagal Terhubung ke Endpoint Organization (HTTP '.$response->status().')';
                $errMsg = $json['issue'][0]['details']['text']
                    ?? $json['issue'][0]['diagnostics']
                    ?? $json['issue'][0]['code']
                    ?? $response->body();
                $this->testMessage = 'Server merespons dengan kendala: '.$errMsg;
                $this->testResponse = $json ?? ['raw' => $response->body()];
                flash('Test Koneksi Gagal: '.$errMsg, 'danger');
            }
        } catch (\Throwable $th) {
            $this->testStatus = 'danger';
            $this->testTitle = 'Error Koneksi ke Server SATUSEHAT';
            $this->testMessage = $th->getMessage();
            $this->testResponse = ['error' => $th->getMessage()];
            flash('Terjadi kesalahan koneksi: '.$th->getMessage(), 'danger');
        }
    }

    public function testPatientByNik()
    {
        $this->activeTab = 'koneksi';
        $this->validate([
            'baseUrl' => 'required|url',
            'testNik' => 'required|digits:16',
        ], [
            'baseUrl.required' => 'Base Url wajib diisi.',
            'testNik.required' => 'NIK uji coba wajib diisi.',
            'testNik.digits' => 'NIK harus berjumlah 16 digit.',
        ]);

        try {
            $token = Cache::get('satusehat_access_token');
            if (! $token) {
                $this->testToken();
                $token = Cache::get('satusehat_access_token');
                if (! $token) {
                    return;
                }
            }

            $url = rtrim($this->baseUrl, '/').'/Patient?identifier=https://fhir.kemkes.go.id/id/nik|'.trim($this->testNik);
            $response = Http::timeout(15)->withToken($token)->get($url);
            $json = $response->json();

            if ($response->successful() && isset($json['resourceType']) && $json['resourceType'] === 'Bundle') {
                $total = $json['total'] ?? count($json['entry'] ?? []);
                $patientName = $json['entry'][0]['resource']['name'][0]['text'] ?? '-';
                $patientId = $json['entry'][0]['resource']['id'] ?? '-';
                $this->testStatus = 'success';
                $this->testTitle = 'Test Lookup Patient Berhasil (HTTP '.$response->status().')';
                $this->testMessage = "Koneksi FHIR Patient berjalan baik! Ditemukan {$total} data (IHS Number: {$patientId}, Nama: {$patientName}).";
                $this->testResponse = $json;
                flash("Test Patient Berhasil! IHS ID: {$patientId} ({$patientName})", 'success');
            } else {
                $this->testStatus = 'danger';
                $this->testTitle = 'Test Lookup Patient Gagal (HTTP '.$response->status().')';
                $errMsg = $json['issue'][0]['details']['text']
                    ?? $json['issue'][0]['diagnostics']
                    ?? $json['issue'][0]['code']
                    ?? $response->body();
                $this->testMessage = 'Gagal mengambil data Patient: '.$errMsg;
                $this->testResponse = $json ?? ['raw' => $response->body()];
                flash('Test Patient Gagal: '.$errMsg, 'danger');
            }
        } catch (\Throwable $th) {
            $this->testStatus = 'danger';
            $this->testTitle = 'Error Koneksi Saat Test Patient';
            $this->testMessage = $th->getMessage();
            $this->testResponse = ['error' => $th->getMessage()];
            flash('Terjadi kesalahan koneksi: '.$th->getMessage(), 'danger');
        }
    }

    public function mount()
    {
        $this->token = Cache::get('satusehat_access_token');
        $pengaturan = PengaturanSatuSehat::first();
        if ($pengaturan) {
            $this->pengaturan = $pengaturan;
            $this->nama = $pengaturan->nama;
            $this->kode = $pengaturan->kode;
            $this->baseUrl = $pengaturan->baseUrl;
            $this->authUrl = $pengaturan->authUrl;
            $this->userKey = '';
            $this->secretKey = '';
            $this->phone = $pengaturan->phone;
            $this->email = $pengaturan->email;
            $this->url = $pengaturan->url;
            $this->address = $pengaturan->address;
            $this->postalCode = $pengaturan->postalCode;
            $this->province = $pengaturan->province;
            $this->city = $pengaturan->city;
            $this->district = $pengaturan->district;
            $this->village = $pengaturan->village;
        }

        $this->syncCredentialMasks($pengaturan);
        $this->loadWilayahOptions();
    }

    private function loadWilayahOptions(): void
    {
        $this->provinsis = Provinsi::orderBy('name')->pluck('name', 'code')->toArray();

        $provinsi = $this->province
            ? Provinsi::where('code', $this->province)->orWhere('name', $this->province)->first()
            : null;
        if ($provinsi && $this->province !== $provinsi->code) {
            $this->province = $provinsi->code;
        }
        $this->kabupatens = $provinsi
            ? Kabupaten::where('province_code', $provinsi->code)->orderBy('name')->pluck('name', 'code')->toArray()
            : [];

        $kabupaten = $this->city
            ? Kabupaten::where('code', $this->city)->orWhere('name', $this->city)->first()
            : null;
        if ($kabupaten && $this->city !== $kabupaten->code) {
            $this->city = $kabupaten->code;
        }
        $this->kecamatans = $kabupaten
            ? Kecamatan::where('city_code', $kabupaten->code)->orderBy('name')->pluck('name', 'code')->toArray()
            : [];

        $kecamatan = $this->district
            ? Kecamatan::where('code', $this->district)->orWhere('name', $this->district)->first()
            : null;
        if ($kecamatan && $this->district !== $kecamatan->code) {
            $this->district = $kecamatan->code;
        }
        $this->desas = $kecamatan
            ? Kelurahan::where('district_code', $kecamatan->code)->orderBy('name')->pluck('name', 'code')->toArray()
            : [];

        if ($this->village) {
            $kelurahan = Kelurahan::where('code', $this->village)->orWhere('name', $this->village)->first();
            if ($kelurahan && $this->village !== $kelurahan->code) {
                $this->village = $kelurahan->code;
            }
        }
    }

    public function updatedProvince($value): void
    {
        $this->city = null;
        $this->district = null;
        $this->village = null;
        $this->kecamatans = [];
        $this->desas = [];

        $provinsi = $value
            ? Provinsi::where('code', $value)->orWhere('name', $value)->first()
            : null;
        $this->kabupatens = $provinsi
            ? Kabupaten::where('province_code', $provinsi->code)->orderBy('name')->pluck('name', 'code')->toArray()
            : [];

        $this->dispatch('wilayah-updated');
    }

    public function updatedCity($value): void
    {
        $this->district = null;
        $this->village = null;
        $this->desas = [];

        $kabupaten = $value
            ? Kabupaten::where('code', $value)->orWhere('name', $value)->first()
            : null;
        $this->kecamatans = $kabupaten
            ? Kecamatan::where('city_code', $kabupaten->code)->orderBy('name')->pluck('name', 'code')->toArray()
            : [];

        $this->dispatch('wilayah-updated');
    }

    public function updatedDistrict($value): void
    {
        $this->village = null;

        $kecamatan = $value
            ? Kecamatan::where('code', $value)->orWhere('name', $value)->first()
            : null;
        $this->desas = $kecamatan
            ? Kelurahan::where('district_code', $kecamatan->code)->orderBy('name')->pluck('name', 'code')->toArray()
            : [];

        $this->dispatch('wilayah-updated');
    }

    public function updatedVillage(): void
    {
        $this->dispatch('wilayah-updated');
    }
}
