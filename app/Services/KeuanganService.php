<?php

namespace App\Services;

use App\Models\KeuanganAkun;
use App\Models\KeuanganPayroll;
use App\Models\KeuanganPembayaran;
use App\Models\KeuanganTransaksi;
use App\Models\Kunjungan;
use App\Models\Layanan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class KeuanganService
{
    public function akunByKode(string $kode): ?KeuanganAkun
    {
        return KeuanganAkun::where('kode', $kode)->first();
    }

    /**
     * Posting otomatis penerimaan kasir ke buku besar / transaksi keuangan.
     *
     * @param  array<int, array{metode_bayar: string, nominal: float, no_referensi?: string|null}>  $splitDetails
     */
    public function postingPembayaranKeJurnal(KeuanganPembayaran $pembayaran, array $splitDetails = []): void
    {
        if ($pembayaran->status === 'BATAL') {
            return;
        }

        $akunPendapatanKode = match ($pembayaran->sumber) {
            'igd' => '4-102',
            'ranap' => '4-103',
            'apotek' => '4-104',
            default => '4-101',
        };

        $akunKasKode = match ($pembayaran->metode_bayar) {
            'TUNAI' => '1-101',
            'QRIS', 'TRANSFER', 'DEBIT' => '1-102',
            'BPJS' => '1-201',
            default => '1-202',
        };

        $akunPendapatan = $this->akunByKode($akunPendapatanKode) ?? KeuanganAkun::where('tipe', 'pendapatan')->first();
        $akunLawan = $this->akunByKode($akunKasKode) ?? KeuanganAkun::where('tipe', 'aset')->first();

        if (! $akunPendapatan) {
            return;
        }

        $nominalMasuk = (float) $pembayaran->jumlah_bayar > 0
            ? min((float) $pembayaran->jumlah_bayar, (float) $pembayaran->total_tagihan)
            : 0;
        $totalTagihan = (float) $pembayaran->total_tagihan;
        $sisaPiutang = max(0.0, round($totalTagihan - $nominalMasuk, 2));
        $tanggalBayar = Carbon::parse($pembayaran->tanggal_bayar)->toDateString();

        if ($nominalMasuk > 0) {
            KeuanganTransaksi::updateOrCreate([
                'referensi_type' => 'pembayaran',
                'referensi_id' => $pembayaran->id,
            ], [
                'no_bukti' => KeuanganTransaksi::generateNoBukti('PEMASUKAN'),
                'tanggal' => $tanggalBayar,
                'jenis' => 'PEMASUKAN',
                'akun_id' => $akunPendapatan->id,
                'akun_lawan_id' => $akunLawan?->id,
                'kategori' => 'Pendapatan '.strtoupper($pembayaran->sumber),
                'deskripsi' => 'Pembayaran Kasir '.$pembayaran->no_kwitansi.' ('.strtoupper($pembayaran->sumber).')',
                'pihak_terkait' => $pembayaran->nama_jaminan ?: 'Pasien Umum',
                'metode_bayar' => $pembayaran->metode_bayar,
                'nominal' => $nominalMasuk,
                'status' => 'POSTED',
                'user_id' => $pembayaran->user_id ?? auth()->id(),
                'pic' => $pembayaran->pic ?? auth()->user()?->name,
            ]);
        }

        // Double-entry journal: akui kas masuk (termasuk split payment) dan/atau piutang BPJS/Asuransi/Umum secara seimbang
        if ($totalTagihan > 0) {
            $lines = [];
            if ($splitDetails !== [] && $nominalMasuk > 0) {
                $remainingToAllocate = $nominalMasuk;
                foreach ($splitDetails as $detail) {
                    if ($remainingToAllocate <= 0) {
                        break;
                    }
                    $part = min(round((float) ($detail['nominal'] ?? 0), 2), $remainingToAllocate);
                    if ($part <= 0) {
                        continue;
                    }
                    $m = (string) $detail['metode_bayar'];
                    $akunKode = match ($m) {
                        'TUNAI' => '1-101',
                        'QRIS', 'TRANSFER', 'DEBIT' => '1-102',
                        'BPJS' => '1-201',
                        default => '1-202',
                    };
                    $akunPart = $this->akunByKode($akunKode) ?? $akunLawan;
                    if ($akunPart) {
                        $lines[] = [
                            'akun_id' => $akunPart->id,
                            'debit' => $part,
                            'kredit' => 0,
                            'keterangan' => "Penerimaan {$m} ".$pembayaran->no_kwitansi,
                        ];
                        $remainingToAllocate = round($remainingToAllocate - $part, 2);
                    }
                }
            } elseif ($nominalMasuk > 0 && $akunLawan) {
                $akunKasMasuk = in_array($pembayaran->metode_bayar, ['BPJS', 'ASURANSI', 'PIUTANG'], true)
                    ? ($this->akunByKode('1-101') ?? $akunLawan)
                    : $akunLawan;
                $lines[] = [
                    'akun_id' => $akunKasMasuk->id,
                    'debit' => $nominalMasuk,
                    'kredit' => 0,
                    'keterangan' => 'Penerimaan kas '.$pembayaran->no_kwitansi,
                ];
            }
            if ($sisaPiutang > 0) {
                $akunPiutang = $this->akunByKode($pembayaran->metode_bayar === 'BPJS' ? '1-201' : '1-202')
                    ?? $akunLawan;
                if ($akunPiutang) {
                    $lines[] = [
                        'akun_id' => $akunPiutang->id,
                        'debit' => $sisaPiutang,
                        'kredit' => 0,
                        'keterangan' => 'Piutang '.$pembayaran->metode_bayar.' '.$pembayaran->no_kwitansi,
                    ];
                }
            }
            $lines[] = [
                'akun_id' => $akunPendapatan->id,
                'debit' => 0,
                'kredit' => $totalTagihan,
                'keterangan' => 'Pendapatan '.strtoupper($pembayaran->sumber).' '.$pembayaran->no_kwitansi,
            ];

            app(JurnalAkuntansiService::class)->postJurnal(
                $tanggalBayar,
                'Kasir '.$pembayaran->no_kwitansi.' ('.strtoupper($pembayaran->sumber).')',
                $lines,
                'pembayaran',
                (int) $pembayaran->id
            );
        }
    }

    /**
     * Posting otomatis pelunasan piutang / klaim BPJS/Asuransi.
     */
    public function catatPelunasanPiutang(KeuanganPembayaran $pembayaran, float $nominalPelunasan, string $metodeBayar, ?string $noReferensi = null, ?string $catatan = null): KeuanganPembayaran
    {
        return DB::transaction(function () use ($pembayaran, $nominalPelunasan, $metodeBayar, $noReferensi, $catatan) {
            $locked = KeuanganPembayaran::whereKey($pembayaran->id)->lockForUpdate()->firstOrFail();

            if ($locked->status === 'BATAL') {
                throw new RuntimeException("Kwitansi {$locked->no_kwitansi} sudah dibatalkan dan tidak dapat dilunasi.");
            }

            $sisaLama = (float) $locked->sisa_piutang;
            if ($locked->status === 'LUNAS' || $sisaLama <= 0) {
                throw new RuntimeException("Kwitansi {$locked->no_kwitansi} sudah lunas dan tidak memiliki sisa piutang.");
            }

            if ($nominalPelunasan <= 0) {
                throw new RuntimeException('Nominal pelunasan harus lebih dari 0.');
            }

            $bayarBaru = min($nominalPelunasan, $sisaLama);
            $sisaBaru = max(0, $sisaLama - $bayarBaru);

            $locked->update([
                'jumlah_bayar' => (float) $locked->jumlah_bayar + $bayarBaru,
                'sisa_piutang' => $sisaBaru,
                'status' => $sisaBaru <= 0 ? 'LUNAS' : 'SEBAGIAN',
                'no_referensi' => $noReferensi ?: $locked->no_referensi,
                'catatan' => trim(implode(' | ', array_filter([$locked->catatan, $catatan]))),
            ]);

            $akunPiutang = $this->akunByKode($locked->metode_bayar === 'BPJS' ? '1-201' : '1-202')
                ?? KeuanganAkun::where('tipe', 'aset')->first();
            $akunKas = $this->akunByKode($metodeBayar === 'TUNAI' ? '1-101' : '1-102');

            if ($akunPiutang && $bayarBaru > 0) {
                $tanggalPelunasan = now()->toDateString();

                KeuanganTransaksi::create([
                    'no_bukti' => KeuanganTransaksi::generateNoBukti('PEMASUKAN'),
                    'tanggal' => $tanggalPelunasan,
                    'jenis' => 'PEMASUKAN',
                    'akun_id' => $akunPiutang->id,
                    'akun_lawan_id' => $akunKas?->id,
                    'kategori' => 'Pelunasan Piutang / Klaim',
                    'deskripsi' => 'Pelunasan '.$locked->no_kwitansi.($noReferensi ? ' (Ref: '.$noReferensi.')' : ''),
                    'pihak_terkait' => $locked->nama_jaminan ?: 'Pasien Umum',
                    'referensi_type' => 'pelunasan_piutang',
                    'referensi_id' => $locked->id,
                    'metode_bayar' => $metodeBayar,
                    'nominal' => $bayarBaru,
                    'status' => 'POSTED',
                    'user_id' => auth()->id(),
                    'pic' => auth()->user()?->name,
                ]);

                if ($akunKas) {
                    app(JurnalAkuntansiService::class)->postJurnal(
                        $tanggalPelunasan,
                        'Pelunasan Piutang '.$locked->no_kwitansi,
                        [
                            [
                                'akun_id' => $akunKas->id,
                                'debit' => $bayarBaru,
                                'kredit' => 0,
                                'keterangan' => 'Penerimaan pelunasan '.$locked->no_kwitansi,
                            ],
                            [
                                'akun_id' => $akunPiutang->id,
                                'debit' => 0,
                                'kredit' => $bayarBaru,
                                'keterangan' => 'Pengurangan piutang '.$locked->no_kwitansi,
                            ],
                        ],
                        'pelunasan_piutang',
                        (int) $locked->id
                    );
                }
            }

            return $locked->fresh();
        });
    }

    /**
     * Ringkasan metrik keuangan lengkap untuk Dashboard Eksekutif & Laporan Keuangan.
     */
    public function ringkasanPeriode(string $tglAwal, string $tglAkhir): array
    {
        $start = Carbon::parse($tglAwal)->startOfDay();
        $end = Carbon::parse($tglAkhir)->endOfDay();

        // 1. Pendapatan dari Billing Aktual (Layanan + Farmasi) pada periode (JOIN, tanpa load ID ke PHP)
        $jumlahKunjungan = (int) Kunjungan::whereBetween('tgl_masuk', [$start, $end])
            ->where('status', '!=', 99)
            ->count();

        $totalBillingLayanan = (float) DB::table('layanans')
            ->join('kunjungans', 'kunjungans.id', '=', 'layanans.kunjungan_id')
            ->whereBetween('kunjungans.tgl_masuk', [$start, $end])
            ->where('kunjungans.status', '!=', 99)
            ->sum('layanans.subtotal');

        $totalBillingFarmasi = (float) DB::table('resep_farmasi_details')
            ->join('kunjungans', 'kunjungans.id', '=', 'resep_farmasi_details.kunjungan_id')
            ->whereBetween('kunjungans.tgl_masuk', [$start, $end])
            ->where('kunjungans.status', '!=', 99)
            ->sum('resep_farmasi_details.subtotal');

        // 2. Realisasi Pembayaran Kasir (keuangan_pembayarans)
        $pembayaranQuery = KeuanganPembayaran::whereBetween('tanggal_bayar', [$start, $end])
            ->where('status', '!=', 'BATAL');

        $totalTagihanKasir = (float) (clone $pembayaranQuery)->sum('total_tagihan');
        $totalKasMasukKasir = (float) (clone $pembayaranQuery)->sum(DB::raw('LEAST(jumlah_bayar, total_tagihan)'));
        $totalPiutangPeriode = (float) (clone $pembayaranQuery)->sum('sisa_piutang');
        $jumlahTransaksiKasir = (int) (clone $pembayaranQuery)->count();

        // Total piutang aktif keseluruhan (aging)
        $totalPiutangAktif = (float) KeuanganPembayaran::whereIn('status', ['PIUTANG', 'SEBAGIAN'])->sum('sisa_piutang');

        // 3. Transaksi Jurnal / Kas Masuk & Keluar Operasional
        $txBase = KeuanganTransaksi::whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
            ->where('status', 'POSTED');

        $totalPemasukanJurnal = (float) (clone $txBase)->where('jenis', 'PEMASUKAN')->sum('nominal');
        $totalPemasukanNonKasir = (float) (clone $txBase)
            ->where('jenis', 'PEMASUKAN')
            ->where(function ($q) {
                $q->whereNull('referensi_type')
                    ->orWhereNotIn('referensi_type', ['pembayaran', 'pelunasan_piutang']);
            })
            ->sum('nominal');
        $totalPengeluaranJurnal = (float) (clone $txBase)->where('jenis', 'PENGELUARAN')->sum('nominal');

        // 4. Beban Payroll periode terkait (yang dibayar atau disetujui)
        $periodeYmStart = $start->format('Y-m');
        $periodeYmEnd = $end->format('Y-m');
        $totalPayrollDibayar = (float) KeuanganPayroll::whereBetween('periode', [$periodeYmStart, $periodeYmEnd])
            ->where('status', 'DIBAYAR')
            ->sum('total_terima');
        $totalPayrollBelumBayar = (float) KeuanganPayroll::whereBetween('periode', [$periodeYmStart, $periodeYmEnd])
            ->whereIn('status', ['DRAFT', 'DISETUJUI'])
            ->sum('total_terima');

        // Pendapatan total = realisasi kasir (atau billing aktual jika belum ada kasir) + pemasukan non-kasir
        $pendapatanBruto = max($totalTagihanKasir, $totalBillingLayanan + $totalBillingFarmasi) + $totalPemasukanNonKasir;
        $totalBeban = $totalPengeluaranJurnal;
        $surplusDefisit = $pendapatanBruto - $totalBeban;

        // 5. Breakdown Pendapatan per Sumber (Rajal, IGD, Ranap, Apotek)
        $pendapatanPerSumber = [
            'rajal' => 0.0,
            'igd' => 0.0,
            'ranap' => 0.0,
            'apotek' => 0.0,
        ];

        $kasirBySumber = (clone $pembayaranQuery)
            ->selectRaw('sumber, COALESCE(SUM(total_tagihan), 0) as total')
            ->groupBy('sumber')
            ->pluck('total', 'sumber');

        foreach ($pendapatanPerSumber as $key => $_) {
            $pendapatanPerSumber[$key] = (float) ($kasirBySumber[$key] ?? 0);
        }

        // Jika belum ada data kasir, fallback dari billing layanan per jenis kunjungan agar grafik tetap informatif
        if (array_sum($pendapatanPerSumber) <= 0 && $jumlahKunjungan > 0) {
            $byJenis = DB::table('layanans')
                ->join('kunjungans', 'kunjungans.id', '=', 'layanans.kunjungan_id')
                ->whereBetween('kunjungans.tgl_masuk', [$start, $end])
                ->where('kunjungans.status', '!=', 99)
                ->selectRaw('kunjungans.jeniskunjungan, COALESCE(SUM(layanans.subtotal), 0) as total')
                ->groupBy('kunjungans.jeniskunjungan')
                ->get();

            foreach ($byJenis as $row) {
                $jk = (string) $row->jeniskunjungan;
                if ($jk === '5') {
                    $pendapatanPerSumber['igd'] += (float) $row->total;
                } elseif ($jk === '6') {
                    $pendapatanPerSumber['ranap'] += (float) $row->total;
                } else {
                    $pendapatanPerSumber['rajal'] += (float) $row->total;
                }
            }
            $pendapatanPerSumber['apotek'] = $totalBillingFarmasi;
        }

        // 6. Breakdown per Metode Pembayaran
        $perMetode = (clone $pembayaranQuery)
            ->selectRaw('metode_bayar, COUNT(*) as trx, COALESCE(SUM(total_tagihan), 0) as total')
            ->groupBy('metode_bayar')
            ->orderByDesc('total')
            ->get();

        // 7. Top 5 Unit / Poliklinik (berdasarkan subtotal layanan)
        $topUnits = DB::table('layanans')
            ->join('kunjungans', 'kunjungans.id', '=', 'layanans.kunjungan_id')
            ->leftJoin('units', 'units.kode', '=', 'kunjungans.unit')
            ->whereBetween('kunjungans.tgl_masuk', [$start, $end])
            ->where('kunjungans.status', '!=', 99)
            ->selectRaw("COALESCE(units.nama, kunjungans.unit, 'Lainnya') as nama_unit, COUNT(DISTINCT kunjungans.id) as jumlah_kunjungan, COALESCE(SUM(layanans.subtotal), 0) as total_omzet")
            ->groupBy('nama_unit')
            ->orderByDesc('total_omzet')
            ->limit(5)
            ->get();

        // 8. Top 5 Dokter / Pelaksana (berdasarkan subtotal layanan)
        $topDokters = DB::table('layanans')
            ->join('kunjungans', 'kunjungans.id', '=', 'layanans.kunjungan_id')
            ->leftJoin('dokters', 'dokters.kode', '=', 'kunjungans.dokter')
            ->whereBetween('kunjungans.tgl_masuk', [$start, $end])
            ->where('kunjungans.status', '!=', 99)
            ->selectRaw("COALESCE(dokters.nama, layanans.pelaksana, 'Lainnya') as nama_dokter, COUNT(DISTINCT kunjungans.id) as jumlah_pasien, COALESCE(SUM(layanans.subtotal), 0) as total_omzet")
            ->groupBy('nama_dokter')
            ->orderByDesc('total_omzet')
            ->limit(5)
            ->get();

        // 9. Komposisi Penjamin (JKN/BPJS vs Umum/Lainnya)
        $perJaminan = DB::table('kunjungans')
            ->leftJoin('jaminans', 'jaminans.kode', '=', 'kunjungans.jaminan')
            ->whereBetween('kunjungans.tgl_masuk', [$start, $end])
            ->where('kunjungans.status', '!=', 99)
            ->selectRaw("COALESCE(jaminans.nama, kunjungans.jaminan, 'Umum') as nama_jaminan, COUNT(*) as jumlah_kunjungan")
            ->groupBy('nama_jaminan')
            ->orderByDesc('jumlah_kunjungan')
            ->get();

        return [
            'jumlah_kunjungan' => $jumlahKunjungan,
            'total_billing_layanan' => $totalBillingLayanan,
            'total_billing_farmasi' => $totalBillingFarmasi,
            'total_tagihan_kasir' => $totalTagihanKasir,
            'total_kas_masuk_kasir' => $totalKasMasukKasir,
            'total_piutang_periode' => $totalPiutangPeriode,
            'total_piutang_aktif' => $totalPiutangAktif,
            'jumlah_transaksi_kasir' => $jumlahTransaksiKasir,
            'total_pemasukan_jurnal' => $totalPemasukanJurnal,
            'total_pemasukan_non_kasir' => $totalPemasukanNonKasir,
            'total_pengeluaran_jurnal' => $totalPengeluaranJurnal,
            'total_payroll_dibayar' => $totalPayrollDibayar,
            'total_payroll_belum_bayar' => $totalPayrollBelumBayar,
            'pendapatan_bruto' => $pendapatanBruto,
            'total_beban' => $totalBeban,
            'surplus_defisit' => $surplusDefisit,
            'rata_rata_revenue' => $jumlahKunjungan > 0 ? ($pendapatanBruto / $jumlahKunjungan) : 0,
            'pendapatan_per_sumber' => $pendapatanPerSumber,
            'per_metode' => $perMetode,
            'top_units' => $topUnits,
            'top_dokters' => $topDokters,
            'per_jaminan' => $perJaminan,
        ];
    }

    /**
     * Data tren harian/bulanan untuk Chart.js Dashboard Eksekutif.
     */
    public function trenHarian(string $tglAwal, string $tglAkhir): array
    {
        $start = Carbon::parse($tglAwal)->startOfDay();
        $end = Carbon::parse($tglAkhir)->endOfDay();

        $pemasukan = KeuanganTransaksi::whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
            ->where('status', 'POSTED')
            ->where('jenis', 'PEMASUKAN')
            ->selectRaw('DATE(tanggal) as tgl, COALESCE(SUM(nominal), 0) as total')
            ->groupBy('tgl')
            ->pluck('total', 'tgl');

        $pengeluaran = KeuanganTransaksi::whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
            ->where('status', 'POSTED')
            ->where('jenis', 'PENGELUARAN')
            ->selectRaw('DATE(tanggal) as tgl, COALESCE(SUM(nominal), 0) as total')
            ->groupBy('tgl')
            ->pluck('total', 'tgl');

        $billingLayanan = DB::table('layanans')
            ->join('kunjungans', 'kunjungans.id', '=', 'layanans.kunjungan_id')
            ->whereBetween('kunjungans.tgl_masuk', [$start, $end])
            ->where('kunjungans.status', '!=', 99)
            ->selectRaw('DATE(kunjungans.tgl_masuk) as tgl, COALESCE(SUM(layanans.subtotal), 0) as total')
            ->groupBy('tgl')
            ->pluck('total', 'tgl');

        $labels = [];
        $dataPendapatan = [];
        $dataPengeluaran = [];

        $cursor = $start->copy();
        $maxPoints = 62;
        $i = 0;
        while ($cursor->lte($end) && $i < $maxPoints) {
            $key = $cursor->toDateString();
            $labels[] = $cursor->format('d/m');
            $masuk = (float) ($pemasukan[$key] ?? 0);
            $bill = (float) ($billingLayanan[$key] ?? 0);
            $dataPendapatan[] = max($masuk, $bill);
            $dataPengeluaran[] = (float) ($pengeluaran[$key] ?? 0);
            $cursor->addDay();
            $i++;
        }

        return [
            'labels' => $labels,
            'pendapatan' => $dataPendapatan,
            'pengeluaran' => $dataPengeluaran,
        ];
    }
}
