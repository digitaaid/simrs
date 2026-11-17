<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $kunjungan_id
 * @property string $kodekunjungan
 * @property \Illuminate\Support\Carbon|null $tgl_masuk
 * @property \Illuminate\Support\Carbon|null $jam_asesmen
 * @property array|null $jenis_kasus
 * @property string|null $jenis_kasus_lainnya
 * @property \Illuminate\Support\Carbon|null $tgl_keluar
 * @property string|null $transportasi
 * @property string|null $rujukan_igd
 * @property string|null $kondisi_datang
 * @property string|null $nama_pengantar
 * @property string|null $nohp_pengantar
 * @property string|null $triaseigd
 * @property string|null $user_triaseigd
 * @property \Illuminate\Support\Carbon|null $time_triaseigd
 * @property string|null $keluhan_utama
 * @property string|null $keluhan_penyerta
 * @property string|null $gcs_e
 * @property string|null $gcs_v
 * @property string|null $gcs_m
 * @property string|null $sistole
 * @property string|null $diastole
 * @property string|null $tekanan_darah
 * @property string|null $nadi
 * @property string|null $pernafasan
 * @property string|null $suhu
 * @property string|null $berat_badan
 * @property string|null $tinggi_badan
 * @property string|null $refleks_cahaya
 * @property string|null $spo2
 * @property string|null $pupil_kanan
 * @property string|null $pupil_kiri
 * @property string|null $akral
 * @property string|null $riwayat_penyakit
 * @property string|null $riwayat_penyakit_sekarang
 * @property string|null $riwayat_penyakit_terdahulu
 * @property string|null $riwayat_penyakit_keluarga
 * @property string|null $riwayat_alergi
 * @property string|null $status_alergi
 * @property string|null $alergi_keterangan
 * @property string|null $alergi_kategori
 * @property string|null $alergi_kode
 * @property array|null $gangguan_perilaku
 * @property string|null $pengkajian_restrain
 * @property array|null $pemeriksaan_fisik_gambar
 * @property string|null $pemeriksaan_fisik_catatan
 * @property string|null $subjektif
 * @property string|null $objektif
 * @property string|null $penunjang_ekg
 * @property string|null $penunjang_radiologi
 * @property string|null $penunjang_laboratorium
 * @property string|null $diagnosa_kerja
 * @property string|null $diagnosa_banding
 * @property string|null $rasional_klinis
 * @property string|null $riwayat_perjalanan_penyakit
 * @property string|null $penilaian_risiko
 * @property string|null $sasaran
 * @property string|null $rencana_asuhan
 * @property string|null $instruksi
 * @property string|null $konsul_spesialis
 * @property string|null $jam_konsul
 * @property string|null $status_pulang
 * @property string|null $kondisi_keluar_rs
 * @property string|null $terapi_pulang
 * @property array|null $tindak_lanjut
 * @property string|null $rujuk_ke
 * @property string|null $sarana_transportasi_rujuk
 * @property string|null $alasan_rujuk
 * @property string|null $edukasi_tindak_lanjut
 * @property string|null $dokter_jaga
 * @property string|null $pic
 * @property int|null $user
 * @property string|null $id_clinical_impression
 * @property string|null $id_careplan
 * @property string|null $id_goal
 * @property string|null $riwayat_pengobatan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class AsesmenIgd extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_masuk' => 'datetime',
        'tgl_keluar' => 'datetime',
        'jam_asesmen' => 'datetime',
        'jenis_kasus' => 'array',
        'gangguan_perilaku' => 'array',
        'pemeriksaan_fisik_gambar' => 'array',
        'tindak_lanjut' => 'array',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public static function jenisKasusOptions(): array
    {
        return [
            'Bedah' => 'Bedah',
            'Trauma' => 'Trauma',
            'Interna' => 'Interna',
            'Anak' => 'Anak',
            'Mata' => 'Mata',
            'Jantung' => 'Jantung',
            'Lainnya' => 'Lainnya',
        ];
    }

    public static function gangguanPerilakuOptions(): array
    {
        return [
            'Tidak terganggu' => 'Tidak terganggu',
            'Tidak Membahayakan' => 'Tidak Membahayakan',
            'Ada gangguan jiwa' => 'Ada gangguan jiwa',
            'Membahayakan diri sendiri / orang lain' => 'Membahayakan diri sendiri / orang lain',
        ];
    }

    public static function kodeGambarOptions(): array
    {
        return [
            'A' => ['label' => 'Abrasi', 'color' => '#e83e8c'],
            'B' => ['label' => 'Combustio', 'color' => '#fd7e14'],
            'VA' => ['label' => 'Vulnus Appertum', 'color' => '#dc3545'],
            'O' => ['label' => 'Deformitus', 'color' => '#6f42c1'],
            'VL' => ['label' => 'Vulnus Laceratum', 'color' => '#c82333'],
            'U' => ['label' => 'Ulkus', 'color' => '#795548'],
            'H' => ['label' => 'Hematoma', 'color' => '#007bff'],
            'K' => ['label' => 'Lain-Lain (Beri Keterangan)', 'color' => '#20c997'],
            'N' => ['label' => 'Nyeri', 'color' => '#ffc107'],
        ];
    }
}
