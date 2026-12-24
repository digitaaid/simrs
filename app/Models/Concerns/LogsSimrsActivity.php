<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

trait LogsSimrsActivity
{
    use LogsActivity;

    private const MODEL_LABELS = [
        'Antrian' => 'Antrian',
        'Kunjungan' => 'Kunjungan',
        'Pasien' => 'Pasien',
        'KunjunganLokasiHistory' => 'Lokasi Kunjungan',
        'Sep' => 'SEP',
        'SuratKontrol' => 'Surat Kontrol',
        'SuratPerintahRawatInap' => 'SPRI',
        'AsesmenRajal' => 'Asesmen Rajal',
        'Layanan' => 'Layanan / Tindakan',
        'Tindakan' => 'Tindakan',
        'KunjunganDiagnosa' => 'Diagnosa Kunjungan',
        'ResepFarmasi' => 'Resep Farmasi (Dispensing)',
        'ResepFarmasiDetail' => 'Detail Resep Farmasi (Dispensing)',
        'ResepObat' => 'Resep Dokter (ResepObat)',
        'ResepObatDetail' => 'Detail Resep Dokter (ResepObatDetail)',
        'TelaahResep' => 'Telaah Resep & PIO',
        'MesoReport' => 'Laporan MESO',
        'Obat' => 'Master Obat',
        'StokObat' => 'Stok Obat',
        'KartuStokObat' => 'Kartu Stok Obat',
        'StokOpnameObat' => 'Stok Opname Obat',
        'PemesananObat' => 'Pemesanan Obat (PO)',
        'PemesananObatDetail' => 'Detail Pemesanan Obat',
        'SupplierObat' => 'Supplier Obat',
        'SatuanKemasan' => 'Satuan & Kemasan Obat',
        'Apoteker' => 'Apoteker',
        'PenunjangOrder' => 'Order Penunjang',
        'Soap' => 'SOAP',
        'TriaseIgd' => 'Triase IGD',
        'AsesmenKeperawatanIgd' => 'Asesmen Keperawatan IGD',
        'AsesmenIgd' => 'Asesmen IGD',
        'ObservasiIgd' => 'Observasi IGD',
        'DischargePlanningIgd' => 'Discharge Planning IGD',
        'ResumeMedisIgd' => 'Resume Medis IGD',
        'AsesmenRanap' => 'Asesmen Ranap',
        'CpptRanap' => 'CPPT Ranap',
        'GrafikRanap' => 'Grafik Ranap',
        'HandOverRanap' => 'Hand Over Ranap',
        'ImplementasiEvaluasiRanap' => 'Implementasi & Evaluasi Ranap',
        'PerintahLisanRanap' => 'Perintah Lisan Ranap',
        'DischargePlanningRanap' => 'Discharge Planning Ranap',
        'ResumeKeperawatanRanap' => 'Resume Keperawatan Ranap',
        'ResumeRanap' => 'Resume Medis Ranap',
        'Pengaturan' => 'Pengaturan Aplikasi',
        'ResepKemoterapi' => 'Resep Kemoterapi',
        'ResepKemoterapiDetail' => 'Detail Resep Kemoterapi',
        'JadwalLibur' => 'Jadwal Libur',
        'FileUploadPasien' => 'File Upload Pasien',
        'SbarTbak' => 'SBAR / TBAK',
        'MutasiObat' => 'Mutasi Obat',
        'MutasiObatDetail' => 'Detail Mutasi Obat',
        'KeuanganAkun' => 'Akun Keuangan',
        'KeuanganPembayaran' => 'Pembayaran Keuangan',
        'KeuanganTransaksi' => 'Transaksi Keuangan',
        'KeuanganPayroll' => 'Payroll Keuangan',
        'KasirShift' => 'Shift Kasir',
        'KasirLaporan' => 'Laporan Kasir',
        'Lembur' => 'Pengajuan Lembur',
        'Cuti' => 'Pengajuan Cuti',
        'Bed' => 'Master Bed',
        'FrekuensiObat' => 'Frekuensi Obat',
        'HasilLaboratorium' => 'Hasil Laboratorium',
        'HasilPenunjang' => 'Hasil Penunjang',
        'HasilRadiologi' => 'Hasil Radiologi',
        'Integration' => 'Integrasi Sistem',
        'JadwalDokter' => 'Jadwal Dokter',
        'Jaminan' => 'Master Jaminan',
        'Kamar' => 'Master Kamar',
        'PengaturanAntrian' => 'Pengaturan Antrian BPJS',
        'PengaturanSatuSehat' => 'Pengaturan SATUSEHAT',
        'PengaturanVclaim' => 'Pengaturan VClaim BPJS',
        'PengaturanWhatsapp' => 'Pengaturan WhatsApp',
        'RiwayatObat' => 'Riwayat Obat',
        'RiwayatObatDetail' => 'Detail Riwayat Obat',
        'Unit' => 'Master Unit',
        'User' => 'Pengguna',
        'WaktuObat' => 'Waktu Obat',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        $baseName = class_basename($this);
        $label = self::MODEL_LABELS[$baseName] ?? Str::headline($baseName);

        return LogOptions::defaults()
            ->useLogName("DB - {$label}")
            ->logAll()
            ->logOnlyDirty()
            ->dontLogIfAttributesChangedOnly(['updated_at', 'deleted_at'])
            ->dontLogEmptyChanges()
            ->setDescriptionForEvent(function (string $eventName) use ($label): string {
                $verb = match ($eventName) {
                    'created' => 'menambah',
                    'updated' => 'mengubah',
                    'deleted' => 'menghapus',
                    'restored' => 'memulihkan',
                    default => $eventName,
                };

                $identifier = $this->resolveNonSensitiveIdentifier();

                return Str::limit("Berhasil {$verb} data {$label} ({$identifier})", 250);
            });
    }

    /**
     * Ambil identifier non-sensitif (tanpa NIK, No RM, diagnosa, atau hasil lab).
     */
    protected function resolveNonSensitiveIdentifier(): string
    {
        $candidates = [
            'kode' => 'kode',
            'kodebooking' => 'kodebooking',
            'no_sep' => 'no_sep',
            'no_surat' => 'no_surat',
            'no_resep' => 'no_resep',
            'kunjungan_id' => 'kunjungan_id',
        ];

        $parts = [];
        foreach ($candidates as $attr => $attrLabel) {
            $value = $this->getAttribute($attr);
            if ($value !== null && $value !== '') {
                $parts[] = "{$attrLabel}: {$value}";
            }
            if (count($parts) >= 2) {
                break;
            }
        }

        $key = $this->getKey();
        if ($key !== null && $key !== '') {
            array_unshift($parts, "id: {$key}");
        }

        return $parts !== [] ? implode(', ', $parts) : 'record';
    }
}
