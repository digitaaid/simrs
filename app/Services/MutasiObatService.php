<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\MutasiObat;
use App\Models\MutasiObatDetail;
use App\Models\Obat;
use App\Models\StokObat;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MutasiObatService
{
    /**
     * Buat permintaan (request) mutasi stok antar depo.
     *
     * @param  array<int, array<string, mixed>>  $items
     */
    public function createRequest(
        string $depoAsal,
        string $depoTujuan,
        array $items,
        ?string $keterangan,
        ?int $userId,
        ?string $userName
    ): MutasiObat {
        $depoAsal = strtoupper(trim($depoAsal));
        $depoTujuan = strtoupper(trim($depoTujuan));

        if ($depoAsal === $depoTujuan) {
            throw new RuntimeException('Depo asal dan depo tujuan tidak boleh sama.');
        }

        $cleanItems = [];
        foreach ($items as $row) {
            $obatId = (int) ($row['obat_id'] ?? 0);
            $qty = (int) ($row['qty_request'] ?? 0);
            if ($obatId <= 0 || $qty <= 0) {
                continue;
            }
            $cleanItems[] = [
                'obat_id' => $obatId,
                'qty_request' => $qty,
                'keterangan' => $row['keterangan'] ?? null,
            ];
        }

        if ($cleanItems === []) {
            throw new RuntimeException('Minimal 1 item obat dengan jumlah lebih dari 0 harus diisi.');
        }

        $obats = Obat::whereIn('id', array_column($cleanItems, 'obat_id'))->get()->keyBy('id');

        return DB::transaction(function () use ($depoAsal, $depoTujuan, $cleanItems, $obats, $keterangan, $userId, $userName): MutasiObat {
            $mutasi = MutasiObat::create([
                'kode' => MutasiObat::generateKode(),
                'depo_asal' => $depoAsal,
                'depo_tujuan' => $depoTujuan,
                'tanggal_request' => now(),
                'status' => MutasiObat::STATUS_REQUEST,
                'keterangan' => $keterangan,
                'requested_by' => $userId,
                'requested_by_name' => $userName,
            ]);

            foreach ($cleanItems as $item) {
                /** @var Obat|null $obat */
                $obat = $obats->get($item['obat_id']);
                if (! $obat) {
                    continue;
                }

                MutasiObatDetail::create([
                    'mutasi_obat_id' => $mutasi->id,
                    'obat_id' => $obat->id,
                    'nama_obat' => $obat->nama,
                    'satuan' => $obat->satuan ?: $obat->kemasan,
                    'qty_request' => $item['qty_request'],
                    'qty_approved' => $item['qty_request'],
                    'harga_beli' => (int) ($obat->harga_beli ?? 0),
                    'keterangan' => $item['keterangan'],
                ]);
            }

            return $mutasi;
        });
    }

    /**
     * Setujui mutasi dan pindahkan stok secara atomik (MUTASI_KELUAR di depo asal + MUTASI_MASUK di depo tujuan).
     *
     * @param  array<int, array<string, mixed>>  $approvalInputs  keyed by MutasiObatDetail id
     */
    public function approve(
        MutasiObat $mutasi,
        array $approvalInputs,
        ?string $catatanApproval,
        ?int $userId,
        ?string $userName
    ): MutasiObat {
        if ($mutasi->status !== MutasiObat::STATUS_REQUEST) {
            throw new RuntimeException('Mutasi ' . $mutasi->kode . ' sudah diproses sebelumnya.');
        }

        $mutasi->load('details');
        if ($mutasi->details->isEmpty()) {
            throw new RuntimeException('Mutasi tidak memiliki detail item obat.');
        }

        return DB::transaction(function () use ($mutasi, $approvalInputs, $catatanApproval, $userId, $userName): MutasiObat {
            $obatIds = $mutasi->details->pluck('obat_id')->all();
            $stokAsalMap = Obat::stokMapByDepo($obatIds, $mutasi->depo_asal);

            $totalApprovedAll = 0;
            $shortages = [];

            foreach ($mutasi->details as $detail) {
                $input = $approvalInputs[$detail->id] ?? [];
                $qtyApproved = max(0, (int) ($input['qty_approved'] ?? $detail->qty_request));
                $available = $stokAsalMap[(int) $detail->obat_id] ?? 0;

                if ($qtyApproved > $available) {
                    $shortages[] = "{$detail->nama_obat} (stok {$mutasi->depo_asal}: {$available}, disetujui: {$qtyApproved})";
                }
                $totalApprovedAll += $qtyApproved;
            }

            if ($shortages !== []) {
                throw new RuntimeException('Stok di ' . StokObat::depoLabel($mutasi->depo_asal) . ' tidak mencukupi: ' . implode('; ', $shortages));
            }

            if ($totalApprovedAll <= 0) {
                throw new RuntimeException('Minimal 1 item harus memiliki jumlah disetujui lebih dari 0.');
            }

            $nowDate = now()->format('Y-m-d');
            $userStr = (string) ($userId ?? 1);
            $picStr = (string) ($userName ?? 'Farmasi');
            $kartuStok = app(KartuStokService::class);
            $asalAliases = StokObat::depoAliases($mutasi->depo_asal);
            $asalNormalized = StokObat::normalizeDepo($mutasi->depo_asal);

            foreach ($mutasi->details as $detail) {
                $input = $approvalInputs[$detail->id] ?? [];
                $qtyApproved = max(0, (int) ($input['qty_approved'] ?? $detail->qty_request));
                $noBatch = trim((string) ($input['no_batch'] ?? $detail->no_batch ?? ''));
                $tglExpire = $input['tgl_expire'] ?? ($detail->tgl_expire?->format('Y-m-d'));

                if ($noBatch === '' || empty($tglExpire)) {
                    $refBatch = StokObat::where('obat_id', $detail->obat_id)
                        ->where(function ($q) use ($asalAliases, $asalNormalized) {
                            $q->whereIn('depo', $asalAliases);
                            if ($asalNormalized === StokObat::DEPO_FARMASI) {
                                $q->orWhereNull('depo')->orWhere('depo', '');
                            }
                        })
                        ->where('jumlah_satuan', '>', 0)
                        ->orderByRaw('CASE WHEN sisa_stok > 0 THEN 0 ELSE 1 END ASC')
                        ->orderByRaw('CASE WHEN tgl_expire IS NULL THEN 1 ELSE 0 END, tgl_expire ASC')
                        ->first(['no_batch', 'tgl_expire', 'harga_beli']);

                    if ($noBatch === '' && $refBatch?->no_batch) {
                        $noBatch = (string) $refBatch->no_batch;
                    }
                    if (empty($tglExpire) && $refBatch?->tgl_expire) {
                        $tglExpire = (string) $refBatch->tgl_expire;
                    }
                }

                $detail->update([
                    'qty_approved' => $qtyApproved,
                    'no_batch' => $noBatch !== '' ? $noBatch : null,
                    'tgl_expire' => $tglExpire ?: null,
                ]);

                if ($qtyApproved <= 0) {
                    continue;
                }

                $obat = Obat::find($detail->obat_id);
                $konversi = max(1, (int) ($obat?->konversi_satuan ?: 1));
                $hargaBeliKemasan = (int) ($detail->harga_beli ?? $obat?->harga_beli ?? 0);
                $hargaSatuan = $hargaBeliKemasan / $konversi;
                $totalHarga = (int) round($hargaSatuan * $qtyApproved);

                // Potong sisa_stok batch FEFO di depo asal
                $sisaPotong = $qtyApproved;
                $asalBatches = StokObat::where('obat_id', $detail->obat_id)
                    ->where(function ($q) use ($asalAliases, $asalNormalized) {
                        $q->whereIn('depo', $asalAliases);
                        if ($asalNormalized === StokObat::DEPO_FARMASI) {
                            $q->orWhereNull('depo')->orWhere('depo', '');
                        }
                    })
                    ->where('sisa_stok', '>', 0)
                    ->orderByRaw('CASE WHEN tgl_expire IS NULL THEN 1 ELSE 0 END ASC')
                    ->orderBy('tgl_expire', 'asc')
                    ->orderBy('id', 'asc')
                    ->lockForUpdate()
                    ->get();

                foreach ($asalBatches as $asalBatch) {
                    if ($sisaPotong <= 0) {
                        break;
                    }
                    $potong = min($sisaPotong, (int) $asalBatch->sisa_stok);
                    $asalBatch->sisa_stok = (int) $asalBatch->sisa_stok - $potong;
                    $asalBatch->save();
                    $sisaPotong -= $potong;
                }

                // 1. Keluar dari Depo Asal
                $stokOut = StokObat::create([
                    'kode' => $mutasi->kode . '-OUT-' . $detail->id,
                    'no_batch' => $noBatch !== '' ? $noBatch : null,
                    'obat_id' => $detail->obat_id,
                    'nama' => $detail->nama_obat,
                    'depo' => $mutasi->depo_asal,
                    'jenis_transaksi' => 'MUTASI_KELUAR',
                    'jumlah_kemasan' => 0,
                    'jumlah_satuan' => -$qtyApproved,
                    'sisa_stok' => 0,
                    'harga_beli' => $hargaBeliKemasan,
                    'diskon_beli' => 0,
                    'total_harga' => -$totalHarga,
                    'tgl_input' => $nowDate,
                    'tgl_expire' => $tglExpire ?: null,
                    'keterangan' => 'Mutasi keluar ke ' . StokObat::depoLabel($mutasi->depo_tujuan) . ' (' . $mutasi->kode . ')',
                    'status' => '1',
                    'user' => $userStr,
                    'pic' => $picStr,
                ]);

                $kartuStok->catatMutasi(
                    obatId: (int) $detail->obat_id,
                    jenisMutasi: 'MUTASI_KELUAR',
                    masuk: 0,
                    keluar: $qtyApproved,
                    stokObatId: $stokOut->id,
                    referensiTipe: 'MutasiObat',
                    referensiId: $mutasi->id,
                    referensiKode: $mutasi->kode,
                    noBatch: $noBatch !== '' ? $noBatch : null,
                    tglExpire: $tglExpire ?: null,
                    depo: $mutasi->depo_asal,
                    keterangan: 'Mutasi keluar ke ' . StokObat::depoLabel($mutasi->depo_tujuan) . ' (' . $mutasi->kode . ')',
                    enforceNonNegative: false,
                    adjustBatchSisa: false
                );

                // 2. Masuk ke Depo Tujuan
                $stokIn = StokObat::create([
                    'kode' => $mutasi->kode . '-IN-' . $detail->id,
                    'no_batch' => $noBatch !== '' ? $noBatch : null,
                    'obat_id' => $detail->obat_id,
                    'nama' => $detail->nama_obat,
                    'depo' => $mutasi->depo_tujuan,
                    'jenis_transaksi' => 'MUTASI_MASUK',
                    'jumlah_kemasan' => 0,
                    'jumlah_satuan' => $qtyApproved,
                    'sisa_stok' => $qtyApproved,
                    'harga_beli' => $hargaBeliKemasan,
                    'diskon_beli' => 0,
                    'total_harga' => $totalHarga,
                    'tgl_input' => $nowDate,
                    'tgl_expire' => $tglExpire ?: null,
                    'keterangan' => 'Mutasi masuk dari ' . StokObat::depoLabel($mutasi->depo_asal) . ' (' . $mutasi->kode . ')',
                    'status' => '1',
                    'user' => $userStr,
                    'pic' => $picStr,
                ]);

                $kartuStok->catatMutasi(
                    obatId: (int) $detail->obat_id,
                    jenisMutasi: 'MUTASI_MASUK',
                    masuk: $qtyApproved,
                    keluar: 0,
                    stokObatId: $stokIn->id,
                    referensiTipe: 'MutasiObat',
                    referensiId: $mutasi->id,
                    referensiKode: $mutasi->kode,
                    noBatch: $noBatch !== '' ? $noBatch : null,
                    tglExpire: $tglExpire ?: null,
                    depo: $mutasi->depo_tujuan,
                    keterangan: 'Mutasi masuk dari ' . StokObat::depoLabel($mutasi->depo_asal) . ' (' . $mutasi->kode . ')',
                    enforceNonNegative: false,
                    adjustBatchSisa: false
                );
            }

            $mutasi->update([
                'status' => MutasiObat::STATUS_SELESAI,
                'tanggal_approve' => now(),
                'catatan_approval' => $catatanApproval,
                'approved_by' => $userId,
                'approved_by_name' => $userName,
            ]);

            return $mutasi->fresh('details');
        });
    }

    public function reject(MutasiObat $mutasi, ?string $catatanApproval, ?int $userId, ?string $userName): MutasiObat
    {
        if ($mutasi->status !== MutasiObat::STATUS_REQUEST) {
            throw new RuntimeException('Mutasi ' . $mutasi->kode . ' sudah diproses sebelumnya.');
        }

        $mutasi->update([
            'status' => MutasiObat::STATUS_DITOLAK,
            'tanggal_approve' => now(),
            'catatan_approval' => $catatanApproval,
            'approved_by' => $userId,
            'approved_by_name' => $userName,
        ]);

        return $mutasi;
    }
}
