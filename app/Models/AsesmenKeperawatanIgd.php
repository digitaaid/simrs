<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsesmenKeperawatanIgd extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_masuk' => 'date',
        'jam_asesmen' => 'datetime',
        'header_kedatangan' => 'array',
        'riwayat_penyakit' => 'array',
        'pengkajian_fisik' => 'array',
        'doa' => 'array',
        'skrining_gizi' => 'array',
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
