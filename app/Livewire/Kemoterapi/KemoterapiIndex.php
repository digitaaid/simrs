<?php

namespace App\Livewire\Kemoterapi;

use App\Http\Controllers\VclaimController;
use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\Layanan;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\ResepKemoterapi;
use App\Models\ResepKemoterapiDetail;
use App\Services\KartuStokService;
use App\Services\SatusehatFarmasiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithPagination;

class KemoterapiIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $tanggalMulai;
    public $tanggalSelesai;
    public $filterStatus = '';

    public $showModal = false;
    public $editingId = null;

    public $kode;
    public $waktu;
    public $norm;
    public $nama;
    public $kunjungan_id;
    public $kodekunjungan;
    public $diagnosa;
    public $diagnosa_icd10;
    public $regimen;
    public $siklus_ke;
    public $berat_badan;
    public $tinggi_badan;
    public $bsa;
    public $premedikasi;
    public $protokol_obat;
    public $instruksi_pemberian;
    public $catatan;
    public $dpjp;
    public $status = '1';
    public array $obatItems = [];
    public array $jumlahObat = [];
    public bool $isStokDipotong = false;

    // Search states (input + searchtable + tombol cari + loading)
    public $searchKunjungan = '';
    public bool $searchingKunjungan = false;
    public array $kunjunganResults = [];

    public bool $searchingPasien = false;
    public array $pasienResults = [];

    public bool $searchingIcd10 = false;
    public array $icd10Results = [];

    public array $searchingObat = [];
    public array $obatResults = [];

    public function mount(): void
    {
        $this->tanggalMulai = now()->startOfMonth()->format('Y-m-d');
        $this->tanggalSelesai = now()->format('Y-m-d');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatedBeratBadan(): void
    {
        $this->recalculateBsa();
    }

    public function updatedTinggiBadan(): void
    {
        $this->recalculateBsa();
    }

    protected function recalculateBsa(): void
    {
        $bsa = ResepKemoterapi::hitungBsa($this->berat_badan, $this->tinggi_badan);
        if ($bsa !== null) {
            $this->bsa = $bsa;
        }
    }

    public function updatedKunjunganId($value): void
    {
        if (! $value) {
            $this->kodekunjungan = null;
            return;
        }

        $kunjungan = Kunjungan::with('dokters')->find($value);
        if (! $kunjungan) {
            return;
        }

        $this->kunjungan_id = (string) $kunjungan->id;
        $this->kodekunjungan = $kunjungan->kode;
        $this->norm = $kunjungan->norm;
        $this->nama = $kunjungan->nama;
        if ($kunjungan->diagnosa1) {
            $this->diagnosa_icd10 = $kunjungan->diagnosa1;
        }
        if ($kunjungan->dokters?->nama) {
            $this->dpjp = $kunjungan->dokters->nama;
        }
    }

    public function cariKunjungan(): void
    {
        $keyword = trim((string) $this->searchKunjungan);
        $this->searchingKunjungan = true;
        $this->kunjunganResults = Kunjungan::with(['units:kode,nama', 'dokters:kode,nama'])
            ->when($keyword !== '', function ($q) use ($keyword): void {
                $like = '%' . $keyword . '%';
                $q->where(function ($sub) use ($like): void {
                    $sub->where('kode', 'like', $like)
                        ->orWhere('norm', 'like', $like)
                        ->orWhere('nama', 'like', $like);
                });
            })
            ->orderByDesc('tgl_masuk')
            ->limit(15)
            ->get()
            ->map(fn ($k) => [
                'id' => $k->id,
                'kode' => $k->kode,
                'norm' => $k->norm,
                'nama' => $k->nama,
                'unit' => $k->units?->nama ?? '-',
                'tgl_masuk' => (string) $k->tgl_masuk,
            ])
            ->all();
    }

    public function pilihKunjungan(array $item): void
    {
        $this->updatedKunjunganId($item['id'] ?? null);
        $this->searchKunjungan = ($item['kode'] ?? '') . ' - ' . ($item['nama'] ?? '') . ' (' . ($item['norm'] ?? '') . ')';
        $this->searchingKunjungan = false;
        $this->kunjunganResults = [];
    }

    public function cariPasienByNorm(): void
    {
        $norm = trim((string) $this->norm);
        if ($norm === '') {
            $this->searchingPasien = false;
            $this->pasienResults = [];
            return;
        }

        $pasiens = Pasien::where('norm', 'like', '%' . $norm . '%')
            ->orWhere('nama', 'like', '%' . $norm . '%')
            ->limit(15)
            ->get(['norm', 'nama', 'tgl_lahir']);

        if ($pasiens->count() === 1 && $pasiens->first()->norm === $norm) {
            $p = $pasiens->first();
            $this->pilihPasien(['norm' => $p->norm, 'nama' => $p->nama]);
            return;
        }

        $this->searchingPasien = true;
        $this->pasienResults = $pasiens->map(fn ($p) => [
            'norm' => $p->norm,
            'nama' => $p->nama,
            'tgl_lahir' => (string) ($p->tgl_lahir ?? '-'),
        ])->all();
    }

    public function pilihPasien(array $item): void
    {
        $this->norm = $item['norm'] ?? '';
        $this->nama = $item['nama'] ?? '';
        $this->searchingPasien = false;
        $this->pasienResults = [];

        $lastKunjungan = Kunjungan::with(['units:kode,nama', 'dokters:kode,nama'])
            ->where('norm', $this->norm)
            ->latest('tgl_masuk')
            ->first();

        if ($lastKunjungan) {
            $this->kunjungan_id = (string) $lastKunjungan->id;
            $this->kodekunjungan = $lastKunjungan->kode;
            $this->searchKunjungan = $lastKunjungan->kode . ' - ' . $lastKunjungan->nama . ' (' . $lastKunjungan->norm . ')';
            if (! $this->diagnosa_icd10 && $lastKunjungan->diagnosa1) {
                $this->diagnosa_icd10 = $lastKunjungan->diagnosa1;
            }
            if (! $this->dpjp && $lastKunjungan->dokters?->nama) {
                $this->dpjp = $lastKunjungan->dokters->nama;
            }
        }
    }

    public function cariIcd10(): void
    {
        $keyword = trim((string) $this->diagnosa_icd10);
        if (mb_strlen($keyword) < 3) {
            $this->icd10Results = [];
            $this->searchingIcd10 = false;
            return;
        }

        $this->searchingIcd10 = true;
        $this->icd10Results = [];

        try {
            $api = new VclaimController();
            $res = $api->ref_diagnosa(new Request(['diagnosa' => $keyword]));
            if (($res->metadata->code ?? null) == 200) {
                foreach (($res->response->diagnosa ?? []) as $value) {
                    $this->icd10Results[] = [
                        'kode' => $value->kode,
                        'nama' => $value->nama,
                    ];
                }
            }
        } catch (\Throwable $th) {
            $this->icd10Results = [];
        }
    }

    public function pilihIcd10(array $item): void
    {
        $this->diagnosa_icd10 = $item['kode'] ?? '';
        if (empty(trim((string) $this->diagnosa))) {
            $this->diagnosa = $item['nama'] ?? '';
        }
        $this->searchingIcd10 = false;
        $this->icd10Results = [];
    }

    public function cariObat(int $index, bool $force = false): void
    {
        $keyword = trim((string) ($this->obatItems[$index]['nama'] ?? ''));
        if (! $force && mb_strlen($keyword) < 3) {
            $this->searchingObat[$index] = false;
            $this->obatResults = [];
            return;
        }

        $this->searchingObat = [];
        $this->searchingObat[$index] = true;

        $this->obatResults = Obat::where('status', 1)
            ->when($keyword !== '', function ($q) use ($keyword): void {
                $like = '%' . $keyword . '%';
                $q->where(function ($sub) use ($like): void {
                    $sub->where('nama', 'like', $like)
                        ->orWhere('kode_kfa', 'like', $like);
                });
            })
            ->orderBy('nama')
            ->limit(20)
            ->get(['id', 'nama', 'satuan', 'stok_aktual', 'harga_jual'])
            ->map(fn ($o) => [
                'id' => $o->id,
                'nama' => $o->nama,
                'satuan' => $o->satuan,
                'stok' => (int) ($o->stok_aktual ?? 0),
                'harga' => number_format((float) ($o->harga_jual ?? 0), 0, ',', '.'),
            ])
            ->all();
    }

    public function pilihObat(array $item, int $index): void
    {
        if (! isset($this->obatItems[$index])) {
            return;
        }
        $this->obatItems[$index]['obat_id'] = (string) ($item['id'] ?? '');
        $this->obatItems[$index]['nama'] = $item['nama'] ?? '';
        $this->searchingObat[$index] = false;
        $this->obatResults = [];
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->kode = ResepKemoterapi::generateKode();
        $this->waktu = now()->format('Y-m-d\TH:i');
        $this->status = '1';
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $resep = ResepKemoterapi::with('details.obat')->findOrFail($id);
        $this->editingId = $resep->id;
        $this->kode = $resep->kode;
        $this->waktu = $resep->waktu ? $resep->waktu->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i');
        $this->norm = $resep->norm;
        $this->nama = $resep->nama;
        $this->kunjungan_id = $resep->kunjungan_id;
        $this->kodekunjungan = $resep->kodekunjungan;
        $this->searchKunjungan = $resep->kodekunjungan
            ? ($resep->kodekunjungan . ' - ' . $resep->nama . ' (' . $resep->norm . ')')
            : '';
        $this->diagnosa = $resep->diagnosa;
        $this->diagnosa_icd10 = $resep->diagnosa_icd10;
        $this->regimen = $resep->regimen;
        $this->siklus_ke = $resep->siklus_ke;
        $this->berat_badan = $resep->berat_badan;
        $this->tinggi_badan = $resep->tinggi_badan;
        $this->bsa = $resep->bsa;
        $this->premedikasi = $resep->premedikasi;
        $this->protokol_obat = $resep->protokol_obat;
        $this->instruksi_pemberian = $resep->instruksi_pemberian;
        $this->catatan = $resep->catatan;
        $this->dpjp = $resep->dpjp;
        $this->status = (string) $resep->status;
        $this->isStokDipotong = $resep->stok_dipotong_at !== null;
        $this->searchingKunjungan = false;
        $this->searchingPasien = false;
        $this->searchingIcd10 = false;
        $this->searchingObat = [];
        $this->jumlahObat = [];
        $this->obatItems = [];
        foreach ($resep->details as $d) {
            $jenis = $d->obat?->jenisobat ?? '';
            if (in_array($jenis, ['Obat Kemoterapi', 'Penunjang Kemoterapi', 'BMHP', 'Alkes'], true)) {
                $this->jumlahObat[$d->obat_id] = (int) $d->jumlah;
            } else {
                $this->obatItems[] = [
                    'obat_id' => (string) $d->obat_id,
                    'nama' => (string) $d->nama,
                    'jumlah' => (int) $d->jumlah,
                    'depo' => $d->depo ?: 'FARMASI UTAMA',
                    'keterangan' => (string) ($d->keterangan ?? ''),
                ];
            }
        }
        $this->showModal = true;
    }

    public function addObatItem(string $keterangan = ''): void
    {
        $this->obatItems[] = [
            'obat_id' => '',
            'nama' => '',
            'jumlah' => 1,
            'depo' => 'FARMASI UTAMA',
            'keterangan' => $keterangan,
        ];
    }

    public function removeObatItem(int $index): void
    {
        unset($this->obatItems[$index]);
        $this->obatItems = array_values($this->obatItems);
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetValidation();
    }

    protected function resetForm(): void
    {
        $this->editingId = null;
        $this->kode = null;
        $this->waktu = null;
        $this->norm = null;
        $this->nama = null;
        $this->kunjungan_id = null;
        $this->kodekunjungan = null;
        $this->diagnosa = null;
        $this->diagnosa_icd10 = null;
        $this->regimen = null;
        $this->siklus_ke = null;
        $this->berat_badan = null;
        $this->tinggi_badan = null;
        $this->bsa = null;
        $this->premedikasi = null;
        $this->protokol_obat = null;
        $this->instruksi_pemberian = null;
        $this->catatan = null;
        $this->dpjp = null;
        $this->status = '1';
        $this->obatItems = [];
        $this->jumlahObat = [];
        $this->isStokDipotong = false;
        $this->searchKunjungan = '';
        $this->searchingKunjungan = false;
        $this->kunjunganResults = [];
        $this->searchingPasien = false;
        $this->pasienResults = [];
        $this->searchingIcd10 = false;
        $this->icd10Results = [];
        $this->searchingObat = [];
        $this->obatResults = [];
        $this->resetValidation();
    }

    protected function authorizeKemoterapiAction(string $actionLabel): bool
    {
        $user = auth()->user();
        if (! $user || ! $user->hasAnyPermission(['kemoterapi', 'farmasi', 'apotek'])) {
            $msg = 'Anda tidak memiliki izin untuk ' . $actionLabel . '.';
            flash($msg, 'danger');
            $this->dispatch('notify', type: 'error', message: $msg);
            return false;
        }

        return true;
    }

    public function save(): void
    {
        if (! $this->authorizeKemoterapiAction('menyimpan resep kemoterapi')) {
            return;
        }

        try {
            $this->validate([
                'waktu' => 'required|date',
                'norm' => 'required|string|max:50',
                'nama' => 'required|string|max:255',
                'regimen' => 'nullable|string|max:255',
                'diagnosa' => 'nullable|string|max:255',
                'diagnosa_icd10' => 'nullable|string|max:255',
                'siklus_ke' => 'nullable|string|max:50',
                'berat_badan' => 'nullable|string|max:50',
                'tinggi_badan' => 'nullable|string|max:50',
                'bsa' => 'nullable|string|max:50',
                'dpjp' => 'nullable|string|max:255',
                'status' => 'required|in:1,2,3,99',
            ]);

            $payload = [
                'waktu' => $this->waktu,
                'norm' => trim((string) $this->norm),
                'nama' => trim((string) $this->nama),
                'kunjungan_id' => $this->kunjungan_id ?: null,
                'kodekunjungan' => $this->kodekunjungan ?: null,
                'diagnosa' => $this->diagnosa,
                'diagnosa_icd10' => $this->diagnosa_icd10,
                'regimen' => $this->regimen,
                'siklus_ke' => $this->siklus_ke,
                'berat_badan' => $this->berat_badan,
                'tinggi_badan' => $this->tinggi_badan,
                'bsa' => $this->bsa ?: ResepKemoterapi::hitungBsa($this->berat_badan, $this->tinggi_badan),
                'premedikasi' => $this->premedikasi,
                'protokol_obat' => $this->protokol_obat,
                'instruksi_pemberian' => $this->instruksi_pemberian,
                'catatan' => $this->catatan,
                'dpjp' => $this->dpjp,
                'status' => $this->status,
                'user' => (string) (auth()->id() ?? '1'),
                'pic' => auth()->user()?->name,
            ];

            DB::transaction(function () use ($payload, &$resep, &$message): void {
                if ($this->editingId) {
                    $resep = ResepKemoterapi::findOrFail($this->editingId);
                    $resep->update($payload);
                    $message = 'Resep kemoterapi ' . $resep->kode . ' berhasil diperbarui.';
                } else {
                    $payload['kode'] = $this->kode ?: ResepKemoterapi::generateKode();
                    $resep = ResepKemoterapi::create($payload);
                    $message = 'Resep kemoterapi ' . $resep->kode . ' berhasil dibuat.';
                }

                $kunjungan = $resep->kunjungan_id ? Kunjungan::find($resep->kunjungan_id) : null;
                $newItems = $this->buildSubmittedObatDetails($kunjungan);

                if (! $resep->stok_dipotong_at) {
                    $resep->details()->delete();
                    $this->createObatDetails($resep, $newItems);
                } else {
                    $oldDetails = $resep->details()->with('obat')->get();
                    if ($this->hasObatDetailsChanged($oldDetails, $newItems)) {
                        $this->restoreStokDanHapusBilling($resep, $oldDetails);
                        $resep->details()->delete();

                        if (count($newItems) > 0) {
                            $this->createObatDetails($resep, $newItems);
                            $resep->load('details.obat');
                            $this->potongStokDanBuatBilling($resep, auth()->user());
                        } else {
                            $resep->update(['stok_dipotong_at' => null]);
                        }
                    }
                }
            });

            $this->showModal = false;
            flash($message, 'success');
            $this->dispatch('notify', type: 'success', message: $message);
        } catch (ValidationException $e) {
            $msg = collect($e->errors())->flatten()->first() ?: 'Periksa kembali input resep kemoterapi.';
            flash($msg, 'danger');
            $this->dispatch('notify', type: 'error', message: $msg);
            throw $e;
        } catch (\Throwable $th) {
            flash('Gagal menyimpan resep kemoterapi: ' . $th->getMessage(), 'danger');
            $this->dispatch('notify', type: 'error', message: 'Gagal menyimpan: ' . $th->getMessage());
        }
    }

    public function syncSatuSehat(int $id): void
    {
        try {
            $resep = ResepKemoterapi::findOrFail($id);
            $result = app(SatusehatFarmasiService::class)->syncResepKemoterapi($resep);

            if ($result['ok']) {
                flash($result['message'], 'success');
                $this->dispatch('notify', type: 'success', message: $result['message']);
            } else {
                flash($result['message'], 'warning');
                $this->dispatch('notify', type: 'warning', message: $result['message']);
            }
        } catch (\Throwable $th) {
            flash('Gagal sinkronisasi SatuSehat: ' . $th->getMessage(), 'danger');
            $this->dispatch('notify', type: 'error', message: 'Gagal sinkronisasi SatuSehat.');
        }
    }

    public function updateStatus(int $id, string $status): void
    {
        if (! $this->authorizeKemoterapiAction('mengubah status resep kemoterapi')) {
            return;
        }

        if (! array_key_exists($status, ResepKemoterapi::STATUS_LABELS)) {
            flash('Status resep kemoterapi tidak valid.', 'danger');
            $this->dispatch('notify', type: 'error', message: 'Status resep kemoterapi tidak valid.');
            return;
        }

        try {
            $resep = ResepKemoterapi::findOrFail($id);
            $resep->update([
                'status' => $status,
                'pic' => auth()->user()?->name,
            ]);
            $msg = 'Status resep kemoterapi ' . $resep->kode . ' diperbarui menjadi ' . $resep->statusLabel() . '.';
            flash($msg, 'success');
            $this->dispatch('notify', type: 'success', message: $msg);
        } catch (\Throwable $th) {
            flash('Gagal mengubah status: ' . $th->getMessage(), 'danger');
            $this->dispatch('notify', type: 'error', message: 'Gagal mengubah status.');
        }
    }

    public function serahkanObat(int $id): void
    {
        if (! $this->authorizeKemoterapiAction('menyerahkan obat kemoterapi')) {
            return;
        }
        $user = auth()->user();

        try {
            $resep = ResepKemoterapi::with('details.obat')->findOrFail($id);

            if ($resep->stok_dipotong_at) {
                flash('Obat kemoterapi ' . $resep->kode . ' sudah pernah diserahkan & dipotong dari stok.', 'warning');
                $this->dispatch('notify', type: 'warning', message: 'Stok resep ini sudah dipotong sebelumnya.');
                return;
            }

            if ($resep->details->isEmpty()) {
                flash('Belum ada item obat pada resep ' . $resep->kode . '. Silakan klik Edit lalu tambahkan item obat terlebih dahulu.', 'warning');
                $this->dispatch('notify', type: 'warning', message: 'Item obat kemoterapi masih kosong.');
                return;
            }

            DB::transaction(function () use ($resep, $user): void {
                $this->potongStokDanBuatBilling($resep, $user);

                $resep->update([
                    'status' => '3',
                    'stok_dipotong_at' => now(),
                    'apoteker' => $user->name,
                    'pic' => $user->name,
                ]);
            });

            $msg = 'Obat kemoterapi ' . $resep->kode . ' berhasil diserahkan, stok farmasi terpotong & masuk billing.';
            flash($msg, 'success');
            $this->dispatch('notify', type: 'success', message: $msg);
        } catch (\Throwable $th) {
            flash('Gagal menyerahkan obat kemoterapi: ' . $th->getMessage(), 'danger');
            $this->dispatch('notify', type: 'error', message: $th->getMessage());
        }
    }

    public function delete(int $id): void
    {
        if (! $this->authorizeKemoterapiAction('menghapus resep kemoterapi')) {
            return;
        }

        try {
            $resep = ResepKemoterapi::with('details.obat')->findOrFail($id);
            $kode = $resep->kode;

            DB::transaction(function () use ($resep, $kode): void {
                if ($resep->stok_dipotong_at) {
                    $this->restoreStokDanHapusBilling($resep, $resep->details, 'Batal/Hapus Resep Kemoterapi ' . $kode);
                }

                $resep->details()->delete();
                $resep->delete();
            });

            flash('Resep kemoterapi ' . $kode . ' berhasil dihapus.', 'success');
            $this->dispatch('notify', type: 'success', message: 'Resep kemoterapi ' . $kode . ' berhasil dihapus.');
        } catch (\Throwable $th) {
            flash('Gagal menghapus resep kemoterapi: ' . $th->getMessage(), 'danger');
            $this->dispatch('notify', type: 'error', message: 'Gagal menghapus resep kemoterapi.');
        }
    }

    /**
     * Susun payload item obat dari input daftar cepat dan obat tambahan.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function buildSubmittedObatDetails(?Kunjungan $kunjungan): array
    {
        $isBpjs = $kunjungan && in_array((string) $kunjungan->jaminan, ['00002', 'BPJS', 'JKN'], true);
        $items = [];
        $savedObatIds = [];

        foreach ($this->jumlahObat as $obatId => $qtyRaw) {
            $obatId = (int) $obatId;
            $qty = (int) $qtyRaw;
            if ($obatId <= 0 || $qty <= 0) {
                continue;
            }
            $obat = Obat::find($obatId);
            if (! $obat) {
                continue;
            }
            $harga = (float) ($isBpjs && $obat->harga_bpjs ? $obat->harga_bpjs : ($obat->harga_jual ?? 0));
            $items[] = [
                'obat_id' => $obat->id,
                'nama' => $obat->nama,
                'satuan' => $obat->satuan,
                'jumlah' => $qty,
                'harga' => $harga,
                'subtotal' => $harga * $qty,
                'depo' => 'FARMASI UTAMA',
                'keterangan' => $obat->jenisobat,
            ];
            $savedObatIds[$obat->id] = true;
        }

        foreach ($this->obatItems as $row) {
            $obatId = (int) ($row['obat_id'] ?? 0);
            $qty = (int) ($row['jumlah'] ?? 0);
            if ($obatId <= 0 || $qty <= 0 || isset($savedObatIds[$obatId])) {
                continue;
            }
            $obat = Obat::find($obatId);
            if (! $obat) {
                continue;
            }
            $harga = (float) ($isBpjs && $obat->harga_bpjs ? $obat->harga_bpjs : ($obat->harga_jual ?? 0));
            $items[] = [
                'obat_id' => $obat->id,
                'nama' => $obat->nama,
                'satuan' => $obat->satuan,
                'jumlah' => $qty,
                'harga' => $harga,
                'subtotal' => $harga * $qty,
                'depo' => ($row['depo'] ?? '') ?: 'FARMASI UTAMA',
                'keterangan' => ($row['keterangan'] ?? '') ?: null,
            ];
        }

        return $items;
    }

    /**
     * Simpan baris detail resep kemoterapi.
     *
     * @param  array<int, array<string, mixed>>  $items
     */
    protected function createObatDetails(ResepKemoterapi $resep, array $items): void
    {
        foreach ($items as $item) {
            ResepKemoterapiDetail::create([
                'resep_kemoterapi_id' => $resep->id,
                'obat_id' => $item['obat_id'],
                'nama' => $item['nama'],
                'satuan' => $item['satuan'],
                'jumlah' => $item['jumlah'],
                'harga' => $item['harga'],
                'subtotal' => $item['subtotal'],
                'depo' => $item['depo'],
                'keterangan' => $item['keterangan'],
            ]);
        }
    }

    /**
     * Cek apakah item obat, jumlah, depo, atau keterangan berubah.
     *
     * @param  \Illuminate\Support\Collection<int, ResepKemoterapiDetail>  $oldDetails
     * @param  array<int, array<string, mixed>>  $newItems
     */
    protected function hasObatDetailsChanged($oldDetails, array $newItems): bool
    {
        $normalize = static function (array $rows): array {
            usort($rows, static fn (array $a, array $b): int => [$a['obat_id'], $a['depo'], $a['jumlah']] <=> [$b['obat_id'], $b['depo'], $b['jumlah']]);

            return $rows;
        };

        $oldNormalized = $normalize($oldDetails->map(static fn (ResepKemoterapiDetail $d): array => [
            'obat_id' => (int) $d->obat_id,
            'jumlah' => (int) $d->jumlah,
            'depo' => (string) ($d->depo ?: 'FARMASI UTAMA'),
            'keterangan' => (string) ($d->keterangan ?? ''),
        ])->all());

        $newNormalized = $normalize(array_map(static fn (array $item): array => [
            'obat_id' => (int) $item['obat_id'],
            'jumlah' => (int) $item['jumlah'],
            'depo' => (string) ($item['depo'] ?: 'FARMASI UTAMA'),
            'keterangan' => (string) ($item['keterangan'] ?? ''),
        ], $newItems));

        return $oldNormalized !== $newNormalized;
    }

    /**
     * Kembalikan stok farmasi dan hapus billing layanan untuk resep kemoterapi.
     *
     * @param  \Illuminate\Support\Collection<int, ResepKemoterapiDetail>  $details
     */
    protected function restoreStokDanHapusBilling(ResepKemoterapi $resep, $details, ?string $keteranganMutasi = null): void
    {
        $kartuStok = app(KartuStokService::class);
        foreach ($details as $detail) {
            $kartuStok->catatMutasi(
                obatId: (int) $detail->obat_id,
                jenisMutasi: 'KOREKSI',
                masuk: (int) $detail->jumlah,
                stokObatId: $detail->stok_obat_id,
                referensiTipe: 'ResepKemoterapi',
                referensiId: $resep->id,
                referensiKode: $resep->kode,
                noBatch: $detail->no_batch,
                tglExpire: $detail->tgl_expire ? $detail->tgl_expire->format('Y-m-d') : null,
                depo: $detail->depo ?: 'FARMASI UTAMA',
                keterangan: $keteranganMutasi ?: ('Koreksi Edit Obat Kemoterapi ' . $resep->kode),
                enforceNonNegative: false,
                adjustBatchSisa: true
            );
        }

        Layanan::whereIn('klasifikasi', ['Obat Kemoterapi', 'BMHP'])
            ->where('keterangan', 'Resep Kemoterapi ' . $resep->kode)
            ->delete();
    }

    /**
     * Potong stok farmasi dan catat billing layanan dari detail resep kemoterapi.
     */
    protected function potongStokDanBuatBilling(ResepKemoterapi $resep, $user): void
    {
        $kartuStok = app(KartuStokService::class);
        $kunjungan = $resep->kunjungan_id ? Kunjungan::find($resep->kunjungan_id) : null;

        foreach ($resep->details as $detail) {
            $ks = $kartuStok->catatMutasi(
                obatId: (int) $detail->obat_id,
                jenisMutasi: 'KELUAR',
                keluar: (int) $detail->jumlah,
                referensiTipe: 'ResepKemoterapi',
                referensiId: $resep->id,
                referensiKode: $resep->kode,
                depo: $detail->depo ?: 'FARMASI UTAMA',
                keterangan: 'Penyerahan Obat Kemoterapi ' . $resep->kode . ' (' . ($resep->regimen ?: '-') . ')',
                enforceNonNegative: true,
                adjustBatchSisa: true
            );

            $detail->update([
                'stok_obat_id' => $ks->stok_obat_id,
                'no_batch' => $ks->no_batch,
                'tgl_expire' => $ks->tgl_expire,
            ]);

            if ($kunjungan) {
                $isBmhp = in_array($detail->obat?->jenisobat, ['BMHP', 'Alkes', 'BHP', 'BMHP Kemoterapi'], true)
                    || stripos((string) $detail->keterangan, 'BMHP') !== false
                    || stripos((string) $detail->keterangan, 'BHP') !== false;

                Layanan::create([
                    'kodekunjungan' => $kunjungan->kode,
                    'kunjungan_id' => $kunjungan->id,
                    'kodebooking' => $kunjungan->kode,
                    'antrian_id' => $kunjungan->id,
                    'tarif_id' => null,
                    'obat_id' => $detail->obat_id,
                    'stok_obat_id' => $ks->stok_obat_id,
                    'depo' => $detail->depo ?: 'FARMASI UTAMA',
                    'nama' => $detail->nama . ' (Kemoterapi ' . $resep->kode . ')',
                    'harga' => (float) $detail->harga,
                    'jumlah' => (int) $detail->jumlah,
                    'diskon' => 0,
                    'subtotal' => (float) $detail->subtotal,
                    'klasifikasi' => $isBmhp ? 'BMHP' : 'Obat Kemoterapi',
                    'jaminan' => $kunjungan->jaminan ?? '00001',
                    'status' => '1',
                    'pelaksana' => $user?->name,
                    'pic' => $user?->name,
                    'user' => (string) ($user?->id ?? '0'),
                    'keterangan' => 'Resep Kemoterapi ' . $resep->kode,
                    'tgl_input' => now(),
                    'waktu_mulai' => now(),
                    'waktu_selesai' => now(),
                ]);
            }
        }
    }

    public function render()
    {
        $query = ResepKemoterapi::query()->latest('waktu');

        if ($this->tanggalMulai) {
            $query->whereDate('waktu', '>=', $this->tanggalMulai);
        }
        if ($this->tanggalSelesai) {
            $query->whereDate('waktu', '<=', $this->tanggalSelesai);
        }
        if ($this->filterStatus !== '') {
            $query->where('status', $this->filterStatus);
        }
        if (trim((string) $this->search) !== '') {
            $term = '%' . trim((string) $this->search) . '%';
            $query->where(function ($q) use ($term): void {
                $q->where('kode', 'like', $term)
                    ->orWhere('norm', 'like', $term)
                    ->orWhere('nama', 'like', $term)
                    ->orWhere('regimen', 'like', $term)
                    ->orWhere('diagnosa', 'like', $term)
                    ->orWhere('dpjp', 'like', $term);
            });
        }

        $reseps = $query->with(['details', 'kunjungan.units:kode,nama'])->paginate(20);
        $dokters = Dokter::orderBy('nama')->pluck('nama');
        $obats = Obat::where('status', 1)
            ->orderBy('nama')
            ->get(['id', 'nama', 'satuan', 'stok_aktual', 'harga_jual', 'jenisobat']);

        $obatkemoterapi = Obat::where('status', 1)
            ->where('jenisobat', 'Obat Kemoterapi')
            ->orderBy('nama')
            ->get(['id', 'nama', 'satuan', 'stok_aktual']);

        $penunjangkemoterapi = Obat::where('status', 1)
            ->where('jenisobat', 'Penunjang Kemoterapi')
            ->orderBy('nama')
            ->get(['id', 'nama', 'satuan', 'stok_aktual']);

        $bmhpKemoterapi = Obat::where('status', 1)
            ->whereIn('jenisobat', ['BMHP', 'Alkes', 'BHP', 'BMHP Kemoterapi'])
            ->orderBy('nama')
            ->get(['id', 'nama', 'satuan', 'stok_aktual']);

        $kunjungans = collect();
        if ($this->showModal) {
            $kunjungans = Kunjungan::with('units:kode,nama')
                ->orderByDesc('tgl_masuk')
                ->limit(150)
                ->get(['id', 'kode', 'norm', 'nama', 'unit', 'tgl_masuk', 'jeniskunjungan']);

            if ($this->kunjungan_id && ! $kunjungans->contains('id', (int) $this->kunjungan_id)) {
                $selectedKunjungan = Kunjungan::with('units:kode,nama')
                    ->find($this->kunjungan_id, ['id', 'kode', 'norm', 'nama', 'unit', 'tgl_masuk', 'jeniskunjungan']);
                if ($selectedKunjungan) {
                    $kunjungans->prepend($selectedKunjungan);
                }
            }
        }

        return view('livewire.kemoterapi.kemoterapi-index', [
            'reseps' => $reseps,
            'dokters' => $dokters,
            'obats' => $obats,
            'obatkemoterapi' => $obatkemoterapi,
            'penunjangkemoterapi' => $penunjangkemoterapi,
            'bmhpKemoterapi' => $bmhpKemoterapi,
            'kunjungans' => $kunjungans,
        ])->title('Pelayanan Kemoterapi');
    }
}
