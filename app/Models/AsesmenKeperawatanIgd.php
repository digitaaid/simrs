<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $kunjungan_id
 * @property string $kodekunjungan
 * @property Carbon|null $tgl_masuk
 * @property Carbon|null $jam_asesmen
 * @property array|null $header_kedatangan
 * @property array|null $riwayat_penyakit
 * @property array|null $pengkajian_fisik
 * @property array|null $doa
 * @property array|null $skrining_gizi
 * @property array|null $skrining_batuk
 * @property bool|null $risiko_decubitus
 * @property string|null $bsa_anak
 * @property array|null $asesmen_nyeri
 * @property array|null $risiko_jatuh
 * @property array|null $asesmen_anak
 * @property array|null $psikososial_spiritual
 * @property array|null $asesmen_fungsional
 * @property array|null $edukasi
 * @property array|null $masalah_keperawatan
 * @property array|null $implementasi_keperawatan
 * @property array|null $tindakan_kolaborasi_obat
 * @property array|null $tindakan_kolaborasi_tindakan
 * @property array|null $kondisi_pulang
 * @property string|null $perawat_igd
 * @property string|null $pic
 * @property int|null $user
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class AsesmenKeperawatanIgd extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_masuk' => 'date',
        'jam_asesmen' => 'datetime',
        'header_kedatangan' => 'array',
        'riwayat_penyakit' => 'array',
        'pengkajian_fisik' => 'array',
        'doa' => 'array',
        'skrining_gizi' => 'array',
        'skrining_batuk' => 'array',
        'risiko_decubitus' => 'boolean',
        'asesmen_nyeri' => 'array',
        'risiko_jatuh' => 'array',
        'asesmen_anak' => 'array',
        'psikososial_spiritual' => 'array',
        'asesmen_fungsional' => 'array',
        'edukasi' => 'array',
        'masalah_keperawatan' => 'array',
        'implementasi_keperawatan' => 'array',
        'tindakan_kolaborasi_obat' => 'array',
        'tindakan_kolaborasi_tindakan' => 'array',
        'kondisi_pulang' => 'array',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public static function masalahKeperawatanOptions(): array
    {
        return [
            'Hipertermi',
            'Hipotermi',
            'Pola nafas tidak efektif',
            'Bersihan jalan nafas tidak efektif',
            'Gangguan Pertukaran Gas',
            'Gangguan Ventilasi spontan',
            'Gangguan sirkulasi spontan',
            'Diare',
            'Konstipasi',
            'Hambatan mobilitas fisik',
            'Gangguan persepsi sensori',
            'Gangguan komunikasi verbal',
            'Resiko cedera',
            'Resiko infeksi',
            'Nyeri Akut',
            'Nyeri Kronis',
            'Gangguan eliminasi urine',
            'Perfusi perifer tidak efektif',
            'Penurunan curah jantung',
            'Berat badan lebih',
            'Defisit Nutrisi',
            'Resiko Syok',
            'Retensi Urine',
        ];
    }

    public static function implementasiOptions(): array
    {
        return [
            'observasi_ttv' => 'Lakukan Observasi TTV',
            'monitor_pernafasan' => 'Monitor Pernafasan : Irama, pengembangan dinding dada, penggunaan otot tambahan pernafasan, bunyi nafas',
            'oksimetri' => 'Lakukan Pemasangan oksimetri',
            'opa' => 'Lakukan pemasangan OPA',
            'suction' => 'Lakukan suction bila perlu',
            'oksigen' => 'Beri oksigen (liter/m)',
            'perawatan_luka' => 'Lakukan perawatan luka',
            'teknik_aseptic' => 'Lakukan tindakan dengan teknik aseptic',
            'cairan_parenteral' => 'Berikan cairan parenteral',
            'intake_output' => 'Monitor In Take Output',
            'produk_sputum' => 'Observasi Produk Sputum, jumlah, warna dan kekentalan',
            'posisi_semi_fowler' => 'Berikan posisi semi fowler atau posisi miring yang aman',
            'nafas_dalam' => 'Ajarkan pasien untuk nafas dalam dan batuk efektif',
            'imobilisasi' => 'Imobilisasi daerah cidera : pasang bidai / spalk / sling',
            'manajemen_nyeri' => 'Ajarkan manajemen nyeri',
            'lainnya' => 'Lainnya',
        ];
    }

    public static function tindakanKolaborasiOptions(): array
    {
        return [
            'OPA', 'Suction', 'Collar Neck', 'Resusitasi',
            'O2', 'Nasal Kanul', 'Masker', 'Nebulizer',
            'EKG', 'CT Scan', 'Rontgen',
            'Kateter Urine', 'NGT / OGT', 'Bilas Lambung', 'Lab Darah',
            'Jahitan', 'Heacting permanen', 'Heacting Situasi',
            'ATS, Skin Test',
            'Debridement', 'Combustio', 'Decubitus',
            'Corpus Alienum', 'Hidung', 'Mulut', 'Telinga',
        ];
    }

    public static function flaccOptions(): array
    {
        return [
            0 => '0 - Rileks, tidak ada ekspresi wajah',
            1 => '1 - Mengeluh, mengerut dahi, gelisah / tidak tenang',
            2 => '2 - Wajah meringis, memproteksi posisi tubuh',
            3 => '3 - Menangis',
            4 => '4 - Menjerit',
            5 => '5 - Melawan',
        ];
    }
}
