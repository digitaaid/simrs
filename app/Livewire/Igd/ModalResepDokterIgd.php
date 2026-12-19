<?php

namespace App\Livewire\Igd;

use App\Models\FrekuensiObat;
use App\Models\Obat;
use App\Models\ResepObat;
use App\Models\ResepObatDetail;
use App\Models\WaktuObat;
use App\Traits\WithActionNotification;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalResepDokterIgd extends Component
{
    use WithActionNotification;

    public $searchingFrekuensi = [], $frekuensis = [];
    public $searchingObat = [], $obats = [];
    public $searchingWaktu = [], $waktus = [];
    public $kunjungan;
    public $resepobat;
    public $resepobatdetails = [];
    public $activeResepId = null;
    public $activeKodeResep = '';
    public $activeResepStatus = null;
    public bool $isLocked = false;
    public $iterasi = 0;
    public $catatan_resep = '';
    public $riwayatReseps = [];

    public $resepObat = [
        [
            'id' => '',
            'nama' => '',
            'frekuensi' => '',
            'waktu' => '',
            'harga' => '',
            'jumlah' => '',
            'keterangan' => '',
            'is_racikan' => false,
            'kelompok_racikan' => '',
            'nama_racikan' => '',
            'bentuk_racikan' => 'Puyer',
            'jumlah_racikan' => '',
            'pic' => '',
            'updated_at' => '',
        ]
    ];

    protected function generateNextKodeResep(): string
    {
        $baseKode = (string) $this->kunjungan->kode;
        $existingCodes = ResepObat::withTrashed()
            ->where('kunjungan_id', $this->kunjungan->id)
            ->pluck('kode')
            ->all();

        if (empty($existingCodes) && !ResepObat::withTrashed()->where('kode', $baseKode)->exists()) {
            return $baseKode;
        }

        $maxSuffix = 1;
        foreach ($existingCodes as $code) {
            if (preg_match('/-R(\d+)$/', (string) $code, $matches)) {
                $maxSuffix = max($maxSuffix, (int) $matches[1]);
            }
        }

        $next = $maxSuffix + 1;
        while (ResepObat::withTrashed()->where('kode', $baseKode . '-R' . $next)->exists()) {
            $next++;
        }

        return $baseKode . '-R' . $next;
    }

    public function resepBaru()
    {
        $this->activeResepId = null;
        $this->activeKodeResep = $this->generateNextKodeResep();
        $this->activeResepStatus = null;
        $this->isLocked = false;
        $this->iterasi = 0;
        $this->catatan_resep = '';
        $this->searchingObat = [];
        $this->searchingFrekuensi = [];
        $this->searchingWaktu = [];
        $this->resepObat = [
            [
                'id' => '',
                'nama' => '',
                'frekuensi' => '',
                'waktu' => '',
                'harga' => '',
                'jumlah' => '',
                'keterangan' => '',
                'is_racikan' => false,
                'kelompok_racikan' => '',
                'nama_racikan' => '',
                'bentuk_racikan' => 'Puyer',
                'jumlah_racikan' => '',
                'pic' => auth()->user()?->name ?? '',
                'updated_at' => now()->format('Y-m-d H:i'),
            ]
        ];
    }

    public function duplikasiResepAktif()
    {
        if (empty($this->resepObat)) {
            return $this->notifyWarning('Tidak ada item obat untuk diduplikasi.');
        }

        $sourceKode = $this->activeKodeResep ?: $this->kunjungan->kode;
        $copiedItems = [];
        foreach ($this->resepObat as $row) {
            if (trim((string) ($row['nama'] ?? '')) === '') {
                continue;
            }
            $copiedItems[] = [
                'id' => '',
                'nama' => $row['nama'] ?? '',
                'frekuensi' => $row['frekuensi'] ?? '',
                'waktu' => $row['waktu'] ?? '',
                'harga' => $row['harga'] ?? '',
                'jumlah' => $row['jumlah'] ?? '',
                'keterangan' => $row['keterangan'] ?? '',
                'is_racikan' => (bool) ($row['is_racikan'] ?? false),
                'kelompok_racikan' => $row['kelompok_racikan'] ?? '',
                'nama_racikan' => $row['nama_racikan'] ?? '',
                'bentuk_racikan' => $row['bentuk_racikan'] ?? 'Puyer',
                'jumlah_racikan' => $row['jumlah_racikan'] ?? '',
                'pic' => auth()->user()?->name ?? '',
                'updated_at' => now()->format('Y-m-d H:i'),
            ];
        }

        if (empty($copiedItems)) {
            return $this->notifyWarning('Tidak ada item obat yang valid untuk diduplikasi.');
        }

        $this->activeResepId = null;
        $this->activeKodeResep = $this->generateNextKodeResep();
        $this->activeResepStatus = null;
        $this->isLocked = false;
        $this->resepObat = $copiedItems;
        $this->searchingObat = [];
        $this->searchingFrekuensi = [];
        $this->searchingWaktu = [];

        return $this->notifySuccess("Item obat dari resep {$sourceKode} disalin ke draft resep baru ({$this->activeKodeResep}). Silakan sesuaikan lalu klik Simpan Resep.");
    }

    public function hapusResepAktif()
    {
        if (!$this->activeResepId) {
            return $this->notifyWarning('Belum ada resep tersimpan yang dipilih.');
        }

        $resep = ResepObat::where('kunjungan_id', $this->kunjungan->id)->find($this->activeResepId);
        if (!$resep) {
            return $this->notifyWarning('Resep tidak ditemukan.');
        }

        if (in_array((string) $resep->status, ['2', '3'], true)) {
            return $this->notifyWarning('Resep yang sudah diproses/diserahkan farmasi tidak dapat dihapus.');
        }

        try {
            $kodeHapus = $resep->kode;
            $resep->resepobatdetails()->delete();
            $resep->delete();
            $this->get_resepobat();
            return $this->notifySuccess("Resep {$kodeHapus} berhasil dihapus.");
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal menghapus resep: ' . $e->getMessage());
        }
    }

    public function pilihResepHistory(int $resepId)
    {
        $resep = ResepObat::with('resepobatdetails')->where('kunjungan_id', $this->kunjungan->id)->find($resepId);
        if (!$resep) {
            return;
        }
        $this->loadResepModel($resep);
    }

    protected function loadResepModel(ResepObat $resep): void
    {
        $this->activeResepId = $resep->id;
        $this->activeKodeResep = $resep->kode;
        $this->activeResepStatus = (string) ($resep->status ?? '1');
        $this->isLocked = in_array($this->activeResepStatus, ['2', '3'], true);
        $this->iterasi = (int) ($resep->iterasi ?? 0);
        $this->catatan_resep = (string) ($resep->catatan_resep ?? '');
        $this->searchingObat = [];
        $this->searchingFrekuensi = [];
        $this->searchingWaktu = [];
        $this->resepObat = [];
        foreach ($resep->resepobatdetails as $value) {
            $this->resepObat[] = [
                'id' => $value->id,
                'nama' => $value->nama,
                'frekuensi' => $value->frekuensi,
                'waktu' => $value->waktu,
                'harga' => $value->harga,
                'jumlah' => $value->jumlah,
                'keterangan' => $value->keterangan,
                'is_racikan' => (bool) $value->is_racikan,
                'kelompok_racikan' => $value->kelompok_racikan ?? '',
                'nama_racikan' => $value->nama_racikan ?? '',
                'bentuk_racikan' => $value->bentuk_racikan ?? 'Puyer',
                'jumlah_racikan' => $value->jumlah_racikan ?? '',
                'pic' => $value->pic,
                'updated_at' => $value->updated_at,
            ];
        }
        if (empty($this->resepObat) && !$this->isLocked) {
            $this->tambah();
        }
    }

    public function simpan()
    {
        if ($this->activeResepId) {
            $existing = ResepObat::find($this->activeResepId);
            if ($existing && in_array((string) $existing->status, ['2', '3'], true)) {
                $this->activeResepStatus = (string) $existing->status;
                $this->isLocked = true;
                return $this->notifyWarning('Resep ini sudah diproses/diserahkan oleh farmasi dan tidak dapat diubah. Gunakan tombol "Duplikasi Resep" atau "Buat Resep Harian Baru".');
            }
        }

        if ($this->isLocked) {
            return $this->notifyWarning('Resep ini sudah dikunci karena telah diproses farmasi.');
        }
        $this->resepObat = array_values(array_filter(
            is_array($this->resepObat) ? $this->resepObat : [],
            fn ($row) => trim((string) ($row['nama'] ?? '')) !== ''
                || trim((string) ($row['jumlah'] ?? '')) !== ''
        ));

        if (empty($this->resepObat)) {
            return $this->notifyWarning('Tambahkan minimal 1 item obat sebelum menyimpan resep.');
        }

        $this->validateWithNotify([
            'resepObat.*.nama' => 'required',
            'resepObat.*.jumlah' => 'required|numeric|min:1',
        ], [
            'resepObat.*.nama.required' => 'Nama obat wajib diisi.',
            'resepObat.*.jumlah.required' => 'Jumlah obat wajib diisi.',
        ]);

        $kunjungan = $this->kunjungan;
        try {
            $hasRacikan = collect($this->resepObat)->contains(fn ($r) => !empty($r['is_racikan']));
            $jenisResep = $hasRacikan ? 'Racikan' : 'Non Racikan';
            $kodeResep = $this->activeKodeResep ?: $kunjungan->kode;

            $resep = ResepObat::updateOrCreate([
                'kode' => $kodeResep,
            ], [
                'antrian_id' => $kunjungan->id,
                'kunjungan_id' => $kunjungan->id,
                'kodebooking' => $kunjungan->kode,
                'kodekunjungan' => $kunjungan->kode,
                'counter' => $kunjungan->counter,
                'norm' => $kunjungan->norm,
                'nama' => $kunjungan->nama,
                'gender' => $kunjungan->gender,
                'tgl_lahir' => $kunjungan->tgl_lahir,
                'waktu' => now(),
                'dokter' => $kunjungan->dokter,
                'namadokter' => $kunjungan->dokters?->nama,
                'unit' => $kunjungan->unit,
                'namaunit' => $kunjungan->units?->nama,
                'user' => auth()->user()->id,
                'pic' => auth()->user()->name,
                'status' => '1',
                'jenis_resep' => $jenisResep,
                'iterasi' => (int) ($this->iterasi ?? 0),
                'catatan_resep' => $this->catatan_resep,
            ]);

            $resepObatIds = collect($this->resepObat)->pluck('id')->filter()->toArray();
            $resep->resepobatdetails()->whereNotIn('id', $resepObatIds)->delete();

            foreach ($this->resepObat as $key => $value) {
                $obat = Obat::where('nama', $this->resepObat[$key]['nama'])->first();
                $harga = (float) ($obat->harga_jual ?? $this->resepObat[$key]['harga'] ?? 0);
                $qty = (int) $this->resepObat[$key]['jumlah'];
                $isRacik = !empty($this->resepObat[$key]['is_racikan']);

                ResepObatDetail::updateOrCreate([
                    'id' => $this->resepObat[$key]['id'] ?: null,
                    'resep_id' => $resep->id,
                    'koderesep' => $resep->kode,
                ], [
                    'kunjungan_id' => $kunjungan->id,
                    'antrian_id' => $kunjungan->id,
                    'nama' => $this->resepObat[$key]['nama'],
                    'jaminan' => $kunjungan->jaminan,
                    'jumlah' => $qty,
                    'frekuensi' => $this->resepObat[$key]['frekuensi'] ?? null,
                    'waktu' => $this->resepObat[$key]['waktu'] ?? null,
                    'keterangan' => $this->resepObat[$key]['keterangan'] ?? null,
                    'obat_id' => $obat->id ?? 0,
                    'kode_kfa' => $obat?->kode_kfa,
                    'rute_kode' => $obat?->rute_kode,
                    'dosis_nilai' => $obat?->dosis_numerator_nilai,
                    'dosis_unit' => $obat?->satuan ?: $obat?->dosis_numerator_satuan,
                    'harga' => $harga,
                    'subtotal' => $harga * $qty,
                    'klasifikasi' => $obat->jenisobat ?? 'Obat',
                    'is_racikan' => $isRacik,
                    'kelompok_racikan' => $isRacik ? ($this->resepObat[$key]['kelompok_racikan'] ?? 'R1') : null,
                    'nama_racikan' => $isRacik ? ($this->resepObat[$key]['nama_racikan'] ?? 'Racikan 1') : null,
                    'bentuk_racikan' => $isRacik ? ($this->resepObat[$key]['bentuk_racikan'] ?? 'Puyer') : null,
                    'jumlah_racikan' => $isRacik ? (int) ($this->resepObat[$key]['jumlah_racikan'] ?? 10) : null,
                    'user' => auth()->user()->id,
                    'pic' => auth()->user()->name,
                ]);
                if (!empty($this->resepObat[$key]['frekuensi'])) {
                    FrekuensiObat::updateOrCreate([
                        'nama' => $this->resepObat[$key]['frekuensi'],
                    ]);
                }
                if (!empty($this->resepObat[$key]['waktu'])) {
                    WaktuObat::updateOrCreate([
                        'nama' => $this->resepObat[$key]['waktu'],
                    ]);
                }
            }

            $this->activeResepId = $resep->id;
            $this->activeKodeResep = $resep->kode;
            $this->refreshRiwayatReseps();
            $this->loadResepModel($resep->fresh('resepobatdetails'));
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal menyimpan resep obat: ' . $e->getMessage());
        }
        return $this->notifySuccess('Resep obat (' . $this->activeKodeResep . ') atas nama pasien ' . $kunjungan->nama . ' berhasil disimpan.');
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
                ->limit(20)
                ->get()
                ->map(fn ($item) => ['nama' => $item->nama])
                ->toArray();
            if (empty($this->waktus)) {
                $this->searchingWaktu[$index] = false;
            }
        } catch (\Throwable $th) {
            $this->waktus = [];
            $this->searchingWaktu[$index] = false;
            return flash($th->getMessage(), 'danger');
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
                ->limit(20)
                ->get()
                ->map(fn ($item) => ['nama' => $item->nama])
                ->toArray();
            if (empty($this->frekuensis)) {
                $this->searchingFrekuensi[$index] = false;
            }
        } catch (\Throwable $th) {
            $this->frekuensis = [];
            $this->searchingFrekuensi[$index] = false;
            return flash($th->getMessage(), 'danger');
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
            $this->obats = Obat::where('nama', 'like', '%' . $query . '%')
                ->withSum('stoks', 'jumlah_satuan')
                ->withSum('reseps', 'jumlah')
                ->limit(20)
                ->get()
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
            return flash($th->getMessage(), 'danger');
        }
    }

    public function hapus($index)
    {
        if ($this->isLocked) {
            return;
        }
        unset($this->resepObat[$index]);
        $this->resepObat = array_values($this->resepObat);
    }

    public function tambah()
    {
        if ($this->isLocked) {
            return;
        }
        $this->resepObat[] = [
            'id' => '',
            'nama' => '',
            'frekuensi' => '',
            'waktu' => '',
            'harga' => '',
            'jumlah' => '',
            'keterangan' => '',
            'is_racikan' => false,
            'kelompok_racikan' => '',
            'nama_racikan' => '',
            'bentuk_racikan' => 'Puyer',
            'jumlah_racikan' => '',
            'pic' => auth()->user()?->name ?? '',
            'updated_at' => now()->format('Y-m-d H:i'),
        ];
    }

    protected function refreshRiwayatReseps(): void
    {
        $this->riwayatReseps = ResepObat::withCount('resepobatdetails')
            ->where('kunjungan_id', $this->kunjungan->id)
            ->orderByDesc('id')
            ->get()
            ->map(fn ($r) => [
                'id' => $r->id,
                'kode' => $r->kode,
                'waktu' => $r->waktu,
                'jenis_resep' => $r->jenis_resep ?? 'Non Racikan',
                'status' => $r->status,
                'count' => $r->resepobatdetails_count,
                'pic' => $r->pic,
            ])
            ->toArray();
    }

    public function get_resepobat()
    {
        $this->refreshRiwayatReseps();
        $latest = ResepObat::with('resepobatdetails')
            ->where('kunjungan_id', $this->kunjungan->id)
            ->orderByDesc('id')
            ->first();

        if ($latest) {
            $this->loadResepModel($latest);
        } else {
            $this->activeResepId = null;
            $this->activeKodeResep = $this->generateNextKodeResep();
            $this->activeResepStatus = null;
            $this->isLocked = false;
            $this->iterasi = 0;
            $this->catatan_resep = '';
            $this->resepObat = [];
            $this->tambah();
        }
    }

    public function mount($kunjungan)
    {
        $this->kunjungan = $kunjungan;
        $this->get_resepobat();
    }

    public function render()
    {
        return view('livewire.igd.modal-resep-dokter-igd');
    }
}
