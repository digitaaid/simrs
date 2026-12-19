<?php

namespace App\Livewire\Keuangan;

use App\Models\KeuanganPembayaran;
use App\Models\Kunjungan;
use App\Models\Layanan;
use App\Models\ResepFarmasi;
use App\Services\KasirShiftService;
use App\Services\KeuanganService;
use App\Traits\WithActionNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class TransaksiKasirIndex extends Component
{
    use WithPagination, WithActionNotification;

    protected $paginationTheme = 'bootstrap';

    public string $activeTab = 'antrean'; // antrean | riwayat
    public string $tgl_awal;
    public string $tgl_akhir;
    public string $filterSumber = '';
    public string $filterMetode = '';
    public string $filterStatus = '';
    public string $search = '';

    // Modal Pembayaran Kasir
    public bool $showModalBayar = false;
    public string $bayarSumber = 'rajal';
    public ?int $bayarKunjunganId = null;
    public ?int $bayarResepFarmasiId = null;
    public string $bayarKode = '';
    public string $bayarNorm = '';
    public string $bayarNamaPasien = '';
    public string $bayarJaminanKode = '';
    public string $bayarNamaJaminan = '';
    public string $bayarUnitNama = '';
    public float $bayarTotalLayanan = 0;
    public float $bayarTotalFarmasi = 0;
    public float $bayarDiskon = 0;
    public float $bayarTotalTagihan = 0;
    public float $bayarJumlahBayar = 0;
    public string $bayarMetode = 'TUNAI';
    public string $bayarNoReferensi = '';
    public string $bayarCatatan = '';

    // Modal Pelunasan Piutang
    public bool $showModalPelunasan = false;
    public ?int $pelunasanId = null;
    public string $pelunasanKwitansi = '';
    public float $pelunasanSisa = 0;
    public float $pelunasanNominal = 0;
    public string $pelunasanMetode = 'TRANSFER';
    public string $pelunasanReferensi = '';
    public string $pelunasanCatatan = '';

    public function mount(): void
    {
        $this->tgl_awal = now()->startOfMonth()->toDateString();
        $this->tgl_akhir = now()->toDateString();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedBayarDiskon(): void
    {
        $this->recalcTagihan();
    }

    public function updatedBayarMetode(string $value): void
    {
        if (in_array($value, ['BPJS', 'ASURANSI', 'PIUTANG'], true)) {
            $this->bayarJumlahBayar = 0;
        } else {
            $this->bayarJumlahBayar = $this->bayarTotalTagihan;
        }
    }

    protected function recalcTagihan(): void
    {
        $bruto = $this->bayarTotalLayanan + $this->bayarTotalFarmasi;
        $diskon = max(0, min((float) $this->bayarDiskon, $bruto));
        $this->bayarDiskon = $diskon;
        $this->bayarTotalTagihan = max(0, $bruto - $diskon);
        if (!in_array($this->bayarMetode, ['BPJS', 'ASURANSI', 'PIUTANG'], true)) {
            $this->bayarJumlahBayar = $this->bayarTotalTagihan;
        }
    }

    public function bukaBayarKunjungan(int $kunjunganId): void
    {
        $kunjungan = Kunjungan::with(['units', 'jaminans', 'pasien'])->find($kunjunganId);
        if (!$kunjungan) {
            $this->notifyError('Data kunjungan tidak ditemukan.');
            return;
        }

        $totalLayanan = (float) $kunjungan->episodeLayanans()->sum('subtotal');
        $totalFarmasi = (float) $kunjungan->episodeResepDetails()->sum('subtotal');

        $this->bayarSumber = match ((string) $kunjungan->jeniskunjungan) {
            '5' => 'igd',
            '6' => 'ranap',
            default => 'rajal',
        };
        $this->bayarKunjunganId = $kunjungan->id;
        $this->bayarResepFarmasiId = null;
        $this->bayarKode = (string) $kunjungan->kode;
        $this->bayarNorm = (string) ($kunjungan->norm ?? '');
        $this->bayarNamaPasien = (string) ($kunjungan->nama ?? '-');
        $this->bayarJaminanKode = (string) ($kunjungan->jaminan ?? '');
        $this->bayarNamaJaminan = (string) ($kunjungan->jaminans?->nama ?? $kunjungan->jaminan ?? 'Umum');
        $this->bayarUnitNama = (string) ($kunjungan->units?->nama ?? strtoupper($this->bayarSumber));
        $this->bayarTotalLayanan = $totalLayanan;
        $this->bayarTotalFarmasi = $totalFarmasi;
        $this->bayarDiskon = 0;
        $this->bayarTotalTagihan = $totalLayanan + $totalFarmasi;

        $isBpjs = stripos($this->bayarNamaJaminan, 'bpjs') !== false || stripos($this->bayarNamaJaminan, 'jkn') !== false;
        $this->bayarMetode = $isBpjs ? 'BPJS' : 'TUNAI';
        $this->bayarJumlahBayar = $isBpjs ? 0 : $this->bayarTotalTagihan;
        $this->bayarNoReferensi = (string) ($kunjungan->sep ?? '');
        $this->bayarCatatan = '';
        $this->showModalBayar = true;
    }

    public function bukaBayarApotek(int $resepFarmasiId): void
    {
        $resep = ResepFarmasi::with('resepfarmasidetails')->find($resepFarmasiId);
        if (!$resep) {
            $this->notifyError('Data penjualan apotek tidak ditemukan.');
            return;
        }

        $totalFarmasi = (float) $resep->resepfarmasidetails->sum('subtotal');
        $this->bayarSumber = 'apotek';
        $this->bayarKunjunganId = $resep->kunjungan_id ? (int) $resep->kunjungan_id : null;
        $this->bayarResepFarmasiId = $resep->id;
        $this->bayarKode = (string) $resep->kode;
        $this->bayarNorm = (string) ($resep->norm ?? '');
        $this->bayarNamaPasien = (string) ($resep->nama ?? 'Pembeli Apotek');
        $this->bayarJaminanKode = '';
        $this->bayarNamaJaminan = 'Umum / Apotek';
        $this->bayarUnitNama = 'Apotek / Farmasi';
        $this->bayarTotalLayanan = 0;
        $this->bayarTotalFarmasi = $totalFarmasi;
        $this->bayarDiskon = 0;
        $this->bayarTotalTagihan = $totalFarmasi;
        $this->bayarMetode = 'TUNAI';
        $this->bayarJumlahBayar = $totalFarmasi;
        $this->bayarNoReferensi = '';
        $this->bayarCatatan = '';
        $this->showModalBayar = true;
    }

    public function simpanPembayaran(KeuanganService $service): void
    {
        $this->validateWithNotify([
            'bayarNamaPasien' => 'required|string',
            'bayarMetode' => 'required|string',
            'bayarDiskon' => 'numeric|min:0',
            'bayarJumlahBayar' => 'numeric|min:0',
        ]);

        try {
            $pembayaran = DB::transaction(function () use ($service) {
                $tagihan = max(0, ($this->bayarTotalLayanan + $this->bayarTotalFarmasi) - $this->bayarDiskon);
                $bayar = max(0, (float) $this->bayarJumlahBayar);
                $kembalian = $bayar > $tagihan ? ($bayar - $tagihan) : 0;
                $sisaPiutang = $bayar < $tagihan ? ($tagihan - $bayar) : 0;

                if ($sisaPiutang <= 0) {
                    $status = 'LUNAS';
                } elseif ($bayar > 0) {
                    $status = 'SEBAGIAN';
                } else {
                    $status = 'PIUTANG';
                }

                $activeShiftId = app(KasirShiftService::class)->getActiveShift()?->id;

                $record = KeuanganPembayaran::create([
                    'no_kwitansi' => KeuanganPembayaran::generateNoKwitansi($this->bayarSumber),
                    'tanggal_bayar' => now(),
                    'sumber' => $this->bayarSumber,
                    'kunjungan_id' => $this->bayarKunjunganId,
                    'kode_kunjungan' => $this->bayarKode,
                    'resep_farmasi_id' => $this->bayarResepFarmasiId,
                    'norm' => $this->bayarNorm ?: null,
                    'nama_pasien' => $this->bayarNamaPasien,
                    'jaminan_kode' => $this->bayarJaminanKode ?: null,
                    'nama_jaminan' => $this->bayarNamaJaminan,
                    'unit_nama' => $this->bayarUnitNama,
                    'total_layanan' => $this->bayarTotalLayanan,
                    'total_farmasi' => $this->bayarTotalFarmasi,
                    'diskon' => $this->bayarDiskon,
                    'total_tagihan' => $tagihan,
                    'jumlah_bayar' => $bayar,
                    'kembalian' => $kembalian,
                    'sisa_piutang' => $sisaPiutang,
                    'metode_bayar' => $this->bayarMetode,
                    'status' => $status,
                    'no_referensi' => $this->bayarNoReferensi ?: null,
                    'catatan' => $this->bayarCatatan ?: null,
                    'user_id' => auth()->id(),
                    'kasir_shift_id' => $activeShiftId,
                    'pic' => auth()->user()?->name,
                ]);

                if ($this->bayarKunjunganId) {
                    $kunjungan = Kunjungan::find($this->bayarKunjunganId);
                    if ($kunjungan) {
                        $episodeIds = $kunjungan->resolveEpisodeKunjunganIds();
                        $updateData = ['user4' => auth()->id()];
                        if ($activeShiftId) {
                            $updateData['kasir_shift_id'] = $activeShiftId;
                        }
                        Kunjungan::whereIn('id', $episodeIds)->update($updateData);
                        Layanan::whereIn('kunjungan_id', $episodeIds)
                            ->whereNull('tgl_verifikasi')
                            ->update([
                                'tgl_verifikasi' => now(),
                                'tgl_transaksi' => now(),
                            ]);
                    }
                }

                $service->postingPembayaranKeJurnal($record);

                return $record;
            });

            $this->showModalBayar = false;
            $this->activeTab = 'riwayat';
            $this->notifySuccess("Pembayaran {$pembayaran->no_kwitansi} berhasil dicatat ({$pembayaran->status}).");
        } catch (\Throwable $e) {
            $this->notifyError('Gagal menyimpan pembayaran: ' . $e->getMessage());
        }
    }

    public function bukaPelunasan(int $pembayaranId): void
    {
        $p = KeuanganPembayaran::find($pembayaranId);
        if (!$p || (float) $p->sisa_piutang <= 0) {
            $this->notifyWarning('Tagihan ini sudah lunas atau tidak ditemukan.');
            return;
        }
        $this->pelunasanId = $p->id;
        $this->pelunasanKwitansi = $p->no_kwitansi;
        $this->pelunasanSisa = (float) $p->sisa_piutang;
        $this->pelunasanNominal = (float) $p->sisa_piutang;
        $this->pelunasanMetode = 'TRANSFER';
        $this->pelunasanReferensi = '';
        $this->pelunasanCatatan = '';
        $this->showModalPelunasan = true;
    }

    public function simpanPelunasan(KeuanganService $service): void
    {
        $this->validateWithNotify([
            'pelunasanNominal' => 'required|numeric|min:1',
            'pelunasanMetode' => 'required|string',
        ]);

        try {
            $p = KeuanganPembayaran::findOrFail($this->pelunasanId);
            $updated = $service->catatPelunasanPiutang(
                $p,
                (float) $this->pelunasanNominal,
                $this->pelunasanMetode,
                $this->pelunasanReferensi ?: null,
                $this->pelunasanCatatan ?: null
            );
            $this->showModalPelunasan = false;
            $this->notifySuccess("Pelunasan {$updated->no_kwitansi} berhasil dicatat. Status: {$updated->status}.");
        } catch (\Throwable $e) {
            $this->notifyError('Gagal mencatat pelunasan: ' . $e->getMessage());
        }
    }

    public function batalPembayaran(int $id): void
    {
        try {
            $p = KeuanganPembayaran::findOrFail($id);
            $p->update(['status' => 'BATAL']);
            \App\Models\KeuanganTransaksi::where('referensi_type', 'pembayaran')
                ->where('referensi_id', $p->id)
                ->update(['status' => 'BATAL']);
            $this->notifySuccess("Kwitansi {$p->no_kwitansi} dibatalkan.");
        } catch (\Throwable $e) {
            $this->notifyError('Gagal membatalkan kwitansi: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $start = Carbon::parse($this->tgl_awal)->startOfDay();
        $end = Carbon::parse($this->tgl_akhir)->endOfDay();

        $paidKunjunganIds = KeuanganPembayaran::whereNotNull('kunjungan_id')
            ->where('status', '!=', 'BATAL')
            ->pluck('kunjungan_id')
            ->all();

        $antreanKunjungans = Kunjungan::with(['units', 'jaminans'])
            ->withSum('layanans', 'subtotal')
            ->withSum('resepfarmasidetails', 'subtotal')
            ->whereBetween('tgl_masuk', [$start, $end])
            ->where('status', '!=', 99)
            ->when(!empty($paidKunjunganIds), fn ($q) => $q->whereNotIn('id', $paidKunjunganIds))
            ->when($this->filterSumber === 'rajal', fn ($q) => $q->whereNotIn('jeniskunjungan', [5, 6]))
            ->when($this->filterSumber === 'igd', fn ($q) => $q->where('jeniskunjungan', 5))
            ->when($this->filterSumber === 'ranap', fn ($q) => $q->where('jeniskunjungan', 6))
            ->when($this->search !== '', function ($q) {
                $term = '%' . $this->search . '%';
                $q->where(fn ($sub) => $sub->where('nama', 'like', $term)->orWhere('norm', 'like', $term)->orWhere('kode', 'like', $term));
            })
            ->orderByDesc('tgl_masuk')
            ->paginate(15, ['*'], 'antrean_page');

        $riwayatQuery = KeuanganPembayaran::whereBetween('tanggal_bayar', [$start, $end])
            ->when($this->filterSumber !== '', fn ($q) => $q->where('sumber', $this->filterSumber))
            ->when($this->filterMetode !== '', fn ($q) => $q->where('metode_bayar', $this->filterMetode))
            ->when($this->filterStatus !== '', fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->search !== '', function ($q) {
                $term = '%' . $this->search . '%';
                $q->where(fn ($sub) => $sub->where('nama_pasien', 'like', $term)
                    ->orWhere('norm', 'like', $term)
                    ->orWhere('no_kwitansi', 'like', $term)
                    ->orWhere('kode_kunjungan', 'like', $term));
            });

        $ringkasanRiwayat = [
            'total_tagihan' => (float) (clone $riwayatQuery)->where('status', '!=', 'BATAL')->sum('total_tagihan'),
            'total_bayar' => (float) (clone $riwayatQuery)->where('status', '!=', 'BATAL')->sum(DB::raw('LEAST(jumlah_bayar, total_tagihan)')),
            'total_piutang' => (float) (clone $riwayatQuery)->where('status', '!=', 'BATAL')->sum('sisa_piutang'),
            'jumlah_lunas' => (int) (clone $riwayatQuery)->where('status', 'LUNAS')->count(),
        ];

        $riwayats = $riwayatQuery->orderByDesc('tanggal_bayar')->paginate(15, ['*'], 'riwayat_page');

        return view('livewire.keuangan.transaksi-kasir-index', [
            'antreanKunjungans' => $antreanKunjungans,
            'riwayats' => $riwayats,
            'ringkasanRiwayat' => $ringkasanRiwayat,
            'metodeOptions' => KeuanganPembayaran::metodeOptions(),
        ])->title('Transaksi Penjualan & Kasir Terpadu');
    }
}
