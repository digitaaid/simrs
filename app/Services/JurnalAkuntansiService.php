<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\KeuanganJurnal;
use App\Models\KeuanganJurnalDetail;
use App\Models\KeuanganPeriodeLock;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class JurnalAkuntansiService
{
    private ?bool $hasDoubleEntryTables = null;

    public function hasTables(): bool
    {
        if ($this->hasDoubleEntryTables === null) {
            $this->hasDoubleEntryTables = Schema::hasTable('keuangan_jurnals')
                && Schema::hasTable('keuangan_jurnal_details')
                && Schema::hasTable('keuangan_periode_locks');
        }

        return $this->hasDoubleEntryTables;
    }

    /**
     * Cek apakah periode YYYY-MM dari tanggal tertentu sudah ditutup buku.
     */
    public function isPeriodeLocked(string $tanggal): bool
    {
        if (! Schema::hasTable('keuangan_periode_locks')) {
            return false;
        }

        $periode = Carbon::parse($tanggal)->format('Y-m');

        return KeuanganPeriodeLock::where('periode', $periode)
            ->where('status', 'CLOSED')
            ->exists();
    }

    /**
     * Pastikan periode akuntansi masih OPEN sebelum transaksi diposting/diubah/dibatalkan.
     */
    public function assertPeriodeOpen(string $tanggal): void
    {
        if ($this->isPeriodeLocked($tanggal)) {
            $periode = Carbon::parse($tanggal)->format('Y-m');
            throw new RuntimeException("Periode akuntansi {$periode} sudah TUTUP BUKU (CLOSED). Transaksi tidak dapat ditambah, diubah, atau dibatalkan.");
        }
    }

    /**
     * Tutup buku periode akuntansi (YYYY-MM).
     */
    public function closePeriode(string $periode, ?string $catatan = null): KeuanganPeriodeLock
    {
        if (! preg_match('/^\d{4}-\d{2}$/', $periode)) {
            throw new RuntimeException('Format periode harus YYYY-MM.');
        }

        return DB::transaction(function () use ($periode, $catatan): KeuanganPeriodeLock {
            $lock = KeuanganPeriodeLock::where('periode', $periode)->lockForUpdate()->first();
            if ($lock && $lock->isClosed()) {
                throw new RuntimeException("Periode {$periode} sudah berstatus CLOSED.");
            }

            return KeuanganPeriodeLock::updateOrCreate(
                ['periode' => $periode],
                [
                    'status' => 'CLOSED',
                    'closed_at' => now(),
                    'closed_by' => auth()->id(),
                    'closed_by_name' => auth()->user()?->name,
                    'catatan' => $catatan ?: null,
                ]
            );
        });
    }

    /**
     * Posting jurnal double-entry (wajib minimal 2 baris & total debit === total kredit).
     *
     * @param  array<int, array{akun_id: int, debit?: float, kredit?: float, keterangan?: string|null}>  $lines
     */
    public function postJurnal(
        string $tanggal,
        string $deskripsi,
        array $lines,
        ?string $referensiType = null,
        ?int $referensiId = null,
        ?int $reversedFromId = null
    ): ?KeuanganJurnal {
        if (! $this->hasTables()) {
            return null;
        }

        $this->assertPeriodeOpen($tanggal);

        $normalized = [];
        $totalDebit = 0.0;
        $totalKredit = 0.0;

        foreach ($lines as $line) {
            $debit = round(max(0.0, (float) ($line['debit'] ?? 0)), 2);
            $kredit = round(max(0.0, (float) ($line['kredit'] ?? 0)), 2);
            if ($debit <= 0 && $kredit <= 0) {
                continue;
            }
            $normalized[] = [
                'akun_id' => (int) $line['akun_id'],
                'debit' => $debit,
                'kredit' => $kredit,
                'keterangan' => $line['keterangan'] ?? null,
            ];
            $totalDebit += $debit;
            $totalKredit += $kredit;
        }

        if (count($normalized) < 2) {
            throw new RuntimeException('Jurnal double-entry minimal harus memiliki 2 baris akun.');
        }

        if (round($totalDebit, 2) !== round($totalKredit, 2) || $totalDebit <= 0) {
            throw new RuntimeException("Jurnal tidak seimbang (Debit: {$totalDebit}, Kredit: {$totalKredit}).");
        }

        return DB::transaction(function () use ($tanggal, $deskripsi, $normalized, $totalDebit, $totalKredit, $referensiType, $referensiId, $reversedFromId): KeuanganJurnal {
            $parsedDate = Carbon::parse($tanggal);

            $jurnal = KeuanganJurnal::create([
                'no_jurnal' => KeuanganJurnal::generateNoJurnal(),
                'tanggal' => $parsedDate->toDateString(),
                'periode' => $parsedDate->format('Y-m'),
                'deskripsi' => $deskripsi,
                'referensi_type' => $referensiType,
                'referensi_id' => $referensiId,
                'total_debit' => round($totalDebit, 2),
                'total_kredit' => round($totalKredit, 2),
                'status' => 'POSTED',
                'reversed_from_id' => $reversedFromId,
                'user_id' => auth()->id(),
                'pic' => auth()->user()?->name,
            ]);

            foreach ($normalized as $line) {
                KeuanganJurnalDetail::create([
                    'jurnal_id' => $jurnal->id,
                    'akun_id' => $line['akun_id'],
                    'debit' => $line['debit'],
                    'kredit' => $line['kredit'],
                    'keterangan' => $line['keterangan'],
                ]);
            }

            return $jurnal->load('details');
        });
    }

    /**
     * Buat jurnal pembalik (reversal journal) agar jejak audit akuntansi tetap utuh.
     */
    public function reverseJurnal(KeuanganJurnal $jurnal, string $alasan = ''): KeuanganJurnal
    {
        return DB::transaction(function () use ($jurnal, $alasan): KeuanganJurnal {
            $locked = KeuanganJurnal::with('details')->whereKey($jurnal->id)->lockForUpdate()->firstOrFail();

            if ($locked->status === 'REVERSED') {
                throw new RuntimeException("Jurnal {$locked->no_jurnal} sudah pernah dibalik (REVERSED).");
            }

            $reversalLines = $locked->details->map(fn (KeuanganJurnalDetail $d): array => [
                'akun_id' => $d->akun_id,
                'debit' => (float) $d->kredit,
                'kredit' => (float) $d->debit,
                'keterangan' => trim('Pembalik: '.($d->keterangan ?? $locked->deskripsi)),
            ])->all();

            $deskripsi = 'Pembalik '.$locked->no_jurnal.($alasan !== '' ? ' - '.$alasan : '');
            $reversal = $this->postJurnal(
                now()->toDateString(),
                $deskripsi,
                $reversalLines,
                $locked->referensi_type ? $locked->referensi_type.'_reversal' : 'manual_reversal',
                $locked->referensi_id ?? $locked->id,
                $locked->id
            );

            $locked->update(['status' => 'REVERSED']);

            return $reversal;
        });
    }

    /**
     * Balik semua jurnal aktif yang terhubung ke referensi tertentu.
     *
     * @param  array<int, string>  $referensiTypes
     */
    public function reverseByReference(array $referensiTypes, int $referensiId, string $alasan = ''): int
    {
        if (! $this->hasTables()) {
            return 0;
        }

        $jurnals = KeuanganJurnal::whereIn('referensi_type', $referensiTypes)
            ->where('referensi_id', $referensiId)
            ->where('status', 'POSTED')
            ->get();

        $count = 0;
        foreach ($jurnals as $jurnal) {
            $this->reverseJurnal($jurnal, $alasan);
            $count++;
        }

        return $count;
    }
}
