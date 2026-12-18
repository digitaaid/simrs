<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\StokObat;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class LaporanPengeluaranObatService
{
    /**
     * Bangun query rekap pengeluaran obat per bulan dari resep_farmasi_details.
     */
    public function buildQuery(
        string $bulan,
        string $depo = '',
        string $unitType = '',
        string $search = ''
    ): Builder {
        $start = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth()->startOfDay();
        $end = Carbon::createFromFormat('Y-m', $bulan)->endOfMonth()->endOfDay();

        $query = DB::table('resep_farmasi_details as d')
            ->join('resep_farmasis as rf', function ($join) {
                $join->on('d.resep_id', '=', 'rf.id')
                    ->whereNull('rf.deleted_at');
            })
            ->leftJoin('obats as o', 'd.obat_id', '=', 'o.id')
            ->leftJoin('kunjungans as k', 'rf.kunjungan_id', '=', 'k.id')
            ->whereNull('d.deleted_at')
            ->where('d.jumlah', '>', 0)
            ->whereBetween('rf.waktu', [$start, $end]);

        if ($depo !== '') {
            $depoKey = strtoupper(trim($depo));
            $query->where(function ($q) use ($depoKey) {
                $q->where('d.depo', $depoKey);
                if ($depoKey === StokObat::DEPO_FARMASI) {
                    $q->orWhereNull('d.depo')->orWhere('d.depo', '');
                }
            });
        }

        if ($unitType === 'rajal') {
            $query->whereIn('k.jeniskunjungan', [1, 2, 3, 4]);
        } elseif ($unitType === 'igd') {
            $query->where('k.jeniskunjungan', 5);
        } elseif ($unitType === 'ranap') {
            $query->where('k.jeniskunjungan', 6);
        }

        $keyword = trim($search);
        if ($keyword !== '') {
            $like = '%' . $keyword . '%';
            $query->where(function ($q) use ($like) {
                $q->where('d.nama', 'like', $like)
                    ->orWhere('o.nama', 'like', $like)
                    ->orWhere('d.kode_kfa', 'like', $like);
            });
        }

        return $query;
    }

    /**
     * Ringkasan total untuk 4 kartu KPI.
     *
     * @return array{jenis_obat: int, total_qty: int, total_resep: int, total_nilai: float}
     */
    public function getSummary(
        string $bulan,
        string $depo = '',
        string $unitType = '',
        string $search = ''
    ): array {
        $row = $this->buildQuery($bulan, $depo, $unitType, $search)
            ->selectRaw('COUNT(DISTINCT COALESCE(d.obat_id, d.nama)) AS jenis_obat')
            ->selectRaw('COALESCE(SUM(d.jumlah), 0) AS total_qty')
            ->selectRaw('COUNT(DISTINCT d.resep_id) AS total_resep')
            ->selectRaw('COALESCE(SUM(d.subtotal), 0) AS total_nilai')
            ->first();

        return [
            'jenis_obat' => (int) ($row->jenis_obat ?? 0),
            'total_qty' => (int) ($row->total_qty ?? 0),
            'total_resep' => (int) ($row->total_resep ?? 0),
            'total_nilai' => (float) ($row->total_nilai ?? 0),
        ];
    }

    /**
     * Query rekap terkelompok per obat & depo, diurutkan dari qty terbanyak.
     */
    public function getGroupedQuery(
        string $bulan,
        string $depo = '',
        string $unitType = '',
        string $search = ''
    ): Builder {
        return $this->buildQuery($bulan, $depo, $unitType, $search)
            ->selectRaw('d.obat_id')
            ->selectRaw('COALESCE(o.nama, d.nama) AS nama_obat')
            ->selectRaw("COALESCE(o.satuan, o.kemasan, '-') AS satuan")
            ->selectRaw("COALESCE(NULLIF(d.depo, ''), 'FARMASI') AS depo")
            ->selectRaw('COUNT(DISTINCT d.resep_id) AS jumlah_resep')
            ->selectRaw('COALESCE(SUM(d.jumlah), 0) AS total_qty')
            ->selectRaw('COALESCE(AVG(d.harga), 0) AS harga_rata')
            ->selectRaw('COALESCE(SUM(d.subtotal), 0) AS total_nilai')
            ->groupByRaw("d.obat_id, COALESCE(o.nama, d.nama), COALESCE(o.satuan, o.kemasan, '-'), COALESCE(NULLIF(d.depo, ''), 'FARMASI')")
            ->orderByDesc('total_qty')
            ->orderBy('nama_obat');
    }

    /**
     * Query detail kronologis setiap kali 1 obat tertentu keluar.
     */
    public function buildDetailByObatQuery(
        int $obatId,
        string $tanggalMulai,
        string $tanggalSelesai,
        string $depo = '',
        string $unitType = '',
        string $search = ''
    ): Builder {
        $start = Carbon::parse($tanggalMulai)->startOfDay();
        $end = Carbon::parse($tanggalSelesai)->endOfDay();

        $query = DB::table('resep_farmasi_details as d')
            ->join('resep_farmasis as rf', function ($join) {
                $join->on('d.resep_id', '=', 'rf.id')
                    ->whereNull('rf.deleted_at');
            })
            ->leftJoin('kunjungans as k', 'rf.kunjungan_id', '=', 'k.id')
            ->leftJoin('units as u', 'k.unit', '=', 'u.kode')
            ->whereNull('d.deleted_at')
            ->where('d.obat_id', $obatId)
            ->whereBetween('rf.waktu', [$start, $end]);

        if ($depo !== '') {
            $depoKey = strtoupper(trim($depo));
            $query->where(function ($q) use ($depoKey) {
                $q->where('d.depo', $depoKey);
                if ($depoKey === StokObat::DEPO_FARMASI) {
                    $q->orWhereNull('d.depo')->orWhere('d.depo', '');
                }
            });
        }

        if ($unitType === 'rajal') {
            $query->whereIn('k.jeniskunjungan', [1, 2, 3, 4]);
        } elseif ($unitType === 'igd') {
            $query->where('k.jeniskunjungan', 5);
        } elseif ($unitType === 'ranap') {
            $query->where('k.jeniskunjungan', 6);
        }

        $keyword = trim($search);
        if ($keyword !== '') {
            $like = '%' . $keyword . '%';
            $query->where(function ($q) use ($like) {
                $q->where('rf.kode', 'like', $like)
                    ->orWhere('rf.norm', 'like', $like)
                    ->orWhere('rf.nama', 'like', $like)
                    ->orWhere('rf.namadokter', 'like', $like)
                    ->orWhere('d.no_batch', 'like', $like);
            });
        }

        return $query
            ->select([
                'd.id',
                'rf.waktu',
                'rf.kode as kode_resep',
                'rf.norm',
                'rf.nama as nama_pasien',
                'rf.namadokter',
                'rf.namaunit',
                'u.nama as unit_kunjungan',
                'k.jeniskunjungan',
                'rf.nama_apoteker',
                'rf.pic',
                'd.depo',
                'd.jumlah',
                'd.harga',
                'd.diskon',
                'd.subtotal',
                'd.frekuensi',
                'd.waktu as cara_pakai',
                'd.keterangan',
                'd.no_batch',
                'd.tgl_expire',
                'd.is_racikan',
                'd.nama_racikan',
            ])
            ->orderByDesc('rf.waktu')
            ->orderByDesc('d.id');
    }

    /**
     * Ringkasan pengeluaran untuk 1 obat terpilih pada rentang tanggal.
     *
     * @return array{total_transaksi: int, total_qty: int, total_nilai: float}
     */
    public function getDetailByObatSummary(
        int $obatId,
        string $tanggalMulai,
        string $tanggalSelesai,
        string $depo = '',
        string $unitType = '',
        string $search = ''
    ): array {
        $start = Carbon::parse($tanggalMulai)->startOfDay();
        $end = Carbon::parse($tanggalSelesai)->endOfDay();

        $query = DB::table('resep_farmasi_details as d')
            ->join('resep_farmasis as rf', function ($join) {
                $join->on('d.resep_id', '=', 'rf.id')
                    ->whereNull('rf.deleted_at');
            })
            ->leftJoin('kunjungans as k', 'rf.kunjungan_id', '=', 'k.id')
            ->whereNull('d.deleted_at')
            ->where('d.obat_id', $obatId)
            ->whereBetween('rf.waktu', [$start, $end]);

        if ($depo !== '') {
            $depoKey = strtoupper(trim($depo));
            $query->where(function ($q) use ($depoKey) {
                $q->where('d.depo', $depoKey);
                if ($depoKey === StokObat::DEPO_FARMASI) {
                    $q->orWhereNull('d.depo')->orWhere('d.depo', '');
                }
            });
        }

        if ($unitType === 'rajal') {
            $query->whereIn('k.jeniskunjungan', [1, 2, 3, 4]);
        } elseif ($unitType === 'igd') {
            $query->where('k.jeniskunjungan', 5);
        } elseif ($unitType === 'ranap') {
            $query->where('k.jeniskunjungan', 6);
        }

        $keyword = trim($search);
        if ($keyword !== '') {
            $like = '%' . $keyword . '%';
            $query->where(function ($q) use ($like) {
                $q->where('rf.kode', 'like', $like)
                    ->orWhere('rf.norm', 'like', $like)
                    ->orWhere('rf.nama', 'like', $like)
                    ->orWhere('rf.namadokter', 'like', $like)
                    ->orWhere('d.no_batch', 'like', $like);
            });
        }

        $row = $query
            ->selectRaw('COUNT(d.id) AS total_transaksi')
            ->selectRaw('COALESCE(SUM(d.jumlah), 0) AS total_qty')
            ->selectRaw('COALESCE(SUM(d.subtotal), 0) AS total_nilai')
            ->first();

        return [
            'total_transaksi' => (int) ($row->total_transaksi ?? 0),
            'total_qty' => (int) ($row->total_qty ?? 0),
            'total_nilai' => (float) ($row->total_nilai ?? 0),
        ];
    }
}
