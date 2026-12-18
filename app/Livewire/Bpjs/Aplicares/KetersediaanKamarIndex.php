<?php

namespace App\Livewire\Bpjs\Aplicares;

use App\Http\Controllers\AplicaresController;
use App\Models\Kamar;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Ketersediaan Kamar Aplicares')]
class KetersediaanKamarIndex extends Component
{
    public array $kelas = [];
    public array $ruangan = [];

    public string $kodeppk = '';
    public int $start = 1;
    public int $limit = 200;

    public bool $showForm = false;
    public bool $isEdit = false;

    public string $kodekelas = '';
    public string $koderuang = '';
    public string $namaruang = '';
    public int|string $kapasitas = 0;
    public int|string $tersedia = 0;
    public int|string $tersediapria = 0;
    public int|string $tersediawanita = 0;
    public int|string $tersediapriawanita = 0;

    public function mount(): void
    {
        $this->kodeppk = Pengaturan::current()->kodeFaskes();
        $this->loadReferensiKelas();
        $this->loadKetersediaanKamar();
    }

    public function loadReferensiKelas(): void
    {
        $cached = Cache::get('bpjs_aplicares_ref_kelas');
        if (is_array($cached) && !empty($cached['list'])) {
            $this->kelas = $cached['list'];
            return;
        }

        $api = new AplicaresController();
        $res = $api->referensi_kamar();
        $code = data_get($res, 'metadata.code');

        if (in_array($code, [1, 200])) {
            $list = data_get($res, 'response.list', []);
            $this->kelas = json_decode(json_encode($list), true) ?? [];
            Cache::put('bpjs_aplicares_ref_kelas', [
                'list' => $this->kelas,
                'totalitems' => (int) (data_get($res, 'metadata.totalitems') ?? count($this->kelas)),
            ], now()->addMinutes(30));
        } else {
            $this->kelas = [];
            flash(data_get($res, 'metadata.message', 'Gagal memuat referensi kelas.'), 'danger');
        }
    }

    public function loadKetersediaanKamar(): void
    {
        $this->start = max(1, (int) $this->start);
        $this->limit = max(1, (int) $this->limit);

        $api = new AplicaresController();
        $request = new Request([
            'kodeppk' => $this->kodeppk,
            'start' => $this->start,
            'limit' => $this->limit,
        ]);

        $res = $api->ketersediaan_kamar($request, $this->start, $this->limit, $this->kodeppk);
        $code = data_get($res, 'metadata.code');

        if (in_array($code, [1, 200])) {
            $list = data_get($res, 'response.list', []);
            $this->ruangan = json_decode(json_encode($list), true) ?? [];
        } else {
            $this->ruangan = [];
            flash(data_get($res, 'metadata.message', 'Gagal memuat data ketersediaan kamar.'), 'danger');
        }
    }

    public function openCreateForm(): void
    {
        $this->resetForm();
        $this->isEdit = false;
        $this->showForm = true;
    }

    public function openEditForm(int $index): void
    {
        if (!isset($this->ruangan[$index])) {
            return;
        }

        $item = $this->ruangan[$index];
        $this->isEdit = true;
        $this->showForm = true;
        $this->kodekelas = (string) ($item['kodekelas'] ?? '');
        $this->koderuang = (string) ($item['koderuang'] ?? '');
        $this->namaruang = (string) ($item['namaruang'] ?? '');
        $this->kapasitas = (int) ($item['kapasitas'] ?? 0);
        $this->tersedia = (int) ($item['tersedia'] ?? 0);
        $this->tersediapria = (int) ($item['tersediapria'] ?? 0);
        $this->tersediawanita = (int) ($item['tersediawanita'] ?? 0);
        $this->tersediapriawanita = (int) ($item['tersediapriawanita'] ?? 0);
    }

    public function closeForm(): void
    {
        $this->showForm = false;
        $this->resetForm();
    }

    protected function resetForm(): void
    {
        $this->reset([
            'kodekelas',
            'koderuang',
            'namaruang',
            'kapasitas',
            'tersedia',
            'tersediapria',
            'tersediawanita',
            'tersediapriawanita',
        ]);
        $this->kapasitas = 0;
        $this->tersedia = 0;
        $this->tersediapria = 0;
        $this->tersediawanita = 0;
        $this->tersediapriawanita = 0;
    }

    public function saveRuangan(): void
    {
        $this->validate([
            'kodeppk' => 'required|string',
            'kodekelas' => 'required|string',
            'koderuang' => 'required|string',
            'namaruang' => 'required|string',
            'kapasitas' => 'required|numeric|min:0',
            'tersedia' => 'required|numeric|min:0',
            'tersediapria' => 'nullable|numeric|min:0',
            'tersediawanita' => 'nullable|numeric|min:0',
            'tersediapriawanita' => 'nullable|numeric|min:0',
        ]);

        $request = new Request([
            'kodeppk' => $this->kodeppk,
            'kodekelas' => $this->kodekelas,
            'koderuang' => $this->koderuang,
            'namaruang' => $this->namaruang,
            'kapasitas' => (string) $this->kapasitas,
            'tersedia' => (string) $this->tersedia,
            'tersediapria' => (string) ($this->tersediapria ?: 0),
            'tersediawanita' => (string) ($this->tersediawanita ?: 0),
            'tersediapriawanita' => (string) ($this->tersediapriawanita ?: 0),
        ]);

        $api = new AplicaresController();
        $res = $this->isEdit
            ? $api->update_ketersediaan_kamar($request)
            : $api->ruangan_baru($request);

        $code = data_get($res, 'metadata.code');
        $message = data_get($res, 'metadata.message', 'Terjadi kesalahan');

        if (in_array($code, [1, 200])) {
            flash(
                ($this->isEdit ? 'Ketersediaan kamar berhasil diupdate: ' : 'Ruangan baru berhasil ditambahkan: ') . $message,
                'success'
            );
            $this->closeForm();
            $this->loadKetersediaanKamar();
        } else {
            flash($message, 'danger');
        }
    }

    public function hapusRuangan(string $kodekelas, string $koderuang): void
    {
        $api = new AplicaresController();
        $request = new Request([
            'kodeppk' => $this->kodeppk,
            'kodekelas' => $kodekelas,
            'koderuang' => $koderuang,
        ]);

        $res = $api->hapus_ruangan($request);
        $code = data_get($res, 'metadata.code');
        $message = data_get($res, 'metadata.message', 'Terjadi kesalahan');

        if (in_array($code, [1, 200])) {
            flash("Ruangan {$koderuang} ({$kodekelas}) berhasil dihapus dari Aplicares.", 'success');
            $this->loadKetersediaanKamar();
        } else {
            flash($message, 'danger');
        }
    }

    public function update_bed(): void
    {
        $kamars = Kamar::with('beds')->get();
        if ($kamars->isEmpty()) {
            flash('Belum ada data kamar di SIMRS untuk disinkronkan.', 'warning');
            return;
        }

        $api = new AplicaresController();
        $sukses = 0;
        $gagal = 0;
        $lastError = '';

        foreach ($kamars as $kamar) {
            $tersedia = $kamar->beds->where('status', 1)->count();
            $data = [
                'kodekelas' => (string) $kamar->kodekelas,
                'koderuang' => (string) $kamar->koderuang,
                'namaruang' => 'RUANG ' . $kamar->namaruang,
                'kapasitas' => (string) ($kamar->kapasitastotal ?? 0),
                'tersedia' => (string) $tersedia,
                'tersediapria' => (string) ($kamar->kapasitaspria ?? 0),
                'tersediawanita' => (string) ($kamar->kapasitaswanita ?? 0),
                'tersediapriawanita' => (string) ($kamar->kapasitaspriawanita ?? 0),
            ];

            $request = new Request([
                'kodeppk' => $this->kodeppk,
                'data' => $data,
            ]);

            $res = $api->update_ketersediaan_kamar($request);
            $code = data_get($res, 'metadata.code');

            if (in_array($code, [1, 200])) {
                $sukses++;
            } else {
                $gagal++;
                $lastError = data_get($res, 'metadata.message', 'Gagal update');
            }
        }

        if ($gagal === 0) {
            flash("Sinkronisasi berhasil: {$sukses} kamar diupdate ke Aplicares.", 'success');
        } else {
            flash("Sinkronisasi selesai: {$sukses} berhasil, {$gagal} gagal ({$lastError}).", $sukses > 0 ? 'warning' : 'danger');
        }

        $this->loadKetersediaanKamar();
    }

    public function render()
    {
        return view('livewire.bpjs.aplicares.ketersediaan-kamar-index');
    }
}
