<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\KasirLaporan;
use App\Models\KasirShift;
use App\Models\KeuanganPembayaran;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class KasirShiftService
{
    /**
     * Ambil shift kasir yang sedang OPEN untuk user tertentu (atau user login saat ini).
     */
    public function getActiveShift(?int $userId = null): ?KasirShift
    {
        $uid = $userId ?? auth()->id();
        if (! $uid) {
            return null;
        }

        return KasirShift::where('user_id', $uid)
            ->where('status', 'OPEN')
            ->latest('waktu_buka')
            ->first();
    }

    /**
     * Buka shift kasir baru (1 kali Open = 1 KasirShift berstatus OPEN).
     */
    public function openShift(float $modalAwal = 0, ?string $catatan = null, ?User $user = null): KasirShift
    {
        $actor = $user ?? auth()->user();
        if (! $actor) {
            throw new RuntimeException('User kasir tidak terautentikasi.');
        }

        return DB::transaction(function () use ($actor, $modalAwal, $catatan): KasirShift {
            $existing = KasirShift::where('user_id', $actor->id)
                ->where('status', 'OPEN')
                ->lockForUpdate()
                ->first();

            if ($existing) {
                throw new RuntimeException("Shift kasir {$existing->kode_shift} masih berstatus OPEN. Tutup shift terlebih dahulu sebelum membuka shift baru.");
            }

            return KasirShift::create([
                'kode_shift' => KasirShift::generateKodeShift(),
                'user_id' => $actor->id,
                'nama_kasir' => $actor->name,
                'status' => 'OPEN',
                'waktu_buka' => now(),
                'modal_awal' => max(0, $modalAwal),
                'catatan_buka' => $catatan ?: null,
            ]);
        });
    }

    /**
     * Hitung ringkasan transaksi dan penerimaan kas pada satu shift.
     */
    public function hitungRingkasanShift(KasirShift $shift): array
    {
        $pembayarans = KeuanganPembayaran::where('kasir_shift_id', $shift->id)
            ->where('status', '!=', 'BATAL')
            ->get();

        $jumlahTransaksi = $pembayarans->count();
        $jumlahRajal = $pembayarans->where('sumber', 'rajal')->count();
        $jumlahRanap = $pembayarans->where('sumber', 'ranap')->count();
        $jumlahIgd = $pembayarans->where('sumber', 'igd')->count();

        $totalLayanan = (float) $pembayarans->sum('total_layanan');
        $totalFarmasi = (float) $pembayarans->sum('total_farmasi');
        $totalDiskon = (float) $pembayarans->sum('diskon');
        $totalTagihan = (float) $pembayarans->sum('total_tagihan');

        $realisasi = static fn (KeuanganPembayaran $p): float => min((float) $p->jumlah_bayar, (float) $p->total_tagihan);

        $totalTunai = (float) $pembayarans->where('metode_bayar', 'TUNAI')->sum($realisasi);
        $totalNonTunai = (float) $pembayarans->whereIn('metode_bayar', ['QRIS', 'TRANSFER', 'DEBIT'])->sum($realisasi);
        $totalBpjs = (float) $pembayarans->where('metode_bayar', 'BPJS')->sum('total_tagihan');
        $totalAsuransiPiutang = (float) $pembayarans->whereIn('metode_bayar', ['ASURANSI', 'PIUTANG'])->sum('total_tagihan');
        $totalPenerimaan = $totalTunai + $totalNonTunai;
        $saldoSistem = (float) $shift->modal_awal + $totalTunai;

        return [
            'jumlah_transaksi' => $jumlahTransaksi,
            'jumlah_rajal' => $jumlahRajal,
            'jumlah_ranap' => $jumlahRanap,
            'jumlah_igd' => $jumlahIgd,
            'total_layanan' => $totalLayanan,
            'total_farmasi' => $totalFarmasi,
            'total_diskon' => $totalDiskon,
            'total_tagihan' => $totalTagihan,
            'total_tunai' => $totalTunai,
            'total_non_tunai' => $totalNonTunai,
            'total_bpjs' => $totalBpjs,
            'total_asuransi_piutang' => $totalAsuransiPiutang,
            'total_penerimaan' => $totalPenerimaan,
            'saldo_sistem' => $saldoSistem,
        ];
    }

    /**
     * Tutup shift kasir yang sedang OPEN dan otomatis buat tepat 1 KasirLaporan.
     */
    public function closeShift(KasirShift $shift, float $saldoAktualKas, ?string $catatan = null, ?int $closedByUserId = null): KasirLaporan
    {
        return DB::transaction(function () use ($shift, $saldoAktualKas, $catatan, $closedByUserId): KasirLaporan {
            $lockedShift = KasirShift::whereKey($shift->id)->lockForUpdate()->firstOrFail();

            if (! $lockedShift->isOpen()) {
                throw new RuntimeException("Shift kasir {$lockedShift->kode_shift} sudah berstatus CLOSED.");
            }

            if ($lockedShift->laporan()->exists()) {
                throw new RuntimeException("Laporan kasir untuk shift {$lockedShift->kode_shift} sudah pernah dibuat.");
            }

            $waktuTutup = now();
            $summary = $this->hitungRingkasanShift($lockedShift);
            $saldoAktual = max(0, $saldoAktualKas);
            $selisihKas = $saldoAktual - (float) $summary['saldo_sistem'];

            $lockedShift->update([
                'status' => 'CLOSED',
                'waktu_tutup' => $waktuTutup,
                'catatan_tutup' => $catatan ?: null,
                'closed_by' => $closedByUserId ?? auth()->id(),
            ]);

            return KasirLaporan::create([
                'kode_laporan' => KasirLaporan::generateKodeLaporan(),
                'kasir_shift_id' => $lockedShift->id,
                'user_id' => $lockedShift->user_id,
                'nama_kasir' => $lockedShift->nama_kasir,
                'waktu_buka' => $lockedShift->waktu_buka,
                'waktu_tutup' => $waktuTutup,
                'modal_awal' => $lockedShift->modal_awal,
                'jumlah_transaksi' => $summary['jumlah_transaksi'],
                'jumlah_rajal' => $summary['jumlah_rajal'],
                'jumlah_ranap' => $summary['jumlah_ranap'],
                'jumlah_igd' => $summary['jumlah_igd'],
                'total_layanan' => $summary['total_layanan'],
                'total_farmasi' => $summary['total_farmasi'],
                'total_diskon' => $summary['total_diskon'],
                'total_tagihan' => $summary['total_tagihan'],
                'total_tunai' => $summary['total_tunai'],
                'total_non_tunai' => $summary['total_non_tunai'],
                'total_bpjs' => $summary['total_bpjs'],
                'total_asuransi_piutang' => $summary['total_asuransi_piutang'],
                'total_penerimaan' => $summary['total_penerimaan'],
                'saldo_sistem' => $summary['saldo_sistem'],
                'saldo_aktual_kas' => $saldoAktual,
                'selisih_kas' => $selisihKas,
                'catatan' => $catatan ?: null,
            ]);
        });
    }
}
