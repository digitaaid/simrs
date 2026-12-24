<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\KeuanganAkun;
use App\Models\KeuanganJurnal;
use App\Models\KeuanganJurnalDetail;
use App\Models\KeuanganPeriodeLock;
use App\Services\JurnalAkuntansiService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class AkuntansiRiltController extends Controller
{
    /**
     * Halaman Akuntansi & Tutup Buku (Jurnal Umum Double-Entry, Buku Besar, Neraca Saldo, Tutup Buku Periode).
     */
    public function index(Request $request, JurnalAkuntansiService $service): Response
    {
        $tab = (string) $request->query('tab', 'jurnal');
        $tab = in_array($tab, ['jurnal', 'buku_besar', 'neraca_saldo', 'tutup_buku'], true) ? $tab : 'jurnal';

        $tglAwal = (string) $request->query('tgl_awal', now()->startOfMonth()->toDateString());
        $tglAkhir = (string) $request->query('tgl_akhir', now()->toDateString());
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('search', ''));
        $akunId = (int) $request->query('akun_id', 0);

        $akuns = KeuanganAkun::orderBy('kode')->get(['id', 'kode', 'nama', 'tipe', 'kategori', 'saldo_awal']);
        if ($akunId <= 0 && $akuns->isNotEmpty()) {
            $akunId = (int) $akuns->first()->id;
        }

        $tablesReady = $service->hasTables();

        if (! $tablesReady) {
            return Inertia::render('keuangan/AkuntansiIndex', [
                'tablesReady' => false,
                'tab' => $tab,
                'akuns' => $akuns->map(fn (KeuanganAkun $a): array => [
                    'id' => $a->id,
                    'kode' => $a->kode,
                    'nama' => $a->nama,
                    'tipe' => $a->tipe,
                    'saldo_awal' => (float) $a->saldo_awal,
                ])->values(),
                'jurnals' => [
                    'data' => [],
                    'total' => 0,
                    'from' => null,
                    'to' => null,
                    'links' => [],
                ],
                'bukuBesar' => [
                    'akun' => null,
                    'saldo_awal' => 0,
                    'total_debit' => 0,
                    'total_kredit' => 0,
                    'saldo_akhir' => 0,
                    'rows' => [],
                ],
                'neracaSaldo' => [
                    'rows' => [],
                    'total_debit' => 0,
                    'total_kredit' => 0,
                    'is_balanced' => true,
                ],
                'periodes' => [],
                'filters' => [
                    'tgl_awal' => $tglAwal,
                    'tgl_akhir' => $tglAkhir,
                    'status' => $status,
                    'search' => $search,
                    'akun_id' => $akunId,
                ],
            ]);
        }

        // 1. Jurnal Umum (Double-Entry)
        $jurnals = KeuanganJurnal::with(['details.akun'])
            ->whereBetween('tanggal', [$tglAwal, $tglAkhir])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('no_jurnal', 'like', "%{$search}%")
                ->orWhere('deskripsi', 'like', "%{$search}%")
                ->orWhere('referensi_type', 'like', "%{$search}%")
                ->orWhere('pic', 'like', "%{$search}%")))
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'jurnal_page')
            ->withQueryString()
            ->through(fn (KeuanganJurnal $j): array => [
                'id' => $j->id,
                'no_jurnal' => $j->no_jurnal,
                'tanggal' => $j->tanggal instanceof Carbon ? $j->tanggal->format('Y-m-d') : (string) $j->tanggal,
                'periode' => $j->periode,
                'deskripsi' => $j->deskripsi,
                'referensi_type' => $j->referensi_type,
                'referensi_id' => $j->referensi_id,
                'total_debit' => (float) $j->total_debit,
                'total_kredit' => (float) $j->total_kredit,
                'status' => $j->status,
                'reversed_from_id' => $j->reversed_from_id,
                'pic' => $j->pic,
                'details' => $j->details->map(fn (KeuanganJurnalDetail $d): array => [
                    'id' => $d->id,
                    'akun_kode' => $d->akun?->kode ?? '-',
                    'akun_nama' => $d->akun?->nama ?? '-',
                    'debit' => (float) $d->debit,
                    'kredit' => (float) $d->kredit,
                    'keterangan' => $d->keterangan,
                ])->values()->all(),
            ]);

        // 2. Buku Besar (General Ledger)
        $selectedAkun = $akuns->firstWhere('id', $akunId);
        $bukuBesar = [
            'akun' => null,
            'saldo_awal' => 0.0,
            'total_debit' => 0.0,
            'total_kredit' => 0.0,
            'saldo_akhir' => 0.0,
            'rows' => [],
        ];

        if ($selectedAkun) {
            $isNormalDebit = in_array($selectedAkun->tipe, ['aset', 'beban'], true);

            $priorAgg = DB::table('keuangan_jurnal_details as d')
                ->join('keuangan_jurnals as j', 'j.id', '=', 'd.jurnal_id')
                ->where('d.akun_id', $selectedAkun->id)
                ->whereNull('j.deleted_at')
                ->where('j.tanggal', '<', $tglAwal)
                ->selectRaw('COALESCE(SUM(d.debit), 0) as sum_debit, COALESCE(SUM(d.kredit), 0) as sum_kredit')
                ->first();

            $priorDebit = (float) ($priorAgg->sum_debit ?? 0);
            $priorKredit = (float) ($priorAgg->sum_kredit ?? 0);
            $saldoAwal = (float) $selectedAkun->saldo_awal + ($isNormalDebit ? ($priorDebit - $priorKredit) : ($priorKredit - $priorDebit));

            $mutasiRows = DB::table('keuangan_jurnal_details as d')
                ->join('keuangan_jurnals as j', 'j.id', '=', 'd.jurnal_id')
                ->where('d.akun_id', $selectedAkun->id)
                ->whereNull('j.deleted_at')
                ->whereBetween('j.tanggal', [$tglAwal, $tglAkhir])
                ->orderBy('j.tanggal')
                ->orderBy('j.id')
                ->orderBy('d.id')
                ->get(['j.tanggal', 'j.no_jurnal', 'j.deskripsi', 'j.status', 'd.debit', 'd.kredit', 'd.keterangan']);

            $running = $saldoAwal;
            $sumDebit = 0.0;
            $sumKredit = 0.0;
            $ledgerRows = [];

            foreach ($mutasiRows as $r) {
                $debit = (float) $r->debit;
                $kredit = (float) $r->kredit;
                $sumDebit += $debit;
                $sumKredit += $kredit;
                $running += $isNormalDebit ? ($debit - $kredit) : ($kredit - $debit);

                $ledgerRows[] = [
                    'tanggal' => (string) $r->tanggal,
                    'no_jurnal' => (string) $r->no_jurnal,
                    'deskripsi' => (string) ($r->keterangan ?: $r->deskripsi),
                    'status' => (string) $r->status,
                    'debit' => $debit,
                    'kredit' => $kredit,
                    'saldo' => round($running, 2),
                ];
            }

            $bukuBesar = [
                'akun' => [
                    'id' => $selectedAkun->id,
                    'kode' => $selectedAkun->kode,
                    'nama' => $selectedAkun->nama,
                    'tipe' => $selectedAkun->tipe,
                ],
                'saldo_awal' => round($saldoAwal, 2),
                'total_debit' => round($sumDebit, 2),
                'total_kredit' => round($sumKredit, 2),
                'saldo_akhir' => round($running, 2),
                'rows' => $ledgerRows,
            ];
        }

        // 3. Neraca Saldo (Trial Balance)
        $tbAgg = DB::table('keuangan_jurnal_details as d')
            ->join('keuangan_jurnals as j', 'j.id', '=', 'd.jurnal_id')
            ->whereNull('j.deleted_at')
            ->whereBetween('j.tanggal', [$tglAwal, $tglAkhir])
            ->groupBy('d.akun_id')
            ->selectRaw('d.akun_id, COALESCE(SUM(d.debit), 0) as sum_debit, COALESCE(SUM(d.kredit), 0) as sum_kredit')
            ->get()
            ->keyBy('akun_id');

        $tbRows = [];
        $tbTotalDebit = 0.0;
        $tbTotalKredit = 0.0;

        foreach ($akuns as $akun) {
            $row = $tbAgg->get($akun->id);
            $debit = (float) ($row->sum_debit ?? 0);
            $kredit = (float) ($row->sum_kredit ?? 0);
            if ($debit <= 0 && $kredit <= 0) {
                continue;
            }
            $tbTotalDebit += $debit;
            $tbTotalKredit += $kredit;

            $tbRows[] = [
                'akun_id' => $akun->id,
                'kode' => $akun->kode,
                'nama' => $akun->nama,
                'tipe' => $akun->tipe,
                'debit' => round($debit, 2),
                'kredit' => round($kredit, 2),
            ];
        }

        // 4. Tutup Buku Periode
        $jurnalStatsByPeriode = DB::table('keuangan_jurnals')
            ->whereNull('deleted_at')
            ->groupBy('periode')
            ->selectRaw("periode, COUNT(*) as jml_jurnal, COALESCE(SUM(CASE WHEN status = 'POSTED' THEN total_debit ELSE 0 END), 0) as total_mutasi")
            ->get()
            ->keyBy('periode');

        $locksByPeriode = KeuanganPeriodeLock::all()->keyBy('periode');
        $allPeriodes = collect([now()->format('Y-m'), now()->subMonth()->format('Y-m')])
            ->merge($jurnalStatsByPeriode->keys())
            ->merge($locksByPeriode->keys())
            ->unique()
            ->sortDesc()
            ->values();

        $periodes = $allPeriodes->map(function (string $ym) use ($jurnalStatsByPeriode, $locksByPeriode): array {
            $lock = $locksByPeriode->get($ym);
            $stat = $jurnalStatsByPeriode->get($ym);

            return [
                'periode' => $ym,
                'status' => $lock?->status ?? 'OPEN',
                'jml_jurnal' => (int) ($stat->jml_jurnal ?? 0),
                'total_mutasi' => (float) ($stat->total_mutasi ?? 0),
                'closed_at' => $lock?->closed_at?->format('Y-m-d H:i'),
                'closed_by_name' => $lock?->closed_by_name,
                'catatan' => $lock?->catatan,
            ];
        })->all();

        return Inertia::render('keuangan/AkuntansiIndex', [
            'tablesReady' => true,
            'tab' => $tab,
            'akuns' => $akuns->map(fn (KeuanganAkun $a): array => [
                'id' => $a->id,
                'kode' => $a->kode,
                'nama' => $a->nama,
                'tipe' => $a->tipe,
                'saldo_awal' => (float) $a->saldo_awal,
            ])->values(),
            'jurnals' => $jurnals,
            'bukuBesar' => $bukuBesar,
            'neracaSaldo' => [
                'rows' => $tbRows,
                'total_debit' => round($tbTotalDebit, 2),
                'total_kredit' => round($tbTotalKredit, 2),
                'is_balanced' => round($tbTotalDebit, 2) === round($tbTotalKredit, 2),
            ],
            'periodes' => $periodes,
            'filters' => [
                'tgl_awal' => $tglAwal,
                'tgl_akhir' => $tglAkhir,
                'status' => $status,
                'search' => $search,
                'akun_id' => $akunId,
            ],
        ]);
    }

    /**
     * Buat jurnal pembalik (reversal journal).
     */
    public function reverseJurnal(Request $request, KeuanganJurnal $jurnal, JurnalAkuntansiService $service): RedirectResponse
    {
        $data = $request->validate([
            'alasan' => ['required', 'string', 'min:3', 'max:255'],
        ]);

        try {
            $reversal = $service->reverseJurnal($jurnal, trim($data['alasan']));

            return back()->with('success', "Jurnal pembalik {$reversal->no_jurnal} berhasil dibuat untuk {$jurnal->no_jurnal}.");
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Tutup buku periode akuntansi (YYYY-MM).
     */
    public function closePeriode(Request $request, JurnalAkuntansiService $service): RedirectResponse
    {
        $data = $request->validate([
            'periode' => ['required', 'regex:/^\d{4}-\d{2}$/'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $lock = $service->closePeriode($data['periode'], $data['catatan'] ?? null);

            return back()->with('success', "Periode akuntansi {$lock->periode} berhasil ditutup buku (CLOSED).");
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
