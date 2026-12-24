<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\KeuanganAkun;
use App\Models\KeuanganHutangPembayaran;
use App\Models\KeuanganHutangSupplier;
use App\Models\KeuanganTransaksi;
use App\Models\SupplierObat;
use App\Services\JurnalAkuntansiService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class HutangSupplierController extends Controller
{
    private function hasTables(): bool
    {
        return Schema::hasTable('keuangan_hutang_suppliers')
            && Schema::hasTable('keuangan_hutang_pembayarans');
    }

    /**
     * Halaman Hutang Supplier & Pembayaran Distributor.
     */
    public function index(Request $request): Response
    {
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('search', ''));
        $suppliers = Schema::hasTable('supplier_obats')
            ? SupplierObat::orderBy('nama')->get(['id', 'nama'])->map(fn (SupplierObat $s): array => [
                'id' => $s->id,
                'nama' => $s->nama,
            ])->values()
            : collect();

        if (! $this->hasTables()) {
            return Inertia::render('keuangan/HutangSupplierIndex', [
                'tablesReady' => false,
                'hutangs' => [
                    'data' => [],
                    'total' => 0,
                    'from' => null,
                    'to' => null,
                    'links' => [],
                ],
                'summary' => [
                    'total_hutang_aktif' => 0,
                    'total_jatuh_tempo' => 0,
                    'total_dibayar_bulan_ini' => 0,
                ],
                'suppliers' => $suppliers,
                'filters' => [
                    'status' => $status,
                    'search' => $search,
                ],
            ]);
        }

        $hutangs = KeuanganHutangSupplier::with(['pembayarans' => fn ($q) => $q->orderByDesc('tanggal_bayar')])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('no_hutang', 'like', "%{$search}%")
                ->orWhere('nama_supplier', 'like', "%{$search}%")
                ->orWhere('no_faktur', 'like', "%{$search}%")))
            ->orderByRaw("FIELD(status, 'BELUM_LUNAS', 'SEBAGIAN', 'LUNAS', 'BATAL')")
            ->orderBy('tanggal_jatuh_tempo')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString()
            ->through(fn (KeuanganHutangSupplier $h): array => [
                'id' => $h->id,
                'no_hutang' => $h->no_hutang,
                'supplier_id' => $h->supplier_id,
                'nama_supplier' => $h->nama_supplier,
                'no_faktur' => $h->no_faktur,
                'tanggal_faktur' => $h->tanggal_faktur instanceof Carbon ? $h->tanggal_faktur->format('Y-m-d') : (string) $h->tanggal_faktur,
                'tanggal_jatuh_tempo' => $h->tanggal_jatuh_tempo instanceof Carbon ? $h->tanggal_jatuh_tempo->format('Y-m-d') : ($h->tanggal_jatuh_tempo ? (string) $h->tanggal_jatuh_tempo : null),
                'overdue' => in_array($h->status, ['BELUM_LUNAS', 'SEBAGIAN'], true)
                    && $h->tanggal_jatuh_tempo !== null
                    && $h->tanggal_jatuh_tempo->isPast(),
                'total_hutang' => (float) $h->total_hutang,
                'total_dibayar' => (float) $h->total_dibayar,
                'sisa_hutang' => (float) $h->sisa_hutang,
                'status' => $h->status,
                'keterangan' => $h->keterangan,
                'pembayarans' => $h->pembayarans->map(fn (KeuanganHutangPembayaran $p): array => [
                    'id' => $p->id,
                    'no_bukti' => $p->no_bukti,
                    'tanggal_bayar' => $p->tanggal_bayar instanceof Carbon ? $p->tanggal_bayar->format('Y-m-d') : (string) $p->tanggal_bayar,
                    'nominal' => (float) $p->nominal,
                    'metode_bayar' => $p->metode_bayar,
                    'no_referensi' => $p->no_referensi,
                    'pic' => $p->pic,
                ])->values()->all(),
            ]);

        $totalHutangAktif = (float) KeuanganHutangSupplier::whereIn('status', ['BELUM_LUNAS', 'SEBAGIAN'])
            ->sum('sisa_hutang');
        $totalJatuhTempo = (float) KeuanganHutangSupplier::whereIn('status', ['BELUM_LUNAS', 'SEBAGIAN'])
            ->whereNotNull('tanggal_jatuh_tempo')
            ->whereDate('tanggal_jatuh_tempo', '<', now()->toDateString())
            ->sum('sisa_hutang');
        $totalDibayarBulanIni = (float) KeuanganHutangPembayaran::whereBetween('tanggal_bayar', [
            now()->startOfMonth()->toDateString(),
            now()->endOfMonth()->toDateString(),
        ])->sum('nominal');

        return Inertia::render('keuangan/HutangSupplierIndex', [
            'tablesReady' => true,
            'hutangs' => $hutangs,
            'summary' => [
                'total_hutang_aktif' => $totalHutangAktif,
                'total_jatuh_tempo' => $totalJatuhTempo,
                'total_dibayar_bulan_ini' => $totalDibayarBulanIni,
            ],
            'suppliers' => $suppliers,
            'filters' => [
                'status' => $status,
                'search' => $search,
            ],
        ]);
    }

    /**
     * Catat faktur hutang supplier baru + posting jurnal pengakuan hutang (Debit 5-102, Kredit 2-101).
     */
    public function store(Request $request, JurnalAkuntansiService $jurnalService): RedirectResponse
    {
        $data = $request->validate([
            'supplier_id' => ['nullable', 'integer'],
            'nama_supplier' => ['required', 'string', 'max:150'],
            'no_faktur' => ['nullable', 'string', 'max:100'],
            'tanggal_faktur' => ['required', 'date'],
            'tanggal_jatuh_tempo' => ['nullable', 'date', 'after_or_equal:tanggal_faktur'],
            'total_hutang' => ['required', 'numeric', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $jurnalService->assertPeriodeOpen($data['tanggal_faktur']);

            $hutang = DB::transaction(function () use ($data, $request, $jurnalService): KeuanganHutangSupplier {
                $total = round((float) $data['total_hutang'], 2);

                $hutang = KeuanganHutangSupplier::create([
                    'no_hutang' => KeuanganHutangSupplier::generateNoHutang(),
                    'supplier_id' => $data['supplier_id'] ?? null,
                    'nama_supplier' => trim($data['nama_supplier']),
                    'no_faktur' => trim((string) ($data['no_faktur'] ?? '')) ?: null,
                    'tanggal_faktur' => $data['tanggal_faktur'],
                    'tanggal_jatuh_tempo' => $data['tanggal_jatuh_tempo'] ?? null,
                    'total_hutang' => $total,
                    'total_dibayar' => 0,
                    'sisa_hutang' => $total,
                    'status' => 'BELUM_LUNAS',
                    'keterangan' => trim((string) ($data['keterangan'] ?? '')) ?: null,
                    'user_id' => $request->user()->id,
                    'pic' => $request->user()->name,
                ]);

                $akunBeban = KeuanganAkun::where('kode', '5-102')->first()
                    ?? KeuanganAkun::where('tipe', 'beban')->first();
                $akunHutang = KeuanganAkun::where('kode', '2-101')->first()
                    ?? KeuanganAkun::where('tipe', 'kewajiban')->first();

                if ($akunBeban && $akunHutang) {
                    $jurnalService->postJurnal(
                        $data['tanggal_faktur'],
                        "Pengakuan Hutang Supplier {$hutang->no_hutang} ({$hutang->nama_supplier})",
                        [
                            [
                                'akun_id' => $akunBeban->id,
                                'debit' => $total,
                                'kredit' => 0,
                                'keterangan' => 'Faktur '.($hutang->no_faktur ?: $hutang->no_hutang),
                            ],
                            [
                                'akun_id' => $akunHutang->id,
                                'debit' => 0,
                                'kredit' => $total,
                                'keterangan' => 'Hutang supplier '.$hutang->nama_supplier,
                            ],
                        ],
                        'hutang_supplier',
                        (int) $hutang->id
                    );
                }

                return $hutang;
            });

            return back()->with('success', "Faktur hutang {$hutang->no_hutang} berhasil dicatat.");
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Catat pembayaran / cicilan hutang supplier (Debit 2-101, Kredit Kas/Bank).
     */
    public function bayar(Request $request, KeuanganHutangSupplier $hutang, JurnalAkuntansiService $jurnalService): RedirectResponse
    {
        $data = $request->validate([
            'tanggal_bayar' => ['required', 'date'],
            'nominal' => ['required', 'numeric', 'min:1'],
            'metode_bayar' => ['required', 'in:TRANSFER,TUNAI,GIRO'],
            'no_referensi' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $jurnalService->assertPeriodeOpen($data['tanggal_bayar']);

            $updated = DB::transaction(function () use ($hutang, $data, $request, $jurnalService): KeuanganHutangSupplier {
                $locked = KeuanganHutangSupplier::whereKey($hutang->id)->lockForUpdate()->firstOrFail();

                if ($locked->status === 'BATAL') {
                    throw new RuntimeException("Faktur {$locked->no_hutang} sudah dibatalkan.");
                }

                $sisaLama = (float) $locked->sisa_hutang;
                if ($locked->status === 'LUNAS' || $sisaLama <= 0) {
                    throw new RuntimeException("Faktur {$locked->no_hutang} sudah lunas.");
                }

                $nominal = min(round((float) $data['nominal'], 2), $sisaLama);
                $totalDibayarBaru = round((float) $locked->total_dibayar + $nominal, 2);
                $sisaBaru = max(0.0, round((float) $locked->total_hutang - $totalDibayarBaru, 2));

                $locked->update([
                    'total_dibayar' => $totalDibayarBaru,
                    'sisa_hutang' => $sisaBaru,
                    'status' => $sisaBaru <= 0 ? 'LUNAS' : 'SEBAGIAN',
                ]);

                $bayar = KeuanganHutangPembayaran::create([
                    'hutang_supplier_id' => $locked->id,
                    'no_bukti' => KeuanganHutangPembayaran::generateNoBukti(),
                    'tanggal_bayar' => $data['tanggal_bayar'],
                    'nominal' => $nominal,
                    'metode_bayar' => $data['metode_bayar'],
                    'no_referensi' => trim((string) ($data['no_referensi'] ?? '')) ?: null,
                    'catatan' => trim((string) ($data['catatan'] ?? '')) ?: null,
                    'user_id' => $request->user()->id,
                    'pic' => $request->user()->name,
                ]);

                $akunHutang = KeuanganAkun::where('kode', '2-101')->first()
                    ?? KeuanganAkun::where('tipe', 'kewajiban')->first();
                $akunKas = KeuanganAkun::where('kode', $data['metode_bayar'] === 'TUNAI' ? '1-101' : '1-102')->first()
                    ?? KeuanganAkun::where('tipe', 'aset')->first();

                if ($akunHutang) {
                    KeuanganTransaksi::create([
                        'no_bukti' => KeuanganTransaksi::generateNoBukti('PENGELUARAN'),
                        'tanggal' => $data['tanggal_bayar'],
                        'jenis' => 'PENGELUARAN',
                        'akun_id' => $akunHutang->id,
                        'akun_lawan_id' => $akunKas?->id,
                        'kategori' => 'Pembayaran Hutang Supplier',
                        'deskripsi' => "Pembayaran Hutang {$locked->no_hutang} ({$locked->nama_supplier})",
                        'pihak_terkait' => $locked->nama_supplier,
                        'metode_bayar' => $data['metode_bayar'],
                        'nominal' => $nominal,
                        'referensi_type' => 'hutang_pembayaran',
                        'referensi_id' => $bayar->id,
                        'status' => 'POSTED',
                        'user_id' => $request->user()->id,
                        'pic' => $request->user()->name,
                    ]);

                    if ($akunKas) {
                        $jurnalService->postJurnal(
                            $data['tanggal_bayar'],
                            "Pembayaran Hutang {$locked->no_hutang} ({$bayar->no_bukti})",
                            [
                                [
                                    'akun_id' => $akunHutang->id,
                                    'debit' => $nominal,
                                    'kredit' => 0,
                                    'keterangan' => 'Pelunasan hutang '.$locked->nama_supplier,
                                ],
                                [
                                    'akun_id' => $akunKas->id,
                                    'debit' => 0,
                                    'kredit' => $nominal,
                                    'keterangan' => 'Pengeluaran '.$data['metode_bayar'].' '.$bayar->no_bukti,
                                ],
                            ],
                            'hutang_pembayaran',
                            (int) $bayar->id
                        );
                    }
                }

                return $locked->fresh();
            });

            return back()->with('success', "Pembayaran hutang {$updated->no_hutang} berhasil dicatat ({$updated->status}).");
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Batalkan faktur hutang yang belum pernah dibayar + buat jurnal pembalik.
     */
    public function batal(Request $request, KeuanganHutangSupplier $hutang, JurnalAkuntansiService $jurnalService): RedirectResponse
    {
        $data = $request->validate([
            'alasan' => ['required', 'string', 'min:3', 'max:255'],
        ]);

        try {
            DB::transaction(function () use ($hutang, $data, $request, $jurnalService): void {
                $locked = KeuanganHutangSupplier::whereKey($hutang->id)->lockForUpdate()->firstOrFail();

                if ($locked->status === 'BATAL') {
                    throw new RuntimeException("Faktur {$locked->no_hutang} sudah dibatalkan.");
                }

                if ((float) $locked->total_dibayar > 0) {
                    throw new RuntimeException("Faktur {$locked->no_hutang} sudah memiliki riwayat pembayaran dan tidak dapat dibatalkan.");
                }

                $tanggalFaktur = $locked->tanggal_faktur instanceof Carbon
                    ? $locked->tanggal_faktur->toDateString()
                    : (string) $locked->tanggal_faktur;
                $jurnalService->assertPeriodeOpen($tanggalFaktur);

                $info = 'BATAL oleh '.$request->user()->name.' ('.now()->format('Y-m-d H:i').'): '.trim($data['alasan']);
                $locked->update([
                    'status' => 'BATAL',
                    'sisa_hutang' => 0,
                    'keterangan' => trim(implode(' | ', array_filter([$locked->keterangan, $info]))),
                ]);

                $jurnalService->reverseByReference(
                    ['hutang_supplier'],
                    (int) $locked->id,
                    trim($data['alasan'])
                );
            });

            return back()->with('success', "Faktur hutang {$hutang->no_hutang} dibatalkan.");
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
