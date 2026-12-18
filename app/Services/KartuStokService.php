<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\KartuStokObat;
use App\Models\Obat;
use App\Models\StokObat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KartuStokService
{
    /**
     * Catat mutasi stok secara atomik dengan DB::transaction + lockForUpdate pada baris Obat & Batch.
     */
    public function catatMutasi(
        int $obatId,
        string $jenisMutasi,
        int $masuk = 0,
        int $keluar = 0,
        ?int $stokObatId = null,
        ?string $referensiTipe = null,
        ?int $referensiId = null,
        ?string $referensiKode = null,
        ?string $noBatch = null,
        ?string $tglExpire = null,
        string $depo = 'FARMASI UTAMA',
        ?string $keterangan = null,
        bool $enforceNonNegative = true,
        bool $adjustBatchSisa = true
    ): KartuStokObat {
        return DB::transaction(function () use (
            $obatId,
            $jenisMutasi,
            $masuk,
            $keluar,
            $stokObatId,
            $referensiTipe,
            $referensiId,
            $referensiKode,
            $noBatch,
            $tglExpire,
            $depo,
            $keterangan,
            $enforceNonNegative,
            $adjustBatchSisa
        ) {
            /** @var Obat $obat */
            $obat = Obat::whereKey($obatId)->lockForUpdate()->firstOrFail();
            $stokAwal = (int) ($obat->stok_aktual ?? 0);
            $masuk = max(0, $masuk);
            $keluar = max(0, $keluar);
            $stokAkhir = $stokAwal + $masuk - $keluar;

            if ($enforceNonNegative && $keluar > 0 && $stokAkhir < 0) {
                throw new \RuntimeException(
                    "Stok obat {$obat->nama} tidak mencukupi (tersedia: {$stokAwal}, diminta: {$keluar}). Silakan input Stok Masuk atau Stok Opname terlebih dahulu."
                );
            }

            // Update sisa_stok per batch FEFO bila relevan
            $resolvedBatchId = $stokObatId;
            $resolvedBatchNo = $noBatch;
            $resolvedExpire = $tglExpire;

            if ($adjustBatchSisa) {
                if ($keluar > 0) {
                    $sisaKurang = $keluar;
                    if ($stokObatId) {
                        $batch = StokObat::whereKey($stokObatId)->lockForUpdate()->first();
                        if ($batch) {
                            $potong = min($sisaKurang, max(0, (int) $batch->sisa_stok));
                            $batch->sisa_stok = max(0, (int) $batch->sisa_stok - $potong);
                            $batch->save();
                            $sisaKurang -= $potong;
                            $resolvedBatchNo = $resolvedBatchNo ?: ($batch->no_batch ?: $batch->kode);
                            $resolvedExpire = $resolvedExpire ?: ($batch->tgl_expire ? (string) $batch->tgl_expire : null);
                        }
                    }

                    if ($sisaKurang > 0) {
                        $today = now()->format('Y-m-d');
                        $fefoBatches = StokObat::where('obat_id', $obatId)
                            ->where('sisa_stok', '>', 0)
                            ->orderByRaw('CASE WHEN tgl_expire IS NULL OR DATE(tgl_expire) >= ? THEN 0 ELSE 1 END ASC', [$today])
                            ->orderByRaw('CASE WHEN tgl_expire IS NULL THEN 1 ELSE 0 END ASC')
                            ->orderBy('tgl_expire', 'asc')
                            ->orderBy('id', 'asc')
                            ->lockForUpdate()
                            ->get();

                        foreach ($fefoBatches as $batch) {
                            if ($sisaKurang <= 0) {
                                break;
                            }
                            $potong = min($sisaKurang, (int) $batch->sisa_stok);
                            $batch->sisa_stok = (int) $batch->sisa_stok - $potong;
                            $batch->save();
                            $sisaKurang -= $potong;

                            $resolvedBatchId ??= $batch->id;
                            $resolvedBatchNo ??= ($batch->no_batch ?: $batch->kode);
                            $resolvedExpire ??= ($batch->tgl_expire ? (string) $batch->tgl_expire : null);
                        }
                    }
                } elseif ($masuk > 0 && $stokObatId) {
                    $batch = StokObat::whereKey($stokObatId)->lockForUpdate()->first();
                    if ($batch) {
                        $batch->sisa_stok = (int) $batch->sisa_stok + $masuk;
                        $batch->save();
                        $resolvedBatchNo = $resolvedBatchNo ?: ($batch->no_batch ?: $batch->kode);
                        $resolvedExpire = $resolvedExpire ?: ($batch->tgl_expire ? (string) $batch->tgl_expire : null);
                    }
                }
            }

            // Update saldo instan pada master obat
            $obat->stok_aktual = $stokAkhir;
            $obat->save();

            return KartuStokObat::create([
                'obat_id' => $obat->id,
                'stok_obat_id' => $resolvedBatchId,
                'depo' => $depo ?: 'FARMASI UTAMA',
                'tgl_transaksi' => now(),
                'jenis_mutasi' => $jenisMutasi,
                'referensi_tipe' => $referensiTipe,
                'referensi_id' => $referensiId,
                'referensi_kode' => $referensiKode,
                'no_batch' => $resolvedBatchNo,
                'tgl_expire' => $resolvedExpire ?: null,
                'stok_awal' => $stokAwal,
                'masuk' => $masuk,
                'keluar' => $keluar,
                'stok_akhir' => $stokAkhir,
                'keterangan' => $keterangan,
                'user' => (string) (Auth::id() ?? 0),
                'pic' => Auth::user()?->name ?? 'System',
            ]);
        });
    }

    /**
     * Sinkronisasi selisih dispensing resep (menangani resep baru, edit qty, atau pembatalan)
     * secara aman dengan lockForUpdate terurut berdasarkan obat_id untuk mencegah deadlock.
     *
     * @param  array<int, int>  $oldQtyByObat  [obat_id => qty_lama]
     * @param  array<int, int>  $newQtyByObat  [obat_id => qty_baru]
     * @param  array<int, array<string, mixed>>  $metaByObat  [obat_id => ['stok_obat_id' => ..., 'no_batch' => ..., 'tgl_expire' => ...]]
     */
    public function syncDispensingDelta(
        array $oldQtyByObat,
        array $newQtyByObat,
        string $referensiTipe,
        int $referensiId,
        string $referensiKode,
        string $keterangan,
        array $metaByObat = [],
        string $depo = 'FARMASI UTAMA'
    ): void {
        $allObatIds = array_unique(array_merge(array_keys($oldQtyByObat), array_keys($newQtyByObat)));
        sort($allObatIds, SORT_NUMERIC); // Urutkan ascending untuk mencegah deadlock antar transaksi

        DB::transaction(function () use (
            $allObatIds,
            $oldQtyByObat,
            $newQtyByObat,
            $referensiTipe,
            $referensiId,
            $referensiKode,
            $keterangan,
            $metaByObat,
            $depo
        ) {
            foreach ($allObatIds as $obatId) {
                $obatId = (int) $obatId;
                if ($obatId <= 0) {
                    continue;
                }

                $oldQty = (int) ($oldQtyByObat[$obatId] ?? 0);
                $newQty = (int) ($newQtyByObat[$obatId] ?? 0);
                $delta = $newQty - $oldQty; // >0 berarti keluar tambahan, <0 berarti retur/pengurangan qty

                if ($delta === 0) {
                    continue;
                }

                $meta = $metaByObat[$obatId] ?? [];
                if ($delta > 0) {
                    $this->catatMutasi(
                        obatId: $obatId,
                        jenisMutasi: 'KELUAR',
                        masuk: 0,
                        keluar: $delta,
                        stokObatId: isset($meta['stok_obat_id']) ? (int) $meta['stok_obat_id'] : null,
                        referensiTipe: $referensiTipe,
                        referensiId: $referensiId,
                        referensiKode: $referensiKode,
                        noBatch: $meta['no_batch'] ?? null,
                        tglExpire: $meta['tgl_expire'] ?? null,
                        depo: $depo,
                        keterangan: $keterangan,
                        enforceNonNegative: true,
                        adjustBatchSisa: true
                    );
                } else {
                    $this->catatMutasi(
                        obatId: $obatId,
                        jenisMutasi: 'KOREKSI',
                        masuk: abs($delta),
                        keluar: 0,
                        stokObatId: isset($meta['stok_obat_id']) ? (int) $meta['stok_obat_id'] : null,
                        referensiTipe: $referensiTipe,
                        referensiId: $referensiId,
                        referensiKode: $referensiKode,
                        noBatch: $meta['no_batch'] ?? null,
                        tglExpire: $meta['tgl_expire'] ?? null,
                        depo: $depo,
                        keterangan: 'Koreksi / Pengembalian ' . $keterangan,
                        enforceNonNegative: false,
                        adjustBatchSisa: true
                    );
                }
            }
        });
    }

    /**
     * Retur Obat dari Pasien (Obat dikembalikan pasien ke Apotek).
     * - Jika $layakPakai = true  -> Stok bertambah (+) kembali ke rak/batch & tercatat di Kartu Stok.
     * - Jika $layakPakai = false -> Obat rusak/terbuka/ED: tercatat di Kartu Stok sebagai RETUR_PASIEN (0 masuk, 0 keluar) untuk audit tanpa menambah stok jual.
     */
    public function returPasien(
        int $obatId,
        int $qty,
        bool $layakPakai = true,
        ?int $stokObatId = null,
        ?string $referensiKode = null,
        ?string $noBatch = null,
        ?string $tglExpire = null,
        string $depo = 'FARMASI UTAMA',
        ?string $alasan = null
    ): KartuStokObat {
        $ket = 'Retur Pasien (' . ($layakPakai ? 'Layak Pakai - Masuk Stok' : 'Tidak Layak / Rusak - Tidak Masuk Stok Jual') . ')'
            . ($alasan ? ': ' . $alasan : '');

        return $this->catatMutasi(
            obatId: $obatId,
            jenisMutasi: 'RETUR_PASIEN',
            masuk: $layakPakai ? $qty : 0,
            keluar: 0,
            stokObatId: $layakPakai ? $stokObatId : null,
            referensiTipe: 'ReturPasien',
            referensiId: null,
            referensiKode: $referensiKode ?: ('RTR-P-' . now()->format('YmdHis')),
            noBatch: $noBatch,
            tglExpire: $tglExpire,
            depo: $depo,
            keterangan: $ket,
            enforceNonNegative: false,
            adjustBatchSisa: $layakPakai
        );
    }

    /**
     * Retur Obat ke Supplier / PBF (misal obat mendekati ED / rusak dari PBF).
     * Mengurangi stok (-) secara atomik dengan lockForUpdate.
     */
    public function returSupplier(
        int $obatId,
        int $qty,
        ?int $stokObatId = null,
        ?string $referensiKode = null,
        ?string $noBatch = null,
        ?string $tglExpire = null,
        string $depo = 'FARMASI UTAMA',
        ?string $alasan = null
    ): KartuStokObat {
        $ket = 'Retur ke Supplier / PBF' . ($alasan ? ': ' . $alasan : '');

        return $this->catatMutasi(
            obatId: $obatId,
            jenisMutasi: 'RETUR_SUPPLIER',
            masuk: 0,
            keluar: $qty,
            stokObatId: $stokObatId,
            referensiTipe: 'ReturSupplier',
            referensiId: null,
            referensiKode: $referensiKode ?: ('RTR-S-' . now()->format('YmdHis')),
            noBatch: $noBatch,
            tglExpire: $tglExpire,
            depo: $depo,
            keterangan: $ket,
            enforceNonNegative: true,
            adjustBatchSisa: true
        );
    }
}
