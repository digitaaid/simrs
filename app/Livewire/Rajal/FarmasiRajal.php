<?php

declare(strict_types=1);

namespace App\Livewire\Rajal;

use App\Http\Controllers\AntrianController;
use App\Services\TerminologiService;
use App\Models\Antrian;
use App\Models\Apoteker;
use App\Models\FrekuensiObat;
use App\Models\Kunjungan;
use App\Models\Layanan;
use App\Models\Obat;
use App\Models\ResepFarmasi;
use App\Models\ResepFarmasiDetail;
use App\Models\ResepKemoterapi;
use App\Models\ResepObat;
use App\Models\ResepObatDetail;
use App\Models\WaktuObat;
use App\Services\KartuStokService;
use App\Services\SatusehatFarmasiService;
use App\Traits\WithActionNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;
use Livewire\WithPagination;

class FarmasiRajal extends Component
{
    use WithActionNotification;
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public $unitType = 'all';
    public $activeTab = 'resep'; // 'resep' | 'kemoterapi' | 'bmhp'
    public $tanggalperiksa;
    public $antrianresep;
    public $lastNotifiedResepId = null;
    public $playAudio = false;
    public $audioMuted = false;

    // Filter, pencarian, sorting, pagination
    public $search = '';
    public $filterStatus = ''; // '', '1', '2', '3'
    public $filterJenisResep = ''; // '', 'Non Racikan', 'Racikan'
    public $filterSatuSehat = ''; // '', 'synced', 'unsynced'
    public $perPage = 15;

    // Modal state
    public $resepEdit;
    public $resepFarmasiEdit;
    public $formEdit = false;
    public bool $formRiwayatResep = false;
    public string $searchRiwayatResep = '';
    public bool $formPreviewResep = false;
    public $resepPreview = null;
    public $formIterasi = false;
    public $searchIterasi = '';
    public bool $formKfaWarning = false;
    public array $unmappedKfaItems = [];
    public array $manualKfaByName = [];
    public $searchingObat = [], $obats = [];
    public $searchingFrekuensi = [], $frekuensis = [];
    public $searchingWaktu = [], $waktus = [];
    public $searchingObatDokter = [], $obatsDokter = [];
    public $searchingFrekuensiDokter = [], $frekuensisDokter = [];
    public $searchingWaktuDokter = [], $waktusDokter = [];

    public $apoteker_id = '';
    public $penerima_obat = '';
    public $catatan_pio = '';
    public $catatan_resep_dokter = '';
    public $pengkajian = [];
    public $skipPotongStok = false;

    public $resepObatDokter = [];
    public $resepObat = [
        [
            'id' => '',
            'nama' => '',
            'frekuensi' => '',
            'waktu' => '',
            'harga' => '',
            'jumlah' => '',
            'jumlah_diminta' => '',
            'status_serah' => ResepFarmasiDetail::STATUS_DIBERIKAN,
            'keterangan' => '',
            'alasan_tidak_diberikan' => '',
            'is_racikan' => false,
            'kelompok_racikan' => '',
            'nama_racikan' => '',
            'bentuk_racikan' => 'Puyer',
            'jumlah_racikan' => '',
        ]
    ];

    public function updatedResepObat($value, $key): void
    {
        if (!str_ends_with((string) $key, '.status_serah')) {
            return;
        }

        $parts = explode('.', (string) $key);
        $index = (int) ($parts[0] ?? -1);
        if (!isset($this->resepObat[$index])) {
            return;
        }

        $row = &$this->resepObat[$index];
        $diminta = (int) ($row['jumlah_diminta'] ?: ($row['jumlah'] ?: 1));
        if (empty($row['jumlah_diminta']) && $diminta > 0) {
            $row['jumlah_diminta'] = $diminta;
        }

        if ($value === ResepFarmasiDetail::STATUS_TEBUS_LUAR) {
            $row['jumlah'] = 0;
        } elseif ($value === ResepFarmasiDetail::STATUS_SEBAGIAN) {
            if ((int) ($row['jumlah'] ?? 0) <= 0) {
                $row['jumlah'] = max(1, $diminta - 1);
            }
        } elseif ((int) ($row['jumlah'] ?? 0) <= 0) {
            $row['jumlah'] = max(1, $diminta);
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingTanggalperiksa(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatingFilterJenisResep(): void
    {
        $this->resetPage();
    }

    public function updatingFilterSatuSehat(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function updatingUnitType(): void
    {
        $this->resetPage();
    }

    public function setActiveTab(string $tab): void
    {
        $this->activeTab = in_array($tab, ['resep', 'kemoterapi', 'bmhp'], true) ? $tab : 'resep';
    }

    public function setQuickStatus(string $status): void
    {
        $this->filterStatus = $this->filterStatus === $status ? '' : $status;
        $this->resetPage();
    }

    public function setQuickSatuSehat(string $status): void
    {
        $this->filterSatuSehat = $this->filterSatuSehat === $status ? '' : $status;
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'filterStatus', 'filterJenisResep', 'filterSatuSehat']);
        if (empty($this->tanggalperiksa)) {
            $this->tanggalperiksa = now()->format('Y-m-d');
        }
        $this->resetPage();
    }

    public function toggleMute(): void
    {
        $this->audioMuted = !$this->audioMuted;
    }

    public function openFormIterasi(): void
    {
        $this->formIterasi = !$this->formIterasi;
        if (!$this->formIterasi) {
            $this->searchIterasi = '';
        }
    }

    /**
     * Proses pengambilan obat iterasi langsung di Farmasi tanpa perlu pemeriksaan dokter ulang.
     */
    public function prosesIterasi(int $resepAsalId)
    {
        try {
            $childKode = null;
            $nextIter = 0;
            $maxIter = 0;
            $namaPasien = '';

            DB::transaction(function () use ($resepAsalId, &$childKode, &$nextIter, &$maxIter, &$namaPasien) {
                $asal = ResepObat::with('resepobatdetails')->lockForUpdate()->findOrFail($resepAsalId);
                $maxIter = (int) ($asal->iterasi ?? 0);
                $terpakai = (int) ($asal->iterasi_terpakai ?? 0);

                if ($maxIter <= 0 || $terpakai >= $maxIter) {
                    throw new \RuntimeException('Kuota iterasi untuk resep ini sudah habis. Pasien wajib kontrol/konsultasi ulang ke dokter.');
                }

                $nextIter = $terpakai + 1;
                $childKode = $asal->kode . '-IT' . $nextIter;
                $namaPasien = (string) $asal->nama;

                $child = ResepObat::create([
                    'parent_resep_id' => $asal->id,
                    'parent_kode_resep' => $asal->kode,
                    'kunjungan_id' => $asal->kunjungan_id,
                    'kodekunjungan' => $asal->kodekunjungan,
                    'antrian_id' => $asal->antrian_id,
                    'kodebooking' => $asal->kodebooking,
                    'counter' => $asal->counter,
                    'norm' => $asal->norm,
                    'nama' => $asal->nama,
                    'tgl_lahir' => $asal->tgl_lahir,
                    'gender' => $asal->gender,
                    'berat_badan' => $asal->berat_badan,
                    'tinggi_badan' => $asal->tinggi_badan,
                    'bsa' => $asal->bsa,
                    'kode' => $childKode,
                    'waktu' => now(),
                    'dokter' => $asal->dokter,
                    'namadokter' => $asal->namadokter,
                    'unit' => $asal->unit,
                    'namaunit' => $asal->namaunit,
                    'user' => (string) auth()->id(),
                    'pic' => auth()->user()?->name ?? 'System',
                    'status' => '2', // Langsung masuk tahap Telaah & Peracikan
                    'jenis_resep' => $asal->jenis_resep ?? 'Non Racikan',
                    'iterasi' => $maxIter,
                    'iterasi_ke' => $nextIter,
                    'iterasi_terpakai' => 0,
                    'catatan_resep' => trim(($asal->catatan_resep ? $asal->catatan_resep . ' | ' : '') . "Iterasi ke-{$nextIter} dari {$maxIter} (Ref: {$asal->kode})"),
                ]);

                foreach ($asal->resepobatdetails as $d) {
                    ResepObatDetail::create([
                        'kunjungan_id' => $d->kunjungan_id,
                        'antrian_id' => $d->antrian_id,
                        'resep_id' => $child->id,
                        'koderesep' => $child->kode,
                        'jaminan' => $d->jaminan,
                        'nama' => $d->nama,
                        'jumlah' => $d->jumlah,
                        'frekuensi' => $d->frekuensi,
                        'waktu' => $d->waktu,
                        'rute_kode' => $d->rute_kode,
                        'dosis_nilai' => $d->dosis_nilai,
                        'dosis_unit' => $d->dosis_unit,
                        'keterangan' => $d->keterangan,
                        'obat_id' => $d->obat_id,
                        'kode_kfa' => $d->kode_kfa,
                        'harga' => $d->harga,
                        'diskon' => $d->diskon,
                        'subtotal' => $d->subtotal,
                        'klasifikasi' => $d->klasifikasi,
                        'is_racikan' => (bool) $d->is_racikan,
                        'kelompok_racikan' => $d->kelompok_racikan,
                        'nama_racikan' => $d->nama_racikan,
                        'bentuk_racikan' => $d->bentuk_racikan,
                        'jumlah_racikan' => $d->jumlah_racikan,
                        'pic' => auth()->user()?->name ?? 'System',
                        'user' => (string) auth()->id(),
                    ]);
                }

                $asal->update(['iterasi_terpakai' => $nextIter]);
            });

            $this->formIterasi = false;
            $this->tanggalperiksa = now()->format('Y-m-d');
            $this->notifySuccess("Resep Iterasi ke-{$nextIter} dari {$maxIter} ({$childKode}) atas nama {$namaPasien} berhasil dibuat. Silakan lanjutkan Telaah & Penyerahan.");

            if ($childKode) {
                $this->edit($childKode);
            }
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal memproses iterasi resep: ' . $e->getMessage());
        }
    }

    public function getPageTitleProperty(): string
    {
        return match ($this->unitType) {
            'all' => 'Penerimaan Resep Obat (Semua Unit)',
            'ranap' => 'Farmasi & Penyerahan Obat Rawat Inap',
            'igd' => 'Farmasi & Penyerahan Obat IGD',
            default => 'Farmasi & Penyerahan Obat Rawat Jalan',
        };
    }

    public function terimaKemoterapi(int $id)
    {
        try {
            $resep = ResepKemoterapi::findOrFail($id);
            $user = auth()->user();

            $resep->update([
                'status' => '2',
                'apoteker' => $user?->name,
                'pic' => $user?->name,
            ]);

            if ($resep->kodekunjungan) {
                $antrian = Antrian::where('kodebooking', $resep->kodekunjungan)->first();
                if ($antrian && (int) ($antrian->taskid ?? 0) < 6) {
                    $antrian->taskid = 6;
                    $antrian->taskid6 = $antrian->taskid6 ?: now();
                    $antrian->user4 = $user?->id;
                    $antrian->save();
                }
            }

            return $this->notifySuccess('Order resep kemoterapi ' . $resep->kode . ' diterima farmasi (Disiapkan).');
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal menerima resep kemoterapi: ' . $e->getMessage());
        }
    }

    public function panggilKemoterapi(int $id)
    {
        try {
            $resep = ResepKemoterapi::findOrFail($id);

            if ($resep->kodekunjungan) {
                $antrian = Antrian::where('kodebooking', $resep->kodekunjungan)->first();
                if ($antrian) {
                    $antrian->taskid = max(7, (int) ($antrian->taskid ?? 7));
                    $antrian->panggil = 0;
                    $antrian->save();
                    return $this->notifySuccess('Panggilan farmasi kemoterapi atas nama pasien ' . $resep->nama . ' dikirim ke display.');
                }
            }

            return $this->notifySuccess('Panggilan penyerahan obat kemoterapi atas nama ' . $resep->nama . ' diproses.');
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal memanggil pasien kemoterapi: ' . $e->getMessage());
        }
    }

    public function serahkanKemoterapi(int $id)
    {
        try {
            $resep = ResepKemoterapi::with('details')->findOrFail($id);

            if ($resep->stok_dipotong_at) {
                return $this->notifyWarning('Obat kemoterapi ' . $resep->kode . ' sudah pernah diserahkan & dipotong dari stok.');
            }
            if ($resep->details->isEmpty()) {
                return $this->notifyWarning('Belum ada item obat pada resep ' . $resep->kode . '. Tambahkan item obat di menu Kemoterapi terlebih dahulu.');
            }

            DB::transaction(function () use ($resep): void {
                $kartuStok = app(KartuStokService::class);
                $kunjungan = $resep->kunjungan_id ? Kunjungan::find($resep->kunjungan_id) : null;
                $user = auth()->user();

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
                            'klasifikasi' => 'Obat Kemoterapi',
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

                $resep->update([
                    'status' => '3',
                    'stok_dipotong_at' => now(),
                    'apoteker' => $user?->name,
                    'pic' => $user?->name,
                ]);

                if ($resep->kodekunjungan) {
                    $antrian = Antrian::where('kodebooking', $resep->kodekunjungan)->first();
                    if ($antrian) {
                        $antrian->taskid = 7;
                        $antrian->taskid6 = $antrian->taskid6 ?: now()->subSeconds(10);
                        $antrian->taskid7 = $antrian->taskid7 ?: now();
                        $antrian->panggil = 0;
                        $antrian->user4 = $user?->id;
                        $antrian->save();
                    }
                }
            });

            return $this->notifySuccess('Obat kemoterapi ' . $resep->kode . ' berhasil diserahkan, stok farmasi terpotong & masuk billing.');
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal menyerahkan obat kemoterapi: ' . $e->getMessage());
        }
    }

    public function syncKemoterapiSatuSehat(int $id)
    {
        try {
            $resep = ResepKemoterapi::findOrFail($id);
            $result = app(SatusehatFarmasiService::class)->syncResepKemoterapi($resep);

            return $result['ok']
                ? $this->notifySuccess($result['message'])
                : $this->notifyWarning($result['message']);
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal sinkronisasi SatuSehat: ' . $e->getMessage());
        }
    }

    public function telaahBmhp(int $id)
    {
        try {
            $layanan = Layanan::where('klasifikasi', 'BMHP')->findOrFail($id);

            if ($layanan->bmhp_ditelaah_at) {
                return $this->notifyWarning('Pemakaian BMHP ini sudah ditelaah & dipotong stoknya.');
            }

            if (empty($layanan->obat_id) || (int) $layanan->jumlah <= 0) {
                return $this->notifyWarning('Item BMHP ini tidak terhubung dengan master Obat.');
            }

            DB::transaction(function () use ($layanan): void {
                $ks = app(KartuStokService::class)->catatMutasi(
                    obatId: (int) $layanan->obat_id,
                    jenisMutasi: 'KELUAR',
                    keluar: (int) $layanan->jumlah,
                    referensiTipe: 'Layanan',
                    referensiId: $layanan->id,
                    referensiKode: $layanan->kodekunjungan,
                    depo: $layanan->depo ?: 'FARMASI UTAMA',
                    keterangan: 'Telaah BMHP Perawat oleh Farmasi (' . ($layanan->kodekunjungan ?: '-') . ')',
                    enforceNonNegative: true,
                    adjustBatchSisa: true
                );

                $layanan->update([
                    'stok_obat_id' => $ks->stok_obat_id,
                    'bmhp_ditelaah_at' => now(),
                    'bmhp_ditelaah_oleh' => auth()->user()?->name ?? 'Farmasi',
                ]);
            });

            return $this->notifySuccess('BMHP ' . $layanan->nama . ' (' . $layanan->jumlah . ') berhasil ditelaah & stok depo dipotong.');
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal telaah BMHP: ' . $e->getMessage());
        }
    }

    public function panggilfarmasi($kode)
    {
        $antrian = Antrian::where('kodebooking', $kode)->first();
        if ($antrian) {
            $antrian->taskid = 7;
            $antrian->panggil = 0;
            $antrian->update();
            return $this->notifySuccess('Panggilan farmasi atas nama pasien ' . $antrian->nama . ' berhasil dikirim ke display.');
        }

        return $this->notifyError('Antrian tidak ditemukan.');
    }

    /**
     * Validasi ketersediaan stok obat secara batch (1 query) agar penyerahan tidak menyebabkan stok minus.
     *
     * @param  array<int, array<string, mixed>>  $items
     */
    protected function validateStockAvailability(array $items, ?ResepFarmasi $existingResep = null): ?string
    {
        $ids = [];
        $names = [];
        foreach ($items as $row) {
            if (($row['status_serah'] ?? ResepFarmasiDetail::STATUS_DIBERIKAN) === ResepFarmasiDetail::STATUS_TEBUS_LUAR) {
                continue;
            }
            $nama = trim((string) ($row['nama'] ?? ''));
            $qty = (int) ($row['jumlah'] ?? 0);
            if ($nama === '' || $qty <= 0) {
                continue;
            }
            if (!empty($row['obat_id'])) {
                $ids[] = (int) $row['obat_id'];
            }
            $names[] = $nama;
        }

        if (empty($ids) && empty($names)) {
            return null;
        }

        $obatsLoaded = Obat::query()
            ->where(function ($q) use ($ids, $names) {
                if (!empty($ids)) {
                    $q->whereIn('id', array_unique($ids));
                }
                if (!empty($names)) {
                    $q->orWhereIn('nama', array_unique($names));
                }
            })
            ->withSum('stoks', 'jumlah_satuan')
            ->withSum('reseps', 'jumlah')
            ->get();

        $byId = $obatsLoaded->keyBy('id');
        $byName = $obatsLoaded->keyBy(fn ($o) => mb_strtolower(trim((string) $o->nama)));

        $requestedByObat = [];
        $namesByObat = [];
        foreach ($items as $row) {
            if (($row['status_serah'] ?? ResepFarmasiDetail::STATUS_DIBERIKAN) === ResepFarmasiDetail::STATUS_TEBUS_LUAR) {
                continue;
            }
            $nama = trim((string) ($row['nama'] ?? ''));
            $qty = (int) ($row['jumlah'] ?? 0);
            if ($nama === '' || $qty <= 0) {
                continue;
            }
            $obat = (!empty($row['obat_id']) ? $byId->get((int) $row['obat_id']) : null)
                ?? $byName->get(mb_strtolower($nama));
            if (!$obat) {
                continue;
            }
            $requestedByObat[$obat->id] = ($requestedByObat[$obat->id] ?? 0) + $qty;
            $namesByObat[$obat->id] = $obat;
        }

        if (empty($requestedByObat)) {
            return null;
        }

        $existingByObat = [];
        if ($existingResep) {
            $existingResep->loadMissing('resepfarmasidetails');
            foreach ($existingResep->resepfarmasidetails as $d) {
                $oid = (int) $d->obat_id;
                if ($oid > 0) {
                    $existingByObat[$oid] = ($existingByObat[$oid] ?? 0) + (int) $d->jumlah;
                }
            }
        }

        $shortages = [];
        foreach ($requestedByObat as $obatId => $qtyNeeded) {
            /** @var Obat $obat */
            $obat = $namesByObat[$obatId];
            $available = (int) $obat->real_stok + ($existingByObat[$obatId] ?? 0);
            if ($qtyNeeded > $available) {
                $shortages[] = "{$obat->nama} (tersedia: {$available}, diminta: {$qtyNeeded})";
            }
        }

        if (!empty($shortages)) {
            return 'Stok obat tidak mencukupi (dicegah agar stok tidak minus): ' . implode('; ', $shortages) . '. Silakan input Stok Masuk atau lakukan Stok Opname terlebih dahulu.';
        }

        return null;
    }

    public function selesai($kode)
    {
        $resepObat = ResepObat::with('resepobatdetails')->where('kode', $kode)->first();
        if (!$resepObat) {
            return $this->notifyError('Data resep tidak ditemukan.');
        }

        $kunjungan = $resepObat->kunjungan ?? Kunjungan::where('kode', $resepObat->kodebooking)->first();
        $resepFarmasi = ResepFarmasi::where('kode', $kode)->first();
        if (!$resepFarmasi && $kunjungan && $resepObat->resepobatdetails->count()) {
            $itemsToCheck = $resepObat->resepobatdetails->map(fn ($d) => [
                'obat_id' => $d->obat_id,
                'nama' => $d->nama,
                'jumlah' => $d->jumlah,
            ])->all();

            if ($stockError = $this->validateStockAvailability($itemsToCheck)) {
                return $this->notifyError($stockError);
            }

            $this->autoCreateResepFarmasiFromDokter($resepObat, $kunjungan);
            $resepFarmasi = ResepFarmasi::where('kode', $kode)->first();
        }

        $now = now();
        $resepObat->status = 3;
        $resepObat->update();

        if ($resepFarmasi) {
            $resepFarmasi->update([
                'status' => '3',
                'waktu_serah' => $resepFarmasi->waktu_serah ?? $now,
                'penerima_obat' => $resepFarmasi->penerima_obat ?: $resepObat->nama,
            ]);
        }

        $antrian = Antrian::where('kodebooking', $resepObat->kodebooking ?: $kode)->first()
            ?? ($resepObat->antrian_id ? Antrian::find($resepObat->antrian_id) : null);
        $task7Sent = false;
        $task7Warning = null;
        if ($antrian) {
            $backfilledT6 = false;
            if (empty($antrian->taskid6)) {
                $t5Ref = !empty($antrian->taskid5) ? Carbon::parse($antrian->taskid5, 'Asia/Jakarta') : null;
                $t6 = $now->copy()->subSeconds(20);
                if ($t5Ref && $t6->lessThanOrEqualTo($t5Ref)) {
                    $t6 = $t5Ref->copy()->addSeconds(10);
                }
                if ($now->lessThanOrEqualTo($t6)) {
                    $now = $t6->copy()->addSeconds(10);
                }
                $antrian->taskid6 = $t6;
                $backfilledT6 = true;
            } elseif ($now->lessThanOrEqualTo(Carbon::parse($antrian->taskid6, 'Asia/Jakarta'))) {
                $now = Carbon::parse($antrian->taskid6, 'Asia/Jakarta')->addSeconds(5);
            }

            $antrian->taskid = 7;
            $antrian->taskid7 = $now;
            $antrian->status = 1;
            $antrian->panggil = 0;
            $antrian->user4 = auth()->user()->id;
            $antrian->keterangan = "Pelayanan telah selesai";
            $antrian->update();

            if ($kunjungan && in_array((int) $kunjungan->jeniskunjungan, [1, 2, 3, 4], true)) {
                $kunjunganData = [
                    'status' => 2,
                    'tgl_pulang' => $kunjungan->tgl_pulang ?? $now,
                ];
                if (Schema::hasColumn('kunjungans', 'status_pulang')) {
                    $kunjunganData['status_pulang'] = $kunjungan->status_pulang ?? '1';
                }
                $kunjungan->update($kunjunganData);
            }

            if ($antrian->bridgingantrian) {
                try {
                    $api = new AntrianController();
                    if ($backfilledT6) {
                        $jenisResepBpjs = $antrian->jenisresep ?: (($resepObat->jenis_resep ?? '') === 'Racikan' ? 'Racikan' : 'Non racikan');
                        $api->tambah_antrean_farmasi(new Request([
                            'kodebooking' => $antrian->kodebooking,
                            'jenisresep' => $jenisResepBpjs,
                            'nomorantrean' => $antrian->angkaantrean ?: 1,
                            'keterangan' => 'Resep diterima farmasi',
                        ]));
                        $api->update_antrean(new Request([
                            'kodebooking' => $antrian->kodebooking,
                            'waktu' => $antrian->taskid6,
                            'taskid' => 6,
                        ]));
                    }

                    $request = new Request([
                        'kodebooking' => $antrian->kodebooking,
                        'waktu' => $now,
                        'taskid' => 7,
                    ]);
                    $res = $api->update_antrean($request);

                    if (($res->metadata->code ?? 500) == 200 || ($res->metadata->message ?? '') == "TaskId=7 sudah ada") {
                        $task7Sent = true;
                    } else {
                        $task7Warning = $res->metadata->message ?? 'Gagal mengirim TaskId 7';
                    }
                } catch (\Throwable $e) {
                    $task7Warning = $e->getMessage();
                }
            }
        }

        if ($task7Warning) {
            return $this->notifyWarning(
                'Penyerahan obat atas nama pasien ' . $resepObat->nama . ' telah selesai (pelayanan tetap berjalan), namun BPJS TaskId 7 bermasalah: ' . $task7Warning
            );
        }

        return $this->notifySuccess(
            'Penyerahan obat atas nama pasien ' . $resepObat->nama . ' telah selesai'
            . ($task7Sent ? ' dan TaskId 7 BPJS telah dikirim.' : '.')
        );
    }

    public function syncSatuSehat($kode)
    {
        $resepFarmasi = ResepFarmasi::where('kode', $kode)->first();
        if (!$resepFarmasi) {
            return $this->notifyWarning('Simpan verifikasi & telaah resep farmasi terlebih dahulu sebelum kirim ke SatuSehat.');
        }

        $service = app(SatusehatFarmasiService::class);
        $result = $service->syncResepFarmasi($resepFarmasi);
        if ($result['ok']) {
            return $this->notifySuccess($result['message']);
        }

        return $this->notifyError($result['message']);
    }

    protected function autoCreateResepFarmasiFromDokter(ResepObat $resepObat, Kunjungan $kunjungan): void
    {
        DB::transaction(function () use ($resepObat, $kunjungan) {
            $service = app(SatusehatFarmasiService::class);
            $kartuStok = app(KartuStokService::class);
            $apoteker = Apoteker::where('status', 1)->first();

            $antrianId = $kunjungan->antrian?->id ?? $resepObat->antrian_id ?? $kunjungan->id;

            $resep = ResepFarmasi::updateOrCreate([
                'kode' => $resepObat->kode,
            ], [
                'antrian_id' => $antrianId,
                'kunjungan_id' => $kunjungan->id,
                'kodebooking' => $kunjungan->kode,
                'kodekunjungan' => $kunjungan->kode,
                'counter' => $kunjungan->counter,
                'norm' => $kunjungan->norm,
                'nama' => $kunjungan->nama,
                'gender' => $kunjungan->gender,
                'tgl_lahir' => $kunjungan->tgl_lahir,
                'waktu' => $resepObat->waktu ?? now(),
                'waktu_terima' => now(),
                'dokter' => $kunjungan->dokter,
                'namadokter' => $kunjungan->dokters?->nama ?? $resepObat->namadokter,
                'unit' => $kunjungan->unit,
                'namaunit' => $kunjungan->units?->nama ?? $resepObat->namaunit,
                'user' => auth()->user()->id,
                'pic' => auth()->user()->name,
                'apoteker_id' => $apoteker?->id,
                'nama_apoteker' => $apoteker?->nama ?? auth()->user()->name,
                'id_practitioner_apoteker' => $apoteker?->idpractitioner,
                'status' => '2',
                'jenis_resep' => $resepObat->jenis_resep ?? 'Non Racikan',
                'iterasi' => (int) ($resepObat->iterasi ?? 0),
                'iterasi_ke' => (int) ($resepObat->iterasi_ke ?? 0),
                'parent_kode_resep' => $resepObat->parent_kode_resep,
                'pengkajian_resep' => SatusehatFarmasiService::defaultPengkajianResep(),
            ]);

            $ids = $resepObat->resepobatdetails->pluck('obat_id')->filter()->unique()->all();
            $names = $resepObat->resepobatdetails->pluck('nama')->filter()->unique()->all();
            $obatsLoaded = Obat::whereIn('id', $ids)->orWhereIn('nama', $names)->get();
            $byId = $obatsLoaded->keyBy('id');
            $byName = $obatsLoaded->keyBy(fn ($o) => mb_strtolower(trim((string) $o->nama)));

            $newQtyByObat = [];
            $metaByObat = [];

            foreach ($resepObat->resepobatdetails as $d) {
                $obat = ($d->obat_id ? $byId->get((int) $d->obat_id) : null)
                    ?? $byName->get(mb_strtolower(trim((string) $d->nama)));
                $batch = $obat ? $service->resolveFefoBatch((int) $obat->id) : null;
                $harga = (float) ($d->harga ?: $obat?->harga_jual ?: 0);

                ResepFarmasiDetail::create([
                    'resep_id' => $resep->id,
                    'koderesep' => $resep->kode,
                    'kunjungan_id' => $kunjungan->id,
                    'antrian_id' => $antrianId,
                    'nama' => $d->nama,
                    'jaminan' => $kunjungan->jaminan,
                    'jumlah' => (int) $d->jumlah,
                    'status_serah' => ResepFarmasiDetail::STATUS_DIBERIKAN,
                    'jumlah_diminta' => (int) $d->jumlah,
                    'frekuensi' => $d->frekuensi,
                    'waktu' => $d->waktu,
                    'rute_kode' => $d->rute_kode ?: $obat?->rute_kode,
                    'dosis_nilai' => $d->dosis_nilai ?: $obat?->dosis_numerator_nilai,
                    'dosis_unit' => $d->dosis_unit ?: $obat?->satuan,
                    'keterangan' => $d->keterangan,
                    'obat_id' => $obat?->id ?? 0,
                    'stok_obat_id' => $batch?->id,
                    'no_batch' => $batch?->no_batch ?: $batch?->kode,
                    'tgl_expire' => $batch?->tgl_expire,
                    'kode_kfa' => $d->kode_kfa ?: $obat?->kode_kfa,
                    'harga' => $harga,
                    'subtotal' => $harga * (int) $d->jumlah,
                    'klasifikasi' => $obat?->jenisobat ?? 'Obat',
                    'is_racikan' => (bool) $d->is_racikan,
                    'kelompok_racikan' => $d->kelompok_racikan,
                    'nama_racikan' => $d->nama_racikan,
                    'bentuk_racikan' => $d->bentuk_racikan,
                    'jumlah_racikan' => $d->jumlah_racikan,
                ]);

                if ($obat) {
                    $newQtyByObat[$obat->id] = ($newQtyByObat[$obat->id] ?? 0) + (int) $d->jumlah;
                    $metaByObat[$obat->id] = [
                        'stok_obat_id' => $batch?->id,
                        'no_batch' => $batch?->no_batch ?: $batch?->kode,
                        'tgl_expire' => $batch?->tgl_expire ? (string) $batch->tgl_expire : null,
                    ];
                }
            }

            // Atomik update Kartu Stok + obats.stok_aktual dengan lockForUpdate
            $kartuStok->syncDispensingDelta(
                oldQtyByObat: [],
                newQtyByObat: $newQtyByObat,
                referensiTipe: 'ResepFarmasi',
                referensiId: $resep->id,
                referensiKode: $resep->kode,
                keterangan: 'Dispensing Resep ' . $resep->kode . ' (' . $resep->nama . ')',
                metaByObat: $metaByObat
            );
        });
    }

    public function simpan()
    {
        $this->validateWithNotify([
            'resepObatDokter.*.nama' => 'required',
            'resepObatDokter.*.jumlah' => 'required|numeric|min:1',
            'resepObat.*.nama' => 'required',
            'resepObat.*.jumlah' => 'required|numeric|min:0',
            'resepObat.*.harga' => 'required|numeric|min:0',
            'resepObat.*.status_serah' => 'nullable|in:diberikan,sebagian,tebus_luar,substitusi',
        ]);

        foreach ($this->resepObat as $idx => $row) {
            $st = $row['status_serah'] ?? ResepFarmasiDetail::STATUS_DIBERIKAN;
            $qty = (int) ($row['jumlah'] ?? 0);
            if ($st !== ResepFarmasiDetail::STATUS_TEBUS_LUAR && $qty < 1) {
                return $this->notifyError(
                    'Jumlah obat "' . ($row['nama'] ?? ('baris #' . ($idx + 1))) . '" minimal 1, atau ubah Status Serah menjadi "Tebus Luar (ne det)".'
                );
            }
        }

        $unmappedItems = $this->collectUnmappedKfaItems();
        if (!empty($unmappedItems)) {
            $this->unmappedKfaItems = $unmappedItems;
            $this->formKfaWarning = true;
            $this->notifyWarning(
                'Terdapat ' . count($unmappedItems) . ' item obat yang belum dimapping kode KFA. Silakan lengkapi kode KFA terlebih dahulu.'
            );
            return;
        }

        try {
            $kunjungan = $this->resepEdit->kunjungan ?? Kunjungan::where('kode', $this->resepEdit->kodebooking)->firstOrFail();

            $existingCheck = ResepFarmasi::with('resepfarmasidetails')->where('kode', $this->resepEdit->kode)->first();
            $shouldSkipStokPre = (bool) $this->skipPotongStok;
            if (!$shouldSkipStokPre && count($this->resepObat)) {
                if ($stockError = $this->validateStockAvailability($this->resepObat, $existingCheck)) {
                    return $this->notifyError($stockError);
                }
            }

            $resep = DB::transaction(function () use ($kunjungan) {
                $this->persistResepDokter();

                $existingResep = ResepFarmasi::with('resepfarmasidetails')->where('kode', $this->resepEdit->kode)->first();
                $oldQtyByObat = [];
                if ($existingResep) {
                    foreach ($existingResep->resepfarmasidetails as $d) {
                        $oid = (int) $d->obat_id;
                        if ($oid > 0) {
                            $oldQtyByObat[$oid] = ($oldQtyByObat[$oid] ?? 0) + (int) $d->jumlah;
                        }
                    }
                }

                $service = app(SatusehatFarmasiService::class);
                $kartuStok = app(KartuStokService::class);
                $apoteker = $this->apoteker_id ? Apoteker::find($this->apoteker_id) : Apoteker::where('status', 1)->first();

                $hasRacikan = collect($this->resepObat)->contains(fn ($r) => !empty($r['is_racikan']));
                $jenisResep = $hasRacikan ? 'Racikan' : 'Non Racikan';
                $antrianId = $kunjungan->antrian?->id ?? $this->resepEdit->antrian_id ?? $kunjungan->id;

                $resep = ResepFarmasi::updateOrCreate([
                    'kode' => $this->resepEdit->kode,
                ], [
                    'antrian_id' => $antrianId,
                    'kunjungan_id' => $kunjungan->id,
                    'kodebooking' => $kunjungan->kode,
                    'kodekunjungan' => $kunjungan->kode,
                    'counter' => $kunjungan->counter,
                    'norm' => $kunjungan->norm,
                    'nama' => $kunjungan->nama,
                    'gender' => $kunjungan->gender,
                    'tgl_lahir' => $kunjungan->tgl_lahir,
                    'berat_badan' => $this->resepEdit->berat_badan,
                    'tinggi_badan' => $this->resepEdit->tinggi_badan,
                    'bsa' => $this->resepEdit->bsa,
                    'dokter' => $kunjungan->dokter,
                    'namadokter' => $kunjungan->dokters?->nama ?? $this->resepEdit->namadokter,
                    'unit' => $kunjungan->unit,
                    'namaunit' => $kunjungan->units?->nama ?? $this->resepEdit->namaunit,
                    'waktu' => $this->resepEdit->waktu ?? now(),
                    'waktu_terima' => $this->resepFarmasiEdit?->waktu_terima ?? now(),
                    'user' => auth()->user()->id,
                    'pic' => auth()->user()->name,
                    'apoteker_id' => $apoteker?->id,
                    'nama_apoteker' => $apoteker?->nama ?? auth()->user()->name,
                    'id_practitioner_apoteker' => $apoteker?->idpractitioner,
                    'penerima_obat' => $this->penerima_obat ?: $kunjungan->nama,
                    'catatan_pio' => $this->catatan_pio,
                    'pengkajian_resep' => $this->pengkajian,
                    'jenis_resep' => $jenisResep,
                    'iterasi' => (int) ($this->resepEdit->iterasi ?? 0),
                    'iterasi_ke' => (int) ($this->resepEdit->iterasi_ke ?? 0),
                    'parent_kode_resep' => $this->resepEdit->parent_kode_resep,
                    'status' => (string) ($this->resepEdit->status ?: 2),
                ]);

                $resepObatIds = collect($this->resepObat)->pluck('id')->filter()->toArray();
                $resep->resepfarmasidetails()->whereNotIn('id', $resepObatIds)->delete();

                $newQtyByObat = [];
                $metaByObat = [];

                if (count($this->resepObat)) {
                    $obatNames = collect($this->resepObat)->pluck('nama')->filter()->unique()->all();
                    $obatsMap = Obat::whereIn('nama', $obatNames)->get()->keyBy(fn ($o) => mb_strtolower(trim((string) $o->nama)));

                    foreach ($this->resepObat as $key => $value) {
                        $statusSerah = $this->resepObat[$key]['status_serah'] ?? ResepFarmasiDetail::STATUS_DIBERIKAN;
                        $isTebusLuar = $statusSerah === ResepFarmasiDetail::STATUS_TEBUS_LUAR;
                        $qtyDispensed = $isTebusLuar ? 0 : max(0, (int) $this->resepObat[$key]['jumlah']);
                        $qtyDimintaRaw = (int) ($this->resepObat[$key]['jumlah_diminta'] ?? 0);
                        $qtyDiminta = $qtyDimintaRaw > 0 ? $qtyDimintaRaw : max(1, $qtyDispensed);
                        if ($statusSerah === ResepFarmasiDetail::STATUS_SEBAGIAN && $qtyDiminta < $qtyDispensed) {
                            $qtyDiminta = $qtyDispensed;
                        }

                        $obat = $obatsMap->get(mb_strtolower(trim((string) $this->resepObat[$key]['nama'])));
                        $batch = ($obat && !$isTebusLuar && $qtyDispensed > 0) ? $service->resolveFefoBatch((int) $obat->id) : null;
                        $isRacik = !empty($this->resepObat[$key]['is_racikan']);
                        $hargaSatuan = (float) $this->resepObat[$key]['harga'];

                        ResepFarmasiDetail::updateOrCreate([
                            'id' => $this->resepObat[$key]['id'] ?: null,
                            'resep_id' => $resep->id,
                            'koderesep' => $resep->kode,
                        ], [
                            'kunjungan_id' => $kunjungan->id,
                            'antrian_id' => $antrianId,
                            'nama' => $this->resepObat[$key]['nama'],
                            'jaminan' => $kunjungan->jaminan,
                            'jumlah' => $qtyDispensed,
                            'status_serah' => $statusSerah,
                            'jumlah_diminta' => $qtyDiminta,
                            'frekuensi' => $this->resepObat[$key]['frekuensi'] ?? null,
                            'waktu' => $this->resepObat[$key]['waktu'] ?? null,
                            'rute_kode' => $obat?->rute_kode,
                            'dosis_nilai' => $obat?->dosis_numerator_nilai,
                            'dosis_unit' => $obat?->satuan ?: $obat?->dosis_numerator_satuan,
                            'keterangan' => $this->resepObat[$key]['keterangan'] ?? null,
                            'alasan_tidak_diberikan' => $this->resepObat[$key]['alasan_tidak_diberikan'] ?? null,
                            'obat_id' => $obat->id ?? 0,
                            'stok_obat_id' => $batch?->id,
                            'no_batch' => $batch?->no_batch ?: $batch?->kode,
                            'tgl_expire' => $batch?->tgl_expire,
                            'kode_kfa' => $obat?->kode_kfa ?: ($this->manualKfaByName[mb_strtolower(trim((string) $this->resepObat[$key]['nama']))] ?? null),
                            'harga' => $hargaSatuan,
                            'subtotal' => $isTebusLuar ? 0 : ($hargaSatuan * $qtyDispensed),
                            'klasifikasi' => $obat->jenisobat ?? 'Obat',
                            'is_racikan' => $isRacik,
                            'kelompok_racikan' => $isRacik ? ($this->resepObat[$key]['kelompok_racikan'] ?? 'R1') : null,
                            'nama_racikan' => $isRacik ? ($this->resepObat[$key]['nama_racikan'] ?? 'Racikan 1') : null,
                            'bentuk_racikan' => $isRacik ? ($this->resepObat[$key]['bentuk_racikan'] ?? 'Puyer') : null,
                            'jumlah_racikan' => $isRacik ? (int) ($this->resepObat[$key]['jumlah_racikan'] ?? 10) : null,
                        ]);

                        if ($obat && !$isTebusLuar && $qtyDispensed > 0) {
                            $newQtyByObat[$obat->id] = ($newQtyByObat[$obat->id] ?? 0) + $qtyDispensed;
                            $metaByObat[$obat->id] = [
                                'stok_obat_id' => $batch?->id,
                                'no_batch' => $batch?->no_batch ?: $batch?->kode,
                                'tgl_expire' => $batch?->tgl_expire ? (string) $batch->tgl_expire : null,
                            ];
                        }

                        if (!empty($this->resepObat[$key]['frekuensi'])) {
                            FrekuensiObat::firstOrCreate([
                                'nama' => $this->resepObat[$key]['frekuensi'],
                            ]);
                        }
                        if (!empty($this->resepObat[$key]['waktu'])) {
                            WaktuObat::firstOrCreate([
                                'nama' => $this->resepObat[$key]['waktu'],
                            ]);
                        }
                    }
                } else {
                    $resep->resepfarmasidetails()->delete();
                }

                $shouldSkipStok = (bool) $this->skipPotongStok;

                if (! $shouldSkipStok) {
                    // Atomik update Kartu Stok + obats.stok_aktual dengan lockForUpdate
                    $kartuStok->syncDispensingDelta(
                        oldQtyByObat: $oldQtyByObat,
                        newQtyByObat: $newQtyByObat,
                        referensiTipe: 'ResepFarmasi',
                        referensiId: $resep->id,
                        referensiKode: $resep->kode,
                        keterangan: 'Dispensing Resep ' . $resep->kode . ' (' . $resep->nama . ')',
                        metaByObat: $metaByObat
                    );
                }

                return $resep;
            });

            $this->resepFarmasiEdit = $resep;
            $isArsipMode = (bool) $this->skipPotongStok;
            $this->notifySuccess(
                'Verifikasi resep & telaah farmasi atas nama pasien ' . $kunjungan->nama . ' berhasil disimpan'
                . ($isArsipMode ? ' (mode koreksi arsip tanpa potong stok).' : ' (Kartu Stok diperbarui).')
            );
            $this->openForm();
            if (!empty($resep->kode)) {
                $this->openModalResep((string) $resep->kode);
            }
        } catch (\Throwable $e) {
            $this->notifyError('Gagal menyimpan resep farmasi: ' . $e->getMessage());
        }
    }

    /**
     * Kumpulkan daftar item obat pada resep yang belum memiliki mapping kode KFA.
     */
    protected function collectUnmappedKfaItems(): array
    {
        $obatNames = collect($this->resepObat)
            ->pluck('nama')
            ->map(fn ($n) => trim((string) $n))
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($obatNames)) {
            return [];
        }

        $obatsMap = Obat::whereIn('nama', $obatNames)
            ->get()
            ->keyBy(fn ($o) => mb_strtolower(trim((string) $o->nama)));

        $unmapped = [];
        $seen = [];

        foreach ($this->resepObat as $row) {
            $nama = trim((string) ($row['nama'] ?? ''));
            if ($nama === '') {
                continue;
            }

            $keyLower = mb_strtolower($nama);
            $obat = $obatsMap->get($keyLower);
            $dedupeKey = $obat ? ('id_' . $obat->id) : ('name_' . $keyLower);

            if (isset($seen[$dedupeKey])) {
                continue;
            }

            $kodeKfa = $obat
                ? trim((string) ($obat->kode_kfa ?? ''))
                : trim((string) ($this->manualKfaByName[$keyLower] ?? ''));

            if ($kodeKfa === '') {
                $seen[$dedupeKey] = true;
                $namaObat = $obat?->nama ?? $nama;
                $unmapped[] = [
                    'obat_id' => $obat?->id,
                    'nama_obat' => $namaObat,
                    'satuan' => $obat?->satuan ?? '',
                    'kode_kfa' => '',
                    'nama_kfa' => '',
                    'bentuk_sediaan_kode' => '',
                    'bentuk_sediaan_nama' => '',
                    'search_results' => [],
                    'search_error' => null,
                ];
            }
        }

        return $unmapped;
    }

    protected function resetKfaWarningState(): void
    {
        $this->formKfaWarning = false;
        $this->unmappedKfaItems = [];
    }

    public function tutupModalKfaWarning(): void
    {
        $this->resetKfaWarningState();
    }

    public function updatedUnmappedKfaItems($value, $key): void
    {
        $parts = explode('.', (string) $key);
        $index = (int) ($parts[0] ?? -1);
        if (!isset($this->unmappedKfaItems[$index])) {
            return;
        }

        if (str_ends_with((string) $key, '.kode_kfa')) {
            $this->unmappedKfaItems[$index]['kode_kfa'] = trim((string) $value);
            return;
        }

        if (!str_ends_with((string) $key, '.nama_kfa')) {
            return;
        }

        $query = trim((string) $value);
        if (mb_strlen($query) >= 3) {
            $this->cariKfaItem($index);
        } else {
            $this->unmappedKfaItems[$index]['search_results'] = [];
            $this->unmappedKfaItems[$index]['search_error'] = null;
        }
    }

    public function cariKfaItem(int $index): void
    {
        if (!isset($this->unmappedKfaItems[$index])) {
            return;
        }

        $this->unmappedKfaItems[$index]['search_error'] = null;
        $this->unmappedKfaItems[$index]['search_results'] = [];

        $query = trim((string) ($this->unmappedKfaItems[$index]['nama_kfa'] ?? ''));
        if (mb_strlen($query) < 3) {
            $this->unmappedKfaItems[$index]['search_error'] = 'Masukkan minimal 3 huruf pada Nama KFA untuk mencari kode KFA.';
            return;
        }

        try {
            $service = app(TerminologiService::class);
            $res = $service->search('kfa', [
                'q' => $query,
                'source' => 'all',
                'product_type' => 'farmasi',
                'page' => 1,
                'size' => 20,
            ]);

            if (!($res['ok'] ?? false)) {
                $this->unmappedKfaItems[$index]['search_error'] = $res['message'] ?? 'Gagal mengambil data produk KFA dari API Terminologi.';
                return;
            }

            $results = $service->extractItems($res['data']);
            if (empty($results)) {
                $this->unmappedKfaItems[$index]['search_error'] = 'Tidak ditemukan produk obat KFA yang sesuai.';
                return;
            }

            $this->unmappedKfaItems[$index]['search_results'] = array_values(array_map(function ($row) {
                $row = is_array($row) ? $row : (array) $row;
                $bahanAktif = is_array($row['bahan_aktif'] ?? null)
                    ? implode(', ', array_filter($row['bahan_aktif']))
                    : ($row['active_ingredients'] ?? $row['bahan_aktif'] ?? null);
                $bentukSediaan = $row['dosage_form_name'] ?? $row['bentuk_sediaan'] ?? null;
                $subParts = array_filter([
                    $bahanAktif,
                    $bentukSediaan,
                    $row['manufacturer'] ?? null,
                ]);
                $score = isset($row['score'])
                    ? number_format((float) $row['score'] * 100, 2, ',', '.') . '%'
                    : (string) ($row['product_type'] ?? 'KFA');

                return [
                    'code' => (string) ($row['kfa_code'] ?? $row['code'] ?? $row['kode_kfa'] ?? ''),
                    'term' => (string) ($row['name'] ?? $row['display_name'] ?? $row['display'] ?? ''),
                    'term_id' => implode(' • ', $subParts),
                    'tag' => $score,
                    'dosage_form_code' => (string) ($row['dosage_form_code'] ?? ''),
                    'dosage_form_name' => (string) ($row['dosage_form_name'] ?? $row['bentuk_sediaan'] ?? ''),
                ];
            }, $results));
        } catch (\Throwable $e) {
            $this->unmappedKfaItems[$index]['search_error'] = 'Gagal mencari produk KFA: ' . $e->getMessage();
        }
    }

    public function pilihKfaModal(int $index, string $code, string $name, string $dosageFormCode = '', string $dosageFormName = ''): void
    {
        if (!isset($this->unmappedKfaItems[$index])) {
            return;
        }

        $this->unmappedKfaItems[$index]['kode_kfa'] = $code;
        $this->unmappedKfaItems[$index]['nama_kfa'] = $name;
        $this->unmappedKfaItems[$index]['bentuk_sediaan_kode'] = $dosageFormCode;
        $this->unmappedKfaItems[$index]['bentuk_sediaan_nama'] = $dosageFormName;
        $this->unmappedKfaItems[$index]['search_results'] = [];
        $this->unmappedKfaItems[$index]['search_error'] = null;
    }

    public function hapusKfaModalItem(int $index): void
    {
        if (!isset($this->unmappedKfaItems[$index])) {
            return;
        }

        $this->unmappedKfaItems[$index]['kode_kfa'] = '';
        $this->unmappedKfaItems[$index]['nama_kfa'] = '';
        $this->unmappedKfaItems[$index]['bentuk_sediaan_kode'] = '';
        $this->unmappedKfaItems[$index]['bentuk_sediaan_nama'] = '';
        $this->unmappedKfaItems[$index]['search_results'] = [];
        $this->unmappedKfaItems[$index]['search_error'] = null;
    }

    public function simpanMappingKfaDanLanjutkan()
    {
        $this->validateWithNotify([
            'unmappedKfaItems.*.kode_kfa' => 'required|string|max:100',
            'unmappedKfaItems.*.nama_kfa' => 'nullable|string|max:255',
        ], [
            'unmappedKfaItems.*.kode_kfa.required' => 'Semua item obat wajib diisi Kode KFA sebelum melanjutkan.',
        ]);

        try {
            DB::transaction(function () {
                foreach ($this->unmappedKfaItems as $item) {
                    $kodeKfa = trim((string) ($item['kode_kfa'] ?? ''));
                    $namaKfa = trim((string) ($item['nama_kfa'] ?? ''));
                    $obatId = $item['obat_id'] ?? null;

                    if ($obatId) {
                        $obat = Obat::find($obatId);
                        if ($obat) {
                            $obat->kode_kfa = $kodeKfa;
                            if ($namaKfa !== '') {
                                $obat->nama_kfa = $namaKfa;
                            }
                            if (blank($obat->bentuk_sediaan_kode) && !empty($item['bentuk_sediaan_kode'])) {
                                $obat->bentuk_sediaan_kode = trim((string) $item['bentuk_sediaan_kode']);
                            }
                            if (blank($obat->bentuk_sediaan_nama) && !empty($item['bentuk_sediaan_nama'])) {
                                $obat->bentuk_sediaan_nama = trim((string) $item['bentuk_sediaan_nama']);
                            }
                            $obat->pic = auth()->user()?->name ?? $obat->pic;
                            $obat->save();
                        }
                    } else {
                        $namaObat = mb_strtolower(trim((string) ($item['nama_obat'] ?? '')));
                        if ($namaObat !== '') {
                            $this->manualKfaByName[$namaObat] = $kodeKfa;
                        }
                    }
                }
            });

            $this->resetKfaWarningState();
            $this->notifySuccess('Mapping kode KFA obat berhasil disimpan. Melanjutkan penyimpanan verifikasi & telaah resep...');

            return $this->simpan();
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal menyimpan mapping kode KFA: ' . $e->getMessage());
        }
    }

    public function pilihWaktu($item)
    {
        $index = array_search(true, $this->searchingWaktu, true);
        if ($index !== false) {
            $this->resepObat[$index]['waktu'] = $item['nama'];
            $this->searchingWaktu[$index] = false;
        }
    }

    public function cariWaktu($index)
    {
        $this->searchingWaktu[$index] = true;
        $query = $this->resepObat[$index]['waktu'] ?? '';
        try {
            $this->waktus = WaktuObat::where('nama', 'like', '%' . $query . '%')
                ->limit(15)
                ->get(['nama'])
                ->map(fn ($item) => ['nama' => $item->nama])
                ->toArray();
            if (empty($this->waktus)) {
                $this->searchingWaktu[$index] = false;
            }
        } catch (\Throwable $th) {
            $this->waktus = [];
            $this->searchingWaktu[$index] = false;
            return $this->notifyError($th->getMessage());
        }
    }

    public function pilihFrekuensi($item)
    {
        $index = array_search(true, $this->searchingFrekuensi, true);
        if ($index !== false) {
            $this->resepObat[$index]['frekuensi'] = $item['nama'];
            $this->searchingFrekuensi[$index] = false;
        }
    }

    public function cariFrekuensi($index)
    {
        $this->searchingFrekuensi[$index] = true;
        $query = $this->resepObat[$index]['frekuensi'] ?? '';
        try {
            $this->frekuensis = FrekuensiObat::where('nama', 'like', '%' . $query . '%')
                ->limit(15)
                ->get(['nama'])
                ->map(fn ($item) => ['nama' => $item->nama])
                ->toArray();
            if (empty($this->frekuensis)) {
                $this->searchingFrekuensi[$index] = false;
            }
        } catch (\Throwable $th) {
            $this->frekuensis = [];
            $this->searchingFrekuensi[$index] = false;
            return $this->notifyError($th->getMessage());
        }
    }

    public function pilihObat($item)
    {
        $obat = Obat::find($item['id']);
        $index = array_search(true, $this->searchingObat, true);
        if ($index !== false && $obat) {
            $this->resepObat[$index]['nama'] = $obat->nama;
            $this->resepObat[$index]['harga'] = $obat->harga_jual;
        }
        if ($index !== false) {
            $this->searchingObat[$index] = false;
        }
        $this->obats = [];
    }

    public function cariObat($index)
    {
        $this->searchingObat[$index] = true;
        $query = $this->resepObat[$index]['nama'] ?? '';
        try {
            $this->obats = Obat::where('status', 1)
                ->where('nama', 'like', '%' . $query . '%')
                ->withSum('stoks', 'jumlah_satuan')
                ->withSum('reseps', 'jumlah')
                ->limit(15)
                ->get(['id', 'nama', 'satuan', 'kode_kfa', 'harga_jual'])
                ->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'nama' => $item->nama,
                        'satuan' => $item->satuan,
                        'stok' => $item->real_stok,
                        'kfa' => $item->kode_kfa ?: '-',
                        'harga' => $item->harga_jual,
                    ];
                })
                ->toArray();
            if (empty($this->obats)) {
                $this->searchingObat[$index] = false;
            }
        } catch (\Throwable $th) {
            $this->obats = [];
            $this->searchingObat[$index] = false;
            return $this->notifyError($th->getMessage());
        }
    }

    public function tambah()
    {
        $this->resepObat[] = [
            'id' => '',
            'nama' => '',
            'frekuensi' => '',
            'waktu' => '',
            'harga' => '',
            'jumlah' => '',
            'jumlah_diminta' => '',
            'status_serah' => ResepFarmasiDetail::STATUS_DIBERIKAN,
            'keterangan' => '',
            'alasan_tidak_diberikan' => '',
            'is_racikan' => false,
            'kelompok_racikan' => '',
            'nama_racikan' => '',
            'bentuk_racikan' => 'Puyer',
            'jumlah_racikan' => '',
        ];
    }

    public function hapus($index)
    {
        unset($this->resepObat[$index]);
        $this->resepObat = array_values($this->resepObat);
    }

    public function tambahDokter(): void
    {
        $this->resepObatDokter[] = [
            'id' => null,
            'nama' => '',
            'frekuensi' => '',
            'waktu' => '',
            'harga' => 0,
            'jumlah' => 1,
            'jumlah_diminta' => 1,
            'status_serah' => ResepFarmasiDetail::STATUS_DIBERIKAN,
            'keterangan' => '',
            'alasan_tidak_diberikan' => '',
            'is_racikan' => false,
            'kelompok_racikan' => 'R1',
            'nama_racikan' => '',
            'bentuk_racikan' => 'Puyer',
            'jumlah_racikan' => '',
        ];
    }

    public function hapusDokter(int $index): void
    {
        unset($this->resepObatDokter[$index]);
        $this->resepObatDokter = array_values($this->resepObatDokter);
    }

    public function cariObatDokter(int $index): void
    {
        $this->searchingObatDokter[$index] = true;
        $query = $this->resepObatDokter[$index]['nama'] ?? '';
        try {
            $this->obatsDokter = Obat::where('status', 1)
                ->where('nama', 'like', '%' . $query . '%')
                ->withSum('stoks', 'jumlah_satuan')
                ->withSum('reseps', 'jumlah')
                ->limit(15)
                ->get(['id', 'nama', 'satuan', 'kode_kfa', 'harga_jual'])
                ->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'nama' => $item->nama,
                        'satuan' => $item->satuan,
                        'stok' => $item->real_stok,
                        'kfa' => $item->kode_kfa ?: '-',
                        'harga' => $item->harga_jual,
                    ];
                })
                ->toArray();
            if (empty($this->obatsDokter)) {
                $this->searchingObatDokter[$index] = false;
            }
        } catch (\Throwable $th) {
            $this->obatsDokter = [];
            $this->searchingObatDokter[$index] = false;
            $this->notifyError($th->getMessage());
        }
    }

    public function pilihObatDokter(array $item): void
    {
        $obat = Obat::find($item['id']);
        $index = array_search(true, $this->searchingObatDokter, true);
        if ($index !== false && $obat) {
            $this->resepObatDokter[$index]['nama'] = $obat->nama;
            $this->resepObatDokter[$index]['harga'] = $obat->harga_jual;
        }
        if ($index !== false) {
            $this->searchingObatDokter[$index] = false;
        }
        $this->obatsDokter = [];
    }

    public function cariFrekuensiDokter(int $index): void
    {
        $this->searchingFrekuensiDokter[$index] = true;
        $query = $this->resepObatDokter[$index]['frekuensi'] ?? '';
        try {
            $this->frekuensisDokter = FrekuensiObat::where('nama', 'like', '%' . $query . '%')
                ->limit(15)
                ->get(['nama'])
                ->map(fn ($item) => ['nama' => $item->nama])
                ->toArray();
            if (empty($this->frekuensisDokter)) {
                $this->searchingFrekuensiDokter[$index] = false;
            }
        } catch (\Throwable $th) {
            $this->frekuensisDokter = [];
            $this->searchingFrekuensiDokter[$index] = false;
            $this->notifyError($th->getMessage());
        }
    }

    public function pilihFrekuensiDokter(array $item): void
    {
        $index = array_search(true, $this->searchingFrekuensiDokter, true);
        if ($index !== false) {
            $this->resepObatDokter[$index]['frekuensi'] = $item['nama'];
            $this->searchingFrekuensiDokter[$index] = false;
        }
    }

    public function cariWaktuDokter(int $index): void
    {
        $this->searchingWaktuDokter[$index] = true;
        $query = $this->resepObatDokter[$index]['waktu'] ?? '';
        try {
            $this->waktusDokter = WaktuObat::where('nama', 'like', '%' . $query . '%')
                ->limit(15)
                ->get(['nama'])
                ->map(fn ($item) => ['nama' => $item->nama])
                ->toArray();
            if (empty($this->waktusDokter)) {
                $this->searchingWaktuDokter[$index] = false;
            }
        } catch (\Throwable $th) {
            $this->waktusDokter = [];
            $this->searchingWaktuDokter[$index] = false;
            $this->notifyError($th->getMessage());
        }
    }

    public function pilihWaktuDokter(array $item): void
    {
        $index = array_search(true, $this->searchingWaktuDokter, true);
        if ($index !== false) {
            $this->resepObatDokter[$index]['waktu'] = $item['nama'];
            $this->searchingWaktuDokter[$index] = false;
        }
    }

    public function salinDokterKeDispensing(): void
    {
        $this->resepObat = collect($this->resepObatDokter)->map(function ($row) {
            return [
                'id' => '',
                'nama' => $row['nama'] ?? '',
                'frekuensi' => $row['frekuensi'] ?? '',
                'waktu' => $row['waktu'] ?? '',
                'harga' => $row['harga'] ?? 0,
                'jumlah' => $row['jumlah'] ?? 1,
                'jumlah_diminta' => $row['jumlah'] ?? 1,
                'status_serah' => ResepFarmasiDetail::STATUS_DIBERIKAN,
                'keterangan' => $row['keterangan'] ?? '',
                'alasan_tidak_diberikan' => '',
                'is_racikan' => (bool) ($row['is_racikan'] ?? false),
                'kelompok_racikan' => $row['kelompok_racikan'] ?? '',
                'nama_racikan' => $row['nama_racikan'] ?? '',
                'bentuk_racikan' => $row['bentuk_racikan'] ?? 'Puyer',
                'jumlah_racikan' => $row['jumlah_racikan'] ?? '',
            ];
        })->values()->all();

        $this->notifySuccess('Daftar obat resep dokter disalin ke form dispensing farmasi.');
    }

    protected function persistResepDokter(): ?ResepObat
    {
        if (!$this->resepEdit) {
            return null;
        }

        $resep = ResepObat::findOrFail($this->resepEdit->id);
        $kunjungan = $resep->kunjungan ?? Kunjungan::where('kode', $resep->kodebooking)->first();
        $antrianId = $kunjungan?->antrian?->id ?? $resep->antrian_id ?? $kunjungan?->id;

        $hasRacikan = collect($this->resepObatDokter)->contains(fn ($r) => !empty($r['is_racikan']));
        $resep->update([
            'jenis_resep' => $hasRacikan ? 'Racikan' : 'Non Racikan',
            'catatan_resep' => $this->catatan_resep_dokter,
        ]);

        $keptIds = collect($this->resepObatDokter)->pluck('id')->filter()->all();
        if (count($keptIds)) {
            $resep->resepobatdetails()->whereNotIn('id', $keptIds)->delete();
        } else {
            $resep->resepobatdetails()->delete();
        }

        $obatNames = collect($this->resepObatDokter)->pluck('nama')->filter()->unique()->all();
        $obatsMap = !empty($obatNames)
            ? Obat::whereIn('nama', $obatNames)->get()->keyBy(fn ($o) => mb_strtolower(trim((string) $o->nama)))
            : collect();

        foreach ($this->resepObatDokter as $row) {
            $obat = $obatsMap->get(mb_strtolower(trim((string) ($row['nama'] ?? ''))));
            $qty = max(1, (int) ($row['jumlah'] ?? 1));
            $hargaSatuan = (float) (($row['harga'] ?? 0) ?: ($obat?->harga_jual ?? 0));
            $isRacik = !empty($row['is_racikan']);

            ResepObatDetail::updateOrCreate([
                'id' => !empty($row['id']) ? $row['id'] : null,
                'resep_id' => $resep->id,
                'koderesep' => $resep->kode,
            ], [
                'kunjungan_id' => $kunjungan?->id ?? $resep->kunjungan_id,
                'antrian_id' => $antrianId,
                'jaminan' => $kunjungan?->jaminan,
                'nama' => $row['nama'],
                'jumlah' => $qty,
                'frekuensi' => $row['frekuensi'] ?? null,
                'waktu' => $row['waktu'] ?? null,
                'rute_kode' => $obat?->rute_kode,
                'dosis_nilai' => $obat?->dosis_numerator_nilai,
                'dosis_unit' => $obat?->satuan ?: $obat?->dosis_numerator_satuan,
                'keterangan' => $row['keterangan'] ?? null,
                'obat_id' => $obat?->id,
                'kode_kfa' => $obat?->kode_kfa,
                'harga' => $hargaSatuan,
                'subtotal' => $hargaSatuan * $qty,
                'klasifikasi' => $obat?->jenisobat ?? 'Obat',
                'is_racikan' => $isRacik,
                'kelompok_racikan' => $isRacik ? ($row['kelompok_racikan'] ?: 'R1') : null,
                'nama_racikan' => $isRacik ? ($row['nama_racikan'] ?: 'Racikan 1') : null,
                'bentuk_racikan' => $isRacik ? ($row['bentuk_racikan'] ?: 'Puyer') : null,
                'jumlah_racikan' => $isRacik ? (int) ($row['jumlah_racikan'] ?: 10) : null,
                'user' => auth()->user()?->id,
                'pic' => auth()->user()?->name,
            ]);

            if (!empty($row['frekuensi'])) {
                FrekuensiObat::firstOrCreate(['nama' => $row['frekuensi']]);
            }
            if (!empty($row['waktu'])) {
                WaktuObat::firstOrCreate(['nama' => $row['waktu']]);
            }
        }

        return $resep->fresh('resepobatdetails');
    }

    public function simpanResepDokter()
    {
        if (!$this->resepEdit) {
            return $this->notifyError('Data resep elektronik dokter tidak ditemukan.');
        }

        $this->validateWithNotify([
            'resepObatDokter.*.nama' => 'required',
            'resepObatDokter.*.jumlah' => 'required|numeric|min:1',
        ]);

        try {
            $resepDokter = DB::transaction(fn () => $this->persistResepDokter());

            $this->resepEdit = $resepDokter;
            $this->resepObatDokter = [];
            foreach ($resepDokter->resepobatdetails as $value) {
                $this->resepObatDokter[] = [
                    'id' => $value->id,
                    'nama' => $value->nama,
                    'frekuensi' => $value->frekuensi,
                    'waktu' => $value->waktu,
                    'harga' => $value->harga ?? 0,
                    'jumlah' => $value->jumlah,
                    'jumlah_diminta' => $value->jumlah,
                    'status_serah' => ResepFarmasiDetail::STATUS_DIBERIKAN,
                    'keterangan' => $value->keterangan,
                    'alasan_tidak_diberikan' => '',
                    'is_racikan' => (bool) $value->is_racikan,
                    'kelompok_racikan' => $value->kelompok_racikan ?? '',
                    'nama_racikan' => $value->nama_racikan ?? '',
                    'bentuk_racikan' => $value->bentuk_racikan ?? 'Puyer',
                    'jumlah_racikan' => $value->jumlah_racikan ?? '',
                ];
            }

            if (!$this->resepFarmasiEdit) {
                $this->resepObat = collect($this->resepObatDokter)->map(function ($row) {
                    $row['id'] = '';
                    return $row;
                })->values()->all();
            }

            $this->notifySuccess('Resep elektronik dokter (' . $resepDokter->kode . ') berhasil disimpan / dilengkapi.');
        } catch (\Throwable $e) {
            $this->notifyError('Gagal menyimpan resep elektronik dokter: ' . $e->getMessage());
        }
    }

    public function openForm()
    {
        $this->formEdit = !$this->formEdit;
        if (!$this->formEdit) {
            $this->formRiwayatResep = false;
            $this->searchRiwayatResep = '';
            $this->searchingObat = [];
            $this->searchingFrekuensi = [];
            $this->searchingWaktu = [];
            $this->obats = [];
            $this->searchingObatDokter = [];
            $this->searchingFrekuensiDokter = [];
            $this->searchingWaktuDokter = [];
            $this->obatsDokter = [];
            $this->frekuensisDokter = [];
            $this->waktusDokter = [];
            $this->resetKfaWarningState();
            $this->manualKfaByName = [];
        }
    }

    public function openRiwayatResep(): void
    {
        if (!$this->resepEdit) {
            $this->notifyWarning('Pilih resep pasien terlebih dahulu.');
            return;
        }

        $this->formRiwayatResep = true;
        $this->searchRiwayatResep = '';
    }

    public function closeRiwayatResep(): void
    {
        $this->formRiwayatResep = false;
        $this->searchRiwayatResep = '';
    }

    public function openModalResep(string $kode): void
    {
        $resep = ResepObat::with([
            'resepobatdetails',
            'resepfarmasi.resepfarmasidetails',
            'resepfarmasidetails',
            'kunjungan.dokters',
            'kunjungan.units',
            'kunjungan.jaminans',
            'kunjungan.pasien',
        ])->where('kode', $kode)->first();

        if (!$resep) {
            $this->notifyError('Data resep tidak ditemukan.');
            return;
        }

        $this->resepPreview = $resep;
        $this->formPreviewResep = true;
    }

    public function closeModalResep(): void
    {
        $this->formPreviewResep = false;
        $this->resepPreview = null;
    }

    public function edit($kode)
    {
        $this->resetKfaWarningState();
        $this->manualKfaByName = [];
        $this->resepEdit = ResepObat::with([
            'resepobatdetails',
            'kunjungan.dokters',
            'kunjungan.units',
            'kunjungan.pasien',
            'kunjungan.asesmenrajal',
            'kunjungan.asesmenkeperawatanigd',
            'kunjungan.asesmenigd',
        ])->where('kode', $kode)->firstOrFail();
        $this->resepFarmasiEdit = ResepFarmasi::with('resepfarmasidetails')->where('kode', $kode)->first();
        $this->formEdit = true;

        // Default aktifkan mode koreksi arsip (tanpa potong stok) untuk resep historis yang sudah Selesai (status 3) dan belum ada ResepFarmasi
        $this->skipPotongStok = (string) ($this->resepEdit->status ?? '') === '3' && ! $this->resepFarmasiEdit;

        $defaultApoteker = Apoteker::where('status', 1)->first();
        $this->apoteker_id = $this->resepFarmasiEdit?->apoteker_id ?? $defaultApoteker?->id ?? '';
        $this->penerima_obat = $this->resepFarmasiEdit?->penerima_obat ?: $this->resepEdit->nama;
        $this->catatan_pio = $this->resepFarmasiEdit?->catatan_pio ?? '';
        $this->catatan_resep_dokter = (string) ($this->resepEdit->catatan_resep ?? '');
        $this->pengkajian = is_array($this->resepFarmasiEdit?->pengkajian_resep) && !empty($this->resepFarmasiEdit->pengkajian_resep)
            ? $this->resepFarmasiEdit->pengkajian_resep
            : SatusehatFarmasiService::defaultPengkajianResep();

        // Batch load master obat untuk mencegah N+1 query
        $ids = $this->resepEdit->resepobatdetails->pluck('obat_id')->filter()->unique()->all();
        $names = $this->resepEdit->resepobatdetails->pluck('nama')->filter()->unique()->all();
        $obatsLoaded = (!empty($ids) || !empty($names))
            ? Obat::whereIn('id', $ids)->orWhereIn('nama', $names)->get(['id', 'nama', 'harga_jual'])
            : collect();
        $byId = $obatsLoaded->keyBy('id');
        $byName = $obatsLoaded->keyBy(fn ($o) => mb_strtolower(trim((string) $o->nama)));

        $this->resepObatDokter = [];
        foreach ($this->resepEdit->resepobatdetails as $value) {
            $obatMaster = ($value->obat_id ? $byId->get((int) $value->obat_id) : null)
                ?? $byName->get(mb_strtolower(trim((string) $value->nama)));
            $this->resepObatDokter[] = [
                'id' => $value->id,
                'nama' => $value->nama,
                'frekuensi' => $value->frekuensi,
                'waktu' => $value->waktu,
                'harga' => $value->harga ?: ($obatMaster?->harga_jual ?? 0),
                'jumlah' => $value->jumlah,
                'jumlah_diminta' => $value->jumlah,
                'status_serah' => ResepFarmasiDetail::STATUS_DIBERIKAN,
                'keterangan' => $value->keterangan,
                'alasan_tidak_diberikan' => '',
                'is_racikan' => (bool) $value->is_racikan,
                'kelompok_racikan' => $value->kelompok_racikan ?? '',
                'nama_racikan' => $value->nama_racikan ?? '',
                'bentuk_racikan' => $value->bentuk_racikan ?? 'Puyer',
                'jumlah_racikan' => $value->jumlah_racikan ?? '',
            ];
        }

        $this->resepObat = [];
        if ($this->resepFarmasiEdit && $this->resepFarmasiEdit->resepfarmasidetails->count()) {
            foreach ($this->resepFarmasiEdit->resepfarmasidetails as $value) {
                $this->resepObat[] = [
                    'id' => $value->id,
                    'nama' => $value->nama,
                    'frekuensi' => $value->frekuensi,
                    'waktu' => $value->waktu,
                    'harga' => $value->harga,
                    'jumlah' => $value->jumlah,
                    'jumlah_diminta' => $value->jumlah_diminta ?: $value->jumlah,
                    'status_serah' => $value->status_serah ?: ResepFarmasiDetail::STATUS_DIBERIKAN,
                    'keterangan' => $value->keterangan,
                    'alasan_tidak_diberikan' => $value->alasan_tidak_diberikan ?? '',
                    'is_racikan' => (bool) $value->is_racikan,
                    'kelompok_racikan' => $value->kelompok_racikan ?? '',
                    'nama_racikan' => $value->nama_racikan ?? '',
                    'bentuk_racikan' => $value->bentuk_racikan ?? 'Puyer',
                    'jumlah_racikan' => $value->jumlah_racikan ?? '',
                ];
            }
        }

        if (count($this->resepObat) === 0) {
            $this->resepObat = collect($this->resepObatDokter)->map(function ($row) {
                $row['id'] = '';
                return $row;
            })->values()->all();
        }
    }

    public function terima($kode)
    {
        $resepObat = ResepObat::with('resepobatdetails')->where('kode', $kode)->first();
        if (!$resepObat) {
            return $this->notifyError('Resep tidak ditemukan.');
        }

        $resepObat->status = 2;
        $resepObat->update();

        $stockWarning = null;
        $kunjungan = $resepObat->kunjungan ?? Kunjungan::where('kode', $resepObat->kodebooking)->first();
        if ($kunjungan && !ResepFarmasi::where('kode', $kode)->exists() && $resepObat->resepobatdetails->count()) {
            $itemsToCheck = $resepObat->resepobatdetails->map(fn ($d) => [
                'obat_id' => $d->obat_id,
                'nama' => $d->nama,
                'jumlah' => $d->jumlah,
            ])->all();

            $stockWarning = $this->validateStockAvailability($itemsToCheck);
            if (!$stockWarning) {
                $this->autoCreateResepFarmasiFromDokter($resepObat, $kunjungan);
            }
        }

        $antrian = Antrian::where('kodebooking', $resepObat->kodebooking ?: $kode)->first()
            ?? ($resepObat->antrian_id ? Antrian::find($resepObat->antrian_id) : null);
        $task6Sent = false;
        $task6Warning = null;
        if ($antrian) {
            $now = now();
            $jenisResepBpjs = $antrian->jenisresep ?: (($resepObat->jenis_resep ?? '') === 'Racikan' ? 'Racikan' : 'Non racikan');

            // Pengaman: pastikan TaskId 4 & 5 terisi secara berurutan sebelum TaskId 6 bila dokter melewatkan tombol Panggil/Selesai
            $backfilledT4 = false;
            $backfilledT5 = false;
            $t3 = !empty($antrian->taskid3) ? Carbon::parse($antrian->taskid3) : null;

            if (empty($antrian->taskid5)) {
                $t5 = !empty($resepObat->waktu) ? Carbon::parse($resepObat->waktu) : $now->copy()->subMinutes(1);
                if ($t5->greaterThanOrEqualTo($now)) {
                    $t5 = $now->copy()->subSeconds(30);
                }
                if ($t3 && $t5->lessThanOrEqualTo($t3)) {
                    $t5 = $t3->copy()->addSeconds(40);
                }
                $antrian->taskid5 = $t5;
                $backfilledT5 = true;
            }

            if (empty($antrian->taskid4)) {
                $t5Ref = Carbon::parse($antrian->taskid5);
                if ($t3 && $t5Ref->greaterThan($t3)) {
                    $diffSec = max(2, (int) $t3->diffInSeconds($t5Ref));
                    $t4 = $t3->copy()->addSeconds((int) floor($diffSec / 2));
                } else {
                    $t4 = $t5Ref->copy()->subMinutes(2);
                }
                if ($t4->greaterThanOrEqualTo($t5Ref)) {
                    $t4 = $t5Ref->copy()->subSeconds(15);
                }
                $antrian->taskid4 = $t4;
                $backfilledT4 = true;
            }

            $antrian->taskid = 6;
            $antrian->taskid6 = $now;
            $antrian->jenisresep = $jenisResepBpjs;
            $antrian->panggil = 0;
            $antrian->status = 1;
            $antrian->user4 = auth()->user()->id;
            $antrian->update();

            if ($antrian->bridgingantrian) {
                try {
                    $api = new AntrianController();
                    if ($backfilledT4) {
                        $api->update_antrean(new Request([
                            'kodebooking' => $antrian->kodebooking,
                            'waktu' => $antrian->taskid4,
                            'taskid' => 4,
                        ]));
                    }
                    if ($backfilledT5) {
                        $api->update_antrean(new Request([
                            'kodebooking' => $antrian->kodebooking,
                            'waktu' => $antrian->taskid5,
                            'taskid' => 5,
                            'jenisresep' => $jenisResepBpjs,
                        ]));
                    }
                    $api->tambah_antrean_farmasi(new Request([
                        'kodebooking' => $antrian->kodebooking,
                        'jenisresep' => $jenisResepBpjs,
                        'nomorantrean' => $antrian->angkaantrean ?: 1,
                        'keterangan' => 'Resep diterima farmasi',
                    ]));

                    $res = $api->update_antrean(new Request([
                        'kodebooking' => $antrian->kodebooking,
                        'waktu' => $now,
                        'taskid' => 6,
                    ]));

                    if (($res->metadata->code ?? 500) == 200 || ($res->metadata->message ?? '') == "TaskId=6 sudah ada") {
                        $task6Sent = true;
                    } else {
                        $task6Warning = $res->metadata->message ?? 'Gagal mengirim TaskId 6';
                    }
                } catch (\Throwable $e) {
                    $task6Warning = $e->getMessage();
                }
            }
        }

        if ($stockWarning) {
            return $this->notifyWarning('Resep diterima (status Peracikan), tetapi belum memotong stok: ' . $stockWarning);
        }

        if ($task6Warning) {
            return $this->notifyWarning(
                'Resep obat atas nama pasien ' . $resepObat->nama . ' telah diterima farmasi (pelayanan tetap berjalan), namun BPJS TaskId 6 bermasalah: ' . $task6Warning
            );
        }

        return $this->notifySuccess(
            'Resep obat atas nama pasien ' . $resepObat->nama . ' telah diterima farmasi'
            . ($task6Sent ? ' dan TaskId 6 BPJS telah dikirim.' : '.')
        );
    }

    protected function applyUnitScope($query)
    {
        return $query
            ->when($this->unitType === 'ranap', fn ($q) => $q->whereHas('kunjungan', fn ($sub) => $sub->where('jeniskunjungan', 6)))
            ->when($this->unitType === 'igd', fn ($q) => $q->whereHas('kunjungan', fn ($sub) => $sub->where('jeniskunjungan', 5)))
            ->when($this->unitType === 'rajal', fn ($q) => $q->whereHas('kunjungan', fn ($sub) => $sub->whereIn('jeniskunjungan', [1, 2, 3, 4])));
    }

    /**
     * Filter resep berdasarkan tanggal kunjungan (tgl_masuk) agar resep susulan
     * tetap muncul pada tanggal kunjungan asalnya; resep iterasi atau tanpa kunjungan
     * tetap mengacu pada waktu resep.
     */
    protected function applyTanggalResepScope($query, Carbon $start, Carbon $end)
    {
        return $query
            ->leftJoin('kunjungans as k_tgl', function ($join) {
                $join->on('resep_obats.kunjungan_id', '=', 'k_tgl.id')
                    ->whereNull('k_tgl.deleted_at');
            })
            ->where(function ($q) use ($start, $end) {
                $q->where(function ($nonIterasi) use ($start, $end) {
                    $nonIterasi->whereNull('resep_obats.parent_resep_id')
                        ->whereNotNull('k_tgl.tgl_masuk')
                        ->whereBetween('k_tgl.tgl_masuk', [$start, $end]);
                })->orWhere(function ($fallback) use ($start, $end) {
                    $fallback->where(function ($sub) {
                        $sub->whereNotNull('resep_obats.parent_resep_id')
                            ->orWhereNull('k_tgl.tgl_masuk');
                    })->whereBetween('resep_obats.waktu', [$start, $end]);
                });
            });
    }

    public function refreshComponent(): void
    {
        if ($this->formEdit || !$this->tanggalperiksa) {
            return;
        }

        $start = Carbon::parse($this->tanggalperiksa)->startOfDay();
        $end = Carbon::parse($this->tanggalperiksa)->endOfDay();

        $pendingQuery = $this->applyUnitScope(
            $this->applyTanggalResepScope(ResepObat::query(), $start, $end)
                ->where('resep_obats.status', 1)
        );

        $pendingCount = (clone $pendingQuery)->count();
        $this->antrianresep = (clone $pendingQuery)
            ->orderByDesc('resep_obats.waktu')
            ->first([
                'resep_obats.id',
                'resep_obats.kode',
                'resep_obats.nama',
                'resep_obats.namadokter',
                'resep_obats.pic',
                'resep_obats.waktu',
            ]);

        if ($this->antrianresep) {
            $resepSignature = $this->antrianresep->id . '|' . $this->antrianresep->waktu . '|' . $pendingCount;
            $isNewOrder = (string) $this->lastNotifiedResepId !== $resepSignature;
            $this->lastNotifiedResepId = $resepSignature;

            if (!$this->audioMuted) {
                $this->playAudio = true;
                $this->dispatch('play-audio');
            } else {
                $this->playAudio = false;
            }

            if ($isNewOrder) {
                $this->dispatch(
                    'resep-baru-masuk',
                    kode: (string) $this->antrianresep->kode,
                    nama: (string) $this->antrianresep->nama,
                    dokter: (string) ($this->antrianresep->namadokter ?: $this->antrianresep->pic ?: 'Dokter'),
                    waktu: (string) $this->antrianresep->waktu,
                    pendingCount: $pendingCount,
                );
            }
        } else {
            $this->lastNotifiedResepId = null;
            $this->playAudio = false;
        }
    }

    public function caritanggal(): void
    {
        if (trim((string) $this->search) !== '') {
            $this->tanggalperiksa = null;
        } elseif (empty($this->tanggalperiksa)) {
            $this->tanggalperiksa = now()->format('Y-m-d');
        }
        $this->resetPage();
    }

    public function mount(Request $request): void
    {
        if (request()->routeIs('farmasi.ranap*', 'apotek.resepobat.ranap*')) {
            $this->unitType = 'ranap';
        } elseif (request()->routeIs('farmasi.igd*', 'apotek.resepobat.igd*')) {
            $this->unitType = 'igd';
        } elseif (request()->routeIs('farmasi.rajal*')) {
            $this->unitType = 'rajal';
        } else {
            $this->unitType = 'all';
        }

        $this->tanggalperiksa = $request->tanggalperiksa ?? now()->format('Y-m-d');
        $this->pengkajian = SatusehatFarmasiService::defaultPengkajianResep();
        $this->refreshComponent();
    }

    public function render()
    {
        $summary = [
            'belum' => 0,
            'proses' => 0,
            'sudah' => 0,
            'synced' => 0,
        ];

        $start = $this->tanggalperiksa ? Carbon::parse($this->tanggalperiksa)->startOfDay() : null;
        $end = $this->tanggalperiksa ? Carbon::parse($this->tanggalperiksa)->endOfDay() : null;
        $keyword = trim((string) $this->search);
        $hasTanggal = (bool) ($start && $end);

        if ($hasTanggal || $keyword !== '') {
            // 1 query SQL agregasi untuk 4 kotak ringkasan (tanpa load seluruh model)
            $baseStats = $this->applyUnitScope(
                ResepObat::query()
                    ->when($hasTanggal, fn ($q) => $this->applyTanggalResepScope($q, $start, $end))
            );
            $statRow = (clone $baseStats)
                ->leftJoin('resep_farmasis', function ($join) {
                    $join->on('resep_obats.kode', '=', 'resep_farmasis.kode')
                        ->whereNull('resep_farmasis.deleted_at');
                })
                ->selectRaw('SUM(CASE WHEN resep_obats.status = 1 THEN 1 ELSE 0 END) AS belum')
                ->selectRaw('SUM(CASE WHEN resep_obats.status = 2 THEN 1 ELSE 0 END) AS proses')
                ->selectRaw('SUM(CASE WHEN resep_obats.status = 3 THEN 1 ELSE 0 END) AS sudah')
                ->selectRaw("SUM(CASE WHEN resep_farmasis.id_questionnaire_response IS NOT NULL AND resep_farmasis.id_questionnaire_response != '' THEN 1 ELSE 0 END) AS synced")
                ->first();

            $summary = [
                'belum' => (int) ($statRow->belum ?? 0),
                'proses' => (int) ($statRow->proses ?? 0),
                'sudah' => (int) ($statRow->sudah ?? 0),
                'synced' => (int) ($statRow->synced ?? 0),
            ];

            $query = $this->applyUnitScope(
                ResepObat::query()
                    ->when($hasTanggal, fn ($q) => $this->applyTanggalResepScope($q, $start, $end))
            )
                ->select('resep_obats.*')
                ->with([
                    'kunjungan:id,kode,tgl_masuk,unit,jaminan,sep,jeniskunjungan',
                    'kunjungan.units:kode,nama',
                    'kunjungan.jaminans:kode,nama',
                    'antrian:id,kodebooking,taskid,taskid6,taskid7',
                    'resepfarmasi:id,kode,id_questionnaire_response,nama_apoteker,waktu_serah,pengkajian_resep',
                ]);

            if ($keyword !== '') {
                $like = '%' . $keyword . '%';
                $query->where(function ($q) use ($like, $keyword) {
                    $q->where('resep_obats.nama', 'like', $like)
                        ->orWhere('resep_obats.norm', 'like', $like)
                        ->orWhere('resep_obats.kode', 'like', $like)
                        ->orWhere('resep_obats.kodebooking', 'like', $like)
                        ->orWhereHas('antrian', fn ($a) => $a->filterSearchKeyword($keyword))
                        ->orWhereHas('kunjungan', function ($k) use ($like) {
                            $k->where('kode', 'like', $like)
                                ->orWhere('nomorkartu', 'like', $like)
                                ->orWhere('sep', 'like', $like);
                        });
                });
            }

            if ($this->filterStatus !== '') {
                $query->where('resep_obats.status', $this->filterStatus);
            }

            if ($this->filterJenisResep !== '') {
                $query->where('resep_obats.jenis_resep', $this->filterJenisResep);
            }

            if ($this->filterSatuSehat === 'synced') {
                $query->whereHas('resepfarmasi', fn ($q) => $q->whereNotNull('id_questionnaire_response')->where('id_questionnaire_response', '!=', ''));
            } elseif ($this->filterSatuSehat === 'unsynced') {
                $query->whereDoesntHave('resepfarmasi', fn ($q) => $q->whereNotNull('id_questionnaire_response')->where('id_questionnaire_response', '!=', ''));
            }

            if ($hasTanggal) {
                $query->orderBy('resep_obats.status', 'asc')
                    ->orderByDesc('resep_obats.waktu');
            } else {
                $query->orderByDesc('resep_obats.waktu')
                    ->orderByDesc('resep_obats.id');
            }

            $resepobats = $query->paginate((int) $this->perPage);

            // Hitung total biaya obat & jumlah item HANYA untuk baris halaman saat ini (pakai string key agar index VARCHAR terpakai)
            $pageKodes = $resepobats->getCollection()->pluck('kode')->filter()->unique()->values()->all();
            $pageIdsStr = $resepobats->getCollection()->pluck('id')->map(fn ($id) => (string) $id)->all();

            $totalByKode = $pageKodes !== []
                ? DB::table('resep_farmasi_details')
                    ->whereNull('deleted_at')
                    ->whereIn('koderesep', $pageKodes)
                    ->selectRaw('koderesep, COALESCE(SUM(subtotal), 0) AS total_obat')
                    ->selectRaw("SUM(CASE WHEN status_serah = 'tebus_luar' OR jumlah <= 0 THEN 1 ELSE 0 END) AS tebus_luar_count")
                    ->selectRaw("SUM(CASE WHEN status_serah = 'sebagian' THEN 1 ELSE 0 END) AS sebagian_count")
                    ->groupBy('koderesep')
                    ->get()
                    ->keyBy('koderesep')
                : collect();

            $itemCountByResepId = $pageIdsStr !== []
                ? DB::table('resep_obat_details')
                    ->whereNull('deleted_at')
                    ->whereIn('resep_id', $pageIdsStr)
                    ->selectRaw('resep_id, COUNT(*) AS jml')
                    ->groupBy('resep_id')
                    ->pluck('jml', 'resep_id')
                : collect();

            foreach ($resepobats->getCollection() as $row) {
                $agg = $totalByKode->get($row->kode);
                $row->total_biaya_obat = (float) ($agg->total_obat ?? 0);
                $row->tebus_luar_count = (int) ($agg->tebus_luar_count ?? 0);
                $row->sebagian_count = (int) ($agg->sebagian_count ?? 0);
                $row->resepobatdetails_count = (int) ($itemCountByResepId[(string) $row->id] ?? 0);
            }
        } else {
            $resepobats = ResepObat::whereRaw('1 = 0')->paginate((int) $this->perPage);
        }

        $apotekers = $this->formEdit ? Apoteker::where('status', 1)->orderBy('nama')->get(['id', 'nama', 'idpractitioner']) : collect();
        $telaahSchema = SatusehatFarmasiService::TELAAH_ITEMS;

        $daftarIterasi = collect();
        if ($this->formIterasi) {
            $kw = trim((string) $this->searchIterasi);
            $daftarIterasi = ResepObat::with(['resepobatdetails:id,resep_id,nama,jumlah,frekuensi'])
                ->whereNull('parent_resep_id')
                ->where('iterasi', '>', 0)
                ->whereColumn('iterasi_terpakai', '<', 'iterasi')
                ->when($kw !== '', function ($q) use ($kw) {
                    $like = '%' . $kw . '%';
                    $q->where(function ($sub) use ($like) {
                        $sub->where('nama', 'like', $like)
                            ->orWhere('norm', 'like', $like)
                            ->orWhere('kode', 'like', $like)
                            ->orWhere('namadokter', 'like', $like);
                    });
                })
                ->orderByDesc('waktu')
                ->limit(30)
                ->get();
        }

        $riwayatResepPasien = collect();
        if ($this->formRiwayatResep && $this->resepEdit) {
            $norm = trim((string) ($this->resepEdit->norm ?: $this->resepEdit->kunjungan?->norm));
            if ($norm !== '') {
                $kwHist = trim((string) $this->searchRiwayatResep);
                $riwayatResepPasien = ResepObat::with([
                    'resepobatdetails:id,resep_id,nama,jumlah,frekuensi,waktu,keterangan,is_racikan,kelompok_racikan,nama_racikan,bentuk_racikan,jumlah_racikan',
                    'resepfarmasi:id,kode,nama_apoteker,penerima_obat,catatan_pio,waktu_serah,status',
                    'resepfarmasidetails:id,koderesep,nama,jumlah,jumlah_diminta,status_serah,frekuensi,waktu,keterangan,alasan_tidak_diberikan,is_racikan,kelompok_racikan,nama_racikan,bentuk_racikan,jumlah_racikan',
                    'kunjungan:id,kode,jeniskunjungan,unit,jaminan',
                    'kunjungan.units:kode,nama',
                    'kunjungan.jaminans:kode,nama',
                ])
                    ->where('norm', $norm)
                    ->where('kode', '!=', $this->resepEdit->kode)
                    ->when($kwHist !== '', function ($q) use ($kwHist) {
                        $like = '%' . $kwHist . '%';
                        $q->where(function ($sub) use ($like) {
                            $sub->where('kode', 'like', $like)
                                ->orWhere('namadokter', 'like', $like)
                                ->orWhere('namaunit', 'like', $like)
                                ->orWhereHas('resepobatdetails', fn ($d) => $d->where('nama', 'like', $like))
                                ->orWhereHas('resepfarmasidetails', fn ($d) => $d->where('nama', 'like', $like));
                        });
                    })
                    ->orderByDesc('waktu')
                    ->orderByDesc('id')
                    ->limit(25)
                    ->get();
            }
        }

        $kemoterapis = collect();
        $bmhps = collect();
        if ($hasTanggal || $keyword !== '') {
            $kwAll = $keyword;
            $kemoterapis = ResepKemoterapi::with('details')
                ->when($hasTanggal, fn ($q) => $q->whereBetween('waktu', [$start, $end]))
                ->when($kwAll !== '', function ($q) use ($kwAll) {
                    $like = '%' . $kwAll . '%';
                    $q->where(function ($sub) use ($like) {
                        $sub->where('kode', 'like', $like)
                            ->orWhere('norm', 'like', $like)
                            ->orWhere('nama', 'like', $like)
                            ->orWhere('regimen', 'like', $like);
                    });
                })
                ->when(!$hasTanggal, fn ($q) => $q->orderByDesc('waktu')->limit(100), fn ($q) => $q->orderBy('status')->orderByDesc('waktu'))
                ->get();

            $bmhps = Layanan::with(['kunjungan:id,kode,norm,nama,jeniskunjungan,unit', 'kunjungan.units:kode,nama'])
                ->where('klasifikasi', 'BMHP')
                ->when($hasTanggal, fn ($q) => $q->whereBetween('tgl_input', [$start, $end]))
                ->when($this->unitType === 'ranap', fn ($q) => $q->whereHas('kunjungan', fn ($sub) => $sub->where('jeniskunjungan', 6)))
                ->when($this->unitType === 'igd', fn ($q) => $q->whereHas('kunjungan', fn ($sub) => $sub->where('jeniskunjungan', 5)))
                ->when($this->unitType === 'rajal', fn ($q) => $q->whereHas('kunjungan', fn ($sub) => $sub->whereIn('jeniskunjungan', [1, 2, 3, 4])))
                ->when($kwAll !== '', function ($q) use ($kwAll) {
                    $like = '%' . $kwAll . '%';
                    $q->where(function ($sub) use ($like) {
                        $sub->where('nama', 'like', $like)
                            ->orWhere('kodekunjungan', 'like', $like)
                            ->orWhereHas('kunjungan', fn ($k) => $k->where('nama', 'like', $like)->orWhere('norm', 'like', $like));
                    });
                })
                ->orderByDesc('tgl_input')
                ->limit(200)
                ->get();
        }

        $antrianRajals = collect();
        if (($this->tanggalperiksa || $keyword !== '') && in_array($this->unitType, ['rajal', 'all'], true)) {
            $antrianQuery = Antrian::query()
                ->when($this->tanggalperiksa, fn ($q) => $q->where('antrians.tanggalperiksa', $this->tanggalperiksa))
                ->whereBetween('antrians.taskid', [0, 7])
                ->leftJoin('kunjungans', function ($join) {
                    $join->on('antrians.kodebooking', '=', 'kunjungans.kode')
                        ->whereNull('kunjungans.deleted_at');
                })
                ->with([
                    'kunjungan:id,kode,norm,nama,unit,jaminan',
                    'kunjungan.units:kode,nama',
                    'resepobat:id,kode,kodebooking,status',
                ])
                ->select('antrians.*')
                ->filterSearchKeyword($keyword);

            if ($this->tanggalperiksa) {
                $antrianQuery
                    ->orderByRaw('CASE WHEN antrians.kunjungan_id IS NOT NULL AND kunjungans.id IS NOT NULL AND antrians.taskid >= 3 THEN 0 ELSE 1 END ASC')
                    ->orderBy('antrians.taskid', 'desc')
                    ->orderBy('antrians.angkaantrean', 'asc');
            } else {
                $antrianQuery
                    ->orderByDesc('antrians.tanggalperiksa')
                    ->orderByDesc('antrians.id')
                    ->limit(100);
            }

            $antrianRajals = $antrianQuery->get();
        }

        return view('livewire.rajal.farmasi-rajal', compact(
            'resepobats',
            'summary',
            'apotekers',
            'telaahSchema',
            'daftarIterasi',
            'riwayatResepPasien',
            'kemoterapis',
            'bmhps',
            'antrianRajals'
        ))->title($this->pageTitle);
    }
}
