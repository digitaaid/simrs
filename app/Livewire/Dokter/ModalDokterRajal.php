<?php

namespace App\Livewire\Dokter;

use App\Http\Controllers\VclaimController;
use App\Livewire\Perawat\ModalPerawatRajal;
use App\Models\Antrian;
use App\Models\AsesmenRajal;
use App\Models\DataDiagnosa;
use App\Models\FrekuensiObat;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\ResepObat;
use App\Models\ResepObatDetail;
use App\Models\User;
use App\Models\WaktuObat;
use App\Services\TerminologiService;
use App\Traits\WithActionNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalDokterRajal extends Component
{
    use WithActionNotification;

    public const BAGIAN_PEMERIKSAAN_FISIK = ModalPerawatRajal::BAGIAN_PEMERIKSAAN_FISIK;

    public $antrian;

    public $asesmen;

    public $kodebooking;

    public $antrian_id;

    public $kodekunjungan;

    public $kunjungan_id;

    public $showModal = false;

    public bool $formLoaded = false;

    public bool $terisiDariRiwayat = false;

    public bool $resepTerisiDariRiwayat = false;

    public ?string $riwayatSumberTanggal = null;

    public ?string $riwayatSumberDokter = null;

    public ?int $lastAsesmenId = null;

    public bool $adaRiwayatResep = false;

    public ?string $riwayatResepTanggal = null;

    public int $resepCount = 0;

    public $sumber_data;

    public $pernah_berobat;

    public $keluhan_utama;

    public $keluhan_utama_snomed_code;

    public $keluhan_utama_snomed_term;

    public $keluhan_penyerta_snomed_code;

    public $keluhan_penyerta_snomed_term;

    public array $keluhan_penyerta_snomed_items = [];

    public $riwayat_pengobatan;

    public $riwayat_penyakit;

    public $riwayat_penyakit_snomed_code;

    public $riwayat_penyakit_snomed_term;

    public $riwayat_penyakit_mulai;

    public $riwayat_penyakit_usia;

    public $riwayat_penyakit_keluarga;

    public $riwayat_penyakit_keluarga_hubungan;

    public $riwayat_penyakit_keluarga_snomed_code;

    public $riwayat_penyakit_keluarga_snomed_term;

    public $riwayat_alergi;

    public $riwayat_perjalanan_penyakit;

    public $status_psikologi;

    public $status_psikologi_snomed_code;

    public $status_psikologi_snomed_term;

    public $denyut_jantung;

    public $pernapasan;

    public $spo2;

    public $sistole;

    public $distole;

    public $suhu;

    public $berat_badan;

    public $tinggi_badan;

    public $bsa;

    public $bmi;

    public $tingkat_kesadaran;

    public $skala_nyeri;

    public $keluhan_nyeri;

    public $pemeriksaan_fisik_perawat;

    public $pemeriksaan_fisik_dokter;

    public $pemeriksaan_lab;

    public $pemeriksaan_rad;

    public $pemeriksaan_penunjang;

    public $rasional_klinis;

    public $prognosis_snomed_code;

    public $prognosis_snomed_term;

    public $prognosis;

    public $rencana_medis;

    public $rencana_keperawatan;

    public $tujuan_perawatan_deskripsi;

    public $tindakan_medis;

    public $instruksi_medis;

    public $tindakan_keperawatan;

    public $instruksi_keperawatan;

    public $evaluasi_keperawatan;

    public string $tujuan_perawatan_status = 'planned';

    public bool $ada_status_psikologis = false;

    public bool $ada_riwayat_pengobatan = false;

    public ?string $riwayat_pengobatan_status = null;

    public ?string $riwayat_pengobatan_kfa_code = null;

    public ?string $riwayat_pengobatan_kfa_name = null;

    public string $kfaPengobatanQuery = '';

    public array $kfaPengobatanResults = [];

    public ?string $kfaPengobatanError = null;

    public bool $ada_riwayat_penyakit = false;

    public string $riwayat_penyakit_jenis = 'sekarang';

    public bool $ada_riwayat_penyakit_keluarga = false;

    public bool $alergi_makanan = false;

    public ?string $alergi_makanan_snomed_code = null;

    public ?string $alergi_makanan_snomed_term = null;

    public ?string $alergi_makanan_keparahan = null;

    public bool $alergi_obat = false;

    public ?string $alergi_obat_snomed_code = null;

    public ?string $alergi_obat_snomed_term = null;

    public ?string $alergi_obat_keparahan = null;

    public bool $alergi_lingkungan = false;

    public ?string $alergi_lingkungan_snomed_code = null;

    public ?string $alergi_lingkungan_snomed_term = null;

    public ?string $alergi_lingkungan_keparahan = null;

    public array $alergiQuery = ['makanan' => '', 'obat' => '', 'lingkungan' => ''];

    public array $alergiResults = ['makanan' => [], 'obat' => [], 'lingkungan' => []];

    public array $alergiError = ['makanan' => null, 'obat' => null, 'lingkungan' => null];

    public array $pemeriksaanFisikItems = [];

    public $user_dokter;

    public string $snomedQuery = '';

    public array $snomedResults = [];

    public ?string $snomedError = null;

    public string $snomedPenyertaQuery = '';

    public array $snomedPenyertaResults = [];

    public ?string $snomedPenyertaError = null;

    public string $snomedRiwayatQuery = '';

    public array $snomedRiwayatResults = [];

    public ?string $snomedRiwayatError = null;

    public string $snomedKeluargaQuery = '';

    public array $snomedKeluargaResults = [];

    public ?string $snomedKeluargaError = null;

    public string $snomedPsikologisQuery = '';

    public array $snomedPsikologisResults = [];

    public ?string $snomedPsikologisError = null;

    public array $diagnosa = [];

    public string $icd1Query = '';

    public array $icd1Results = [];

    public ?string $icd1Error = null;

    public string $icd2Query = '';

    public array $icd2Results = [];

    public ?string $icd2Error = null;

    public array $icd2 = [];

    public ?string $icd1 = null;

    public ?string $diagnosa_dokter = null;

    public ?string $diagnosa_keperawatan = null;

    public int $iterasi = 0;

    public string $catatan_resep = '';

    public array $resepObat = [
        [
            'obat' => '',
            'jumlahobat' => '',
            'frekuensiobat' => '',
            'waktuobat' => '',
            'keterangan' => '',
            'is_racikan' => false,
            'kelompok_racikan' => '',
            'nama_racikan' => '',
            'bentuk_racikan' => 'Puyer',
            'jumlah_racikan' => '',
        ],
    ];

    public bool $ada_diet = false;

    public ?string $diet_snomed_code = null;

    public ?string $diet_snomed_term = null;

    public ?string $diet_instruksi = null;

    public string $snomedDietQuery = '';

    public array $snomedDietResults = [];

    public ?string $snomedDietError = null;

    public bool $ada_edukasi = false;

    public ?string $edukasi_snomed_code = null;

    public ?string $edukasi_snomed_term = null;

    public ?string $edukasi = null;

    public string $snomedEdukasiQuery = '';

    public array $snomedEdukasiResults = [];

    public ?string $snomedEdukasiError = null;

    public bool $ada_rencana_tindak_lanjut = false;

    public ?string $jadwal_kontrol = null;

    public ?string $uraian_tindak_lanjut = null;

    public bool $ada_rujukan_faskes = false;

    public ?string $rujukan_jenis_faskes = null;

    public ?string $rujukan_snomed_code = null;

    public ?string $rujukan_snomed_term = null;

    public ?string $rujukan_uraian = null;

    public string $snomedRujukanQuery = '';

    public array $snomedRujukanResults = [];

    public ?string $snomedRujukanError = null;

    public bool $rujuk_igd = false;

    public bool $rujuk_faskes = false;

    public ?string $kondisi_saat_keluar = null;

    public string $cara_pulang = 'Pulang ke rumah';

    public function render()
    {
        $dokters = User::orderBy('name')->pluck('name', 'id');
        $obats = Cache::remember(
            'modal_dokter_rajal:obats',
            300,
            fn () => Obat::where('status', 1)->orderBy('nama')->get(['id', 'nama', 'satuan', 'kode_kfa', 'harga_jual'])
        );
        $frekuensiObats = Cache::remember('modal_dokter_rajal:frekuensi_obats', 300, fn () => FrekuensiObat::pluck('nama'));
        $waktuObats = Cache::remember('modal_dokter_rajal:waktu_obats', 300, fn () => WaktuObat::pluck('nama'));
        $diagnosas = Cache::remember('modal_dokter_rajal:diagnosas', 300, fn () => DataDiagnosa::pluck('nama'));

        return view('livewire.dokter.modal-dokter-rajal', compact('dokters', 'obats', 'frekuensiObats', 'waktuObats', 'diagnosas'));
    }

    public function simpanAsesmen()
    {
        $this->pemeriksaanFisikItems = collect($this->pemeriksaanFisikItems)
            ->filter(fn ($item) => trim((string) ($item['bagian'] ?? '')) !== '' || trim((string) ($item['keterangan'] ?? '')) !== '')
            ->values()
            ->all();

        $normalizedFisikItems = collect($this->pemeriksaanFisikItems)
            ->map(fn ($item) => [
                'id' => $item['id'] ?? uniqid('pf_'),
                'bagian' => trim((string) ($item['bagian'] ?? '')),
                'keterangan' => trim((string) ($item['keterangan'] ?? '')),
            ])
            ->filter(fn ($item) => $item['bagian'] !== '' || $item['keterangan'] !== '')
            ->values()
            ->all();

        $this->pemeriksaanFisikItems = $normalizedFisikItems;
        if (! empty($normalizedFisikItems)) {
            $this->pemeriksaan_fisik_perawat = collect($normalizedFisikItems)
                ->map(fn ($item) => "{$item['bagian']}: {$item['keterangan']}")
                ->implode("\n");
        }

        if (blank($this->pemeriksaan_fisik_dokter) && filled($this->pemeriksaan_fisik_perawat)) {
            $this->pemeriksaan_fisik_dokter = $this->pemeriksaan_fisik_perawat;
        }

        $this->diagnosa = array_values(array_filter(
            is_array($this->diagnosa) ? $this->diagnosa : [],
            fn ($item) => trim((string) $item) !== ''
        ));

        $this->diagnosa_dokter = filled($this->diagnosa_dokter)
            ? trim((string) $this->diagnosa_dokter)
            : null;

        $this->icd2 = array_values(array_filter(
            is_array($this->icd2) ? $this->icd2 : [],
            fn ($item) => trim((string) $item) !== ''
        ));

        $this->resepObat = array_values(array_filter(
            is_array($this->resepObat) ? $this->resepObat : [],
            fn ($row) => trim((string) ($row['obat'] ?? '')) !== ''
                || trim((string) ($row['jumlahobat'] ?? '')) !== ''
                || trim((string) ($row['frekuensiobat'] ?? '')) !== ''
                || trim((string) ($row['waktuobat'] ?? '')) !== ''
                || trim((string) ($row['keterangan'] ?? '')) !== ''
        ));

        $rules = [
            'kodebooking' => 'required',
            'antrian_id' => 'required',
            'kodekunjungan' => 'required',
            'kunjungan_id' => 'required',
            // isi wajib asesmen dokter
            'sumber_data' => 'required',
            'keluhan_utama' => 'required',
            'pemeriksaan_fisik_dokter' => 'required',
            'diagnosa' => 'required_without:diagnosa_dokter|array',
            'diagnosa_dokter' => 'required_without:diagnosa|nullable|string',
            // validasi opsional terstruktur
            'spo2' => 'nullable|numeric|min:0|max:100',
            'skala_nyeri' => 'nullable|integer|min:0|max:10',
            'prognosis_snomed_code' => 'nullable|in:170968001,65872000,170970005,67334001,170969009',
            'tujuan_perawatan_status' => 'nullable|in:planned,active,achieved',
            // resep obat
            'resepObat.*.obat' => 'required',
            'resepObat.*.jumlahobat' => 'required|numeric|min:1',
        ];

        $messages = [
            'diagnosa.required_without' => 'Diagnosa atau Diagnosa Dokter wajib diisi salah satu.',
            'diagnosa_dokter.required_without' => 'Diagnosa atau Diagnosa Dokter wajib diisi salah satu.',
        ];
        foreach (['makanan' => 'Alergi Makanan', 'obat' => 'Alergi Obat', 'lingkungan' => 'Alergi Lingkungan'] as $kategori => $label) {
            if ($this->{"alergi_{$kategori}"}) {
                $rules["alergi_{$kategori}_keparahan"] = 'nullable|in:low,high,unable-to-assess';
                $messages["alergi_{$kategori}_keparahan.in"] = "Tingkat keparahan untuk {$label} tidak valid.";
            }
        }
        if ($this->ada_riwayat_pengobatan) {
            $rules['riwayat_pengobatan_status'] = 'nullable|in:active,completed,stopped';
            $messages['riwayat_pengobatan_status.in'] = 'Status Konsumsi Riwayat Pengobatan tidak valid.';
        }
        if ($this->ada_riwayat_penyakit) {
            $rules['riwayat_penyakit_jenis'] = 'nullable|in:sekarang,terdahulu';
            if ($this->riwayat_penyakit_jenis === 'sekarang') {
                $rules['riwayat_penyakit_mulai'] = 'nullable|date';
            } else {
                $rules['riwayat_penyakit_usia'] = 'nullable|integer|min:0|max:150';
            }
        }
        if ($this->ada_riwayat_penyakit_keluarga) {
            $rules['riwayat_penyakit_keluarga_hubungan'] = 'nullable|in:Ibu,Ayah,Saudara Kandung,Kakek / Nenek,Anggota Keluarga Lain';
            $messages['riwayat_penyakit_keluarga_hubungan.in'] = 'Hubungan Keluarga tidak valid.';
        }
        if ($this->ada_rencana_tindak_lanjut) {
            $rules['jadwal_kontrol'] = 'nullable|date';
        }

        $this->validateWithNotify($rules, $messages);

        try {
            $kunjungan = Kunjungan::with('dokters')->find($this->kunjungan_id);
            if (! $kunjungan) {
                throw new \RuntimeException('Data kunjungan pasien tidak ditemukan.');
            }

            $existingAsesmen = AsesmenRajal::where('kodebooking', $this->kodebooking)
                ->where('kunjungan_id', $this->kunjungan_id)
                ->first();
            $currentUser = auth()->user();
            $isAuditor = AsesmenRajal::isAuditorEdit($currentUser, $existingAsesmen, 'dokter');

            $keparahanLabels = [
                'low' => 'Ringan',
                'high' => 'Berat / Berpotensi Mengancam Jiwa',
                'unable-to-assess' => 'Belum Dapat Dinilai',
            ];
            $alergiRingkasan = [];
            foreach (['makanan' => 'Makanan', 'obat' => 'Obat', 'lingkungan' => 'Lingkungan'] as $kategori => $label) {
                if ($this->{"alergi_{$kategori}"}) {
                    $term = $this->{"alergi_{$kategori}_snomed_term"} ?: $this->{"alergi_{$kategori}_snomed_code"};
                    $keparahan = $keparahanLabels[$this->{"alergi_{$kategori}_keparahan"}] ?? '-';
                    $alergiRingkasan[] = "{$label}: {$term} ({$keparahan})";
                } else {
                    $this->{"alergi_{$kategori}_snomed_code"} = null;
                    $this->{"alergi_{$kategori}_snomed_term"} = null;
                    $this->{"alergi_{$kategori}_keparahan"} = null;
                }
            }
            $this->riwayat_alergi = ! empty($alergiRingkasan) ? implode('; ', $alergiRingkasan) : 'Tidak Ada Alergi';

            $this->syncKeluhanPenyertaSnomedFields();

            $payload = [
                'sumber_data' => $this->sumber_data,
                'pernah_berobat' => $this->pernah_berobat,
                'keluhan_utama' => $this->keluhan_utama,
                'keluhan_utama_snomed_code' => $this->keluhan_utama_snomed_code,
                'keluhan_utama_snomed_term' => $this->keluhan_utama_snomed_term,
                'keluhan_penyerta_snomed_code' => $this->keluhan_penyerta_snomed_code,
                'keluhan_penyerta_snomed_term' => $this->keluhan_penyerta_snomed_term,
                'keluhan_penyerta_snomed_items' => ! empty($this->keluhan_penyerta_snomed_items) ? array_values($this->keluhan_penyerta_snomed_items) : null,
                'riwayat_perjalanan_penyakit' => filled($this->riwayat_perjalanan_penyakit) ? trim((string) $this->riwayat_perjalanan_penyakit) : null,
                'ada_riwayat_pengobatan' => $this->ada_riwayat_pengobatan,
                'riwayat_pengobatan_status' => $this->ada_riwayat_pengobatan ? $this->riwayat_pengobatan_status : null,
                'riwayat_pengobatan_kfa_code' => $this->ada_riwayat_pengobatan ? $this->riwayat_pengobatan_kfa_code : null,
                'riwayat_pengobatan_kfa_name' => $this->ada_riwayat_pengobatan ? $this->riwayat_pengobatan_kfa_name : null,
                'riwayat_pengobatan' => $this->ada_riwayat_pengobatan ? $this->riwayat_pengobatan : $this->riwayat_pengobatan,
                'ada_riwayat_penyakit' => $this->ada_riwayat_penyakit,
                'riwayat_penyakit_jenis' => $this->ada_riwayat_penyakit ? $this->riwayat_penyakit_jenis : null,
                'riwayat_penyakit_snomed_code' => $this->ada_riwayat_penyakit ? $this->riwayat_penyakit_snomed_code : null,
                'riwayat_penyakit_snomed_term' => $this->ada_riwayat_penyakit ? $this->riwayat_penyakit_snomed_term : null,
                'riwayat_penyakit_mulai' => $this->ada_riwayat_penyakit && $this->riwayat_penyakit_jenis === 'sekarang' ? $this->riwayat_penyakit_mulai : null,
                'riwayat_penyakit_usia' => $this->ada_riwayat_penyakit && $this->riwayat_penyakit_jenis === 'terdahulu' ? $this->riwayat_penyakit_usia : null,
                'riwayat_penyakit' => $this->ada_riwayat_penyakit ? $this->riwayat_penyakit : $this->riwayat_penyakit,
                'ada_riwayat_penyakit_keluarga' => $this->ada_riwayat_penyakit_keluarga,
                'riwayat_penyakit_keluarga_hubungan' => $this->ada_riwayat_penyakit_keluarga ? $this->riwayat_penyakit_keluarga_hubungan : null,
                'riwayat_penyakit_keluarga_snomed_code' => $this->ada_riwayat_penyakit_keluarga ? $this->riwayat_penyakit_keluarga_snomed_code : null,
                'riwayat_penyakit_keluarga_snomed_term' => $this->ada_riwayat_penyakit_keluarga ? $this->riwayat_penyakit_keluarga_snomed_term : null,
                'riwayat_penyakit_keluarga' => $this->ada_riwayat_penyakit_keluarga ? $this->riwayat_penyakit_keluarga : null,
                'riwayat_alergi' => $this->riwayat_alergi,
                'alergi_makanan' => $this->alergi_makanan,
                'alergi_makanan_snomed_code' => $this->alergi_makanan_snomed_code,
                'alergi_makanan_snomed_term' => $this->alergi_makanan_snomed_term,
                'alergi_makanan_keparahan' => $this->alergi_makanan_keparahan,
                'alergi_obat' => $this->alergi_obat,
                'alergi_obat_snomed_code' => $this->alergi_obat_snomed_code,
                'alergi_obat_snomed_term' => $this->alergi_obat_snomed_term,
                'alergi_obat_keparahan' => $this->alergi_obat_keparahan,
                'alergi_lingkungan' => $this->alergi_lingkungan,
                'alergi_lingkungan_snomed_code' => $this->alergi_lingkungan_snomed_code,
                'alergi_lingkungan_snomed_term' => $this->alergi_lingkungan_snomed_term,
                'alergi_lingkungan_keparahan' => $this->alergi_lingkungan_keparahan,
                'denyut_jantung' => $this->denyut_jantung,
                'pernapasan' => $this->pernapasan,
                'spo2' => filled($this->spo2) ? $this->spo2 : null,
                'sistole' => $this->sistole,
                'distole' => $this->distole,
                'suhu' => $this->suhu,
                'berat_badan' => $this->berat_badan,
                'tinggi_badan' => $this->tinggi_badan,
                'bsa' => $this->bsa,
                'bmi' => $this->bmi,
                'tingkat_kesadaran' => $this->tingkat_kesadaran,
                'skala_nyeri' => filled($this->skala_nyeri) ? (string) $this->skala_nyeri : null,
                'keluhan_nyeri' => filled($this->keluhan_nyeri) ? trim((string) $this->keluhan_nyeri) : null,
                'pemeriksaan_fisik_perawat' => $this->pemeriksaan_fisik_perawat,
                'pemeriksaan_fisik_perawat_items' => $normalizedFisikItems,
                'pemeriksaan_fisik_dokter' => $this->pemeriksaan_fisik_dokter,
                'ada_status_psikologis' => $this->ada_status_psikologis,
                'status_psikologi_snomed_code' => $this->ada_status_psikologis ? $this->status_psikologi_snomed_code : null,
                'status_psikologi_snomed_term' => $this->ada_status_psikologis ? $this->status_psikologi_snomed_term : null,
                'status_psikologi' => $this->ada_status_psikologis ? $this->status_psikologi : null,
                'pemeriksaan_lab' => filled($this->pemeriksaan_lab) ? trim((string) $this->pemeriksaan_lab) : null,
                'pemeriksaan_rad' => filled($this->pemeriksaan_rad) ? trim((string) $this->pemeriksaan_rad) : null,
                'pemeriksaan_penunjang' => filled($this->pemeriksaan_penunjang) ? trim((string) $this->pemeriksaan_penunjang) : null,
                'rasional_klinis' => filled($this->rasional_klinis) ? trim((string) $this->rasional_klinis) : null,
                'prognosis_snomed_code' => filled($this->prognosis_snomed_code) ? $this->prognosis_snomed_code : null,
                'prognosis_snomed_term' => filled($this->prognosis_snomed_code) ? match ($this->prognosis_snomed_code) {
                    '170968001' => 'Prognosis good',
                    '65872000' => 'Fair prognosis',
                    '170970005' => 'Prognosis uncertain',
                    '67334001' => 'Guarded prognosis',
                    '170969009' => 'Prognosis bad',
                    default => null,
                } : null,
                'prognosis' => filled($this->prognosis) ? trim((string) $this->prognosis) : null,
                'diagnosa' => implode(';', $this->diagnosa),
                'icd1' => filled($this->icd1) ? trim((string) $this->icd1) : null,
                'icd2' => ! empty($this->icd2) ? implode(';', $this->icd2) : null,
                'diagnosa_dokter' => $this->diagnosa_dokter,
                'diagnosa_keperawatan' => $this->diagnosa_keperawatan,
                'tujuan_perawatan_status' => $this->tujuan_perawatan_status ?: 'planned',
                'tujuan_perawatan_deskripsi' => $this->tujuan_perawatan_deskripsi,
                'evaluasi_keperawatan' => $this->evaluasi_keperawatan,
                'rencana_medis' => $this->rencana_medis,
                'rencana_keperawatan' => $this->rencana_keperawatan,
                'tindakan_medis' => $this->tindakan_medis,
                'instruksi_medis' => $this->instruksi_medis,
                'tindakan_keperawatan' => $this->instruksi_keperawatan,
                'instruksi_keperawatan' => $this->instruksi_keperawatan,
                'ada_diet' => $this->ada_diet,
                'diet_snomed_code' => $this->ada_diet ? $this->diet_snomed_code : null,
                'diet_snomed_term' => $this->ada_diet ? $this->diet_snomed_term : null,
                'diet_instruksi' => $this->ada_diet && filled($this->diet_instruksi) ? trim((string) $this->diet_instruksi) : null,
                'ada_edukasi' => $this->ada_edukasi,
                'edukasi_snomed_code' => $this->ada_edukasi ? $this->edukasi_snomed_code : null,
                'edukasi_snomed_term' => $this->ada_edukasi ? $this->edukasi_snomed_term : null,
                'edukasi' => $this->ada_edukasi && filled($this->edukasi) ? trim((string) $this->edukasi) : null,
                'ada_rencana_tindak_lanjut' => $this->ada_rencana_tindak_lanjut,
                'jadwal_kontrol' => $this->ada_rencana_tindak_lanjut && filled($this->jadwal_kontrol) ? $this->jadwal_kontrol : null,
                'uraian_tindak_lanjut' => $this->ada_rencana_tindak_lanjut && filled($this->uraian_tindak_lanjut) ? trim((string) $this->uraian_tindak_lanjut) : null,
                'ada_rujukan_faskes' => $this->ada_rujukan_faskes,
                'rujukan_jenis_faskes' => $this->ada_rujukan_faskes ? $this->rujukan_jenis_faskes : null,
                'rujukan_snomed_code' => $this->ada_rujukan_faskes ? $this->rujukan_snomed_code : null,
                'rujukan_snomed_term' => $this->ada_rujukan_faskes ? $this->rujukan_snomed_term : null,
                'rujukan_uraian' => $this->ada_rujukan_faskes && filled($this->rujukan_uraian) ? trim((string) $this->rujukan_uraian) : null,
                'rujuk_igd' => $this->rujuk_igd,
                'rujuk_faskes' => $this->rujuk_faskes,
                'kondisi_saat_keluar' => $this->kondisi_saat_keluar,
                'cara_pulang' => $this->cara_pulang,
                // data asesmen
                'counter' => $kunjungan->counter,
                'norm' => $kunjungan->norm,
                'nama' => $kunjungan->nama,
                'tgl_lahir' => $kunjungan->tgl_lahir,
                'gender' => $kunjungan->gender,
            ];

            if ($isAuditor) {
                $changedFields = [];
                if ($existingAsesmen) {
                    foreach (['diagnosa', 'icd1', 'icd2', 'diagnosa_dokter', 'rencana_medis', 'tindakan_medis', 'instruksi_medis', 'pemeriksaan_fisik_dokter', 'keluhan_utama'] as $field) {
                        if ((string) ($existingAsesmen->{$field} ?? '') !== (string) ($payload[$field] ?? '')) {
                            $changedFields[] = $field;
                        }
                    }
                }

                $payload['waktu_asesmen_dokter'] = $existingAsesmen?->waktu_asesmen_dokter;
                $payload['status_asesmen_dokter'] = $existingAsesmen?->status_asesmen_dokter ?? '1';
                $payload['user_dokter'] = $existingAsesmen?->user_dokter ?? $this->user_dokter;
                $payload['pic_dokter'] = $existingAsesmen?->pic_dokter ?: ($kunjungan?->dokters?->nama);
                $payload['auditor_user_id'] = $currentUser?->id;
                $payload['auditor_name'] = $currentUser?->name;
                $payload['audited_at'] = now();
                $payload['audit_history'] = AsesmenRajal::buildNextAuditHistory(
                    $existingAsesmen,
                    $currentUser,
                    'dokter',
                    $changedFields
                );
            } else {
                $selectedDokterId = $this->user_dokter ?: $currentUser?->id;
                $selectedDokterName = $selectedDokterId ? (User::find($selectedDokterId)?->name ?? $currentUser?->name) : $currentUser?->name;
                $payload['waktu_asesmen_dokter'] = now();
                $payload['status_asesmen_dokter'] = '1';
                $payload['user_dokter'] = $selectedDokterId;
                $payload['pic_dokter'] = $selectedDokterName;
            }

            $asesmen = AsesmenRajal::updateOrCreate([
                'kodebooking' => $this->kodebooking,
                'antrian_id' => $this->antrian_id,
                'kodekunjungan' => $this->kodekunjungan,
                'kunjungan_id' => $this->kunjungan_id,
            ], $payload);

            if ($isAuditor) {
                Antrian::where('kodebooking', $this->kodebooking)->update(['user5' => $currentUser?->id]);
                $fieldsNote = ! empty($changedFields) ? (' (kolom: '.implode(', ', $changedFields).')') : '';
                activity('Audit Asesmen Dokter Rajal')->log(($currentUser?->name ?? 'Auditor').' mengaudit asesmen dokter pada kunjungan '.$this->kodebooking.$fieldsNote);
            }

            foreach ($this->diagnosa as $diag) {
                DataDiagnosa::updateOrCreate(['nama' => $diag]);
            }
            Cache::forget('modal_dokter_rajal:diagnosas');

            if (! auth()->user()?->getRoleNames()->contains('Rekam Medis')) {
                if (count($this->resepObat)) {
                    $this->simpanResepObat($kunjungan);
                }
            }

            $this->asesmen = $asesmen;
            $this->terisiDariRiwayat = false;
            $this->resepTerisiDariRiwayat = false;
            $this->resepCount = ResepObatDetail::where('antrian_id', (string) $this->antrian_id)->count();
            Cache::forget('modal_dokter_rajal:diagnosas');
            Cache::forget('modal_dokter_rajal:frekuensi_obats');
            Cache::forget('modal_dokter_rajal:waktu_obats');
            $this->showModal = false;
            $this->notifySuccess('Asesmen dokter & resep elektronik berhasil disimpan.');
            $this->dispatch('refreshPage');
            $this->dispatch('modalPemeriksaanDokter');
        } catch (\Throwable $th) {
            $this->notifyError($th->getMessage());
        }
    }

    protected function simpanResepObat(Kunjungan $kunjungan): void
    {
        $hasRacikan = collect($this->resepObat)->contains(fn ($r) => ! empty($r['is_racikan']));
        $jenisResep = $hasRacikan ? 'Racikan' : 'Non Racikan';

        if ($this->antrian) {
            $this->antrian->update(['jenisresep' => $jenisResep]);
        }

        $resep = ResepObat::updateOrCreate([
            'kodebooking' => $this->kodebooking,
            'antrian_id' => $this->antrian_id,
            'kodekunjungan' => $this->kodekunjungan,
            'kunjungan_id' => $this->kunjungan_id,
            'kode' => $kunjungan->kode,
        ], [
            'counter' => $kunjungan->counter,
            'norm' => $kunjungan->norm,
            'nama' => $kunjungan->nama,
            'tgl_lahir' => $kunjungan->tgl_lahir,
            'gender' => $kunjungan->gender,
            'berat_badan' => $this->berat_badan,
            'tinggi_badan' => $this->tinggi_badan,
            'bsa' => $this->bsa,
            'waktu' => now(),
            'dokter' => $kunjungan->dokter,
            'namadokter' => $kunjungan->dokters?->nama,
            'unit' => $kunjungan->unit,
            'namaunit' => $kunjungan->units?->nama,
            'user' => auth()->user()?->id,
            'pic' => auth()->user()?->name,
            'status' => '1',
            'jenis_resep' => $jenisResep,
            'iterasi' => (int) ($this->iterasi ?? 0),
            'catatan_resep' => $this->catatan_resep,
        ]);

        $resep->resepobatdetails()->each(function ($resepobatdetail) {
            $resepobatdetail->delete();
        });

        foreach ($this->resepObat as $value) {
            $obatMaster = Obat::where('nama', $value['obat'])->first();
            $hargaObat = (float) ($obatMaster->harga_jual ?? 0);
            $qty = (int) ($value['jumlahobat'] ?? 1);
            $isRacik = ! empty($value['is_racikan']);

            ResepObatDetail::create([
                'kunjungan_id' => $this->kunjungan_id,
                'antrian_id' => $this->antrian_id,
                'resep_id' => $resep->id,
                'koderesep' => $resep->kode,
                'nama' => $value['obat'],
                'jaminan' => $kunjungan->jaminan,
                'jumlah' => $qty,
                'frekuensi' => $value['frekuensiobat'] ?? null,
                'waktu' => $value['waktuobat'] ?? null,
                'keterangan' => $value['keterangan'] ?? null,
                'obat_id' => $obatMaster?->id,
                'kode_kfa' => $obatMaster?->kode_kfa,
                'rute_kode' => $obatMaster?->rute_kode,
                'dosis_nilai' => $obatMaster?->dosis_numerator_nilai,
                'dosis_unit' => $obatMaster?->satuan ?: $obatMaster?->dosis_numerator_satuan,
                'harga' => $hargaObat,
                'subtotal' => $hargaObat * $qty,
                'klasifikasi' => $obatMaster?->jenisobat ?? 'Obat',
                'is_racikan' => $isRacik,
                'kelompok_racikan' => $isRacik ? ($value['kelompok_racikan'] ?? 'R1') : null,
                'nama_racikan' => $isRacik ? ($value['nama_racikan'] ?? 'Racikan 1') : null,
                'bentuk_racikan' => $isRacik ? ($value['bentuk_racikan'] ?? 'Puyer') : null,
                'jumlah_racikan' => $isRacik ? (int) ($value['jumlah_racikan'] ?? 10) : null,
                'user' => auth()->user()?->id,
                'pic' => auth()->user()?->name,
            ]);

            if (! empty($value['frekuensiobat'])) {
                FrekuensiObat::updateOrCreate(['nama' => $value['frekuensiobat']]);
                Cache::forget('modal_dokter_rajal:frekuensi_obats');
            }
            if (! empty($value['waktuobat'])) {
                WaktuObat::updateOrCreate(['nama' => $value['waktuobat']]);
                Cache::forget('modal_dokter_rajal:waktu_obats');
            }
        }
    }

    public function updatedBeratBadan(): void
    {
        $this->calculateBsa();
    }

    public function updatedTinggiBadan(): void
    {
        $this->calculateBsa();
    }

    public function calculateBsa(): void
    {
        $bb = (float) $this->berat_badan;
        $tb = (float) $this->tinggi_badan;

        if ($bb <= 0 || $tb <= 0) {
            $this->bsa = null;
            $this->bmi = null;

            return;
        }

        $bsa = sqrt(($bb * $tb) / 3600);
        $tbMeter = $tb / 100;
        $bmi = $bb / ($tbMeter * $tbMeter);

        $this->bsa = number_format($bsa, 2, '.', '');
        $this->bmi = number_format($bmi, 2, '.', '');
    }

    public function mount(Antrian $antrian)
    {
        $antrian->loadMissing('kunjungan');
        $this->antrian = $antrian;
        $this->asesmen = AsesmenRajal::where('antrian_id', (string) $antrian->id)->first();
        $this->kodebooking = $antrian->kodebooking;
        $this->antrian_id = $antrian->id;
        $this->kodekunjungan = $antrian->kunjungan?->kode;
        $this->kunjungan_id = $antrian->kunjungan?->id;
        $this->user_dokter = $this->asesmen?->user_dokter ?? auth()->id();
        $this->resepCount = ResepObatDetail::where('antrian_id', (string) $antrian->id)->count();
        $this->hydrateFormData();
    }

    protected function resolvePatientNorm(): string
    {
        return trim((string) ($this->antrian?->norm ?: $this->antrian?->kunjungan?->norm ?: ''));
    }

    protected function splitSemicolonList(?string $value): array
    {
        if (! $value) {
            return [];
        }

        return array_values(array_filter(
            array_map('trim', explode(';', $value)),
            fn ($v) => $v !== ''
        ));
    }

    protected function mapResepDetailsToForm($details): array
    {
        return collect($details)->map(fn ($value) => [
            'obat' => $value->nama,
            'jumlahobat' => $value->jumlah,
            'frekuensiobat' => $value->frekuensi,
            'waktuobat' => $value->waktu,
            'keterangan' => $value->keterangan,
            'is_racikan' => (bool) ($value->is_racikan ?? false),
            'kelompok_racikan' => (string) ($value->kelompok_racikan ?? ''),
            'nama_racikan' => (string) ($value->nama_racikan ?? ''),
            'bentuk_racikan' => (string) ($value->bentuk_racikan ?? 'Puyer'),
            'jumlah_racikan' => $value->jumlah_racikan ? (string) $value->jumlah_racikan : '',
        ])->values()->all();
    }

    protected function findLastDokterAsesmen(): ?AsesmenRajal
    {
        $norm = $this->resolvePatientNorm();
        if ($norm === '') {
            return null;
        }

        return AsesmenRajal::where('norm', $norm)
            ->where('antrian_id', '!=', (string) $this->antrian_id)
            ->where(function ($query) {
                $query->whereNull('kodebooking')
                    ->orWhere('kodebooking', '!=', $this->kodebooking);
            })
            ->where(function ($query) {
                $query->where('status_asesmen_dokter', '1')
                    ->orWhereNotNull('waktu_asesmen_dokter')
                    ->orWhereNotNull('diagnosa_dokter')
                    ->orWhereNotNull('pemeriksaan_fisik_dokter');
            })
            ->orderByDesc('id')
            ->first();
    }

    /**
     * @return array{header: ?ResepObat, details: Collection<int, ResepObatDetail>, tanggal: ?string}
     */
    protected function findLastResepHistory(?AsesmenRajal $lastAsesmen = null): array
    {
        $norm = $this->resolvePatientNorm();
        $empty = ['header' => null, 'details' => collect(), 'tanggal' => null];

        if ($lastAsesmen?->antrian_id) {
            $details = ResepObatDetail::where('antrian_id', (string) $lastAsesmen->antrian_id)->get();
            if ($details->isNotEmpty()) {
                $header = ResepObat::where('antrian_id', (string) $lastAsesmen->antrian_id)
                    ->orderByDesc('id')
                    ->first();
                $tanggal = $header?->waktu
                    ? Carbon::parse($header->waktu)->format('d-m-Y H:i').' WIB'
                    : ($lastAsesmen->waktu_asesmen_dokter
                        ? Carbon::parse($lastAsesmen->waktu_asesmen_dokter)->format('d-m-Y H:i').' WIB'
                        : null);

                return ['header' => $header, 'details' => $details, 'tanggal' => $tanggal];
            }
        }

        if ($norm === '') {
            return $empty;
        }

        $lastResep = ResepObat::where('norm', $norm)
            ->where('antrian_id', '!=', (string) $this->antrian_id)
            ->where(function ($query) {
                $query->whereNull('kodebooking')
                    ->orWhere('kodebooking', '!=', $this->kodebooking);
            })
            ->whereHas('resepobatdetails')
            ->orderByDesc('id')
            ->first();

        if ($lastResep) {
            $details = $lastResep->resepobatdetails()->get();
            if ($details->isEmpty() && $lastResep->antrian_id) {
                $details = ResepObatDetail::where('antrian_id', (string) $lastResep->antrian_id)->get();
            }

            if ($details->isNotEmpty()) {
                $tanggal = $lastResep->waktu
                    ? Carbon::parse($lastResep->waktu)->format('d-m-Y H:i').' WIB'
                    : ($lastResep->created_at ? $lastResep->created_at->format('d-m-Y H:i').' WIB' : null);

                return ['header' => $lastResep, 'details' => $details, 'tanggal' => $tanggal];
            }
        }

        return $empty;
    }

    protected function populateSharedFields(?AsesmenRajal $primary, ?AsesmenRajal $fallback, bool $pernahBerkunjungSebelumnya = false): void
    {
        $pick = fn (string $field, mixed $default = null) => filled($primary?->{$field})
            ? $primary->{$field}
            : (filled($fallback?->{$field}) ? $fallback->{$field} : $default);

        $pickBool = fn (string $field) => (bool) (($primary?->{$field} ?? false) || ($fallback?->{$field} ?? false));

        $this->sumber_data = $pick('sumber_data', 'Pasien Sendiri / Autoanamase');
        $this->pernah_berobat = $pick('pernah_berobat', ($fallback !== null || $pernahBerkunjungSebelumnya) ? 'Iya' : 'Tidak');
        $this->keluhan_utama = $pick('keluhan_utama');
        $this->keluhan_utama_snomed_code = $pick('keluhan_utama_snomed_code');
        $this->keluhan_utama_snomed_term = $pick('keluhan_utama_snomed_term');
        $this->keluhan_penyerta_snomed_code = $pick('keluhan_penyerta_snomed_code');
        $this->keluhan_penyerta_snomed_term = $pick('keluhan_penyerta_snomed_term');

        $rawPenyertaItems = is_array($primary?->keluhan_penyerta_snomed_items) && ! empty($primary->keluhan_penyerta_snomed_items)
            ? $primary->keluhan_penyerta_snomed_items
            : (is_array($fallback?->keluhan_penyerta_snomed_items) ? $fallback->keluhan_penyerta_snomed_items : []);

        $penyertaItems = collect($rawPenyertaItems)
            ->map(fn ($item) => [
                'code' => trim((string) ($item['code'] ?? '')),
                'term' => trim((string) ($item['term'] ?? '')),
            ])
            ->filter(fn ($item) => $item['code'] !== '')
            ->unique('code')
            ->values()
            ->all();

        if (empty($penyertaItems) && filled($this->keluhan_penyerta_snomed_code)) {
            $penyertaItems[] = [
                'code' => trim((string) $this->keluhan_penyerta_snomed_code),
                'term' => trim((string) ($this->keluhan_penyerta_snomed_term ?: $this->keluhan_penyerta_snomed_code)),
            ];
        }

        $this->keluhan_penyerta_snomed_items = $penyertaItems;
        $this->syncKeluhanPenyertaSnomedFields();
        $this->riwayat_perjalanan_penyakit = $pick('riwayat_perjalanan_penyakit');

        $this->ada_riwayat_pengobatan = $pickBool('ada_riwayat_pengobatan');
        $this->riwayat_pengobatan_status = $pick('riwayat_pengobatan_status');
        $this->riwayat_pengobatan_kfa_code = $pick('riwayat_pengobatan_kfa_code');
        $this->riwayat_pengobatan_kfa_name = $pick('riwayat_pengobatan_kfa_name');
        $this->riwayat_pengobatan = $pick('riwayat_pengobatan');

        $this->ada_riwayat_penyakit = $pickBool('ada_riwayat_penyakit');
        $this->riwayat_penyakit_jenis = $pick('riwayat_penyakit_jenis', 'sekarang');
        $this->riwayat_penyakit_snomed_code = $pick('riwayat_penyakit_snomed_code');
        $this->riwayat_penyakit_snomed_term = $pick('riwayat_penyakit_snomed_term');
        $this->riwayat_penyakit_mulai = $pick('riwayat_penyakit_mulai');
        $this->riwayat_penyakit_usia = $pick('riwayat_penyakit_usia');
        $this->riwayat_penyakit = $pick('riwayat_penyakit');

        $this->ada_riwayat_penyakit_keluarga = $pickBool('ada_riwayat_penyakit_keluarga');
        $this->riwayat_penyakit_keluarga_hubungan = $pick('riwayat_penyakit_keluarga_hubungan');
        $this->riwayat_penyakit_keluarga_snomed_code = $pick('riwayat_penyakit_keluarga_snomed_code');
        $this->riwayat_penyakit_keluarga_snomed_term = $pick('riwayat_penyakit_keluarga_snomed_term');
        $this->riwayat_penyakit_keluarga = $pick('riwayat_penyakit_keluarga');

        $this->riwayat_alergi = $pick('riwayat_alergi');
        foreach (['makanan', 'obat', 'lingkungan'] as $kategori) {
            $this->{"alergi_{$kategori}"} = $pickBool("alergi_{$kategori}");
            $this->{"alergi_{$kategori}_snomed_code"} = $pick("alergi_{$kategori}_snomed_code");
            $this->{"alergi_{$kategori}_snomed_term"} = $pick("alergi_{$kategori}_snomed_term");
            $this->{"alergi_{$kategori}_keparahan"} = $pick("alergi_{$kategori}_keparahan");
        }

        $this->denyut_jantung = $pick('denyut_jantung');
        $this->pernapasan = $pick('pernapasan');
        $this->spo2 = $pick('spo2');
        $this->sistole = $pick('sistole');
        $this->distole = $pick('distole');
        $this->suhu = $pick('suhu');
        $this->berat_badan = $pick('berat_badan');
        $this->tinggi_badan = $pick('tinggi_badan');
        $this->bsa = $pick('bsa');
        $this->bmi = $pick('bmi');
        if (filled($this->berat_badan) && filled($this->tinggi_badan)) {
            $this->calculateBsa();
        }

        $legacyKesadaranMap = [
            '1' => 'Composmentis',
            '2' => 'Somnolens',
            '3' => 'Sopor / Stupor',
            '4' => 'Koma',
        ];
        $rawKesadaran = $pick('tingkat_kesadaran');
        $this->tingkat_kesadaran = $rawKesadaran !== null
            ? ($legacyKesadaranMap[(string) $rawKesadaran] ?? $rawKesadaran)
            : null;
        $this->skala_nyeri = $pick('skala_nyeri');
        $this->keluhan_nyeri = $pick('keluhan_nyeri');

        $this->ada_status_psikologis = $pickBool('ada_status_psikologis');
        $this->status_psikologi_snomed_code = $pick('status_psikologi_snomed_code');
        $this->status_psikologi_snomed_term = $pick('status_psikologi_snomed_term');
        $this->status_psikologi = $pick('status_psikologi');

        $this->pemeriksaan_fisik_perawat = $pick('pemeriksaan_fisik_perawat');
        $this->pemeriksaanFisikItems = [];
        $savedFisikItems = ! empty($primary?->pemeriksaan_fisik_perawat_items)
            ? $primary->pemeriksaan_fisik_perawat_items
            : ($fallback?->pemeriksaan_fisik_perawat_items ?? null);

        if (is_array($savedFisikItems) && ! empty($savedFisikItems)) {
            $this->pemeriksaanFisikItems = collect($savedFisikItems)
                ->map(fn ($item) => [
                    'id' => uniqid('pf_'),
                    'bagian' => (string) ($item['bagian'] ?? ''),
                    'keterangan' => (string) ($item['keterangan'] ?? ''),
                ])
                ->values()
                ->all();
        } elseif (! empty($this->pemeriksaan_fisik_perawat)) {
            $parsed = [];
            foreach (preg_split('/\r\n|\r|\n/', (string) $this->pemeriksaan_fisik_perawat) as $line) {
                $line = trim($line);
                if ($line === '') {
                    continue;
                }
                if (str_contains($line, ':')) {
                    [$bagian, $ket] = array_map('trim', explode(':', $line, 2));
                    if (in_array($bagian, self::BAGIAN_PEMERIKSAAN_FISIK, true)) {
                        $parsed[] = ['id' => uniqid('pf_'), 'bagian' => $bagian, 'keterangan' => $ket];
                    }
                }
            }
            $this->pemeriksaanFisikItems = $parsed;
        }
        if (empty($this->pemeriksaanFisikItems)) {
            $this->pemeriksaanFisikItems = [
                ['id' => uniqid('pf_'), 'bagian' => '', 'keterangan' => ''],
            ];
        }

        $this->pemeriksaan_lab = $pick('pemeriksaan_lab');
        $this->pemeriksaan_rad = $pick('pemeriksaan_rad');
        $this->pemeriksaan_penunjang = $pick('pemeriksaan_penunjang');
        $this->rasional_klinis = $pick('rasional_klinis');
        $this->prognosis_snomed_code = $pick('prognosis_snomed_code');
        $this->prognosis_snomed_term = $pick('prognosis_snomed_term');
        $this->prognosis = $pick('prognosis');

        $this->tujuan_perawatan_status = $pick('tujuan_perawatan_status', 'planned');
        $this->tujuan_perawatan_deskripsi = $pick('tujuan_perawatan_deskripsi');
        $this->evaluasi_keperawatan = $pick('evaluasi_keperawatan');
        $this->rencana_keperawatan = $pick('rencana_keperawatan');
        $this->tindakan_keperawatan = $pick('tindakan_keperawatan');
        $this->instruksi_keperawatan = $pick('instruksi_keperawatan') ?? $this->tindakan_keperawatan;
        $this->diagnosa_keperawatan = $pick('diagnosa_keperawatan');

        $this->ada_diet = $pickBool('ada_diet');
        $this->diet_snomed_code = $pick('diet_snomed_code');
        $this->diet_snomed_term = $pick('diet_snomed_term');
        $this->diet_instruksi = $pick('diet_instruksi');

        $this->ada_edukasi = $pickBool('ada_edukasi');
        $this->edukasi_snomed_code = $pick('edukasi_snomed_code');
        $this->edukasi_snomed_term = $pick('edukasi_snomed_term');
        $this->edukasi = $pick('edukasi');

        $this->ada_rencana_tindak_lanjut = $pickBool('ada_rencana_tindak_lanjut');
        $rawJadwal = $pick('jadwal_kontrol');
        $this->jadwal_kontrol = $rawJadwal ? Carbon::parse($rawJadwal)->format('Y-m-d\TH:i') : null;
        $this->uraian_tindak_lanjut = $pick('uraian_tindak_lanjut');

        $this->ada_rujukan_faskes = $pickBool('ada_rujukan_faskes');
        $this->rujukan_jenis_faskes = $pick('rujukan_jenis_faskes');
        $this->rujukan_snomed_code = $pick('rujukan_snomed_code');
        $this->rujukan_snomed_term = $pick('rujukan_snomed_term');
        $this->rujukan_uraian = $pick('rujukan_uraian');

        $this->kondisi_saat_keluar = $pick('kondisi_saat_keluar');
        $this->cara_pulang = $pick('cara_pulang', 'Pulang ke rumah');
    }

    protected function applyDokterFieldsFromAsesmen(?AsesmenRajal $source): void
    {
        $this->pemeriksaan_fisik_dokter = $source?->pemeriksaan_fisik_dokter;
        $this->diagnosa = $this->splitSemicolonList($source?->diagnosa);
        $this->icd1 = $source?->icd1;
        $this->icd2 = $this->splitSemicolonList($source?->icd2);
        $this->diagnosa_dokter = $source?->diagnosa_dokter;
        $this->rencana_medis = $source?->rencana_medis;
        $this->tindakan_medis = $source?->tindakan_medis;
        $this->instruksi_medis = $source?->instruksi_medis;
        $this->rujuk_igd = (bool) ($source?->rujuk_igd ?? false);
        $this->rujuk_faskes = (bool) ($source?->rujuk_faskes ?? false);
    }

    protected function hydrateFormData(): void
    {
        if ($this->formLoaded || ! $this->antrian) {
            return;
        }

        $antrian = $this->antrian;
        $currentAsesmen = AsesmenRajal::where('antrian_id', (string) $antrian->id)->first();
        $this->asesmen = $currentAsesmen;

        $sudahDiisiDokter = (bool) ($currentAsesmen?->status_asesmen_dokter || $currentAsesmen?->waktu_asesmen_dokter);
        $lastAsesmen = $this->findLastDokterAsesmen();
        $lastResepHistory = $this->findLastResepHistory($lastAsesmen);

        $this->lastAsesmenId = $lastAsesmen?->id;
        $this->riwayatSumberTanggal = $lastAsesmen?->waktu_asesmen_dokter
            ? Carbon::parse($lastAsesmen->waktu_asesmen_dokter)->format('d-m-Y H:i').' WIB'
            : ($lastAsesmen?->created_at ? $lastAsesmen->created_at->format('d-m-Y H:i').' WIB' : null);
        $this->riwayatSumberDokter = $lastAsesmen?->pic_dokter ?: null;
        $this->adaRiwayatResep = $lastResepHistory['details']->isNotEmpty();
        $this->riwayatResepTanggal = $lastResepHistory['tanggal'];

        $norm = $this->resolvePatientNorm();
        $pernahBerkunjungSebelumnya = ! $sudahDiisiDokter
            && (
                $lastAsesmen !== null
                || ($norm !== '' && Kunjungan::where('norm', $norm)
                    ->when($this->kunjungan_id, fn ($q) => $q->where('id', '<', $this->kunjungan_id))
                    ->where('status', '!=', 99)
                    ->exists())
            );

        // Prioritaskan data kunjungan hari ini (hasil kolaborasi Perawat), fallback ke riwayat dokter terakhir bila kosong
        $fallbackSo = ! $sudahDiisiDokter ? $lastAsesmen : null;
        $this->populateSharedFields($currentAsesmen, $fallbackSo, $pernahBerkunjungSebelumnya);

        if ($sudahDiisiDokter) {
            $this->terisiDariRiwayat = false;
            $this->applyDokterFieldsFromAsesmen($currentAsesmen);
        } elseif ($lastAsesmen) {
            $this->terisiDariRiwayat = true;
            $this->applyDokterFieldsFromAsesmen($lastAsesmen);
            if (empty($this->diagnosa) && filled($currentAsesmen?->diagnosa)) {
                $this->diagnosa = $this->splitSemicolonList($currentAsesmen->diagnosa);
            }
            if (blank($this->icd1) && filled($currentAsesmen?->icd1)) {
                $this->icd1 = $currentAsesmen->icd1;
            }
            if (empty($this->icd2) && filled($currentAsesmen?->icd2)) {
                $this->icd2 = $this->splitSemicolonList($currentAsesmen->icd2);
            }
        } else {
            $this->terisiDariRiwayat = false;
            $this->applyDokterFieldsFromAsesmen($currentAsesmen);
        }

        if (blank($this->pemeriksaan_fisik_dokter) && filled($this->pemeriksaan_fisik_perawat)) {
            $this->pemeriksaan_fisik_dokter = $this->pemeriksaan_fisik_perawat;
        }

        $this->user_dokter = $currentAsesmen?->user_dokter ?? auth()->id();

        $resepObatHeader = ResepObat::where('kodebooking', $antrian->kodebooking)->first();
        if ($resepObatHeader) {
            $this->iterasi = (int) ($resepObatHeader->iterasi ?? 0);
            $this->catatan_resep = (string) ($resepObatHeader->catatan_resep ?? '');
        }

        $currentDetails = ResepObatDetail::where('antrian_id', (string) $antrian->id)->get();
        if ($currentDetails->isNotEmpty()) {
            $this->resepObat = $this->mapResepDetailsToForm($currentDetails);
            $this->resepTerisiDariRiwayat = false;
        } elseif (! $sudahDiisiDokter && $lastResepHistory['details']->isNotEmpty()) {
            $this->resepObat = $this->mapResepDetailsToForm($lastResepHistory['details']);
            if (! $resepObatHeader && $lastResepHistory['header']) {
                $this->catatan_resep = (string) ($lastResepHistory['header']->catatan_resep ?? '');
            }
            $this->resepTerisiDariRiwayat = true;
        } else {
            $this->resepTerisiDariRiwayat = false;
        }

        $this->formLoaded = true;
    }

    public function muatDariRiwayat(): void
    {
        $lastAsesmen = $this->findLastDokterAsesmen();
        $lastResepHistory = $this->findLastResepHistory($lastAsesmen);

        if (! $lastAsesmen && $lastResepHistory['details']->isEmpty()) {
            $this->dispatch('app-notify', type: 'warning', title: 'Riwayat Tidak Ditemukan', message: 'Pasien belum memiliki riwayat pemeriksaan dokter atau resep obat sebelumnya.');

            return;
        }

        if ($lastAsesmen) {
            $this->lastAsesmenId = $lastAsesmen->id;
            $this->riwayatSumberTanggal = $lastAsesmen->waktu_asesmen_dokter
                ? Carbon::parse($lastAsesmen->waktu_asesmen_dokter)->format('d-m-Y H:i').' WIB'
                : ($lastAsesmen->created_at ? $lastAsesmen->created_at->format('d-m-Y H:i').' WIB' : null);
            $this->riwayatSumberDokter = $lastAsesmen->pic_dokter ?: null;
            $this->populateSharedFields($lastAsesmen, $this->asesmen, true);
            $this->applyDokterFieldsFromAsesmen($lastAsesmen);
            $this->terisiDariRiwayat = true;
        }

        if ($lastResepHistory['details']->isNotEmpty()) {
            $this->resepObat = $this->mapResepDetailsToForm($lastResepHistory['details']);
            $this->catatan_resep = (string) ($lastResepHistory['header']?->catatan_resep ?? $this->catatan_resep);
            $this->adaRiwayatResep = true;
            $this->riwayatResepTanggal = $lastResepHistory['tanggal'];
            $this->resepTerisiDariRiwayat = true;
        }

        $this->resetValidation();
        $this->dispatch('init-dokter-pemeriksaan-fisik-select2');
        $this->dispatch('app-notify', type: 'info', title: 'Riwayat Dimuat', message: 'Seluruh isian pemeriksaan & resep obat telah diisi dari riwayat sebelumnya.');
    }

    public function muatResepDariRiwayat(): void
    {
        $lastAsesmen = $this->findLastDokterAsesmen();
        $lastResepHistory = $this->findLastResepHistory($lastAsesmen);

        if ($lastResepHistory['details']->isEmpty()) {
            $this->dispatch('app-notify', type: 'warning', title: 'Riwayat Obat Tidak Ditemukan', message: 'Pasien belum memiliki riwayat resep obat sebelumnya.');

            return;
        }

        $this->resepObat = $this->mapResepDetailsToForm($lastResepHistory['details']);
        $this->catatan_resep = (string) ($lastResepHistory['header']?->catatan_resep ?? $this->catatan_resep);
        $this->adaRiwayatResep = true;
        $this->riwayatResepTanggal = $lastResepHistory['tanggal'];
        $this->resepTerisiDariRiwayat = true;
        $this->resetValidation();
        $this->dispatch('app-notify', type: 'info', title: 'Resep Riwayat Disalin', message: 'Daftar obat dari riwayat sebelumnya berhasil dimuat.');
    }

    public function kosongkanIsianDokter(): void
    {
        $this->applyDokterFieldsFromAsesmen(null);
        $this->resepObat = [];
        $this->iterasi = 0;
        $this->catatan_resep = '';
        $this->terisiDariRiwayat = false;
        $this->resepTerisiDariRiwayat = false;
        $this->resetValidation();
        $this->dispatch('app-notify', type: 'info', title: 'Isian Dokter Dikosongkan', message: 'Isian pemeriksaan dokter dan resep obat telah dikosongkan.');
    }

    public function bukaModal()
    {
        $this->hydrateFormData();
        $this->showModal = true;
        $this->dispatch('init-dokter-pemeriksaan-fisik-select2');
    }

    public function tutupModal()
    {
        $this->showModal = false;
    }

    public function modalPemeriksaanDokter()
    {
        $this->dispatch('modalPemeriksaanDokter');
    }

    public function addDiagnosa(): void
    {
        $this->diagnosa[] = '';
    }

    public function removeDiagnosa(int $index): void
    {
        unset($this->diagnosa[$index]);
        $this->diagnosa = array_values($this->diagnosa);
    }

    public function cariIcd(string $target = 'primer'): void
    {
        $isPrimer = $target === 'primer';
        $queryProp = $isPrimer ? 'icd1Query' : 'icd2Query';
        $resultsProp = $isPrimer ? 'icd1Results' : 'icd2Results';
        $errorProp = $isPrimer ? 'icd1Error' : 'icd2Error';

        $this->{$errorProp} = null;
        $this->{$resultsProp} = [];

        $query = trim((string) $this->{$queryProp});
        if (mb_strlen($query) < 3) {
            $this->{$errorProp} = 'Masukkan minimal 3 huruf kode atau nama diagnosa ICD-10.';

            return;
        }

        try {
            $api = new VclaimController;
            $request = new Request(['diagnosa' => $query]);
            $res = $api->ref_diagnosa($request);

            if (($res->metadata->code ?? null) == 200) {
                $rows = [];
                foreach ($res->response->diagnosa ?? [] as $value) {
                    $rows[] = [
                        'kode' => (string) ($value->kode ?? ''),
                        'nama' => (string) ($value->nama ?? ''),
                    ];
                }
                $this->{$resultsProp} = $rows;
                if (empty($rows)) {
                    $this->{$errorProp} = 'Tidak ditemukan diagnosa ICD-10 yang sesuai.';
                }
            } else {
                $this->{$errorProp} = $res->metadata->message ?? 'Gagal mengambil referensi ICD-10.';
            }
        } catch (\Throwable $th) {
            $this->{$errorProp} = 'Gagal mencari ICD-10: '.$th->getMessage();
        }
    }

    public function pilihIcd1(string $kode, string $nama): void
    {
        $kode = trim($kode);
        $nama = trim($nama);
        $this->icd1 = ($kode !== '' && ! str_starts_with($nama, $kode)) ? "{$kode} - {$nama}" : $nama;
        $this->icd1Results = [];
        $this->icd1Query = '';
        $this->icd1Error = null;
    }

    public function hapusIcd1(): void
    {
        $this->icd1 = null;
    }

    public function pilihIcd2(string $kode, string $nama): void
    {
        $kode = trim($kode);
        $nama = trim($nama);
        $formatted = ($kode !== '' && ! str_starts_with($nama, $kode)) ? "{$kode} - {$nama}" : $nama;
        if ($formatted !== '' && ! in_array($formatted, $this->icd2, true)) {
            $this->icd2[] = $formatted;
        }
        $this->icd2Results = [];
        $this->icd2Query = '';
        $this->icd2Error = null;
    }

    public function removeIcd2(int $index): void
    {
        unset($this->icd2[$index]);
        $this->icd2 = array_values($this->icd2);
    }

    public function addObat(): void
    {
        $this->resepObat[] = [
            'obat' => '',
            'jumlahobat' => '',
            'frekuensiobat' => '',
            'waktuobat' => '',
            'keterangan' => '',
            'is_racikan' => false,
            'kelompok_racikan' => '',
            'nama_racikan' => '',
            'bentuk_racikan' => 'Puyer',
            'jumlah_racikan' => '',
        ];
    }

    public function removeObat(int $index): void
    {
        unset($this->resepObat[$index]);
        $this->resepObat = array_values($this->resepObat);
    }

    public function tambahPemeriksaanFisik(): void
    {
        $this->pemeriksaanFisikItems[] = [
            'id' => uniqid('pf_'),
            'bagian' => '',
            'keterangan' => '',
        ];
        $this->dispatch('init-dokter-pemeriksaan-fisik-select2');
    }

    public function hapusPemeriksaanFisik(int $index): void
    {
        if (isset($this->pemeriksaanFisikItems[$index])) {
            unset($this->pemeriksaanFisikItems[$index]);
            $this->pemeriksaanFisikItems = array_values($this->pemeriksaanFisikItems);
        }
        $this->dispatch('init-dokter-pemeriksaan-fisik-select2');
    }

    protected function snomedTargetConfig(string $target): array
    {
        return match ($target) {
            'penyerta' => [
                'code' => 'keluhan_penyerta_snomed_code',
                'term' => 'keluhan_penyerta_snomed_term',
                'query' => 'snomedPenyertaQuery',
                'results' => 'snomedPenyertaResults',
                'error' => 'snomedPenyertaError',
                'semantic_tag' => null,
            ],
            'riwayat_penyakit' => [
                'code' => 'riwayat_penyakit_snomed_code',
                'term' => 'riwayat_penyakit_snomed_term',
                'query' => 'snomedRiwayatQuery',
                'results' => 'snomedRiwayatResults',
                'error' => 'snomedRiwayatError',
                'semantic_tag' => ['disorder', 'finding', 'situation'],
            ],
            'riwayat_keluarga' => [
                'code' => 'riwayat_penyakit_keluarga_snomed_code',
                'term' => 'riwayat_penyakit_keluarga_snomed_term',
                'query' => 'snomedKeluargaQuery',
                'results' => 'snomedKeluargaResults',
                'error' => 'snomedKeluargaError',
                'semantic_tag' => ['disorder', 'situation', 'finding'],
            ],
            'status_psikologi' => [
                'code' => 'status_psikologi_snomed_code',
                'term' => 'status_psikologi_snomed_term',
                'query' => 'snomedPsikologisQuery',
                'results' => 'snomedPsikologisResults',
                'error' => 'snomedPsikologisError',
                'semantic_tag' => ['finding'],
            ],
            'diet' => [
                'code' => 'diet_snomed_code',
                'term' => 'diet_snomed_term',
                'query' => 'snomedDietQuery',
                'results' => 'snomedDietResults',
                'error' => 'snomedDietError',
                'semantic_tag' => ['finding', 'procedure'],
            ],
            'edukasi' => [
                'code' => 'edukasi_snomed_code',
                'term' => 'edukasi_snomed_term',
                'query' => 'snomedEdukasiQuery',
                'results' => 'snomedEdukasiResults',
                'error' => 'snomedEdukasiError',
                'semantic_tag' => ['procedure'],
            ],
            'rujukan' => [
                'code' => 'rujukan_snomed_code',
                'term' => 'rujukan_snomed_term',
                'query' => 'snomedRujukanQuery',
                'results' => 'snomedRujukanResults',
                'error' => 'snomedRujukanError',
                'semantic_tag' => ['procedure'],
            ],
            default => [
                'code' => 'keluhan_utama_snomed_code',
                'term' => 'keluhan_utama_snomed_term',
                'query' => 'snomedQuery',
                'results' => 'snomedResults',
                'error' => 'snomedError',
                'semantic_tag' => null,
            ],
        };
    }

    public function updated(string $property, mixed $value): void
    {
        $snomedMap = [
            'snomedQuery' => 'utama',
            'snomedPenyertaQuery' => 'penyerta',
            'snomedRiwayatQuery' => 'riwayat_penyakit',
            'snomedKeluargaQuery' => 'riwayat_keluarga',
            'snomedPsikologisQuery' => 'status_psikologi',
            'snomedDietQuery' => 'diet',
            'snomedEdukasiQuery' => 'edukasi',
            'snomedRujukanQuery' => 'rujukan',
        ];

        if (isset($snomedMap[$property])) {
            $target = $snomedMap[$property];
            $cfg = $this->snomedTargetConfig($target);
            if (mb_strlen(trim((string) $value)) >= 3) {
                $this->cariSnomed($target);
            } else {
                $this->{$cfg['results']} = [];
                $this->{$cfg['error']} = null;
            }

            return;
        }

        if ($property === 'icd1Query') {
            if (mb_strlen(trim((string) $value)) >= 3) {
                $this->cariIcd('primer');
            } else {
                $this->icd1Results = [];
                $this->icd1Error = null;
            }

            return;
        }

        if ($property === 'icd2Query') {
            if (mb_strlen(trim((string) $value)) >= 3) {
                $this->cariIcd('sekunder');
            } else {
                $this->icd2Results = [];
                $this->icd2Error = null;
            }

            return;
        }

        if ($property === 'kfaPengobatanQuery') {
            if (mb_strlen(trim((string) $value)) >= 3) {
                $this->cariKfaPengobatan();
            } else {
                $this->kfaPengobatanResults = [];
                $this->kfaPengobatanError = null;
            }

            return;
        }

        if (str_starts_with($property, 'alergiQuery.')) {
            $kategori = substr($property, strlen('alergiQuery.'));
            if (array_key_exists($kategori, $this->alergiQuery)) {
                if (mb_strlen(trim((string) $value)) >= 3) {
                    $this->cariSnomedAlergi($kategori);
                } else {
                    $this->alergiResults[$kategori] = [];
                    $this->alergiError[$kategori] = null;
                }
            }
        }
    }

    public function cariSnomed(string $target = 'utama'): void
    {
        $cfg = $this->snomedTargetConfig($target);

        $this->{$cfg['error']} = null;
        $this->{$cfg['results']} = [];

        $query = trim((string) $this->{$cfg['query']});
        if (mb_strlen($query) < 3) {
            $this->{$cfg['error']} = 'Masukkan minimal 3 huruf untuk mencari SNOMED CT.';

            return;
        }

        try {
            $domain = ($cfg['semantic_tag'] ?? null) === ['procedure'] ? 'procedure' : 'all';
            $service = app(TerminologiService::class);
            $res = $service->search('snomed', [
                'q' => $query,
                'source' => 'all',
                'domain' => $domain,
                'count' => 25,
                'offset' => 0,
            ]);

            if (! ($res['ok'] ?? false)) {
                $this->{$cfg['error']} = $res['message'] ?? 'Gagal mengambil data SNOMED CT.';

                return;
            }

            $items = $service->extractItems($res['data']);
            $this->{$cfg['results']} = array_values(array_map(static function (array $row): array {
                return [
                    'concept_id' => (string) ($row['code'] ?? $row['concept_id'] ?? ''),
                    'code' => (string) ($row['code'] ?? $row['concept_id'] ?? ''),
                    'term' => (string) ($row['display'] ?? $row['term'] ?? $row['fsn'] ?? ''),
                    'term_id' => (string) ($row['display_id'] ?? $row['term_id'] ?? ''),
                    'semantic_tag' => (string) ($row['semantic_tag'] ?? $row['domain'] ?? '-'),
                ];
            }, $items));

            if (empty($this->{$cfg['results']})) {
                $this->{$cfg['error']} = 'Tidak ditemukan konsep SNOMED CT yang sesuai.';
            }
        } catch (\Throwable $e) {
            $this->{$cfg['error']} = 'Gagal mencari SNOMED CT: '.$e->getMessage();
        }
    }

    public function pilihSnomed(string $code, string $term, string $termId = '', string $target = 'utama'): void
    {
        $cfg = $this->snomedTargetConfig($target);
        $selectedTerm = trim($termId) !== '' ? trim($termId) : trim($term);

        if ($target === 'penyerta') {
            $exists = collect($this->keluhan_penyerta_snomed_items)
                ->contains(fn ($item) => (string) ($item['code'] ?? '') === $code);

            if (! $exists) {
                $this->keluhan_penyerta_snomed_items[] = [
                    'code' => $code,
                    'term' => $selectedTerm !== '' ? $selectedTerm : $code,
                ];
            }

            $this->syncKeluhanPenyertaSnomedFields();
            $this->{$cfg['error']} = null;
            $this->resetValidation([$cfg['code'], $cfg['term'], 'keluhan_penyerta_snomed_items']);

            return;
        }

        $this->{$cfg['code']} = $code;
        $this->{$cfg['term']} = $selectedTerm;

        if ($target === 'utama' && blank($this->keluhan_utama)) {
            $this->keluhan_utama = $selectedTerm;
        }

        $this->{$cfg['results']} = [];
        $this->{$cfg['query']} = '';
        $this->{$cfg['error']} = null;
        $this->resetValidation([$cfg['code'], $cfg['term']]);
    }

    public function hapusSnomed(string $target = 'utama', ?string $code = null): void
    {
        if ($target === 'penyerta') {
            if ($code !== null && $code !== '') {
                $this->keluhan_penyerta_snomed_items = collect($this->keluhan_penyerta_snomed_items)
                    ->reject(fn ($item) => (string) ($item['code'] ?? '') === $code)
                    ->values()
                    ->all();
            } else {
                $this->keluhan_penyerta_snomed_items = [];
            }

            $this->syncKeluhanPenyertaSnomedFields();

            return;
        }

        $cfg = $this->snomedTargetConfig($target);
        $this->{$cfg['code']} = null;
        $this->{$cfg['term']} = null;
    }

    public function tutupHasilSnomed(string $target = 'penyerta'): void
    {
        $cfg = $this->snomedTargetConfig($target);
        $this->{$cfg['results']} = [];
        $this->{$cfg['query']} = '';
        $this->{$cfg['error']} = null;
    }

    protected function syncKeluhanPenyertaSnomedFields(): void
    {
        $items = collect($this->keluhan_penyerta_snomed_items)
            ->map(fn ($item) => [
                'code' => trim((string) ($item['code'] ?? '')),
                'term' => trim((string) ($item['term'] ?? '')),
            ])
            ->filter(fn ($item) => $item['code'] !== '')
            ->unique('code')
            ->values()
            ->all();

        $this->keluhan_penyerta_snomed_items = $items;

        if (empty($items)) {
            $this->keluhan_penyerta_snomed_code = null;
            $this->keluhan_penyerta_snomed_term = null;

            return;
        }

        $this->keluhan_penyerta_snomed_code = $items[0]['code'];
        $this->keluhan_penyerta_snomed_term = collect($items)
            ->map(fn ($item) => $item['term'] !== '' ? $item['term'] : $item['code'])
            ->implode(', ');
    }

    protected function searchKfaProducts(string $query): array
    {
        $service = app(TerminologiService::class);
        $res = $service->search('kfa', [
            'q' => $query,
            'source' => 'all',
            'product_type' => 'farmasi',
            'page' => 1,
            'size' => 20,
        ]);

        if (! ($res['ok'] ?? false)) {
            throw new \RuntimeException($res['message'] ?? 'Gagal mengambil data produk KFA.');
        }

        $results = $service->extractItems($res['data']);

        return array_values(array_map(function ($row) {
            $row = is_array($row) ? $row : (array) $row;
            $subParts = array_filter([
                $row['active_ingredients'] ?? $row['nama_dagang'] ?? null,
                $row['dosage_form_name'] ?? null,
                $row['manufacturer'] ?? null,
            ]);

            return [
                'code' => (string) ($row['kfa_code'] ?? $row['code'] ?? $row['kode_kfa'] ?? ''),
                'term' => (string) ($row['name'] ?? $row['display_name'] ?? $row['display'] ?? ''),
                'term_id' => implode(' • ', $subParts),
                'tag' => (string) ($row['product_type'] ?? $row['golongan_obat'] ?? 'KFA'),
            ];
        }, $results));
    }

    public function cariKfaPengobatan(): void
    {
        $this->kfaPengobatanError = null;
        $this->kfaPengobatanResults = [];

        $query = trim($this->kfaPengobatanQuery);
        if (mb_strlen($query) < 3) {
            $this->kfaPengobatanError = 'Masukkan minimal 3 huruf nama obat untuk mencari kode KFA.';

            return;
        }

        try {
            $this->kfaPengobatanResults = $this->searchKfaProducts($query);

            if (empty($this->kfaPengobatanResults)) {
                $this->kfaPengobatanError = 'Tidak ditemukan produk obat KFA yang sesuai.';
            }
        } catch (\Throwable $e) {
            $this->kfaPengobatanError = 'Gagal mencari produk KFA: '.$e->getMessage();
        }
    }

    public function pilihKfaPengobatan(string $code, string $name): void
    {
        $this->riwayat_pengobatan_kfa_code = $code;
        $this->riwayat_pengobatan_kfa_name = $name;
        $this->kfaPengobatanResults = [];
        $this->kfaPengobatanQuery = '';
        $this->kfaPengobatanError = null;
        $this->resetValidation(['riwayat_pengobatan_kfa_code', 'riwayat_pengobatan_kfa_name']);
    }

    public function hapusKfaPengobatan(): void
    {
        $this->riwayat_pengobatan_kfa_code = null;
        $this->riwayat_pengobatan_kfa_name = null;
    }

    public function cariSnomedAlergi(string $kategori): void
    {
        if (! array_key_exists($kategori, $this->alergiQuery)) {
            return;
        }

        $isObat = $kategori === 'obat';
        $this->alergiError[$kategori] = null;
        $this->alergiResults[$kategori] = [];

        $query = trim((string) ($this->alergiQuery[$kategori] ?? ''));
        if (mb_strlen($query) < 3) {
            $this->alergiError[$kategori] = $isObat
                ? 'Masukkan minimal 3 huruf nama obat untuk mencari kode KFA.'
                : 'Masukkan minimal 3 huruf kata kunci alergen untuk mencari SNOMED CT.';

            return;
        }

        try {
            if ($isObat) {
                $this->alergiResults[$kategori] = $this->searchKfaProducts($query);
            } else {
                $service = app(TerminologiService::class);
                $res = $service->search('snomed', [
                    'q' => $query,
                    'source' => 'all',
                    'domain' => 'all',
                    'count' => 25,
                    'offset' => 0,
                ]);

                if (! ($res['ok'] ?? false)) {
                    $this->alergiError[$kategori] = $res['message'] ?? 'Gagal mengambil data SNOMED CT.';

                    return;
                }

                $results = $service->extractItems($res['data']);
                $this->alergiResults[$kategori] = array_values(array_map(function ($row) {
                    $row = is_array($row) ? $row : (array) $row;

                    return [
                        'code' => (string) ($row['code'] ?? $row['concept_id'] ?? ''),
                        'term' => (string) ($row['display'] ?? $row['term'] ?? $row['fsn'] ?? ''),
                        'term_id' => (string) ($row['display_id'] ?? $row['term_id'] ?? ''),
                        'tag' => (string) ($row['semantic_tag'] ?? $row['domain'] ?? '-'),
                    ];
                }, $results));
            }

            if (empty($this->alergiResults[$kategori])) {
                $this->alergiError[$kategori] = $isObat
                    ? 'Tidak ditemukan produk obat KFA yang sesuai.'
                    : 'Tidak ditemukan konsep alergen SNOMED CT yang sesuai.';
            }
        } catch (\Throwable $e) {
            $this->alergiError[$kategori] = ($isObat ? 'Gagal mencari produk KFA: ' : 'Gagal mencari SNOMED CT: ').$e->getMessage();
        }
    }

    public function pilihSnomedAlergi(string $kategori, string $code, string $term, string $termId = ''): void
    {
        if (! array_key_exists($kategori, $this->alergiQuery)) {
            return;
        }

        $selectedTerm = ($kategori !== 'obat' && trim($termId) !== '') ? trim($termId) : trim($term);

        $this->{"alergi_{$kategori}_snomed_code"} = $code;
        $this->{"alergi_{$kategori}_snomed_term"} = $selectedTerm;
        $this->alergiResults[$kategori] = [];
        $this->alergiQuery[$kategori] = '';
        $this->alergiError[$kategori] = null;
        $this->resetValidation(["alergi_{$kategori}_snomed_code", "alergi_{$kategori}_snomed_term"]);
    }

    public function hapusSnomedAlergi(string $kategori): void
    {
        if (! array_key_exists($kategori, $this->alergiQuery)) {
            return;
        }

        $this->{"alergi_{$kategori}_snomed_code"} = null;
        $this->{"alergi_{$kategori}_snomed_term"} = null;
    }
}
