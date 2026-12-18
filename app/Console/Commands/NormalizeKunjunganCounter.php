<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class NormalizeKunjunganCounter extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'kunjungan:normalize-counter
                            {--norm= : Hanya rapikan data untuk No RM tertentu}
                            {--before= : Batas tanggal penutupan Rajal gantung (format YYYY-MM-DD, default hari ini)}
                            {--skip-close-stale : Lewati penutupan kunjungan Rajal lama yang taskid <= 4 / tanpa antrian}
                            {--dry-run : Tampilkan perubahan tanpa menyimpan ke database}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Merapikan counter/episode kunjungan beserta closing status dan tgl_pulang kunjungan Rawat Jalan lama';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $filterNorm = $this->option('norm');
        $closeStaleRajal = !(bool) $this->option('skip-close-stale');
        $beforeDate = $this->option('before') ?: now()->format('Y-m-d');
        $tag = $dryRun ? ' [DRY-RUN]' : '';

        $hasDeletedAt = Schema::hasColumn('kunjungans', 'deleted_at');
        $hasStatusPulang = Schema::hasColumn('kunjungans', 'status_pulang');
        $hasSpriTable = Schema::hasTable('surat_perintah_rawat_inaps');
        $hasAntrians = Schema::hasTable('antrians');
        $hasAsesmenRajal = Schema::hasTable('asesmen_rajals');

        $spriMapRanapToAsal = [];
        if ($hasSpriTable) {
            $spris = DB::table('surat_perintah_rawat_inaps')
                ->whereNotNull('kunjungan_asal_id')
                ->whereNotNull('kunjungan_ranap_id')
                ->get(['kunjungan_asal_id', 'kunjungan_ranap_id']);

            foreach ($spris as $spri) {
                $spriMapRanapToAsal[(int) $spri->kunjungan_ranap_id] = (int) $spri->kunjungan_asal_id;
            }
        }

        // 1. Normalisasi counter per No RM
        $normsQuery = DB::table('kunjungans')
            ->select('norm')
            ->whereNotNull('norm')
            ->where('norm', '!=', '')
            ->groupBy('norm');

        if ($hasDeletedAt) {
            $normsQuery->whereNull('deleted_at');
        }

        if (!empty($filterNorm)) {
            $normsQuery->where('norm', $filterNorm);
        } else {
            $normsQuery->havingRaw('COUNT(*) > 1 OR MAX(counter) != 1 OR MIN(counter) != 1');
        }

        $norms = $normsQuery->orderBy('norm')->pluck('norm');

        $this->info('Memproses ' . $norms->count() . ' pasien (No RM) yang memiliki multi-kunjungan...' . $tag);

        $updatedKunjungans = 0;
        $updatedChildren = [
            'asesmen_rajals' => 0,
            'resep_obats' => 0,
            'resep_farmasis' => 0,
            'riwayat_obats' => 0,
        ];

        $childTables = array_filter(
            array_keys($updatedChildren),
            fn (string $table) => Schema::hasTable($table)
        );

        $changedById = [];
        $changedByKode = [];

        $bar = $this->output->createProgressBar($norms->count());
        $bar->start();

        foreach ($norms->chunk(200) as $normChunk) {
            $kunjungansQuery = DB::table('kunjungans')
                ->whereIn('norm', $normChunk->all())
                ->orderBy('tgl_masuk', 'asc')
                ->orderBy('id', 'asc');

            if ($hasDeletedAt) {
                $kunjungansQuery->whereNull('deleted_at');
            }

            $grouped = $kunjungansQuery->get([
                'id',
                'kode',
                'norm',
                'counter',
                'tgl_masuk',
                'jeniskunjungan',
                'kode_transfer',
            ])->groupBy('norm');

            foreach ($normChunk as $norm) {
                $kunjungans = $grouped->get($norm, collect());
                if ($kunjungans->isEmpty()) {
                    $bar->advance();
                    continue;
                }

                $byId = $kunjungans->keyBy('id');
                $originByTransferCode = [];
                foreach ($kunjungans as $k) {
                    if (!empty($k->kode_transfer)) {
                        $originByTransferCode[$k->kode_transfer] = $k->id;
                    }
                }

                $assignedCounters = [];
                $currentCounter = 0;

                foreach ($kunjungans as $k) {
                    $isRanap = (string) $k->jeniskunjungan === '6';
                    $pairedOriginId = null;

                    if ($isRanap) {
                        if (!empty($k->kode) && isset($originByTransferCode[$k->kode])) {
                            $pairedOriginId = $originByTransferCode[$k->kode];
                        }

                        if (!$pairedOriginId && isset($spriMapRanapToAsal[$k->id])) {
                            $candidateId = $spriMapRanapToAsal[$k->id];
                            if ($byId->has($candidateId)) {
                                $pairedOriginId = $candidateId;
                            }
                        }

                        if (!$pairedOriginId) {
                            $ranapMasuk = !empty($k->tgl_masuk) ? Carbon::parse($k->tgl_masuk) : null;
                            $previousNonRanap = $kunjungans
                                ->filter(function ($cand) use ($k, $ranapMasuk) {
                                    if ($cand->id >= $k->id || (string) $cand->jeniskunjungan === '6') {
                                        return false;
                                    }
                                    if ((int) $cand->counter !== (int) $k->counter) {
                                        return false;
                                    }
                                    if (!empty($cand->kode_transfer) && $cand->kode_transfer !== $k->kode) {
                                        return false;
                                    }
                                    if ($ranapMasuk && !empty($cand->tgl_masuk)) {
                                        $candMasuk = Carbon::parse($cand->tgl_masuk);
                                        if ($candMasuk->lt($ranapMasuk->copy()->subDays(3)->startOfDay()) || $candMasuk->gt($ranapMasuk->copy()->addDay()->endOfDay())) {
                                            return false;
                                        }
                                    }
                                    return true;
                                })
                                ->last();

                            if ($previousNonRanap) {
                                $pairedOriginId = $previousNonRanap->id;
                            }
                        }
                    }

                    if ($pairedOriginId && isset($assignedCounters[$pairedOriginId])) {
                        $newCounter = $assignedCounters[$pairedOriginId];
                    } else {
                        $currentCounter++;
                        $newCounter = $currentCounter;
                    }

                    $assignedCounters[$k->id] = $newCounter;

                    if ((int) $k->counter !== (int) $newCounter) {
                        $updatedKunjungans++;
                        if (!$dryRun) {
                            DB::table('kunjungans')
                                ->where('id', $k->id)
                                ->update(['counter' => $newCounter]);

                            $changedById[(string) $k->id] = (string) $newCounter;
                            if (!empty($k->kode)) {
                                $changedByKode[$k->kode] = (string) $newCounter;
                            }
                        }
                    }
                }

                $bar->advance();
            }
        }

        $bar->finish();
        $this->newLine(2);

        if (!$dryRun && (!empty($changedById) || !empty($changedByKode))) {
            $idKeys = array_keys($changedById);
            $kodeKeys = array_keys($changedByKode);

            foreach ($childTables as $table) {
                if (!empty($idKeys)) {
                    foreach (array_chunk($idKeys, 500) as $chunkIds) {
                        $rows = DB::table($table)
                            ->whereIn('kunjungan_id', $chunkIds)
                            ->get(['id', 'kunjungan_id', 'counter']);

                        foreach ($rows as $r) {
                            $targetCounter = $changedById[(string) $r->kunjungan_id] ?? null;
                            if ($targetCounter !== null && (string) $r->counter !== $targetCounter) {
                                DB::table($table)->where('id', $r->id)->update(['counter' => $targetCounter]);
                                $updatedChildren[$table]++;
                            }
                        }
                    }
                }

                if (!empty($kodeKeys)) {
                    foreach (array_chunk($kodeKeys, 500) as $chunkKodes) {
                        $rows = DB::table($table)
                            ->whereIn('kodekunjungan', $chunkKodes)
                            ->get(['id', 'kodekunjungan', 'counter']);

                        foreach ($rows as $r) {
                            $targetCounter = $changedByKode[$r->kodekunjungan] ?? null;
                            if ($targetCounter !== null && (string) $r->counter !== $targetCounter) {
                                DB::table($table)->where('id', $r->id)->update(['counter' => $targetCounter]);
                                $updatedChildren[$table]++;
                            }
                        }
                    }
                }
            }
        }

        $this->info("Selesai! Kunjungan yang diperbarui counter-nya: {$updatedKunjungans}{$tag}");
        if (!$dryRun) {
            foreach ($updatedChildren as $table => $count) {
                $this->line(" - {$table}: {$count} baris disinkronkan");
            }
        }

        // 2. Closing & perbaikan tgl_pulang kunjungan Rawat Jalan lama (diproses per chunk tanpa cross-table join)
        $rajalFixQuery = DB::table('kunjungans')
            ->whereIn('jeniskunjungan', ['1', '2', '3', '4'])
            ->where(function ($q) {
                $q->where('status', '1')
                    ->orWhere(function ($sub) {
                        $sub->where('status', '2')
                            ->whereNull('tgl_pulang');
                    });
            });

        if ($hasDeletedAt) {
            $rajalFixQuery->whereNull('deleted_at');
        }
        if (!empty($filterNorm)) {
            $rajalFixQuery->where('norm', $filterNorm);
        }

        $closedFromTask567 = 0;
        $filledTglPulangOnly = 0;
        $cancelledFromTask99 = 0;
        $closedStaleCount = 0;
        $skippedStaleCount = 0;
        $cutoffCarbon = Carbon::parse($beforeDate)->startOfDay();

        $rajalFixQuery->orderBy('id')->chunkById(500, function ($chunk) use (
            $dryRun,
            $closeStaleRajal,
            $cutoffCarbon,
            $hasAntrians,
            $hasAsesmenRajal,
            $hasStatusPulang,
            &$closedFromTask567,
            &$filledTglPulangOnly,
            &$cancelledFromTask99,
            &$closedStaleCount,
            &$skippedStaleCount
        ) {
            $kodes = $chunk->pluck('kode')->filter()->unique()->values()->all();
            $ids = $chunk->pluck('id')->map(fn ($id) => (string) $id)->all();

            $antrianMap = ($hasAntrians && !empty($kodes))
                ? DB::table('antrians')
                    ->whereIn('kodebooking', $kodes)
                    ->get(['kodebooking', 'taskid', 'taskid3', 'taskid4', 'taskid5', 'taskid7', 'user3'])
                    ->keyBy('kodebooking')
                : collect();

            $asesmenMap = ($hasAsesmenRajal && !empty($ids))
                ? DB::table('asesmen_rajals')
                    ->whereIn('kunjungan_id', $ids)
                    ->get(['kunjungan_id', 'waktu_asesmen_dokter', 'waktu_asesmen_perawat', 'user_dokter'])
                    ->keyBy('kunjungan_id')
                : collect();

            $transferKodes = $chunk->pluck('kode_transfer')->filter()->unique()->values()->all();
            $ranapMap = !empty($transferKodes)
                ? DB::table('kunjungans')->whereIn('kode', $transferKodes)->get(['kode', 'tgl_masuk'])->keyBy('kode')
                : collect();

            foreach ($chunk as $row) {
                $antrian = $row->kode ? $antrianMap->get($row->kode) : null;
                $asesmen = $asesmenMap->get((string) $row->id);
                $taskid = $antrian?->taskid;

                $isCancelled = $taskid !== null && (int) $taskid === 99 && (string) $row->status === '1';
                $isTaskDone = $taskid !== null && in_array((int) $taskid, [5, 6, 7], true);
                $isAlreadyClosedMissingDate = (string) $row->status === '2' && empty($row->tgl_pulang);
                $isBeforeCutoff = !empty($row->tgl_masuk) && Carbon::parse($row->tgl_masuk)->lt($cutoffCarbon);

                if ($isCancelled) {
                    $cancelledFromTask99++;
                    if (!$dryRun) {
                        DB::table('kunjungans')->where('id', $row->id)->update(['status' => 99]);
                    }
                    continue;
                }

                if ($isTaskDone || $isAlreadyClosedMissingDate) {
                    if ((string) $row->status === '1') {
                        $closedFromTask567++;
                    } else {
                        $filledTglPulangOnly++;
                    }

                    if (!$dryRun) {
                        $tglPulang = $row->tgl_pulang
                            ?? $antrian?->taskid5
                            ?? $antrian?->taskid7
                            ?? $asesmen?->waktu_asesmen_dokter
                            ?? $row->tgl_masuk
                            ?? now();

                        $updateData = [
                            'status' => 2,
                            'tgl_pulang' => $tglPulang,
                            'user3' => $row->user3 ?? ($antrian?->user3 ?? $asesmen?->user_dokter),
                        ];
                        if ($hasStatusPulang) {
                            $updateData['status_pulang'] = $row->status_pulang ?: (!empty($row->kode_transfer) ? '6' : '1');
                        }

                        DB::table('kunjungans')->where('id', $row->id)->update($updateData);
                    }
                    continue;
                }

                if ((string) $row->status === '1' && $isBeforeCutoff) {
                    if (!$closeStaleRajal) {
                        $skippedStaleCount++;
                        continue;
                    }

                    $closedStaleCount++;
                    if (!$dryRun) {
                        $tglPulang = $row->tgl_pulang;

                        if (!empty($row->kode_transfer)) {
                            $ranap = $ranapMap->get($row->kode_transfer);
                            $tglPulang = $tglPulang ?? $ranap?->tgl_masuk ?? $row->tgl_masuk ?? now();
                        } else {
                            $tglPulang = $tglPulang
                                ?? $antrian?->taskid7
                                ?? $antrian?->taskid5
                                ?? $asesmen?->waktu_asesmen_dokter
                                ?? $asesmen?->waktu_asesmen_perawat
                                ?? $antrian?->taskid4
                                ?? $antrian?->taskid3
                                ?? $row->tgl_masuk
                                ?? now();
                        }

                        $updateData = [
                            'status' => 2,
                            'tgl_pulang' => $tglPulang,
                            'user3' => $row->user3 ?? ($antrian?->user3 ?? $asesmen?->user_dokter),
                        ];
                        if ($hasStatusPulang) {
                            $updateData['status_pulang'] = $row->status_pulang ?: (!empty($row->kode_transfer) ? '6' : '1');
                        }

                        DB::table('kunjungans')->where('id', $row->id)->update($updateData);
                    }
                }
            }
        });

        if ($closedFromTask567 > 0) {
            $this->info("Closing kunjungan Rajal (taskid 5/6/7 yang masih status=1): {$closedFromTask567}{$tag}");
        }
        if ($filledTglPulangOnly > 0) {
            $this->info("Melengkapi tgl_pulang kunjungan Rajal (sudah status=2 tapi tgl_pulang kosong): {$filledTglPulangOnly}{$tag}");
        }
        if ($cancelledFromTask99 > 0) {
            $this->info("Sinkronisasi batal (taskid=99 tapi status kunjungan=1): {$cancelledFromTask99}{$tag}");
        }
        if ($closeStaleRajal) {
            $this->info("Closing kunjungan Rajal gantung (< {$beforeDate}, taskid <= 4 / tanpa antrian): {$closedStaleCount}{$tag}");
        } elseif ($skippedStaleCount > 0) {
            $this->warn("Ditemukan {$skippedStaleCount} kunjungan Rajal lama (< {$beforeDate}) masih status=1 (dilewati karena --skip-close-stale).");
        }

        return self::SUCCESS;
    }
}
