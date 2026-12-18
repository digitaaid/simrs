<?php

namespace App\Livewire\Keuangan;

use App\Models\Dokter;
use App\Models\KeuanganAkun;
use App\Models\KeuanganPayroll;
use App\Models\KeuanganTransaksi;
use App\Models\Layanan;
use App\Models\Pegawai;
use App\Models\Perawat;
use App\Models\ShiftPegawai;
use App\Models\User;
use App\Traits\WithActionNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class PayrollKepegawaianIndex extends Component
{
    use WithPagination, WithActionNotification;

    protected $paginationTheme = 'bootstrap';

    public string $periode;
    public string $search = '';
    public float $persenJasaMedis = 30;

    // Modal Edit / Tambah Slip
    public bool $showModal = false;
    public ?int $editId = null;
    public string $nama_pegawai = '';
    public string $jabatan = '';
    public string $departemen = '';
    public int $hari_hadir = 0;
    public float $gaji_pokok = 0;
    public float $tunjangan = 0;
    public float $jasa_medis = 0;
    public float $lembur_insentif = 0;
    public float $potongan_bpjs = 0;
    public float $potongan_pajak = 0;
    public float $potongan_lain = 0;
    public string $catatan = '';

    public function mount(): void
    {
        $this->periode = now()->format('Y-m');
    }

    /**
     * Generate otomatis draft payroll & perhitungan jasa medis dari absensi + layanan tindakan periode berjalan.
     */
    public function generatePeriode(): void
    {
        try {
            $start = Carbon::createFromFormat('Y-m', $this->periode)->startOfMonth();
            $end = $start->copy()->endOfMonth();
            $persen = max(0, min(100, (float) $this->persenJasaMedis)) / 100;

            $created = 0;
            $users = User::with('roles')->orderBy('name')->get();
            $pegawaiByUser = Pegawai::all()->keyBy('user_id');
            $dokterUserIds = Dokter::whereNotNull('user_id')->pluck('user_id')->all();
            $perawatUserIds = Perawat::whereNotNull('user_id')->pluck('user_id')->all();

            // Hitung kehadiran dari shift_pegawais (jika ada)
            $hadirByUser = ShiftPegawai::whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
                ->whereNotNull('absensi_masuk')
                ->selectRaw('user_id, COUNT(*) as jml')
                ->groupBy('user_id')
                ->pluck('jml', 'user_id');

            // Hitung omzet tindakan per pelaksana_user_id dari layanans
            $omzetByUser = Layanan::whereBetween('tgl_input', [$start, $end])
                ->whereNotNull('pelaksana_user_id')
                ->selectRaw('pelaksana_user_id, COALESCE(SUM(subtotal), 0) as total')
                ->groupBy('pelaksana_user_id')
                ->pluck('total', 'pelaksana_user_id');

            foreach ($users as $u) {
                $exists = KeuanganPayroll::where('periode', $this->periode)
                    ->where('user_id', $u->id)
                    ->exists();
                if ($exists) {
                    continue;
                }

                $peg = $pegawaiByUser[$u->id] ?? null;
                $jabatan = in_array($u->id, $dokterUserIds, true)
                    ? 'Dokter'
                    : (in_array($u->id, $perawatUserIds, true)
                        ? 'Perawat'
                        : ($u->roles->first()?->name ?? 'Pegawai'));

                $omzet = (float) ($omzetByUser[$u->id] ?? 0);
                $jasaMedis = round($omzet * $persen, 0);
                $hadir = (int) ($hadirByUser[$u->id] ?? 0);

                // Hanya buat otomatis untuk pegawai terdaftar, dokter/perawat, atau yang punya kehadiran/jasa medis
                if (!$peg && !$jasaMedis && !$hadir && !in_array($jabatan, ['Dokter', 'Perawat'], true)) {
                    continue;
                }

                KeuanganPayroll::create([
                    'no_slip' => KeuanganPayroll::generateNoSlip($this->periode),
                    'periode' => $this->periode,
                    'pegawai_id' => $peg?->id,
                    'user_id' => $u->id,
                    'nama_pegawai' => $u->name,
                    'jabatan' => $jabatan,
                    'departemen' => $peg?->departemen ?? '-',
                    'hari_hadir' => $hadir,
                    'gaji_pokok' => 0,
                    'tunjangan' => 0,
                    'jasa_medis' => $jasaMedis,
                    'lembur_insentif' => 0,
                    'potongan_bpjs' => 0,
                    'potongan_pajak' => 0,
                    'potongan_lain' => 0,
                    'total_terima' => $jasaMedis,
                    'status' => 'DRAFT',
                    'created_by' => auth()->id(),
                    'pic' => auth()->user()?->name,
                ]);
                $created++;
            }

            $this->notifySuccess("Generate payroll periode {$this->periode} selesai ({$created} slip baru dibuat dengan kalkulasi kehadiran & jasa medis {$this->persenJasaMedis}%).");
        } catch (\Throwable $e) {
            $this->notifyError('Gagal generate payroll: ' . $e->getMessage());
        }
    }

    public function bukaModal(?int $id = null): void
    {
        if ($id) {
            $p = KeuanganPayroll::findOrFail($id);
            $this->editId = $p->id;
            $this->nama_pegawai = $p->nama_pegawai;
            $this->jabatan = (string) ($p->jabatan ?? '');
            $this->departemen = (string) ($p->departemen ?? '');
            $this->hari_hadir = (int) $p->hari_hadir;
            $this->gaji_pokok = (float) $p->gaji_pokok;
            $this->tunjangan = (float) $p->tunjangan;
            $this->jasa_medis = (float) $p->jasa_medis;
            $this->lembur_insentif = (float) $p->lembur_insentif;
            $this->potongan_bpjs = (float) $p->potongan_bpjs;
            $this->potongan_pajak = (float) $p->potongan_pajak;
            $this->potongan_lain = (float) $p->potongan_lain;
            $this->catatan = (string) ($p->catatan ?? '');
        } else {
            $this->reset(['editId', 'nama_pegawai', 'jabatan', 'departemen', 'catatan']);
            $this->hari_hadir = 0;
            $this->gaji_pokok = 0;
            $this->tunjangan = 0;
            $this->jasa_medis = 0;
            $this->lembur_insentif = 0;
            $this->potongan_bpjs = 0;
            $this->potongan_pajak = 0;
            $this->potongan_lain = 0;
        }
        $this->showModal = true;
    }

    public function simpanSlip(): void
    {
        $this->validateWithNotify([
            'nama_pegawai' => 'required|string|max:150',
            'gaji_pokok' => 'numeric|min:0',
            'tunjangan' => 'numeric|min:0',
            'jasa_medis' => 'numeric|min:0',
            'lembur_insentif' => 'numeric|min:0',
            'potongan_bpjs' => 'numeric|min:0',
            'potongan_pajak' => 'numeric|min:0',
            'potongan_lain' => 'numeric|min:0',
        ]);

        try {
            $totalTerima = max(
                0,
                ($this->gaji_pokok + $this->tunjangan + $this->jasa_medis + $this->lembur_insentif)
                - ($this->potongan_bpjs + $this->potongan_pajak + $this->potongan_lain)
            );

            $payload = [
                'periode' => $this->periode,
                'nama_pegawai' => $this->nama_pegawai,
                'jabatan' => $this->jabatan ?: 'Pegawai',
                'departemen' => $this->departemen ?: '-',
                'hari_hadir' => $this->hari_hadir,
                'gaji_pokok' => $this->gaji_pokok,
                'tunjangan' => $this->tunjangan,
                'jasa_medis' => $this->jasa_medis,
                'lembur_insentif' => $this->lembur_insentif,
                'potongan_bpjs' => $this->potongan_bpjs,
                'potongan_pajak' => $this->potongan_pajak,
                'potongan_lain' => $this->potongan_lain,
                'total_terima' => $totalTerima,
                'catatan' => $this->catatan ?: null,
                'pic' => auth()->user()?->name,
            ];

            if ($this->editId) {
                $slip = KeuanganPayroll::findOrFail($this->editId);
                if ($slip->status === 'DIBAYAR') {
                    $this->notifyWarning('Slip gaji yang sudah dibayar tidak dapat diubah.');
                    return;
                }
                $slip->update($payload);
                $msg = "Slip gaji {$slip->no_slip} berhasil diperbarui.";
            } else {
                $payload['no_slip'] = KeuanganPayroll::generateNoSlip($this->periode);
                $payload['status'] = 'DRAFT';
                $payload['created_by'] = auth()->id();
                $slip = KeuanganPayroll::create($payload);
                $msg = "Slip gaji {$slip->no_slip} berhasil ditambahkan.";
            }

            $this->showModal = false;
            $this->notifySuccess($msg);
        } catch (\Throwable $e) {
            $this->notifyError('Gagal menyimpan slip gaji: ' . $e->getMessage());
        }
    }

    public function setujui(int $id): void
    {
        $slip = KeuanganPayroll::findOrFail($id);
        if ($slip->status === 'DRAFT') {
            $slip->update(['status' => 'DISETUJUI']);
            $this->notifySuccess("Slip {$slip->no_slip} disetujui.");
        }
    }

    public function bayarSlip(int $id): void
    {
        try {
            DB::transaction(function () use ($id) {
                $slip = KeuanganPayroll::findOrFail($id);
                if ($slip->status === 'DIBAYAR') {
                    return;
                }

                $slip->update([
                    'status' => 'DIBAYAR',
                    'tanggal_bayar' => now()->toDateString(),
                ]);

                // Otomatis posting beban gaji ke Jurnal Keuangan (5-101)
                $akunBeban = KeuanganAkun::where('kode', '5-101')->first()
                    ?? KeuanganAkun::where('tipe', 'beban')->first();
                $akunBank = KeuanganAkun::where('kode', '1-102')->first();

                if ($akunBeban && (float) $slip->total_terima > 0) {
                    KeuanganTransaksi::create([
                        'no_bukti' => KeuanganTransaksi::generateNoBukti('PENGELUARAN'),
                        'tanggal' => now()->toDateString(),
                        'jenis' => 'PENGELUARAN',
                        'akun_id' => $akunBeban->id,
                        'akun_lawan_id' => $akunBank?->id,
                        'kategori' => 'Beban SDM / Payroll',
                        'deskripsi' => "Pembayaran Gaji & Jasa Medis {$slip->nama_pegawai} ({$slip->periode}) - {$slip->no_slip}",
                        'pihak_terkait' => $slip->nama_pegawai,
                        'referensi_type' => 'payroll',
                        'referensi_id' => $slip->id,
                        'metode_bayar' => 'TRANSFER',
                        'nominal' => $slip->total_terima,
                        'status' => 'POSTED',
                        'user_id' => auth()->id(),
                        'pic' => auth()->user()?->name,
                    ]);
                }
            });

            $this->notifySuccess('Slip gaji ditandai DIBAYAR dan otomatis diposting ke Beban SDM pada Jurnal Keuangan.');
        } catch (\Throwable $e) {
            $this->notifyError('Gagal memproses pembayaran gaji: ' . $e->getMessage());
        }
    }

    public function hapusSlip(int $id): void
    {
        $slip = KeuanganPayroll::findOrFail($id);
        if ($slip->status === 'DIBAYAR') {
            $this->notifyWarning('Slip gaji yang sudah dibayar tidak dapat dihapus.');
            return;
        }
        $slip->delete();
        $this->notifySuccess("Slip {$slip->no_slip} berhasil dihapus.");
    }

    public function render()
    {
        $query = KeuanganPayroll::where('periode', $this->periode)
            ->when($this->search !== '', function ($q) {
                $term = '%' . $this->search . '%';
                $q->where(fn ($sub) => $sub->where('nama_pegawai', 'like', $term)
                    ->orWhere('jabatan', 'like', $term)
                    ->orWhere('no_slip', 'like', $term));
            });

        $ringkasan = [
            'jumlah_pegawai' => (clone $query)->count(),
            'total_gaji' => (float) (clone $query)->sum('gaji_pokok'),
            'total_jasa_medis' => (float) (clone $query)->sum('jasa_medis'),
            'total_dibayar' => (float) (clone $query)->where('status', 'DIBAYAR')->sum('total_terima'),
            'total_bersih' => (float) (clone $query)->sum('total_terima'),
        ];

        $payrolls = $query->orderBy('nama_pegawai')->paginate(20);

        return view('livewire.keuangan.payroll-kepegawaian-index', [
            'payrolls' => $payrolls,
            'ringkasan' => $ringkasan,
        ])->title('Pengelolaan Kepegawaian (Payroll & Jasa Medis)');
    }
}
