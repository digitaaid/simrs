<?php

declare(strict_types=1);

namespace App\Livewire\Farmasi;

use App\Models\Obat;
use App\Models\StokObat;
use App\Models\StokOpnameObat;
use App\Services\KartuStokService;
use App\Traits\WithActionNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class StokOpnameIndex extends Component
{
    use WithActionNotification;
    use WithPagination;

    public $search = '';
    public $filterDepo = '';
    public $form = false;

    public $obat_id = '';
    public $nama_obat = '';
    public $satuan = '';
    public $depo = 'FARMASI UTAMA';
    public $tgl_opname;
    public $selected_batch_id = '';
    public $no_batch = '';
    public $tgl_expire = '';
    public $stok_sistem = 0;
    public $stok_fisik = 0;
    public $selisih = 0;
    public $harga_satuan = 0;
    public $alasan = 'Penyesuaian Stok Fisik Rutin';
    public $keterangan = '';

    public function mount(): void
    {
        $this->tgl_opname = now()->format('Y-m-d');
        $obatIdParam = request('obat_id');
        if ($obatIdParam) {
            $this->obat_id = (string) $obatIdParam;
            $this->updatedObatId($this->obat_id);
            $this->stok_fisik = max(0, (int) $this->stok_sistem);
            $this->updatedStokFisik($this->stok_fisik);
            $this->alasan = 'Normalisasi Stok Minus / Penyesuaian Awal';
            $this->form = true;
        }
    }

    public function normalisasiStokMinus()
    {
        try {
            $countAdjusted = 0;
            DB::transaction(function () use (&$countAdjusted) {
                $minusObats = Obat::query()
                    ->where('stok_aktual', '<', 0)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                $now = now();
                $today = $now->format('Y-m-d');
                $userId = (string) Auth::id();
                $pic = Auth::user()?->name ?? 'System';
                $kartuStok = app(KartuStokService::class);

                foreach ($minusObats as $obat) {
                    $stokSistem = (int) $obat->stok_aktual;
                    $stokFisik = 0;
                    $selisih = $stokFisik - $stokSistem; // positif
                    if ($selisih <= 0) {
                        continue;
                    }

                    $konversi = max(1, (int) ($obat->konversi_satuan ?: 1));
                    $hargaSatuan = round(((float) ($obat->harga_beli ?? 0)) / $konversi, 2);
                    $nilaiSelisih = $selisih * $hargaSatuan;
                    $kodeOpname = 'OPN-NORM-' . $now->format('YmdHis') . '-' . $obat->id;

                    $stokAdj = StokObat::create([
                        'kode' => $kodeOpname,
                        'no_batch' => 'BATCH-NORM-OPNAME',
                        'obat_id' => (string) $obat->id,
                        'nama' => $obat->nama,
                        'depo' => 'FARMASI UTAMA',
                        'jenis_transaksi' => 'OPNAME',
                        'jumlah_kemasan' => (int) round($selisih / $konversi),
                        'jumlah_satuan' => $selisih,
                        'sisa_stok' => 0,
                        'harga_beli' => (int) ($obat->harga_beli ?? 0),
                        'pajak_ppn' => 0,
                        'diskon_beli' => 0,
                        'harga_pajak' => 0,
                        'total_harga' => (int) round($nilaiSelisih),
                        'tgl_input' => $today,
                        'tgl_expire' => null,
                        'keterangan' => "Normalisasi Stok Minus: Sistem {$stokSistem} -> Fisik 0",
                        'status' => '1',
                        'user' => $userId,
                        'pic' => $pic,
                    ]);

                    if ($selisih !== 0) {
                    $stokAdjustment = StokObat::create([
                        'kode' => $kodeOpname,
                        'no_batch' => $this->no_batch ?: 'BATCH-OPNAME',
                        'obat_id' => (string) $obat->id,
                        'nama' => $obat->nama,
                        'depo' => $this->depo,
                        'jenis_transaksi' => 'OPNAME',
                        'jumlah_kemasan' => (int) round($selisih / $konversi),
                        'jumlah_satuan' => $selisih,
                        'sisa_stok' => max(0, $selisih),
                        'harga_beli' => (int) ($obat->harga_beli ?? 0),
                        'pajak_ppn' => 0,
                        'diskon_beli' => 0,
                        'harga_pajak' => 0,
                        'total_harga' => (int) round($nilaiSelisih),
                        'tgl_input' => $this->tgl_opname,
                        'tgl_expire' => $this->tgl_expire ?: null,
                        'keterangan' => 'Stok Opname (' . $this->alasan . '): Sistem ' . $stokSistem . ' -> Fisik ' . $stokFisik,
                        'status' => '1',
                        'user' => (string) Auth::id(),
                        'pic' => Auth::user()?->name ?? 'System',
                    ]);
                    $stokObatAdjustmentId = $stokAdjustment->id;
                }

                $opname = StokOpnameObat::create([
                        'kode' => $kodeOpname,
                        'obat_id' => $obat->id,
                        'nama_obat' => $obat->nama,
                        'satuan' => $obat->satuan,
                        'depo' => 'FARMASI UTAMA',
                        'tgl_opname' => $today,
                        'no_batch' => 'BATCH-NORM-OPNAME',
                        'tgl_expire' => null,
                        'stok_sistem' => $stokSistem,
                        'stok_fisik' => $stokFisik,
                        'selisih' => $selisih,
                        'harga_satuan' => $hargaSatuan,
                        'nilai_selisih' => $nilaiSelisih,
                        'alasan' => 'Normalisasi Stok Minus Massal',
                        'keterangan' => 'Penyesuaian selisih historis obat masuk vs pemakaian resep',
                        'stok_obat_id' => $stokAdj->id,
                        'status' => 'FINAL',
                        'user' => $userId,
                        'pic' => $pic,
                    ]);

                    $kartuStok->catatMutasi(
                        obatId: (int) $obat->id,
                        jenisMutasi: 'OPNAME',
                        masuk: $selisih,
                        keluar: 0,
                        stokObatId: $stokAdj->id,
                        referensiTipe: 'StokOpnameObat',
                        referensiId: $opname->id,
                        referensiKode: $kodeOpname,
                        noBatch: 'BATCH-NORM-OPNAME',
                        tglExpire: null,
                        depo: 'FARMASI UTAMA',
                        keterangan: "Normalisasi Stok Minus Massal: Sistem {$stokSistem} -> Fisik 0",
                        enforceNonNegative: false,
                        adjustBatchSisa: false
                    );

                    $countAdjusted++;
                }
            });

            if ($countAdjusted === 0) {
                return $this->notifyWarning('Tidak ada obat dengan stok minus saat ini.');
            }

            $this->dispatch('refreshStokWidget');
            return $this->notifySuccess("Berhasil menormalisasi {$countAdjusted} obat bersaldo minus menjadi 0 melalui Berita Acara Stok Opname.");
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal normalisasi stok minus: ' . $e->getMessage());
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function tambah(): void
    {
        $this->reset([
            'obat_id', 'nama_obat', 'satuan', 'selected_batch_id', 'no_batch', 'tgl_expire',
            'stok_sistem', 'stok_fisik', 'selisih', 'harga_satuan', 'keterangan',
        ]);
        $this->depo = 'FARMASI UTAMA';
        $this->alasan = 'Penyesuaian Stok Fisik Rutin';
        $this->tgl_opname = now()->format('Y-m-d');
        $this->form = !$this->form;
    }

    public function updatedObatId($value): void
    {
        $this->selected_batch_id = '';
        $this->no_batch = '';
        $this->tgl_expire = '';

        if (!$value) {
            $this->stok_sistem = 0;
            $this->stok_fisik = 0;
            $this->selisih = 0;
            return;
        }

        $obat = Obat::withSum('stoks', 'jumlah_satuan')
            ->withSum('reseps', 'jumlah')
            ->find($value);

        if ($obat) {
            $this->nama_obat = $obat->nama;
            $this->satuan = (string) ($obat->satuan ?? '');
            $stokDepo = $obat->getStokByDepo((string) ($this->depo ?: 'FARMASI UTAMA'));
            $this->stok_sistem = $stokDepo;
            $this->stok_fisik = $stokDepo;
            $this->selisih = 0;
            $konversi = max(1, (int) ($obat->konversi_satuan ?: 1));
            $this->harga_satuan = round(((float) ($obat->harga_beli ?? 0)) / $konversi, 2);
        }
    }

    public function updatedDepo($value): void
    {
        if (!$this->obat_id) {
            return;
        }

        $obat = Obat::find($this->obat_id);
        if ($obat) {
            $stokDepo = $obat->getStokByDepo((string) ($value ?: 'FARMASI UTAMA'));
            $this->stok_sistem = $stokDepo;
            $this->stok_fisik = $stokDepo;
            $this->selisih = 0;
        }
    }

    public function updatedSelectedBatchId($value): void
    {
        if (!$value) {
            return;
        }

        $batch = StokObat::find($value);
        if ($batch && (int) $batch->obat_id === (int) $this->obat_id) {
            $this->no_batch = (string) ($batch->no_batch ?: $batch->kode);
            $this->tgl_expire = $batch->tgl_expire ? (string) $batch->tgl_expire : '';
            if ($batch->depo) {
                $this->depo = (string) $batch->depo;
            }
        }
    }

    public function updatedStokSistem($value): void
    {
        $this->selisih = ((int) $this->stok_fisik) - ((int) $value);
    }

    public function updatedStokFisik($value): void
    {
        $this->selisih = ((int) $value) - ((int) $this->stok_sistem);
    }

    public function simpan()
    {
        $this->validateWithNotify([
            'obat_id' => 'required|exists:obats,id',
            'tgl_opname' => 'required|date',
            'depo' => 'required|string|max:100',
            'stok_sistem' => 'required|integer',
            'stok_fisik' => 'required|integer|min:0',
            'alasan' => 'required|string|max:255',
        ], [
            'obat_id.required' => 'Pilih obat yang akan di-opname.',
            'stok_sistem.required' => 'Stok sistem wajib diisi.',
            'stok_fisik.required' => 'Stok fisik hasil perhitungan wajib diisi.',
        ]);

        try {
            DB::transaction(function () {
                $obat = Obat::whereKey($this->obat_id)->lockForUpdate()->firstOrFail();

                $stokSistem = (int) $this->stok_sistem;
                $stokFisik = (int) $this->stok_fisik;
                $selisih = $stokFisik - $stokSistem;
                $konversi = max(1, (int) ($obat->konversi_satuan ?: 1));
                $hargaSatuan = (float) ($this->harga_satuan ?: round(((float) $obat->harga_beli) / $konversi, 2));
                $nilaiSelisih = $selisih * $hargaSatuan;

                $kodeOpname = 'OPN-' . now()->format('YmdHis') . '-' . $obat->id;
                $stokObatAdjustmentId = null;

                if ($selisih !== 0) {
                    $stokAdjustment = StokObat::create([
                        'kode' => $kodeOpname,
                        'no_batch' => $this->no_batch ?: 'BATCH-OPNAME',
                        'obat_id' => (string) $obat->id,
                        'nama' => $obat->nama,
                        'depo' => $this->depo,
                        'jenis_transaksi' => 'OPNAME',
                        'jumlah_kemasan' => (int) round($selisih / $konversi),
                        'jumlah_satuan' => $selisih,
                        'sisa_stok' => max(0, $selisih),
                        'harga_beli' => (int) ($obat->harga_beli ?? 0),
                        'pajak_ppn' => 0,
                        'diskon_beli' => 0,
                        'harga_pajak' => 0,
                        'total_harga' => (int) round($nilaiSelisih),
                        'tgl_input' => $this->tgl_opname,
                        'tgl_expire' => $this->tgl_expire ?: null,
                        'keterangan' => 'Stok Opname (' . $this->alasan . '): Sistem ' . $stokSistem . ' -> Fisik ' . $stokFisik,
                        'status' => '1',
                        'user' => (string) Auth::id(),
                        'pic' => Auth::user()?->name ?? 'System',
                    ]);
                    $stokObatAdjustmentId = $stokAdjustment->id;
                }

                $opname = StokOpnameObat::create([
                    'kode' => $kodeOpname,
                    'obat_id' => $obat->id,
                    'nama_obat' => $obat->nama,
                    'satuan' => $obat->satuan,
                    'depo' => $this->depo,
                    'tgl_opname' => $this->tgl_opname,
                    'no_batch' => $this->no_batch ?: null,
                    'tgl_expire' => $this->tgl_expire ?: null,
                    'stok_sistem' => $stokSistem,
                    'stok_fisik' => $stokFisik,
                    'selisih' => $selisih,
                    'harga_satuan' => $hargaSatuan,
                    'nilai_selisih' => $nilaiSelisih,
                    'alasan' => $this->alasan,
                    'keterangan' => $this->keterangan,
                    'stok_obat_id' => $stokObatAdjustmentId,
                    'status' => 'FINAL',
                    'user' => (string) Auth::id(),
                    'pic' => Auth::user()?->name ?? 'System',
                ]);

                if ($selisih !== 0) {
                    $targetBatchId = $selisih < 0 && $this->selected_batch_id
                        ? (int) $this->selected_batch_id
                        : $stokObatAdjustmentId;

                    app(KartuStokService::class)->catatMutasi(
                        obatId: (int) $obat->id,
                        jenisMutasi: 'OPNAME',
                        masuk: $selisih > 0 ? $selisih : 0,
                        keluar: $selisih < 0 ? abs($selisih) : 0,
                        stokObatId: $targetBatchId,
                        referensiTipe: 'StokOpnameObat',
                        referensiId: $opname->id,
                        referensiKode: $kodeOpname,
                        noBatch: $this->no_batch ?: 'BATCH-OPNAME',
                        tglExpire: $this->tgl_expire ?: null,
                        depo: $this->depo,
                        keterangan: 'Stok Opname (' . $this->alasan . '): Sistem ' . $stokSistem . ' -> Fisik ' . $stokFisik,
                        enforceNonNegative: false,
                        adjustBatchSisa: $selisih < 0
                    );
                }
            });

            $this->form = false;
            $this->dispatch('refreshStokWidget');
            return $this->notifySuccess('Stok Opname obat ' . $this->nama_obat . ' berhasil disimpan & stok sistem telah disesuaikan.');
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal menyimpan Stok Opname: ' . $e->getMessage());
        }
    }

    public function hapus(int $id)
    {
        try {
            $opname = StokOpnameObat::findOrFail($id);
            $nama = $opname->nama_obat;
            DB::transaction(function () use ($opname) {
                $selisih = (int) $opname->selisih;
                if ($selisih !== 0) {
                    $restoreBatchId = null;
                    if ($selisih < 0) {
                        $restoreBatchId = StokObat::where('obat_id', $opname->obat_id)
                            ->where('id', '!=', $opname->stok_obat_id ?? 0)
                            ->where('jumlah_satuan', '>', 0)
                            ->when($opname->no_batch, fn ($q) => $q->where('no_batch', $opname->no_batch))
                            ->orderByDesc('id')
                            ->value('id');
                    }

                    app(KartuStokService::class)->catatMutasi(
                        obatId: (int) $opname->obat_id,
                        jenisMutasi: 'KOREKSI',
                        masuk: $selisih < 0 ? abs($selisih) : 0,
                        keluar: $selisih > 0 ? $selisih : 0,
                        stokObatId: $selisih < 0 ? ($restoreBatchId ? (int) $restoreBatchId : null) : ($opname->stok_obat_id ? (int) $opname->stok_obat_id : null),
                        referensiTipe: 'StokOpnameObat',
                        referensiId: $opname->id,
                        referensiKode: $opname->kode,
                        noBatch: $opname->no_batch,
                        tglExpire: $opname->tgl_expire ? (string) $opname->tgl_expire : null,
                        depo: $opname->depo ?: 'FARMASI UTAMA',
                        keterangan: 'Pembatalan Stok Opname ' . $opname->kode,
                        enforceNonNegative: false,
                        adjustBatchSisa: $selisih < 0 && $restoreBatchId !== null
                    );
                }
                if ($opname->stok_obat_id) {
                    StokObat::where('id', $opname->stok_obat_id)->delete();
                }
                $opname->delete();
            });

            $this->dispatch('refreshStokWidget');
            return $this->notifySuccess('Data Stok Opname ' . $nama . ' berhasil dibatalkan & Kartu Stok telah dikoreksi.');
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal menghapus Stok Opname: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $search = '%' . trim($this->search) . '%';
        $opnames = StokOpnameObat::query()
            ->when(trim($this->search) !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama_obat', 'like', $search)
                        ->orWhere('kode', 'like', $search)
                        ->orWhere('no_batch', 'like', $search)
                        ->orWhere('alasan', 'like', $search);
                });
            })
            ->when($this->filterDepo !== '', fn ($q) => $q->where('depo', $this->filterDepo))
            ->orderByDesc('tgl_opname')
            ->orderByDesc('id')
            ->paginate(15);

        $obats = $this->form
            ? Obat::where('status', 1)
                ->withSum('stoks', 'jumlah_satuan')
                ->withSum('reseps', 'jumlah')
                ->orderBy('nama')
                ->get()
            : collect();

        $batches = ($this->form && $this->obat_id)
            ? StokObat::where('obat_id', $this->obat_id)
                ->where('jumlah_satuan', '>', 0)
                ->orderByRaw('CASE WHEN sisa_stok > 0 THEN 0 ELSE 1 END ASC')
                ->orderBy('tgl_expire', 'asc')
                ->orderByDesc('id')
                ->limit(50)
                ->get()
            : collect();

        return view('livewire.farmasi.stok-opname-index', compact('opnames', 'obats', 'batches'))
            ->title('Stok Opname Farmasi');
    }
}
