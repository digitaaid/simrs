<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $kunjungan_id
 * @property string|null $kodekunjungan
 * @property string|null $keluhan_utama
 * @property int|null $level_triase
 * @property array|null $ats_items
 * @property string|null $tekanan_darah
 * @property string|null $sistole
 * @property string|null $diastole
 * @property string|null $nadi
 * @property string|null $pernafasan
 * @property string|null $suhu
 * @property string|null $spo2
 * @property string|null $gcs_e
 * @property string|null $gcs_v
 * @property string|null $gcs_m
 * @property string|null $pupil_kanan
 * @property string|null $pupil_kiri
 * @property string|null $refleks_cahaya
 * @property string|null $akral
 * @property string|null $tinggi_badan
 * @property string|null $berat_badan
 * @property string|null $alergi_obat
 * @property string|null $alergi_makanan
 * @property string|null $alergi_lainnya
 * @property string|null $golongan_darah
 * @property string|null $rhesus
 * @property string|null $dokter_igd
 * @property string|null $perawat_igd
 * @property Carbon|null $waktu_asesmen
 * @property string|null $pic
 * @property string|null $user
 * @property string|null $id_composition
 * @property string|null $id_procedure_triase
 * @property string|null $id_observation_triase
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class TriaseIgd extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    protected $casts = [
        'ats_items' => 'array',
        'waktu_asesmen' => 'datetime',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public static function levelMeta(): array
    {
        return [
            1 => ['label' => 'LEVEL 1', 'title' => 'RESUSITASI SEGERA', 'time' => 'SEGERA', 'bg' => 'bg-danger', 'hex' => '#dc3545', 'text' => '#ffffff'],
            2 => ['label' => 'LEVEL 2', 'title' => 'GAWAT DARURAT', 'time' => '10 MENIT', 'bg' => 'bg-orange', 'hex' => '#fd7e14', 'text' => '#ffffff'],
            3 => ['label' => 'LEVEL 3', 'title' => 'URGENT / DARURAT TIDAK GAWAT', 'time' => '30 MENIT', 'bg' => 'bg-warning', 'hex' => '#ffc107', 'text' => '#000000'],
            4 => ['label' => 'LEVEL 4', 'title' => 'SEMI DARURAT', 'time' => '60 MENIT', 'bg' => 'bg-success', 'hex' => '#28a745', 'text' => '#ffffff'],
            5 => ['label' => 'LEVEL 5', 'title' => 'TIDAK DARURAT', 'time' => '120 MENIT', 'bg' => 'bg-secondary', 'hex' => '#f8f9fa', 'text' => '#000000'],
        ];
    }

    /**
     * Matriks Australian Triage Scale (ATS) sesuai formulir RM2-IGD.
     */
    public static function atsMatrix(): array
    {
        return [
            'A' => [
                1 => [
                    'items' => [
                        'cat_a_l1_stridor' => 'Stridor',
                        'cat_a_l1_gurgling' => 'Gurgling',
                        'cat_a_l1_snoring' => 'Snoring',
                        'cat_a_l1_gagging' => 'Gagging',
                    ],
                    'footer' => 'RESUSITASI SEGERA',
                ],
                2 => [
                    'items' => ['cat_a_l2_airway_paten' => 'Airway Paten'],
                    'footer' => "GAWAT DARURAT\n(10 MENIT)",
                ],
                3 => [
                    'items' => ['cat_a_l3_airway_paten' => 'Airway Paten'],
                    'footer' => "URGENT / DARURAT TIDAK GAWAT\n(30 MENIT)",
                ],
                4 => [
                    'items' => ['cat_a_l4_airway_paten' => 'Airway Paten'],
                    'footer' => "SEMI DARURAT\n(60 MENIT)",
                ],
                5 => [
                    'items' => ['cat_a_l5_airway_paten' => 'Airway Paten'],
                    'footer' => "TIDAK DARURAT\n(120 MENIT)",
                ],
            ],
            'B' => [
                1 => [
                    'items' => [
                        'cat_b_l1_apneu' => 'Apneu',
                        'cat_b_l1_bradipneu' => 'Bradipneu (<10x/menit)',
                        'cat_b_l1_sianosis_central' => 'Sianosis Central',
                        'cat_b_l1_spo2_below_80' => 'SpO2 <80%',
                        'cat_b_l1_takipneu' => 'Takipneu (RR >30x/menit)',
                    ],
                ],
                2 => [
                    'items' => [
                        'cat_b_l2_takipneu' => 'Takipneu (RR >30x/menit)',
                        'cat_b_l2_sianosis_perifer' => 'Sianosis Perifer',
                        'cat_b_l2_dipsneu' => 'Dipsneu',
                        'cat_b_l2_spo2_80_90' => 'SpO2 80-90%',
                    ],
                ],
                3 => [
                    'items' => [
                        'cat_b_l3_sesak_nafas' => 'Sesak nafas',
                        'cat_b_l3_rr_20_30' => 'RR 20-30 x/i',
                        'cat_b_l3_spo2_90_95' => 'SpO2 90-95%',
                    ],
                ],
                4 => [
                    'items' => [
                        'cat_b_l4_pola_napas_normal' => 'Pola napas normal',
                        'cat_b_l4_rr_16_20' => 'RR 16-20 x/i',
                        'cat_b_l4_spo2_99' => 'SpO2 99%',
                    ],
                ],
                5 => [
                    'items' => [
                        'cat_b_l5_pola_napas_normal' => 'Pola napas normal',
                        'cat_b_l5_rr_16_20' => 'RR 16-20 x/i',
                        'cat_b_l5_spo2_99' => 'SpO2 99%',
                    ],
                ],
            ],
            'C' => [
                1 => [
                    'items' => [
                        'cat_c_l1_heart_arrest' => 'Heart Arrest',
                        'cat_c_l1_perdarahan_berat_hemodinamik' => 'Perdarahan berat dengan gangguan hemodinamik',
                        'cat_c_l1_hipotensi' => 'Hipotensi (sistol <80) dengan gangguan hemodinamik',
                        'cat_c_l1_hr_below_60' => 'Heart rate <60 (dewasa) dengan gangguan hemodinamik',
                        'cat_c_l1_hr_above_120' => 'Heart rate >120 (dewasa) dengan gangguan hemodinamik',
                        'cat_c_l1_hr_above_200' => 'Heart rate >200 (anak) dengan gangguan hemodinamik',
                        'cat_c_l1_crt_above_2' => "CRT >2'",
                    ],
                ],
                2 => [
                    'items' => [
                        'cat_c_l2_hr_below_60' => 'Heart rate <60 (dewasa) tanpa gangguan hemodinamik',
                        'cat_c_l2_hr_above_150' => 'Heart rate >150 tanpa gangguan hemodinamik',
                        'cat_c_l2_akral_dingin' => 'Akral dingin',
                        'cat_c_l2_td_above_180' => 'TD Sistol >180 dengan kerusakan organ target',
                        'cat_c_l2_td_hamil' => 'TD Sistol >160 pada wanita hamil dengan tanda impending eklamsi',
                        'cat_c_l2_perdarahan_berat' => 'Perdarahan berat tanpa gangguan hemodinamik',
                        'cat_c_l2_crt_above_2' => "Crt >2'",
                    ],
                ],
                3 => [
                    'items' => [
                        'cat_c_l3_hr_60_100' => 'HR 60-100 x/i',
                        'cat_c_l3_nadi_kuat' => 'Nadi kuat',
                        'cat_c_l3_td_above_180' => 'TD >180 tanpa kerusakan organ target',
                        'cat_c_l3_perdarahan_sedang' => 'Perdarahan sedang',
                        'cat_c_l3_td_hamil' => 'TD Sistol >160 pada wanita hamil tanpa tanda impending eklamsi',
                        'cat_c_l3_crt_below_2' => "CRT <2'",
                    ],
                ],
                4 => [
                    'items' => [
                        'cat_c_l4_perdarahan_ringan' => 'Perdarahan ringan',
                        'cat_c_l4_crt_below_2' => "CRT <2'",
                        'cat_c_l4_tanpa_gangguan_hemodinamik' => 'Tidak ada gangguan hemodinamik',
                    ],
                ],
                5 => [
                    'items' => [
                        'cat_c_l5_perdarahan_ringan' => 'Perdarahan ringan',
                        'cat_c_l5_tanpa_gangguan_hemodinamik' => 'Tidak ada gangguan hemodinamik',
                    ],
                ],
            ],
            'D' => [
                1 => [
                    'items' => [
                        'cat_d_l1_koma' => 'Koma',
                        'cat_d_l1_sopor' => 'Sopor',
                        'cat_d_l1_letargis' => 'Letargis',
                        'cat_d_l1_gcs_below_9' => 'GCS <9',
                    ],
                ],
                2 => [
                    'items' => [
                        'cat_d_l2_letargis' => 'Letargis',
                        'cat_d_l2_somnolen' => 'Somnolen',
                        'cat_d_l2_gcs_9_12' => 'GCS 9-12',
                    ],
                ],
                3 => [
                    'items' => [
                        'cat_d_l3_somnolen' => 'Somnolen',
                        'cat_d_l3_komposmentis' => 'Komposmentis',
                        'cat_d_l3_gcs_13_15' => 'GCS 13-15',
                    ],
                ],
                4 => [
                    'items' => [
                        'cat_d_l4_komposmentis' => 'Komposmentis',
                        'cat_d_l4_gcs_15' => 'GCS 15',
                    ],
                ],
                5 => [
                    'items' => [
                        'cat_d_l5_komposmentis' => 'Komposmentis',
                        'cat_d_l5_gcs_15' => 'GCS 15',
                    ],
                ],
            ],
            'E' => [
                1 => [
                    'items' => [
                        'cat_e_l1_kejang' => 'Kejang',
                        'cat_e_l1_nyeri_dada_ska' => 'Nyeri dada khas SKA',
                        'cat_e_l1_combustio_dewasa' => 'Combustio derajat II >25% atau derajat III >10% pada dewasa',
                        'cat_e_l1_combustio_anak' => 'Combustio derajat II >20% pada anak',
                        'cat_e_l1_cedera_kepala_berat' => 'Cedera Kepala Berat',
                        'cat_e_l1_intoksikasi' => 'Intoksikasi dengan penurunan kesadaran',
                        'cat_e_l1_gds_below_60' => 'GDS <60',
                        'cat_e_l1_dehidrasi_berat' => 'Muntah atau diare dengan dehidrasi berat',
                        'cat_e_l1_gawat_janin' => 'Gawat janin',
                    ],
                ],
                2 => [
                    'items' => [
                        'cat_e_l2_nyeri_berat' => 'Nyeri berat. Skor 7-10',
                        'cat_e_l2_combustio_wajah' => 'Combustio pada wajah yang berpotensi edema laring',
                        'cat_e_l2_combustio_derajat2' => 'Combustio derajat II 20-25% pada dewasa, 10-20% pada anak',
                        'cat_e_l2_combustio_derajat3' => 'Combustio derajat III dengan luas <10%',
                        'cat_e_l2_nyeri_dada_tidak_khas' => 'Nyeri dada tidak khas SKA',
                        'cat_e_l2_demam_letargi' => 'Demam dengan letargi',
                        'cat_e_l2_dehidrasi_sedang' => 'Muntah atau diare dengan dehidrasi sedang',
                        'cat_e_l2_cedera_kimia_mata' => 'Cedera kimia mata',
                        'cat_e_l2_cedera_fisik_mata_dalam' => 'Cedera fisik mata (dalam)',
                        'cat_e_l2_cedera_kepala_sedang' => 'Cedera Kepala Sedang',
                        'cat_e_l2_trauma_multipel' => 'Trauma Multipel',
                        'cat_e_l2_trauma_lokal_berat' => 'Trauma lokal berat (co : fraktur pelvis) / amputasi',
                        'cat_e_l2_hemiparesis_akut' => 'Hemiparesis akut',
                        'cat_e_l2_retensio_urin' => 'Retensio urin',
                        'cat_e_l2_ketuban_pecah_dini' => 'Ketuban Pecah Dini',
                    ],
                    'groups' => [
                        'Riwayat beresiko :' => [
                            'cat_e_l2_intoksikasi_tanpa_penurunan' => 'Intoksikasi tanpa penurunan kesadaran',
                            'cat_e_l2_gigitan_hewan_berbisa' => 'Digigit ular dan hewan berbisa lain',
                        ],
                        'Riwayat psikiatrik' => [
                            'cat_e_l2_gaduh_gelisah' => 'Gaduh gelisah dan dehidrasi sedang pada pasien gangguan kejiwaan',
                        ],
                    ],
                ],
                3 => [
                    'items' => [
                        'cat_e_l3_combustio_derajat2' => 'Combustio derajat II <15% pada dewasa, <10% pada anak',
                        'cat_e_l3_combustio_derajat3' => 'Combustio derajat III <1%',
                        'cat_e_l3_cedera_mata_superfisial' => 'Cedera fisik mata (superfisial)',
                        'cat_e_l3_cedera_kepala_ringan' => 'Cedera Kepala Ringan dengan riwayat penurunan kesadaran',
                        'cat_e_l3_dehidrasi_ringan' => 'Muntah atau diare dengan dehidrasi ringan',
                        'cat_e_l3_nyeri_dada_gerd' => 'Nyeri dada tidak khas SKA (GERD, nyeri dada kanan pada anak muda, nyeri pasca trauma)',
                        'cat_e_l3_neonatus_stabil' => 'Neonatus Stabil',
                        'cat_e_l3_anak_beresiko' => 'Anak beresiko',
                        'cat_e_l3_kejang_berhenti' => 'Kejang dan saat ini sudah berhenti',
                        'cat_e_l3_limb_injury' => 'Limb injury dengan deformitas',
                    ],
                    'groups' => [
                        'Riwayat psikiatrik' => [
                            'cat_e_l3_risiko_menyakiti_diri' => 'Pasien psikiatri dengan resiko menyakiti diri sendiri',
                        ],
                    ],
                ],
                4 => [
                    'items' => [
                        'cat_e_l4_muntah_diare' => 'Muntah atau diare tanpa dehidrasi',
                        'cat_e_l4_aspirasi_benda_asing' => 'Aspirasi benda asing tanpa distres pernapasan (corpal salahsatu cavum nasi)',
                        'cat_e_l4_cedera_dada' => 'Cedera dada tanpa nyeri dan tanpa distres pernapasan',
                        'cat_e_l4_inflamasi_mata' => 'Inflamasi/benda asing mata. Penglihatan normal',
                        'cat_e_l4_disfagia' => 'Disfagia tanpa distres pernapasan',
                        'cat_e_l4_cedera_kepala_ringan' => 'Cedera Kepala Ringan tanpa riwayat penurunan kesadaran',
                        'cat_e_l4_trauma_ekstremitas_minor' => 'Trauma ekstremitas minor (Terkilir, patah tulang, laserasi tak terkomplikasi)',
                        'cat_e_l4_sendi_bengkak_panas' => 'Sendi bengkak dan panas',
                        'cat_e_l4_nyeri_perut_ringan' => 'Nyeri perut ringan tak spesifik',
                    ],
                    'groups' => [
                        'Riwayat psikiatrik' => [
                            'cat_e_l4_gangguan_psikiatrik_stabil' => 'Gangguan psikiatrik yang tidak membahayakan diri sendiri dan orang lain',
                        ],
                    ],
                ],
                5 => [
                    'items' => [
                        'cat_e_l5_laserasi_ringan' => 'Laserasi ringan tidak membutuhkan jahitan',
                        'cat_e_l5_kontrol_luka' => 'Kontrol luka',
                        'cat_e_l5_imunisasi' => 'Imunisasi',
                        'cat_e_l5_gejala_minor_lama' => 'Gejala minor dari gangguan yang sudah lama diderita',
                        'cat_e_l5_gejala_minor_baru' => 'Gejala minor dari gangguan baru yang tidak membahayakan',
                    ],
                    'groups' => [
                        'Riwayat psikiatrik' => [
                            'cat_e_l5_pasien_kejiwaan_stabil' => 'Pasien kejiwaan yang stabil dan kondisi baik secara klinis',
                        ],
                    ],
                ],
            ],
        ];
    }
}
