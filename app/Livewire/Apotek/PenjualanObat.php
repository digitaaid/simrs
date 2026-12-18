<?php

declare(strict_types=1);

namespace App\Livewire\Apotek;

use App\Http\Controllers\VclaimController;
use App\Models\Apoteker;
use App\Models\FrekuensiObat;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\ResepFarmasi;
use App\Models\ResepFarmasiDetail;
use App\Models\WaktuObat;
use App\Services\KartuStokService;
use App\Services\SatusehatFarmasiService;
use App\Traits\WithActionNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class PenjualanObat extends Component
{
    use WithActionNotification;
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public $tanggal;
    public $search = '';
    public $filterStatus = ''; // '', '1', '2', '3'
    public $perPage = 15;
    public $form = false;

    // Header transaksi penjualan / resep luar
    public $resep;
    public $kode = '';
    public $counter = 1;
    public $tipe_penjualan = 'Resep Luar'; // 'Resep Luar' | 'Pembelian Bebas (OTC)'
    public $dokter_luar = '';
    public $apoteker_id = '';
    public $penerima_obat = '';
    public $catatan_pio = '';
    public $uang_bayar = 0;
    public $pengkajian = [];

    // Identitas pembeli / pasien
    public $norm = '', $nohp = '', $nomorkartu = '', $nik = '', $tgl_lahir = '', $fktp = '', $hakkelas = '', $gender = 'L', $nama = '', $jenispeserta = '';

    // Live search helpers
    public $searchingObat = [], $obats = [];
    public $searchingFrekuensi = [], $frekuensis = [];
    public $searchingWaktu = [], $waktus = [];

    public $resepObat = [
        [
            'obat_id' => '',
            'obat' => '',
            'stok' => null,
            'harga' => 0,
            'diskon' => 0,
            'jumlahobat' => 1,
            'frekuensiobat' => '',
            'waktuobat' => '',
            'keterangan' => '',
        ]
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingTanggal(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function addObat(): void
    {
        $this->resepObat[] = [
            'obat_id' => '',
            'obat' => '',
            'stok' => null,
            'harga' => 0,
            'diskon' => 0,
            'jumlahobat' => 1,
            'frekuensiobat' => '',
            'waktuobat' => '',
            'keterangan' => '',
        ];
    }

    public function removeObat(int $index): void
    {
        unset($this->resepObat[$index]);
        $this->resepObat = array_values($this->resepObat);
        if (empty($this->resepObat)) {
            $this->addObat();
        }
    }

    public function cariObat(int $index): void
    {
        $this->searchingObat[$index] = true;
        $query = trim((string) ($this->resepObat[$index]['obat'] ?? ''));
        try {
            $this->obats = Obat::where('status', 1)
                ->when($query !== '', fn ($q) => $q->where('nama', 'like', '%' . $query . '%')->orWhere('barcode', 'like', '%' . $query . '%'))
                ->withSum('stoks', 'jumlah_satuan')
                ->withSum('reseps', 'jumlah')
                ->orderBy('nama')
                ->limit(15)
                ->get(['id', 'nama', 'satuan', 'kode_kfa', 'harga_jual'])
                ->map(fn ($item) => [
                    'id' => $item->id,
                    'nama' => $item->nama,
                    'satuan' => $item->satuan,
                    'stok' => $item->real_stok,
                    'kfa' => $item->kode_kfa ?: '-',
                    'harga' => (float) ($item->harga_jual ?? 0),
                ])
                ->toArray();

            if (empty($this->obats)) {
                $this->searchingObat[$index] = false;
            }
        } catch (\Throwable $e) {
            $this->obats = [];
            $this->searchingObat[$index] = false;
            $this->notifyError($e->getMessage());
        }
    }

    public function pilihObat(array $item): void
    {
        $index = array_search(true, $this->searchingObat, true);
        if ($index !== false) {
            $this->resepObat[$index]['obat_id'] = $item['id'];
            $this->resepObat[$index]['obat'] = $item['nama'];
            $this->resepObat[$index]['harga'] = (float) ($item['harga'] ?? 0);
            $this->resepObat[$index]['stok'] = (int) ($item['stok'] ?? 0);
            $this->searchingObat[$index] = false;
        }
        $this->obats = [];
    }

    public function cariFrekuensi(int $index): void
    {
        $this->searchingFrekuensi[$index] = true;
        $query = trim((string) ($this->resepObat[$index]['frekuensiobat'] ?? ''));
        $this->frekuensis = FrekuensiObat::where('nama', 'like', '%' . $query . '%')
            ->limit(15)
            ->get(['nama'])
            ->map(fn ($i) => ['nama' => $i->nama])
            ->toArray();
        if (empty($this->frekuensis)) {
            $this->searchingFrekuensi[$index] = false;
        }
    }

    public function pilihFrekuensi(array $item): void
    {
        $index = array_search(true, $this->searchingFrekuensi, true);
        if ($index !== false) {
            $this->resepObat[$index]['frekuensiobat'] = $item['nama'];
            $this->searchingFrekuensi[$index] = false;
        }
    }

    public function cariWaktu(int $index): void
    {
        $this->searchingWaktu[$index] = true;
        $query = trim((string) ($this->resepObat[$index]['waktuobat'] ?? ''));
        $this->waktus = WaktuObat::where('nama', 'like', '%' . $query . '%')
            ->limit(15)
            ->get(['nama'])
            ->map(fn ($i) => ['nama' => $i->nama])
            ->toArray();
        if (empty($this->waktus)) {
            $this->searchingWaktu[$index] = false;
        }
    }

    public function pilihWaktu(array $item): void
    {
        $index = array_search(true, $this->searchingWaktu, true);
        if ($index !== false) {
            $this->resepObat[$index]['waktuobat'] = $item['nama'];
            $this->searchingWaktu[$index] = false;
        }
    }

    public function caritanggal(): void
    {
        $this->resetPage();
    }

    public function tambah(): void
    {
        if ($this->form) {
            $this->openformEdit();
            return;
        }

        $this->resetForm();
        $defaultApt = Apoteker::where('status', 1)->first();
        $this->apoteker_id = $defaultApt?->id ?? '';
        $this->form = true;
    }

    public function openformEdit(): void
    {
        $this->form = false;
        $this->resetForm();
    }

    protected function resetForm(): void
    {
        $this->reset([
            'resep', 'kode', 'norm', 'nohp', 'nomorkartu', 'nik', 'tgl_lahir',
            'fktp', 'hakkelas', 'nama', 'jenispeserta', 'dokter_luar',
            'penerima_obat', 'catatan_pio', 'uang_bayar',
            'searchingObat', 'obats', 'searchingFrekuensi', 'frekuensis', 'searchingWaktu', 'waktus',
        ]);
        $this->gender = 'L';
        $this->tipe_penjualan = 'Resep Luar';
        $this->pengkajian = SatusehatFarmasiService::defaultPengkajianResep();
        $this->resepObat = [
            [
                'obat_id' => '',
                'obat' => '',
                'stok' => null,
                'harga' => 0,
                'diskon' => 0,
                'jumlahobat' => 1,
                'frekuensiobat' => '',
                'waktuobat' => '',
                'keterangan' => '',
            ]
        ];
        $this->resetValidation();
    }

    public function cariNomorKartu()
    {
        if (trim((string) $this->nomorkartu) === '') {
            return $this->notifyWarning('Masukkan Nomor Kartu BPJS terlebih dahulu.');
        }

        $pasien = Pasien::where('nomorkartu', $this->nomorkartu)->first();
        if ($pasien) {
            $this->norm = $pasien->norm;
            $this->nohp = $pasien->nohp;
            $this->nama = $pasien->nama;
            $this->nik = $pasien->nik;
            $this->gender = $pasien->gender;
            $this->tgl_lahir = $pasien->tgl_lahir;
        }

        try {
            $api = new VclaimController();
            $res = $api->peserta_nomorkartu(new Request([
                'nomorkartu' => $this->nomorkartu,
                'tanggal' => now()->format('Y-m-d'),
            ]));
            if (($res->metadata->code ?? 500) == 200) {
                $peserta = $res->response->peserta;
                $this->nama = $peserta->nama;
                $this->nomorkartu = $peserta->noKartu;
                $this->nik = $peserta->nik;
                $this->tgl_lahir = $peserta->tglLahir;
                $this->fktp = $peserta->provUmum->nmProvider ?? '';
                $this->jenispeserta = $peserta->jenisPeserta->keterangan ?? '';
                $this->hakkelas = $peserta->hakKelas->kode ?? '';
                $this->gender = $peserta->sex ?? 'L';
                return $this->notifySuccess('Data peserta ditemukan: ' . $this->nama);
            }
            return $this->notifyWarning($res->metadata->message ?? 'Peserta tidak ditemukan di VClaim.');
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal menghubungi VClaim: ' . $e->getMessage());
        }
    }

    public function cariNIK()
    {
        if (trim((string) $this->nik) === '') {
            return $this->notifyWarning('Masukkan NIK terlebih dahulu.');
        }

        $pasien = Pasien::where('nik', $this->nik)->first();
        if ($pasien) {
            $this->norm = $pasien->norm;
            $this->nohp = $pasien->nohp;
            $this->nama = $pasien->nama;
            $this->nomorkartu = $pasien->nomorkartu;
            $this->gender = $pasien->gender;
            $this->tgl_lahir = $pasien->tgl_lahir;
        }

        try {
            $api = new VclaimController();
            $res = $api->peserta_nik(new Request([
                'nik' => $this->nik,
                'tanggal' => now()->format('Y-m-d'),
            ]));
            if (($res->metadata->code ?? 500) == 200) {
                $peserta = $res->response->peserta;
                $this->nama = $peserta->nama;
                $this->nomorkartu = $peserta->noKartu;
                $this->nik = $peserta->nik;
                $this->tgl_lahir = $peserta->tglLahir;
                $this->fktp = $peserta->provUmum->nmProvider ?? '';
                $this->jenispeserta = $peserta->jenisPeserta->keterangan ?? '';
                $this->hakkelas = $peserta->hakKelas->kode ?? '';
                $this->gender = $peserta->sex ?? 'L';
                return $this->notifySuccess('Data peserta ditemukan: ' . $this->nama);
            }
            return $this->notifyWarning($res->metadata->message ?? 'Peserta tidak ditemukan di VClaim.');
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal menghubungi VClaim: ' . $e->getMessage());
        }
    }

    public function cariNoRM()
    {
        $pasien = Pasien::where('norm', trim((string) $this->norm))->first();
        if ($pasien) {
            $this->nomorkartu = $pasien->nomorkartu;
            $this->nik = $pasien->nik;
            $this->norm = $pasien->norm;
            $this->nama = $pasien->nama;
            $this->nohp = $pasien->nohp;
            $this->gender = $pasien->gender;
            $this->tgl_lahir = $pasien->tgl_lahir;
            return $this->notifySuccess('Pasien ditemukan: ' . $pasien->nama);
        }

        return $this->notifyWarning('Pasien dengan No RM tersebut tidak ditemukan.');
    }

    public function simpanResep(bool $langsungSelesai = false)
    {
        $this->resepObat = array_values(array_filter(
            is_array($this->resepObat) ? $this->resepObat : [],
            fn ($row) => trim((string) ($row['obat'] ?? '')) !== ''
        ));

        if (empty($this->resepObat)) {
            return $this->notifyWarning('Tambahkan minimal 1 item obat sebelum menyimpan.');
        }

        $this->validateWithNotify([
            'resepObat.*.obat' => 'required|string',
            'resepObat.*.jumlahobat' => 'required|integer|min:1',
            'resepObat.*.harga' => 'required|numeric|min:0',
            'resepObat.*.diskon' => 'nullable|numeric|min:0|max:100',
        ], [
            'resepObat.*.obat.required' => 'Nama obat wajib diisi.',
            'resepObat.*.jumlahobat.required' => 'Jumlah obat wajib diisi.',
            'resepObat.*.jumlahobat.min' => 'Jumlah obat minimal 1.',
        ]);

        // Batch load master obat & validasi stok real-time (mencegah stok minus)
        $existingResep = $this->kode
            ? ResepFarmasi::with('resepfarmasidetails')->where('kode', $this->kode)->first()
            : null;

        $existingByObat = [];
        if ($existingResep) {
            foreach ($existingResep->resepfarmasidetails as $d) {
                $oid = (int) $d->obat_id;
                if ($oid > 0) {
                    $existingByObat[$oid] = ($existingByObat[$oid] ?? 0) + (int) $d->jumlah;
                }
            }
        }

        $ids = collect($this->resepObat)->pluck('obat_id')->filter()->map(fn ($v) => (int) $v)->unique()->all();
        $names = collect($this->resepObat)->pluck('obat')->filter()->unique()->all();

        $obatsLoaded = Obat::query()
            ->where(function ($q) use ($ids, $names) {
                if (!empty($ids)) {
                    $q->whereIn('id', $ids);
                }
                if (!empty($names)) {
                    $q->orWhereIn('nama', $names);
                }
            })
            ->withSum('stoks', 'jumlah_satuan')
            ->withSum('reseps', 'jumlah')
            ->get();

        $byId = $obatsLoaded->keyBy('id');
        $byName = $obatsLoaded->keyBy(fn ($o) => mb_strtolower(trim((string) $o->nama)));

        $requestedByObat = [];
        $resolvedObats = [];
        foreach ($this->resepObat as $idx => $row) {
            $obat = (!empty($row['obat_id']) ? $byId->get((int) $row['obat_id']) : null)
                ?? $byName->get(mb_strtolower(trim((string) $row['obat'])));
            if (!$obat) {
                return $this->notifyError('Obat "' . $row['obat'] . '" tidak terdaftar di Master Obat.');
            }
            $requestedByObat[$obat->id] = ($requestedByObat[$obat->id] ?? 0) + (int) $row['jumlahobat'];
            $resolvedObats[$idx] = $obat;
        }

        $shortages = [];
        foreach ($requestedByObat as $oid => $qtyNeeded) {
            /** @var Obat $obatObj */
            $obatObj = $byId->get($oid);
            $available = (int) $obatObj->real_stok + ($existingByObat[$oid] ?? 0);
            if ($qtyNeeded > $available) {
                $shortages[] = "{$obatObj->nama} (tersedia: {$available}, diminta: {$qtyNeeded})";
            }
        }

        if (!empty($shortages)) {
            return $this->notifyError('Stok obat tidak mencukupi (dicegah agar stok tidak minus): ' . implode('; ', $shortages) . '. Silakan input Stok Masuk atau Stok Opname terlebih dahulu.');
        }

        try {
            $resep = DB::transaction(function () use ($resolvedObats, $langsungSelesai, $existingByObat) {
                $kode = $this->kode ?: ('FAR-' . now()->format('YmdHis') . '-' . strtoupper(substr(uniqid(), -3)));
                $apoteker = $this->apoteker_id ? Apoteker::find($this->apoteker_id) : Apoteker::where('status', 1)->first();
                $now = now();
                $statusTarget = $langsungSelesai ? '3' : ($this->resep?->status ?: '1');
                $namaPembeli = trim((string) $this->nama) !== '' ? trim((string) $this->nama) : 'PASIEN FARMASI (UMUM)';
                $dokterLabel = $this->tipe_penjualan === 'Resep Luar' && trim((string) $this->dokter_luar) !== ''
                    ? trim((string) $this->dokter_luar)
                    : ($this->tipe_penjualan === 'Resep Luar' ? 'Resep Luar' : 'Pembelian Bebas (OTC)');

                $resep = ResepFarmasi::updateOrCreate([
                    'kode' => $kode,
                ], [
                    'kodebooking' => $kode,
                    'kodekunjungan' => $kode,
                    'antrian_id' => 0,
                    'kunjungan_id' => 0,
                    'counter' => $this->norm ? Kunjungan::nextCounter($this->norm) : 1,
                    'norm' => trim((string) $this->norm) !== '' ? trim((string) $this->norm) : '000000',
                    'nama' => $namaPembeli,
                    'gender' => $this->gender ?: 'L',
                    'waktu' => $this->resep?->waktu ?? $now,
                    'waktu_terima' => $this->resep?->waktu_terima ?? $now,
                    'waktu_serah' => $langsungSelesai ? $now : $this->resep?->waktu_serah,
                    'tgl_lahir' => $this->tgl_lahir ?: now()->format('Y-m-d'),
                    'unit' => 'FAR',
                    'namaunit' => $this->tipe_penjualan === 'Resep Luar' ? 'APOTEK (RESEP LUAR)' : 'APOTEK (OTC)',
                    'namadokter' => $dokterLabel,
                    'apoteker_id' => $apoteker?->id,
                    'nama_apoteker' => $apoteker?->nama ?? auth()->user()?->name,
                    'id_practitioner_apoteker' => $apoteker?->idpractitioner,
                    'penerima_obat' => trim((string) $this->penerima_obat) !== '' ? trim((string) $this->penerima_obat) : $namaPembeli,
                    'catatan_pio' => $this->catatan_pio,
                    'pengkajian_resep' => $this->pengkajian,
                    'jenis_resep' => 'Non Racikan',
                    'user' => (string) auth()->id(),
                    'pic' => auth()->user()?->name ?? 'System',
                    'status' => $statusTarget,
                ]);

                // Hapus detail lama lalu buat ulang (kunjungan_id = 0 agar tidak menempel ke kunjungan pasien lain!)
                $resep->resepfarmasidetails()->each(fn ($d) => $d->delete());

                $service = app(SatusehatFarmasiService::class);
                $kartuStok = app(KartuStokService::class);
                $newQtyByObat = [];
                $metaByObat = [];

                foreach ($this->resepObat as $idx => $row) {
                    /** @var Obat $obat */
                    $obat = $resolvedObats[$idx];
                    $batch = $service->resolveFefoBatch((int) $obat->id);
                    $qty = (int) $row['jumlahobat'];
                    $harga = (float) ($row['harga'] ?: $obat->harga_jual);
                    $diskon = (float) ($row['diskon'] ?? 0);
                    $gross = $harga * $qty;
                    $subtotal = $gross - ($gross * $diskon / 100);

                    ResepFarmasiDetail::create([
                        'kunjungan_id' => 0,
                        'antrian_id' => 0,
                        'resep_id' => $resep->id,
                        'koderesep' => $resep->kode,
                        'jaminan' => '00001',
                        'nama' => $obat->nama,
                        'jumlah' => $qty,
                        'frekuensi' => $row['frekuensiobat'] ?: null,
                        'waktu' => $row['waktuobat'] ?: null,
                        'rute_kode' => $obat->rute_kode,
                        'dosis_nilai' => $obat->dosis_numerator_nilai,
                        'dosis_unit' => $obat->satuan ?: $obat->dosis_numerator_satuan,
                        'keterangan' => $row['keterangan'] ?: null,
                        'obat_id' => $obat->id,
                        'stok_obat_id' => $batch?->id,
                        'no_batch' => $batch?->no_batch ?: $batch?->kode,
                        'tgl_expire' => $batch?->tgl_expire,
                        'kode_kfa' => $obat->kode_kfa,
                        'harga' => $harga,
                        'diskon' => $diskon,
                        'subtotal' => round($subtotal, 2),
                        'klasifikasi' => $obat->jenisobat ?: 'Obat',
                    ]);

                    $newQtyByObat[$obat->id] = ($newQtyByObat[$obat->id] ?? 0) + $qty;
                    $metaByObat[$obat->id] = [
                        'stok_obat_id' => $batch?->id,
                        'no_batch' => $batch?->no_batch ?: $batch?->kode,
                        'tgl_expire' => $batch?->tgl_expire ? (string) $batch->tgl_expire : null,
                    ];

                    if (!empty($row['frekuensiobat'])) {
                        FrekuensiObat::firstOrCreate(['nama' => trim((string) $row['frekuensiobat'])]);
                    }
                    if (!empty($row['waktuobat'])) {
                        WaktuObat::firstOrCreate(['nama' => trim((string) $row['waktuobat'])]);
                    }
                }

                // Atomik update Kartu Stok + obats.stok_aktual dengan lockForUpdate
                $kartuStok->syncDispensingDelta(
                    oldQtyByObat: $existingByObat,
                    newQtyByObat: $newQtyByObat,
                    referensiTipe: 'PenjualanObat',
                    referensiId: $resep->id,
                    referensiKode: $resep->kode,
                    keterangan: 'Penjualan Apotek ' . $resep->kode . ' (' . $resep->nama . ')',
                    metaByObat: $metaByObat
                );

                return $resep;
            });

            $namaResep = $resep->nama;
            $kodeResep = $resep->kode;
            $this->openformEdit();

            return $this->notifySuccess(
                $langsungSelesai
                    ? "Penjualan obat ({$kodeResep}) atas nama {$namaResep} berhasil disimpan & diserahkan (stok otomatis terpotong)."
                    : "Order penjualan obat ({$kodeResep}) atas nama {$namaResep} berhasil disimpan (stok otomatis terpotong)."
            );
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal menyimpan penjualan obat: ' . $e->getMessage());
        }
    }

    public function terimaResep(int $id)
    {
        $resep = ResepFarmasi::findOrFail($id);
        $resep->update([
            'status' => '2',
            'waktu_terima' => $resep->waktu_terima ?? now(),
            'user' => (string) auth()->id(),
            'pic' => auth()->user()?->name ?? 'System',
        ]);

        return $this->notifySuccess('Penjualan obat ' . $resep->kode . ' (' . $resep->nama . ') masuk tahap peracikan.');
    }

    public function edit(int $id): void
    {
        $this->resetForm();
        $resep = ResepFarmasi::with('resepfarmasidetails.obat')->findOrFail($id);
        $this->resep = $resep;
        $this->kode = $resep->kode;
        $this->norm = $resep->norm;
        $this->nama = $resep->nama;
        $this->gender = $resep->gender ?: 'L';
        $this->tgl_lahir = $resep->tgl_lahir;
        $this->tipe_penjualan = str_contains((string) $resep->namaunit, 'OTC') ? 'Pembelian Bebas (OTC)' : 'Resep Luar';
        $this->dokter_luar = in_array($resep->namadokter, ['Resep Luar', 'Pembelian Bebas (OTC)'], true) ? '' : (string) $resep->namadokter;
        $this->apoteker_id = $resep->apoteker_id ?? '';
        $this->penerima_obat = $resep->penerima_obat ?: $resep->nama;
        $this->catatan_pio = $resep->catatan_pio ?? '';
        $this->pengkajian = is_array($resep->pengkajian_resep) && !empty($resep->pengkajian_resep)
            ? $resep->pengkajian_resep
            : SatusehatFarmasiService::defaultPengkajianResep();

        if ($this->norm && $this->norm !== '000000') {
            $pasien = Pasien::firstWhere('norm', $this->norm);
            if ($pasien) {
                $this->nomorkartu = $pasien->nomorkartu;
                $this->nik = $pasien->nik;
                $this->nohp = $pasien->nohp;
            }
        }

        $this->resepObat = [];
        foreach ($resep->resepfarmasidetails as $value) {
            $this->resepObat[] = [
                'obat_id' => $value->obat_id,
                'obat' => $value->nama,
                'stok' => $value->obat?->real_stok,
                'harga' => (float) ($value->harga ?? 0),
                'diskon' => (float) ($value->diskon ?? 0),
                'jumlahobat' => (int) $value->jumlah,
                'frekuensiobat' => (string) ($value->frekuensi ?? ''),
                'waktuobat' => (string) ($value->waktu ?? ''),
                'keterangan' => (string) ($value->keterangan ?? ''),
            ];
        }
        if (empty($this->resepObat)) {
            $this->addObat();
        }

        $this->form = true;
    }

    public function selesai(int $id)
    {
        $resep = ResepFarmasi::findOrFail($id);
        $resep->update([
            'status' => '3',
            'waktu_serah' => $resep->waktu_serah ?? now(),
            'penerima_obat' => $resep->penerima_obat ?: $resep->nama,
            'user' => (string) auth()->id(),
            'pic' => auth()->user()?->name ?? 'System',
        ]);

        return $this->notifySuccess('Penjualan & penyerahan obat ' . $resep->kode . ' (' . $resep->nama . ') telah selesai.');
    }

    public function hapus(int $id)
    {
        try {
            $resep = ResepFarmasi::with('resepfarmasidetails')->findOrFail($id);
            $kode = $resep->kode;
            DB::transaction(function () use ($resep) {
                $oldQtyByObat = [];
                $metaByObat = [];
                foreach ($resep->resepfarmasidetails as $d) {
                    $oid = (int) $d->obat_id;
                    if ($oid > 0) {
                        $oldQtyByObat[$oid] = ($oldQtyByObat[$oid] ?? 0) + (int) $d->jumlah;
                        $metaByObat[$oid] = [
                            'stok_obat_id' => $d->stok_obat_id,
                            'no_batch' => $d->no_batch,
                            'tgl_expire' => $d->tgl_expire ? (string) $d->tgl_expire : null,
                        ];
                    }
                    $d->delete();
                }

                app(KartuStokService::class)->syncDispensingDelta(
                    oldQtyByObat: $oldQtyByObat,
                    newQtyByObat: [],
                    referensiTipe: 'PenjualanObat',
                    referensiId: $resep->id,
                    referensiKode: $resep->kode,
                    keterangan: 'Pembatalan Penjualan Apotek ' . $resep->kode . ' (' . $resep->nama . ')',
                    metaByObat: $metaByObat
                );

                $resep->delete();
            });

            return $this->notifySuccess("Transaksi penjualan {$kode} berhasil dibatalkan & stok obat telah dikembalikan di Kartu Stok.");
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal membatalkan transaksi: ' . $e->getMessage());
        }
    }

    public function mount(): void
    {
        $this->tanggal = now()->format('Y-m-d');
        $this->pengkajian = SatusehatFarmasiService::defaultPengkajianResep();
    }

    public function render()
    {
        $summary = [
            'order' => 0,
            'racik' => 0,
            'selesai' => 0,
            'omzet' => 0.0,
        ];

        $start = $this->tanggal ? Carbon::parse($this->tanggal)->startOfDay() : null;
        $end = $this->tanggal ? Carbon::parse($this->tanggal)->endOfDay() : null;

        if ($start && $end) {
            $subtotalSub = DB::table('resep_farmasi_details')
                ->whereNull('deleted_at')
                ->selectRaw('resep_id, COALESCE(SUM(subtotal), 0) AS total_obat')
                ->groupBy('resep_id');

            $statRow = ResepFarmasi::where('unit', 'FAR')
                ->whereBetween('waktu', [$start, $end])
                ->leftJoinSub($subtotalSub, 'tot', fn ($join) => $join->on('resep_farmasis.id', '=', 'tot.resep_id'))
                ->selectRaw('SUM(CASE WHEN resep_farmasis.status = 1 THEN 1 ELSE 0 END) AS order_cnt')
                ->selectRaw('SUM(CASE WHEN resep_farmasis.status = 2 THEN 1 ELSE 0 END) AS racik_cnt')
                ->selectRaw('SUM(CASE WHEN resep_farmasis.status = 3 THEN 1 ELSE 0 END) AS selesai_cnt')
                ->selectRaw('COALESCE(SUM(tot.total_obat), 0) AS total_omzet')
                ->first();

            $summary = [
                'order' => (int) ($statRow->order_cnt ?? 0),
                'racik' => (int) ($statRow->racik_cnt ?? 0),
                'selesai' => (int) ($statRow->selesai_cnt ?? 0),
                'omzet' => (float) ($statRow->total_omzet ?? 0),
            ];

            $query = ResepFarmasi::where('unit', 'FAR')
                ->whereBetween('waktu', [$start, $end])
                ->leftJoinSub($subtotalSub, 'tot', fn ($join) => $join->on('resep_farmasis.id', '=', 'tot.resep_id'))
                ->select('resep_farmasis.*')
                ->selectRaw('COALESCE(tot.total_obat, 0) AS total_biaya_obat')
                ->withCount('resepfarmasidetails');

            $keyword = trim((string) $this->search);
            if ($keyword !== '') {
                $like = '%' . $keyword . '%';
                $query->where(function ($q) use ($like) {
                    $q->where('resep_farmasis.nama', 'like', $like)
                        ->orWhere('resep_farmasis.norm', 'like', $like)
                        ->orWhere('resep_farmasis.kode', 'like', $like)
                        ->orWhere('resep_farmasis.namadokter', 'like', $like);
                });
            }

            if ($this->filterStatus !== '') {
                $query->where('resep_farmasis.status', $this->filterStatus);
            }

            $reseps = $query
                ->orderBy('resep_farmasis.status', 'asc')
                ->orderByDesc('resep_farmasis.waktu')
                ->paginate((int) $this->perPage);
        } else {
            $reseps = ResepFarmasi::whereRaw('1 = 0')->paginate((int) $this->perPage);
        }

        $apotekers = $this->form ? Apoteker::where('status', 1)->orderBy('nama')->get(['id', 'nama']) : collect();
        $telaahSchema = SatusehatFarmasiService::TELAAH_ITEMS;

        return view('livewire.apotek.penjualan-obat', compact('reseps', 'summary', 'apotekers', 'telaahSchema'))
            ->title('Penjualan Obat Apotek (Resep Luar & OTC)');
    }
}
