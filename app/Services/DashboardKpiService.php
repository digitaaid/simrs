<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Antrian;
use App\Models\Bed;
use App\Models\KeuanganTransaksi;
use App\Models\Kunjungan;
use App\Models\Sep;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardKpiService
{
    /**
     * @return array{
     *     period: array{start_date: string, end_date: string, days: int},
     *     ranap_kpi: array{
     *         total_bed: int,
     *         hari_perawatan: int,
     *         pasien_keluar: int,
     *         pasien_meninggal: int,
     *         lama_dirawat: int,
     *         bor: float,
     *         alos: float,
     *         toi: float,
     *         bto: float,
     *         ndr: float,
     *         gdr: float
     *     },
     *     waiting_time: array{
     *         total_antrian: int,
     *         task_lengkap: int,
     *         task_lengkap_pct: float,
     *         sync_bpjs_pct: float,
     *         sync_inacbg_pct: float,
     *         avg_admisi_menit: float,
     *         avg_tunggu_poli_menit: float,
     *         avg_layanan_dokter_menit: float,
     *         avg_tunggu_farmasi_menit: float,
     *         avg_total_menit: float
     *     },
     *     kunjungan_summary: array{
     *         total: int,
     *         bpjs: int,
     *         umum_lainnya: int,
     *         pasien_baru: int,
     *         pasien_lama: int,
     *         satusehat_synced: int,
     *         satusehat_pct: float,
     *         total_sep: int,
     *         top_units: list<array{kode: string, nama: string, total: int}>,
     *         daily_trend: list<array{tanggal: string, total: int, bpjs: int, umum: int}>
     *     },
     *     keuangan_summary: array{
     *         pemasukan: float,
     *         pengeluaran: float,
     *         surplus: float
     *     }
     * }
     */
    public function build(Carbon $startDate, Carbon $endDate): array
    {
        $start = $startDate->copy()->startOfDay();
        $end = $endDate->copy()->endOfDay();

        if ($end->lt($start)) {
            [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
        }

        // Batasi maksimal 366 hari agar query tetap ringan
        if ($start->diffInDays($end) > 365) {
            $start = $end->copy()->subDays(365)->startOfDay();
        }

        $days = max(1, (int) $start->copy()->startOfDay()->diffInDays($end->copy()->startOfDay()) + 1);

        return [
            'period' => [
                'start_date' => $start->toDateString(),
                'end_date' => $end->toDateString(),
                'days' => $days,
            ],
            'ranap_kpi' => $this->calculateRanapKpi($start, $end, $days),
            'waiting_time' => $this->calculateWaitingTime($start, $end),
            'kunjungan_summary' => $this->calculateKunjunganSummary($start, $end),
            'keuangan_summary' => $this->calculateKeuanganSummary($start, $end),
        ];
    }

    /**
     * Hitung indikator standar rawat inap Kemenkes (BOR, ALOS, TOI, BTO, NDR, GDR).
     *
     * @return array{
     *     total_bed: int,
     *     hari_perawatan: int,
     *     pasien_keluar: int,
     *     pasien_meninggal: int,
     *     lama_dirawat: int,
     *     bor: float,
     *     alos: float,
     *     toi: float,
     *     bto: float,
     *     ndr: float,
     *     gdr: float
     * }
     */
    private function calculateRanapKpi(Carbon $start, Carbon $end, int $days): array
    {
        $empty = [
            'total_bed' => 0,
            'hari_perawatan' => 0,
            'pasien_keluar' => 0,
            'pasien_meninggal' => 0,
            'lama_dirawat' => 0,
            'bor' => 0.0,
            'alos' => 0.0,
            'toi' => 0.0,
            'bto' => 0.0,
            'ndr' => 0.0,
            'gdr' => 0.0,
        ];

        if (! Schema::hasTable('beds') || ! Schema::hasTable('kunjungans')) {
            return $empty;
        }

        $totalBed = Bed::query()->whereNull('deleted_at')->count();

        // Kunjungan rawat inap yang beririsan dengan rentang periode
        $ranapOverlap = Kunjungan::query()
            ->select(['tgl_masuk', 'tgl_pulang'])
            ->whereNotNull('bed_id')
            ->where('tgl_masuk', '<=', $end)
            ->where(function ($q) use ($start): void {
                $q->whereNull('tgl_pulang')
                    ->orWhere('tgl_pulang', '>=', $start);
            })
            ->get();

        $hariPerawatan = 0;
        foreach ($ranapOverlap as $row) {
            if (! $row->tgl_masuk) {
                continue;
            }
            $masuk = Carbon::parse($row->tgl_masuk)->startOfDay();
            $pulang = $row->tgl_pulang
                ? Carbon::parse($row->tgl_pulang)->startOfDay()
                : $end->copy()->startOfDay();

            $effStart = $masuk->gt($start) ? $masuk : $start->copy()->startOfDay();
            $effEnd = $pulang->lt($end) ? $pulang : $end->copy()->startOfDay();

            if ($effEnd->gte($effStart)) {
                $hariPerawatan += max(1, (int) $effStart->diffInDays($effEnd) + 1);
            }
        }

        $hasTglMeninggal = Schema::hasColumn('kunjungans', 'tgl_meninggal');
        $hasStatusPulang = Schema::hasColumn('kunjungans', 'status_pulang');
        $hasAlasanPulang = Schema::hasColumn('kunjungans', 'alasan_pulang');

        $keluarColumns = ['tgl_masuk', 'tgl_pulang'];
        if ($hasTglMeninggal) {
            $keluarColumns[] = 'tgl_meninggal';
        }
        if ($hasStatusPulang) {
            $keluarColumns[] = 'status_pulang';
        }
        if ($hasAlasanPulang) {
            $keluarColumns[] = 'alasan_pulang';
        }

        $keluarRows = Kunjungan::query()
            ->select($keluarColumns)
            ->whereNotNull('bed_id')
            ->whereNotNull('tgl_pulang')
            ->whereBetween('tgl_pulang', [$start, $end])
            ->get();

        $pasienKeluar = $keluarRows->count();
        $lamaDirawat = 0;
        $pasienMeninggal = 0;
        $meninggal48Jam = 0;

        foreach ($keluarRows as $row) {
            $masuk = Carbon::parse($row->tgl_masuk);
            $pulang = Carbon::parse($row->tgl_pulang);
            $lama = max(1, (int) $masuk->copy()->startOfDay()->diffInDays($pulang->copy()->startOfDay()));
            $lamaDirawat += $lama;

            $isMeninggal = ($hasTglMeninggal && ! empty($row->tgl_meninggal))
                || ($hasStatusPulang && str_contains(strtolower((string) $row->status_pulang), 'meninggal'))
                || ($hasAlasanPulang && str_contains(strtolower((string) $row->alasan_pulang), 'meninggal'));

            if ($isMeninggal) {
                $pasienMeninggal++;
                $jamDirawat = $masuk->diffInHours($pulang);
                if ($jamDirawat >= 48) {
                    $meninggal48Jam++;
                }
            }
        }

        $kapasitasBedHari = $totalBed * $days;

        return [
            'total_bed' => $totalBed,
            'hari_perawatan' => $hariPerawatan,
            'pasien_keluar' => $pasienKeluar,
            'pasien_meninggal' => $pasienMeninggal,
            'lama_dirawat' => $lamaDirawat,
            'bor' => $kapasitasBedHari > 0 ? round(($hariPerawatan / $kapasitasBedHari) * 100, 2) : 0.0,
            'alos' => $pasienKeluar > 0 ? round($lamaDirawat / $pasienKeluar, 2) : 0.0,
            'toi' => $pasienKeluar > 0 ? round(($kapasitasBedHari - $hariPerawatan) / $pasienKeluar, 2) : 0.0,
            'bto' => $totalBed > 0 ? round($pasienKeluar / $totalBed, 2) : 0.0,
            'ndr' => $pasienKeluar > 0 ? round(($meninggal48Jam / $pasienKeluar) * 1000, 2) : 0.0,
            'gdr' => $pasienKeluar > 0 ? round(($pasienMeninggal / $pasienKeluar) * 1000, 2) : 0.0,
        ];
    }

    /**
     * Hitung rata-rata waktu tunggu berdasarkan timestamp Task ID 1-7 pada tabel antrians.
     *
     * @return array{
     *     total_antrian: int,
     *     task_lengkap: int,
     *     task_lengkap_pct: float,
     *     sync_bpjs_pct: float,
     *     sync_inacbg_pct: float,
     *     avg_admisi_menit: float,
     *     avg_tunggu_poli_menit: float,
     *     avg_layanan_dokter_menit: float,
     *     avg_tunggu_farmasi_menit: float,
     *     avg_total_menit: float
     * }
     */
    private function calculateWaitingTime(Carbon $start, Carbon $end): array
    {
        $empty = [
            'total_antrian' => 0,
            'task_lengkap' => 0,
            'task_lengkap_pct' => 0.0,
            'sync_bpjs_pct' => 0.0,
            'sync_inacbg_pct' => 0.0,
            'avg_admisi_menit' => 0.0,
            'avg_tunggu_poli_menit' => 0.0,
            'avg_layanan_dokter_menit' => 0.0,
            'avg_tunggu_farmasi_menit' => 0.0,
            'avg_total_menit' => 0.0,
        ];

        if (! Schema::hasTable('antrians')) {
            return $empty;
        }

        $rows = Antrian::query()
            ->select(['taskid1', 'taskid3', 'taskid4', 'taskid5', 'taskid7', 'sync_antrian', 'sync_inacbg'])
            ->whereBetween('tanggalperiksa', [$start->toDateString(), $end->toDateString()])
            ->where('status', '!=', 99)
            ->get();

        $total = $rows->count();
        if ($total === 0) {
            return $empty;
        }

        $syncBpjs = 0;
        $syncInacbg = 0;
        $taskLengkap = 0;

        $admisi = [];
        $tungguPoli = [];
        $layananDokter = [];
        $tungguFarmasi = [];
        $totalDurasi = [];

        foreach ($rows as $row) {
            if ($row->sync_antrian) {
                $syncBpjs++;
            }
            if ($row->sync_inacbg) {
                $syncInacbg++;
            }
            if ($row->taskid3 && $row->taskid4 && $row->taskid5) {
                $taskLengkap++;
            }

            $this->pushValidDiff($admisi, $row->taskid1, $row->taskid3);
            $this->pushValidDiff($tungguPoli, $row->taskid3, $row->taskid4);
            $this->pushValidDiff($layananDokter, $row->taskid4, $row->taskid5);
            $this->pushValidDiff($tungguFarmasi, $row->taskid5, $row->taskid7);
            $this->pushValidDiff($totalDurasi, $row->taskid1, $row->taskid7);
        }

        return [
            'total_antrian' => $total,
            'task_lengkap' => $taskLengkap,
            'task_lengkap_pct' => round(($taskLengkap / $total) * 100, 1),
            'sync_bpjs_pct' => round(($syncBpjs / $total) * 100, 1),
            'sync_inacbg_pct' => round(($syncInacbg / $total) * 100, 1),
            'avg_admisi_menit' => $this->averageMinutes($admisi),
            'avg_tunggu_poli_menit' => $this->averageMinutes($tungguPoli),
            'avg_layanan_dokter_menit' => $this->averageMinutes($layananDokter),
            'avg_tunggu_farmasi_menit' => $this->averageMinutes($tungguFarmasi),
            'avg_total_menit' => $this->averageMinutes($totalDurasi),
        ];
    }

    /**
     * Ringkasan kunjungan, proporsi penjamin, bridging SatuSehat, top poli, dan tren harian.
     *
     * @return array{
     *     total: int,
     *     bpjs: int,
     *     umum_lainnya: int,
     *     pasien_baru: int,
     *     pasien_lama: int,
     *     satusehat_synced: int,
     *     satusehat_pct: float,
     *     total_sep: int,
     *     top_units: list<array{kode: string, nama: string, total: int}>,
     *     daily_trend: list<array{tanggal: string, total: int, bpjs: int, umum: int}>
     * }
     */
    private function calculateKunjunganSummary(Carbon $start, Carbon $end): array
    {
        $summary = [
            'total' => 0,
            'bpjs' => 0,
            'umum_lainnya' => 0,
            'pasien_baru' => 0,
            'pasien_lama' => 0,
            'satusehat_synced' => 0,
            'satusehat_pct' => 0.0,
            'total_sep' => 0,
            'top_units' => [],
            'daily_trend' => [],
        ];

        if (Schema::hasTable('kunjungans')) {
            $kunjungans = Kunjungan::query()
                ->select(['tgl_masuk', 'jaminan', 'unit', 'idencounter'])
                ->whereBetween('tgl_masuk', [$start, $end])
                ->get();

            $summary['total'] = $kunjungans->count();
            $daily = [];
            $unitCounts = [];

            foreach ($kunjungans as $k) {
                $isBpjs = str_contains(strtoupper((string) $k->jaminan), 'BPJS')
                    || str_contains(strtoupper((string) $k->jaminan), 'JKN');

                if ($isBpjs) {
                    $summary['bpjs']++;
                } else {
                    $summary['umum_lainnya']++;
                }

                if (! empty($k->idencounter)) {
                    $summary['satusehat_synced']++;
                }

                $kodeUnit = (string) ($k->unit ?: '-');
                $unitCounts[$kodeUnit] = ($unitCounts[$kodeUnit] ?? 0) + 1;

                if ($k->tgl_masuk) {
                    $tgl = Carbon::parse($k->tgl_masuk)->toDateString();
                    if (! isset($daily[$tgl])) {
                        $daily[$tgl] = ['tanggal' => $tgl, 'total' => 0, 'bpjs' => 0, 'umum' => 0];
                    }
                    $daily[$tgl]['total']++;
                    if ($isBpjs) {
                        $daily[$tgl]['bpjs']++;
                    } else {
                        $daily[$tgl]['umum']++;
                    }
                }
            }

            if ($summary['total'] > 0) {
                $summary['satusehat_pct'] = round(($summary['satusehat_synced'] / $summary['total']) * 100, 1);
            }

            arsort($unitCounts);
            $topCodes = array_slice(array_keys($unitCounts), 0, 5);
            $unitNames = [];
            if (! empty($topCodes) && Schema::hasTable('units')) {
                $unitNames = DB::table('units')
                    ->whereIn('kode', $topCodes)
                    ->pluck('nama', 'kode')
                    ->all();
            }

            foreach ($topCodes as $code) {
                $summary['top_units'][] = [
                    'kode' => $code,
                    'nama' => (string) ($unitNames[$code] ?? $code),
                    'total' => $unitCounts[$code],
                ];
            }

            ksort($daily);
            $summary['daily_trend'] = array_values($daily);
        }

        if (Schema::hasTable('antrians')) {
            $pasienBaruCounts = Antrian::query()
                ->selectRaw("SUM(CASE WHEN pasienbaru = '1' THEN 1 ELSE 0 END) as baru, SUM(CASE WHEN pasienbaru != '1' OR pasienbaru IS NULL THEN 1 ELSE 0 END) as lama")
                ->whereBetween('tanggalperiksa', [$start->toDateString(), $end->toDateString()])
                ->where('status', '!=', 99)
                ->first();

            $summary['pasien_baru'] = (int) ($pasienBaruCounts->baru ?? 0);
            $summary['pasien_lama'] = (int) ($pasienBaruCounts->lama ?? 0);
        }

        if (Schema::hasTable('seps')) {
            $summary['total_sep'] = Sep::query()
                ->whereBetween('tglSep', [$start->toDateString(), $end->toDateString()])
                ->count();
        }

        return $summary;
    }

    /**
     * @return array{pemasukan: float, pengeluaran: float, surplus: float}
     */
    private function calculateKeuanganSummary(Carbon $start, Carbon $end): array
    {
        if (! Schema::hasTable('keuangan_transaksis')) {
            return ['pemasukan' => 0.0, 'pengeluaran' => 0.0, 'surplus' => 0.0];
        }

        $rows = KeuanganTransaksi::query()
            ->selectRaw('jenis, SUM(nominal) as total')
            ->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
            ->groupBy('jenis')
            ->pluck('total', 'jenis');

        $pemasukan = (float) ($rows['PEMASUKAN'] ?? 0.0);
        $pengeluaran = (float) ($rows['PENGELUARAN'] ?? 0.0);

        return [
            'pemasukan' => round($pemasukan, 2),
            'pengeluaran' => round($pengeluaran, 2),
            'surplus' => round($pemasukan - $pengeluaran, 2),
        ];
    }

    /**
     * @param  list<float>  $bucket
     */
    private function pushValidDiff(array &$bucket, mixed $from, mixed $to): void
    {
        if (empty($from) || empty($to)) {
            return;
        }

        $start = Carbon::parse($from);
        $end = Carbon::parse($to);
        $diffMinutes = $start->diffInSeconds($end, false) / 60;

        // Saring outlier negatif atau > 24 jam agar rata-rata mutu realistis
        if ($diffMinutes >= 0 && $diffMinutes <= 1440) {
            $bucket[] = $diffMinutes;
        }
    }

    /**
     * @param  list<float>  $values
     */
    private function averageMinutes(array $values): float
    {
        if (empty($values)) {
            return 0.0;
        }

        return round(array_sum($values) / count($values), 1);
    }
}
