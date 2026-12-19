<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string|null $sumber_data
 * @property string|null $keluhan_utama
 * @property string|null $keluhan_utama_snomed_code
 * @property string|null $keluhan_utama_snomed_term
 * @property string|null $keluhan_penyerta_snomed_code
 * @property string|null $keluhan_penyerta_snomed_term
 * @property array<int, array{code: string, term: string}>|null $keluhan_penyerta_snomed_items
 * @property string|null $riwayat_penyakit
 * @property bool $ada_riwayat_penyakit
 * @property string|null $riwayat_penyakit_jenis
 * @property string|null $riwayat_penyakit_snomed_code
 * @property string|null $riwayat_penyakit_snomed_term
 * @property string|null $riwayat_penyakit_mulai
 * @property int|null $riwayat_penyakit_usia
 * @property string|null $riwayat_penyakit_keluarga
 * @property bool $ada_riwayat_penyakit_keluarga
 * @property string|null $riwayat_penyakit_keluarga_hubungan
 * @property string|null $riwayat_penyakit_keluarga_snomed_code
 * @property string|null $riwayat_penyakit_keluarga_snomed_term
 * @property string|null $riwayat_alergi
 * @property string|null $pernah_berobat
 * @property string|null $riwayat_pengobatan
 * @property string|null $skala_nyeri
 * @property string|null $keluhan_nyeri
 * @property string|null $respon_buka_mata
 * @property string|null $respon_verbal
 * @property string|null $respon_motorik
 * @property string|null $resiko_jatuh
 * @property string|null $alat_bantu
 * @property string|null $alat_bantu_text
 * @property string|null $cacat_fisik
 * @property string|null $cacat_fisik_text
 * @property string|null $status_psikologi
 * @property bool $ada_status_psikologis
 * @property string|null $status_psikologi_snomed_code
 * @property string|null $status_psikologi_snomed_term
 * @property string|null $tinggal_dengan
 * @property string|null $hubungan_keluarga
 * @property string|null $ekonomi
 * @property string|null $edukasi
 * @property bool $ada_diet
 * @property string|null $diet_snomed_code
 * @property string|null $diet_snomed_term
 * @property string|null $diet_instruksi
 * @property bool $ada_edukasi
 * @property string|null $edukasi_snomed_code
 * @property string|null $edukasi_snomed_term
 * @property bool $ada_rencana_tindak_lanjut
 * @property Carbon|null $jadwal_kontrol
 * @property string|null $uraian_tindak_lanjut
 * @property string|null $poli_tujuan_kontrol
 * @property string|null $instruksi_tindak_lanjut
 * @property bool $ada_rujukan_faskes
 * @property string|null $rujukan_jenis_faskes
 * @property string|null $rujukan_snomed_code
 * @property string|null $rujukan_snomed_term
 * @property string|null $rujukan_uraian
 * @property string|null $rujukan_instruksi
 * @property string|null $kondisi_saat_keluar
 * @property Carbon|null $waktu_pulang
 * @property string|null $cara_pulang
 * @property string|null $keterangan_pulang
 * @property string|null $penurunan_berat_badan
 * @property string|null $asupan_berkurang
 * @property string|null $apakah_diagnosa_khusus
 * @property string|null $denyut_jantung
 * @property string|null $pernapasan
 * @property float|null $spo2
 * @property string|null $sistole
 * @property string|null $distole
 * @property string|null $suhu
 * @property string|null $berat_badan
 * @property string|null $tinggi_badan
 * @property string|null $bsa
 * @property string|null $bmi
 * @property string|null $tingkat_kesadaran
 * @property string|null $pemeriksaan_fisik_perawat
 * @property string|null $pemeriksaan_lab
 * @property string|null $pemeriksaan_rad
 * @property string|null $pemeriksaan_penunjang
 * @property string|null $diagnosa_keperawatan
 * @property string|null $rasional_klinis
 * @property string|null $prognosis_snomed_code
 * @property string|null $prognosis_snomed_term
 * @property string|null $prognosis
 * @property string|null $rencana_keperawatan
 * @property string|null $tujuan_perawatan_status
 * @property string|null $tujuan_perawatan_deskripsi
 * @property string|null $tindakan_keperawatan
 * @property string|null $instruksi_keperawatan
 * @property string|null $evaluasi_keperawatan
 * @property string $kunjungan_id
 * @property string $kodekunjungan
 * @property string $antrian_id
 * @property string $kodebooking
 * @property string $counter
 * @property string $norm
 * @property string $nama
 * @property string $tgl_lahir
 * @property string $gender
 * @property Carbon|null $waktu_asesmen_perawat
 * @property string $status_asesmen_perawat
 * @property string|null $pic_perawat
 * @property string|null $user_perawat
 * @property string|null $pemeriksaan_fisik_dokter
 * @property string|null $diagnosa_dokter
 * @property string|null $diagnosa
 * @property string|null $icd1
 * @property string|null $idc1_text
 * @property string|null $icd2
 * @property string|null $icd2_text
 * @property string|null $icd9
 * @property string|null $icd9_text
 * @property string|null $rencana_medis
 * @property string|null $tindakan_medis
 * @property string|null $instruksi_medis
 * @property bool $rujuk_igd
 * @property bool $rujuk_faskes
 * @property Carbon|null $waktu_asesmen_dokter
 * @property string $status_asesmen_dokter
 * @property string|null $pic_dokter
 * @property string|null $user_dokter
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class AsesmenRajal extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    protected $casts = [
        'ada_riwayat_penyakit' => 'boolean',
        'ada_riwayat_penyakit_keluarga' => 'boolean',
        'ada_status_psikologis' => 'boolean',
        'ada_diet' => 'boolean',
        'ada_edukasi' => 'boolean',
        'ada_rencana_tindak_lanjut' => 'boolean',
        'ada_rujukan_faskes' => 'boolean',
        'jadwal_kontrol' => 'datetime',
        'waktu_pulang' => 'datetime',
        'pemeriksaan_fisik_perawat_items' => 'array',
        'keluhan_penyerta_snomed_items' => 'array',
        'audited_at' => 'datetime',
        'audit_history' => 'array',
        'rujuk_igd' => 'boolean',
        'rujuk_faskes' => 'boolean',
    ];

    /**
     * Tentukan apakah user yang sedang menyimpan asesmen bertindak sebagai auditor (Rekam Medis / Casemix / Admin Super)
     * sehingga nama & waktu asesmen dokter/perawat asli tidak boleh ditimpa.
     */
    public static function isAuditorEdit(?User $user, ?self $existing, string $bagian = 'dokter'): bool
    {
        if (! $user) {
            return false;
        }

        $roles = $user->getRoleNames()->map(fn ($r) => mb_strtolower(trim((string) $r)))->all();

        // Role Rekam Medis / Casemix selalu diperlakukan sebagai auditor (bukan klinisi pemeriksa)
        if (array_intersect($roles, ['rekam medis', 'casemix']) !== []) {
            return true;
        }

        // Jika Admin Super mengedit asesmen yang sudah memiliki pemeriksa asli berbeda, pertahankan pemeriksa asli
        if (in_array('admin super', $roles, true) && $existing) {
            $ownerId = $bagian === 'perawat' ? $existing->user_perawat : $existing->user_dokter;
            $ownerPic = $bagian === 'perawat' ? $existing->pic_perawat : $existing->pic_dokter;

            return (! empty($ownerPic) || ! empty($ownerId)) && (string) $ownerId !== (string) $user->id;
        }

        return false;
    }

    /**
     * Bangun riwayat audit baru (hanya mencatat nama field yang berubah, tanpa nilai klinis sensitif).
     *
     * @param  array<int, string>  $changedFields
     * @return array<int, array<string, mixed>>
     */
    public static function buildNextAuditHistory(?self $existing, ?User $user, string $bagian, array $changedFields = []): array
    {
        $history = is_array($existing?->audit_history) ? $existing->audit_history : [];
        $roles = $user ? $user->getRoleNames()->implode(', ') : '';

        $history[] = [
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'System',
            'role' => $roles ?: 'Auditor',
            'bagian' => $bagian,
            'waktu' => now()->format('Y-m-d H:i:s'),
            'changed_fields' => array_values(array_unique($changedFields)),
        ];

        // Simpan maksimal 30 entri terakhir agar kolom JSON tetap ringkas
        if (count($history) > 30) {
            $history = array_slice($history, -30);
        }

        return $history;
    }
}
