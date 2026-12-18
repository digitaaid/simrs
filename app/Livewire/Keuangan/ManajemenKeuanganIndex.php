<?php

namespace App\Livewire\Keuangan;

use App\Models\KeuanganAkun;
use App\Models\KeuanganPembayaran;
use App\Models\KeuanganTransaksi;
use App\Services\KeuanganService;
use App\Traits\WithActionNotification;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ManajemenKeuanganIndex extends Component
{
    use WithPagination, WithActionNotification;

    protected $paginationTheme = 'bootstrap';

    #[Url(as: 'tab')]
    public string $activeTab = 'jurnal'; // jurnal | piutang | coa

    public string $tgl_awal;
    public string $tgl_akhir;
    public string $filterJenis = '';
    public string $search = '';

    // Form Transaksi Jurnal / Kas Masuk-Keluar
    public bool $showModalTx = false;
    public ?int $txId = null;
    public string $txTanggal = '';
    public string $txJenis = 'PENGELUARAN';
    public $txAkunId = '';
    public $txAkunLawanId = '';
    public string $txKategori = '';
    public string $txDeskripsi = '';
    public string $txPihakTerkait = '';
    public string $txMetode = 'TUNAI';
    public float $txNominal = 0;

    // Form COA
    public bool $showModalCoa = false;
    public ?int $coaId = null;
    public string $coaKode = '';
    public string $coaNama = '';
    public string $coaTipe = 'beban';
    public string $coaKategori = '';
    public float $coaSaldoAwal = 0;
    public string $coaKeterangan = '';

    // Form Pelunasan Piutang
    public bool $showModalLunas = false;
    public ?int $lunasId = null;
    public string $lunasKwitansi = '';
    public float $lunasSisa = 0;
    public float $lunasNominal = 0;
    public string $lunasMetode = 'TRANSFER';
    public string $lunasReferensi = '';
    public string $lunasCatatan = '';

    public function mount(): void
    {
        $this->tgl_awal = now()->startOfMonth()->toDateString();
        $this->tgl_akhir = now()->toDateString();
        $this->txTanggal = now()->toDateString();
    }

    public function bukaTambahTx(string $jenis = 'PENGELUARAN'): void
    {
        $this->reset(['txId', 'txAkunId', 'txAkunLawanId', 'txKategori', 'txDeskripsi', 'txPihakTerkait']);
        $this->txTanggal = now()->toDateString();
        $this->txJenis = $jenis;
        $this->txMetode = 'TUNAI';
        $this->txNominal = 0;
        $this->showModalTx = true;
    }

    public function simpanTx(): void
    {
        $this->validateWithNotify([
            'txTanggal' => 'required|date',
            'txJenis' => 'required|in:PEMASUKAN,PENGELUARAN,JURNAL',
            'txAkunId' => 'required|exists:keuangan_akuns,id',
            'txDeskripsi' => 'required|string|max:255',
            'txNominal' => 'required|numeric|min:1',
        ]);

        try {
            $akun = KeuanganAkun::find($this->txAkunId);
            $payload = [
                'tanggal' => $this->txTanggal,
                'jenis' => $this->txJenis,
                'akun_id' => $this->txAkunId,
                'akun_lawan_id' => $this->txAkunLawanId ?: null,
                'kategori' => $this->txKategori ?: ($akun?->kategori ?? 'Operasional'),
                'deskripsi' => $this->txDeskripsi,
                'pihak_terkait' => $this->txPihakTerkait ?: null,
                'metode_bayar' => $this->txMetode,
                'nominal' => $this->txNominal,
                'status' => 'POSTED',
                'user_id' => auth()->id(),
                'pic' => auth()->user()?->name,
            ];

            if ($this->txId) {
                $tx = KeuanganTransaksi::findOrFail($this->txId);
                $tx->update($payload);
                $msg = "Transaksi {$tx->no_bukti} berhasil diperbarui.";
            } else {
                $payload['no_bukti'] = KeuanganTransaksi::generateNoBukti($this->txJenis);
                $tx = KeuanganTransaksi::create($payload);
                $msg = "Transaksi {$tx->no_bukti} berhasil dicatat ke Jurnal.";
            }

            $this->showModalTx = false;
            $this->notifySuccess($msg);
        } catch (\Throwable $e) {
            $this->notifyError('Gagal menyimpan transaksi: ' . $e->getMessage());
        }
    }

    public function batalTx(int $id): void
    {
        try {
            $tx = KeuanganTransaksi::findOrFail($id);
            $tx->update(['status' => 'BATAL']);
            $this->notifySuccess("Transaksi {$tx->no_bukti} dibatalkan.");
        } catch (\Throwable $e) {
            $this->notifyError('Gagal membatalkan transaksi: ' . $e->getMessage());
        }
    }

    public function bukaTambahCoa(?int $id = null): void
    {
        if ($id) {
            $a = KeuanganAkun::findOrFail($id);
            $this->coaId = $a->id;
            $this->coaKode = $a->kode;
            $this->coaNama = $a->nama;
            $this->coaTipe = $a->tipe;
            $this->coaKategori = (string) ($a->kategori ?? '');
            $this->coaSaldoAwal = (float) $a->saldo_awal;
            $this->coaKeterangan = (string) ($a->keterangan ?? '');
        } else {
            $this->reset(['coaId', 'coaKode', 'coaNama', 'coaKategori', 'coaKeterangan']);
            $this->coaTipe = 'beban';
            $this->coaSaldoAwal = 0;
        }
        $this->showModalCoa = true;
    }

    public function simpanCoa(): void
    {
        $uniqueRule = 'required|string|max:30|unique:keuangan_akuns,kode' . ($this->coaId ? ',' . $this->coaId : '');
        $this->validateWithNotify([
            'coaKode' => $uniqueRule,
            'coaNama' => 'required|string|max:150',
            'coaTipe' => 'required|in:aset,kewajiban,ekuitas,pendapatan,beban',
            'coaSaldoAwal' => 'numeric|min:0',
        ]);

        try {
            $payload = [
                'kode' => strtoupper(trim($this->coaKode)),
                'nama' => trim($this->coaNama),
                'tipe' => $this->coaTipe,
                'kategori' => trim($this->coaKategori) ?: null,
                'saldo_awal' => $this->coaSaldoAwal,
                'keterangan' => trim($this->coaKeterangan) ?: null,
                'is_active' => true,
            ];

            if ($this->coaId) {
                KeuanganAkun::findOrFail($this->coaId)->update($payload);
                $msg = "Akun {$payload['kode']} berhasil diperbarui.";
            } else {
                KeuanganAkun::create($payload);
                $msg = "Akun {$payload['kode']} berhasil ditambahkan.";
            }
            $this->showModalCoa = false;
            $this->notifySuccess($msg);
        } catch (\Throwable $e) {
            $this->notifyError('Gagal menyimpan akun COA: ' . $e->getMessage());
        }
    }

    public function bukaPelunasan(int $id): void
    {
        $p = KeuanganPembayaran::findOrFail($id);
        $this->lunasId = $p->id;
        $this->lunasKwitansi = $p->no_kwitansi;
        $this->lunasSisa = (float) $p->sisa_piutang;
        $this->lunasNominal = (float) $p->sisa_piutang;
        $this->lunasMetode = 'TRANSFER';
        $this->lunasReferensi = '';
        $this->lunasCatatan = '';
        $this->showModalLunas = true;
    }

    public function simpanPelunasan(KeuanganService $service): void
    {
        $this->validateWithNotify([
            'lunasNominal' => 'required|numeric|min:1',
            'lunasMetode' => 'required|string',
        ]);

        try {
            $p = KeuanganPembayaran::findOrFail($this->lunasId);
            $updated = $service->catatPelunasanPiutang($p, (float) $this->lunasNominal, $this->lunasMetode, $this->lunasReferensi ?: null, $this->lunasCatatan ?: null);
            $this->showModalLunas = false;
            $this->notifySuccess("Piutang {$updated->no_kwitansi} dicatat lunas/terbayar ({$updated->status}).");
        } catch (\Throwable $e) {
            $this->notifyError('Gagal mencatat pelunasan: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $txQuery = KeuanganTransaksi::with(['akun', 'akunLawan'])
            ->whereBetween('tanggal', [$this->tgl_awal, $this->tgl_akhir])
            ->when($this->filterJenis !== '', fn ($q) => $q->where('jenis', $this->filterJenis))
            ->when($this->search !== '', function ($q) {
                $term = '%' . $this->search . '%';
                $q->where(fn ($sub) => $sub->where('deskripsi', 'like', $term)
                    ->orWhere('no_bukti', 'like', $term)
                    ->orWhere('pihak_terkait', 'like', $term));
            });

        $totalMasuk = (float) (clone $txQuery)->where('status', 'POSTED')->where('jenis', 'PEMASUKAN')->sum('nominal');
        $totalKeluar = (float) (clone $txQuery)->where('status', 'POSTED')->where('jenis', 'PENGELUARAN')->sum('nominal');

        $transaksis = $txQuery->orderByDesc('tanggal')->orderByDesc('id')->paginate(15, ['*'], 'tx_page');

        $piutangs = KeuanganPembayaran::whereIn('status', ['PIUTANG', 'SEBAGIAN'])
            ->when($this->search !== '', function ($q) {
                $term = '%' . $this->search . '%';
                $q->where(fn ($sub) => $sub->where('nama_pasien', 'like', $term)
                    ->orWhere('no_kwitansi', 'like', $term)
                    ->orWhere('nama_jaminan', 'like', $term));
            })
            ->orderBy('tanggal_bayar')
            ->paginate(15, ['*'], 'piutang_page');

        $akuns = KeuanganAkun::orderBy('kode')->get();

        return view('livewire.keuangan.manajemen-keuangan-index', [
            'transaksis' => $transaksis,
            'piutangs' => $piutangs,
            'akuns' => $akuns,
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'saldoPeriode' => $totalMasuk - $totalKeluar,
            'tipeOptions' => KeuanganAkun::tipeOptions(),
        ])->title('Manajemen Keuangan & Akuntansi');
    }
}
