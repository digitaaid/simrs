<?php

namespace App\Livewire\Perawat;

use App\Http\Controllers\VclaimController;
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
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalPerawatRajal extends Component
{
    public const BAGIAN_PEMERIKSAAN_FISIK = [
        'Kepala',
        'Mata',
        'Telinga',
        'Hidung',
        'Rambut',
        'Bibir',
        'Gigi Geligi',
        'Lidah',
        'Langit-langit',
        'Leher',
        'Tenggorokan',
        'Tonsil',
        'Dada',
        'Payudara',
        'Punggung',
        'Perut',
        'Genital',
        'Anus / Dubur',
        'Lengan Atas',
        'Lengan Bawah',
        'Jari Tangan',
        'Kuku Tangan',
        'Persendian Tangan',
        'Tungkai Atas',
        'Tungkai Bawah',
        'Jari Kaki',
        'Kuku Kaki',
        'Persendian Kaki',
    ];

    public $antrian;

    public $asesmen;

    public $kodebooking;

    public $antrian_id;

    public $kodekunjungan;

    public $kunjungan_id;

    public $showModal = false;

    public bool $formLoaded = false;

    public bool $terisiDariRiwayat = false;

    public ?string $riwayatSumberTanggal = null;

    public ?string $riwayatSumberPerawat = null;

    public ?int $lastAsesmenId = null;

    public $sumber_data;

    public $pernah_berobat;

    public $keluhan_utama;

    public $keluhan_utama_snomed_code;

    public $keluhan_utama_snomed_term;

    public $keluhan_penyerta_snomed_code;

    public $keluhan_penyerta_snomed_term;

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

    public $pemeriksaan_lab;

    public $pemeriksaan_rad;

    public $pemeriksaan_penunjang;

    public $rasional_klinis;

    public $prognosis_snomed_code;

    public $prognosis_snomed_term;

    public $prognosis;

    public $rencana_keperawatan;

    public $tujuan_perawatan_deskripsi;

    public $tindakan_keperawatan;

    public $instruksi_keperawatan;

    public $evaluasi_keperawatan;

    public array $keluhan_penyerta_snomed_items = [];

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

    public $user_perawat;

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

    public int $iterasi = 0;

    public string $catatan_resep = '';

    public array $resepObat = [];

    public int $resepCount = 0;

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

    public ?string $kondisi_saat_keluar = null;

    public string $cara_pulang = 'Pulang ke rumah';

    public function render()
    {
        $perawats = User::orderBy('name')->pluck('name', 'id');
        $diagnosas = Cache::remember('modal_dokter_rajal:diagnosas', 300, fn () => DataDiagnosa::pluck('nama'));
        $obats = Cache::remember(
            'modal_dokter_rajal:obats',
            300,
            fn () => Obat::where('status', 1)->orderBy('nama')->get(['id', 'nama', 'satuan', 'kode_kfa', 'harga_jual'])
        );
        $frekuensiObats = Cache::remember('modal_dokter_rajal:frekuensi_obats', 300, fn () => FrekuensiObat::pluck('nama'));
        $waktuObats = Cache::remember('modal_dokter_rajal:waktu_obats', 300, fn () => WaktuObat::pluck('nama'));

        return view('livewire.perawat.modal-perawat-rajal', compact('perawats', 'diagnosas', 'obats', 'frekuensiObats', 'waktuObats'));
    }

    public function simpanAsesmen()
    {
        try {
            $this->pemeriksaanFisikItems = collect($this->pemeriksaanFisikItems)
                ->filter(fn ($item) => trim((string) ($item['bagian'] ?? '')) !== '' || trim((string) ($item['keterangan'] ?? '')) !== '')
                ->values()
                ->all();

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
                // isi asesmen (sementara semua tidak diwajibkan)
                'sumber_data' => 'nullable',
                'pernah_berobat' => 'nullable',
                'keluhan_utama' => 'required|string',
                'keluhan_utama_snomed_code' => 'nullable',
                'denyut_jantung' => 'required|numeric|gt:0',
                'pernapasan' => 'required|numeric|gt:0',
                'spo2' => 'nullable|numeric|min:0|max:100',
                'sistole' => 'required|numeric|gt:0',
                'distole' => 'required|numeric|gt:0',
                'suhu' => 'required|numeric|gt:0',
                'berat_badan' => 'required|numeric|gt:0',
                'tinggi_badan' => 'required|numeric|gt:0',
                'bsa' => 'nullable',
                'tingkat_kesadaran' => 'nullable',
                'skala_nyeri' => 'nullable|integer|min:0|max:10',
                'keluhan_nyeri' => 'nullable|string',
                'pemeriksaan_lab' => 'nullable|string',
                'pemeriksaan_rad' => 'nullable|string',
                'pemeriksaan_penunjang' => 'nullable|string',
                'pemeriksaanFisikItems' => 'nullable|array',
                'pemeriksaanFisikItems.*.bagian' => 'nullable|string',
                'pemeriksaanFisikItems.*.keterangan' => 'nullable|string',
                'rasional_klinis' => 'nullable|string',
                'prognosis_snomed_code' => 'nullable|in:170968001,65872000,170970005,67334001,170969009',
                'prognosis' => 'nullable|string',
                'tujuan_perawatan_status' => 'nullable|in:planned,active,achieved',
                'tujuan_perawatan_deskripsi' => 'nullable|string',
                'rencana_keperawatan' => 'nullable|string',
                'instruksi_keperawatan' => 'nullable|string',
                'kondisi_saat_keluar' => 'nullable|string',
                'cara_pulang' => 'nullable|string',
                'resepObat.*.obat' => 'nullable',
                'resepObat.*.jumlahobat' => 'nullable|numeric|min:1',
            ];

            $messages = [
                'keluhan_utama.required' => 'Keluhan Utama wajib diisi.',
                'sistole.required' => 'TD Sistolik wajib diisi.',
                'sistole.numeric' => 'TD Sistolik harus berupa angka.',
                'sistole.gt' => 'TD Sistolik harus lebih besar dari 0.',
                'distole.required' => 'TD Diastolik wajib diisi.',
                'distole.numeric' => 'TD Diastolik harus berupa angka.',
                'distole.gt' => 'TD Diastolik harus lebih besar dari 0.',
                'suhu.required' => 'Suhu Tubuh wajib diisi.',
                'suhu.numeric' => 'Suhu Tubuh harus berupa angka.',
                'suhu.gt' => 'Suhu Tubuh harus lebih besar dari 0.',
                'denyut_jantung.required' => 'Denyut Jantung wajib diisi.',
                'denyut_jantung.numeric' => 'Denyut Jantung harus berupa angka.',
                'denyut_jantung.gt' => 'Denyut Jantung harus lebih besar dari 0.',
                'pernapasan.required' => 'Pernapasan wajib diisi.',
                'pernapasan.numeric' => 'Pernapasan harus berupa angka.',
                'pernapasan.gt' => 'Pernapasan harus lebih besar dari 0.',
                'tinggi_badan.required' => 'Tinggi Badan wajib diisi.',
                'tinggi_badan.numeric' => 'Tinggi Badan harus berupa angka.',
                'tinggi_badan.gt' => 'Tinggi Badan harus lebih besar dari 0.',
                'berat_badan.required' => 'Berat Badan wajib diisi.',
                'berat_badan.numeric' => 'Berat Badan harus berupa angka.',
                'berat_badan.gt' => 'Berat Badan harus lebih besar dari 0.',
            ];

            $alergiLabels = [
                'makanan' => 'Alergi Makanan',
                'obat' => 'Alergi Obat',
                'lingkungan' => 'Alergi Lingkungan',
            ];

            foreach ($alergiLabels as $kategori => $label) {
                if ($this->{"alergi_{$kategori}"}) {
                    $rules["alergi_{$kategori}_snomed_code"] = 'nullable';
                    $rules["alergi_{$kategori}_keparahan"] = 'nullable|in:low,high,unable-to-assess';
                    $messages["alergi_{$kategori}_keparahan.in"] = "Tingkat keparahan untuk {$label} tidak valid.";
                }
            }

            if ($this->ada_riwayat_pengobatan) {
                $rules['riwayat_pengobatan_status'] = 'nullable|in:active,completed,stopped';
                $rules['riwayat_pengobatan_kfa_code'] = 'nullable';
                $messages['riwayat_pengobatan_status.in'] = 'Status Konsumsi Riwayat Pengobatan tidak valid.';
            }

            if ($this->ada_riwayat_penyakit) {
                $rules['riwayat_penyakit_jenis'] = 'nullable|in:sekarang,terdahulu';
                $rules['riwayat_penyakit_snomed_code'] = 'nullable';

                if ($this->riwayat_penyakit_jenis === 'sekarang') {
                    $rules['riwayat_penyakit_mulai'] = 'nullable|date';
                } else {
                    $rules['riwayat_penyakit_usia'] = 'nullable|integer|min:0|max:150';
                }
            }

            if ($this->ada_riwayat_penyakit_keluarga) {
                $rules['riwayat_penyakit_keluarga_hubungan'] = 'nullable|in:Ibu,Ayah,Saudara Kandung,Kakek / Nenek,Anggota Keluarga Lain';
                $rules['riwayat_penyakit_keluarga_snomed_code'] = 'nullable';
                $messages['riwayat_penyakit_keluarga_hubungan.in'] = 'Hubungan Keluarga tidak valid.';
            }

            if ($this->ada_status_psikologis) {
                $rules['status_psikologi_snomed_code'] = 'nullable';
            }

            if ($this->ada_diet) {
                $rules['diet_snomed_code'] = 'nullable';
                $rules['diet_instruksi'] = 'nullable|string';
            }

            if ($this->ada_edukasi) {
                $rules['edukasi_snomed_code'] = 'nullable';
            }

            if ($this->ada_rencana_tindak_lanjut) {
                $rules['jadwal_kontrol'] = 'nullable|date';
                $rules['uraian_tindak_lanjut'] = 'nullable|string';
            }

            if ($this->ada_rujukan_faskes) {
                $rules['rujukan_jenis_faskes'] = 'nullable|string';
                $rules['rujukan_snomed_code'] = 'nullable';
            }

            $this->validate($rules, $messages);
            $this->calculateBsa();
            $this->syncKeluhanPenyertaSnomedFields();
        } catch (ValidationException $e) {
            $this->setErrorBag($e->validator->errors());
            $firstError = collect($e->validator->errors()->all())->first() ?? 'Periksa kembali isian yang wajib diisi.';
            flash('Gagal menyimpan asesmen keperawatan: '.$firstError, 'danger');
            $this->dispatch('app-notify', type: 'error', title: 'Validasi Gagal', message: $firstError);

            return;
        }

        try {
            $kunjungan = Kunjungan::find($this->kunjungan_id);
            if (! $kunjungan) {
                throw new \RuntimeException('Data kunjungan pasien tidak ditemukan.');
            }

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
            $this->pemeriksaan_fisik_perawat = ! empty($normalizedFisikItems)
                ? collect($normalizedFisikItems)
                    ->map(fn ($item) => "{$item['bagian']}: {$item['keterangan']}")
                    ->implode("\n")
                : null;

            $diagnosaList = collect($this->diagnosa)
                ->map(fn ($v) => trim((string) $v))
                ->filter(fn ($v) => $v !== '')
                ->values()
                ->all();
            $icd2List = collect($this->icd2)
                ->map(fn ($v) => trim((string) $v))
                ->filter(fn ($v) => $v !== '')
                ->values()
                ->all();
            $this->diagnosa = $diagnosaList;
            $this->icd2 = $icd2List;

            $asesmen = AsesmenRajal::updateOrCreate([
                'kodebooking' => $this->kodebooking,
                'antrian_id' => $this->antrian_id,
                'kodekunjungan' => $this->kodekunjungan,
                'kunjungan_id' => $this->kunjungan_id,
            ], [
                'sumber_data' => $this->sumber_data,
                'pernah_berobat' => $this->pernah_berobat,
                'keluhan_utama' => $this->keluhan_utama,
                'keluhan_utama_snomed_code' => $this->keluhan_utama_snomed_code,
                'keluhan_utama_snomed_term' => $this->keluhan_utama_snomed_term,
                'keluhan_penyerta_snomed_code' => $this->keluhan_penyerta_snomed_code,
                'keluhan_penyerta_snomed_term' => $this->keluhan_penyerta_snomed_term,
                'keluhan_penyerta_snomed_items' => ! empty($this->keluhan_penyerta_snomed_items) ? array_values($this->keluhan_penyerta_snomed_items) : null,
                'ada_riwayat_pengobatan' => $this->ada_riwayat_pengobatan,
                'riwayat_pengobatan_status' => $this->ada_riwayat_pengobatan ? $this->riwayat_pengobatan_status : null,
                'riwayat_pengobatan_kfa_code' => $this->ada_riwayat_pengobatan ? $this->riwayat_pengobatan_kfa_code : null,
                'riwayat_pengobatan_kfa_name' => $this->ada_riwayat_pengobatan ? $this->riwayat_pengobatan_kfa_name : null,
                'riwayat_pengobatan' => $this->ada_riwayat_pengobatan ? $this->riwayat_pengobatan : null,
                'ada_riwayat_penyakit' => $this->ada_riwayat_penyakit,
                'riwayat_penyakit_jenis' => $this->ada_riwayat_penyakit ? $this->riwayat_penyakit_jenis : null,
                'riwayat_penyakit_snomed_code' => $this->ada_riwayat_penyakit ? $this->riwayat_penyakit_snomed_code : null,
                'riwayat_penyakit_snomed_term' => $this->ada_riwayat_penyakit ? $this->riwayat_penyakit_snomed_term : null,
                'riwayat_penyakit_mulai' => $this->ada_riwayat_penyakit && $this->riwayat_penyakit_jenis === 'sekarang'
                    ? $this->riwayat_penyakit_mulai
                    : null,
                'riwayat_penyakit_usia' => $this->ada_riwayat_penyakit && $this->riwayat_penyakit_jenis === 'terdahulu'
                    ? $this->riwayat_penyakit_usia
                    : null,
                'riwayat_penyakit' => $this->ada_riwayat_penyakit ? $this->riwayat_penyakit : null,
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
                'riwayat_perjalanan_penyakit' => filled($this->riwayat_perjalanan_penyakit) ? trim((string) $this->riwayat_perjalanan_penyakit) : null,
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
                ...($this->buildMergedFisikDokterPayload()),
                'pemeriksaan_lab' => filled($this->pemeriksaan_lab) ? trim((string) $this->pemeriksaan_lab) : null,
                'pemeriksaan_rad' => filled($this->pemeriksaan_rad) ? trim((string) $this->pemeriksaan_rad) : null,
                'pemeriksaan_penunjang' => filled($this->pemeriksaan_penunjang) ? trim((string) $this->pemeriksaan_penunjang) : null,
                'ada_status_psikologis' => $this->ada_status_psikologis,
                'status_psikologi_snomed_code' => $this->ada_status_psikologis ? $this->status_psikologi_snomed_code : null,
                'status_psikologi_snomed_term' => $this->ada_status_psikologis ? $this->status_psikologi_snomed_term : null,
                'status_psikologi' => $this->ada_status_psikologis ? $this->status_psikologi : null,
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
                'diagnosa' => ! empty($diagnosaList) ? implode(';', $diagnosaList) : null,
                'icd1' => filled($this->icd1) ? trim((string) $this->icd1) : null,
                'icd2' => ! empty($icd2List) ? implode(';', $icd2List) : null,
                'diagnosa_dokter' => filled($this->diagnosa_dokter) ? trim((string) $this->diagnosa_dokter) : null,
                'rencana_keperawatan' => $this->rencana_keperawatan,
                'tujuan_perawatan_status' => $this->tujuan_perawatan_status ?: 'planned',
                'tujuan_perawatan_deskripsi' => $this->tujuan_perawatan_deskripsi,
                'tindakan_keperawatan' => $this->instruksi_keperawatan,
                'instruksi_keperawatan' => $this->instruksi_keperawatan,
                'evaluasi_keperawatan' => $this->evaluasi_keperawatan,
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
                'kondisi_saat_keluar' => $this->kondisi_saat_keluar,
                'cara_pulang' => $this->cara_pulang,
                // data asesmen
                'counter' => $kunjungan->counter,
                'norm' => $kunjungan->norm,
                'nama' => $kunjungan->nama,
                'tgl_lahir' => $kunjungan->tgl_lahir,
                'gender' => $kunjungan->gender,
                // asesmen perawat (pertahankan perawat asli bila diedit oleh auditor Rekam Medis / Casemix)
                ...($this->buildPerawatAuditPayload($kunjungan)),
            ]);
            if (! empty($diagnosaList)) {
                foreach ($diagnosaList as $diag) {
                    DataDiagnosa::updateOrCreate(['nama' => $diag]);
                }
                Cache::forget('modal_dokter_rajal:diagnosas');
            }

            if (! auth()->user()?->getRoleNames()->contains('Rekam Medis') && count($this->resepObat)) {
                $this->simpanResepObat($kunjungan);
            }

            $this->asesmen = $asesmen;
            $this->terisiDariRiwayat = false;
            $this->showModal = false;
            $pesan = 'Asesmen keperawatan berhasil disimpan.';
            flash($pesan, 'success');
            $this->dispatch('app-notify', type: 'success', title: 'Berhasil', message: $pesan);
            $this->dispatch('refreshPage');
            $this->dispatch('modalPemeriksaanPerawat');
        } catch (\Throwable $th) {
            $pesan = 'Gagal menyimpan asesmen keperawatan: '.$th->getMessage();
            flash($pesan, 'danger');
            $this->dispatch('app-notify', type: 'error', title: 'Gagal Menyimpan', message: $pesan);
        }
    }

    protected function buildMergedFisikDokterPayload(): array
    {
        $existingAsesmen = AsesmenRajal::where('kodebooking', $this->kodebooking)
            ->where('kunjungan_id', $this->kunjungan_id)
            ->first();

        if (blank($existingAsesmen?->pemeriksaan_fisik_dokter)) {
            return [
                'pemeriksaan_fisik_dokter' => $this->pemeriksaan_fisik_perawat,
            ];
        }

        return [];
    }

    protected function buildPerawatAuditPayload(Kunjungan $kunjungan): array
    {
        $existingAsesmen = AsesmenRajal::where('kodebooking', $this->kodebooking)
            ->where('kunjungan_id', $this->kunjungan_id)
            ->first();
        $currentUser = auth()->user();

        if (AsesmenRajal::isAuditorEdit($currentUser, $existingAsesmen, 'perawat')) {
            Antrian::where('kodebooking', $this->kodebooking)->update(['user5' => $currentUser?->id]);
            activity('Audit Asesmen Perawat Rajal')->log(($currentUser?->name ?? 'Auditor').' mengaudit asesmen keperawatan pada kunjungan '.$this->kodebooking);

            return [
                'waktu_asesmen_perawat' => $existingAsesmen?->waktu_asesmen_perawat,
                'status_asesmen_perawat' => $existingAsesmen?->status_asesmen_perawat ?? '1',
                'user_perawat' => $existingAsesmen?->user_perawat ?? $this->user_perawat,
                'pic_perawat' => $existingAsesmen?->pic_perawat ?: User::find($this->user_perawat)?->name,
                'auditor_user_id' => $currentUser?->id,
                'auditor_name' => $currentUser?->name,
                'audited_at' => now(),
                'audit_history' => AsesmenRajal::buildNextAuditHistory($existingAsesmen, $currentUser, 'perawat', ['asesmen_perawat']),
            ];
        }

        $antrian = Antrian::where('kodebooking', $this->kodebooking)->first();
        if ($antrian && (int) $antrian->taskid !== 99) {
            $antrian->user2 = $this->user_perawat ?: $currentUser?->id;
            $antrian->save();
        }

        return [
            'waktu_asesmen_perawat' => now(),
            'status_asesmen_perawat' => '1',
            'user_perawat' => $this->user_perawat,
            'pic_perawat' => User::find($this->user_perawat)?->name,
        ];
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
        $this->user_perawat = auth()->id();
        $this->hydrateFormData();
    }

    protected function resolvePatientNorm(): string
    {
        return trim((string) ($this->antrian?->norm ?: $this->antrian?->kunjungan?->norm ?: ''));
    }

    protected function findLastPerawatAsesmen(): ?AsesmenRajal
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
                $query->where('status_asesmen_perawat', '1')
                    ->orWhereNotNull('waktu_asesmen_perawat')
                    ->orWhereNotNull('keluhan_utama');
            })
            ->orderByDesc('id')
            ->first();
    }

    protected function populateFieldsFromAsesmen(?AsesmenRajal $sourceAsesmen, bool $pernahBerkunjungSebelumnya = false, bool $isCurrentPerawatAsesmen = false): void
    {
        $this->sumber_data = $sourceAsesmen?->sumber_data ?: 'Pasien Sendiri / Autoanamase';
        $this->pernah_berobat = ($isCurrentPerawatAsesmen && filled($sourceAsesmen?->pernah_berobat))
            ? $sourceAsesmen->pernah_berobat
            : (($sourceAsesmen !== null || $pernahBerkunjungSebelumnya) ? 'Iya' : 'Tidak');
        $this->keluhan_utama = $sourceAsesmen?->keluhan_utama;
        $this->keluhan_utama_snomed_code = $sourceAsesmen?->keluhan_utama_snomed_code;
        $this->keluhan_utama_snomed_term = $sourceAsesmen?->keluhan_utama_snomed_term;
        $penyertaItems = is_array($sourceAsesmen?->keluhan_penyerta_snomed_items)
            ? collect($sourceAsesmen->keluhan_penyerta_snomed_items)
                ->map(fn ($item) => [
                    'code' => trim((string) ($item['code'] ?? '')),
                    'term' => trim((string) ($item['term'] ?? '')),
                ])
                ->filter(fn ($item) => $item['code'] !== '')
                ->unique('code')
                ->values()
                ->all()
            : [];

        if (empty($penyertaItems) && filled($sourceAsesmen?->keluhan_penyerta_snomed_code)) {
            $penyertaItems = [[
                'code' => trim((string) $sourceAsesmen->keluhan_penyerta_snomed_code),
                'term' => trim((string) ($sourceAsesmen->keluhan_penyerta_snomed_term ?: $sourceAsesmen->keluhan_penyerta_snomed_code)),
            ]];
        }

        $this->keluhan_penyerta_snomed_items = $penyertaItems;
        $this->syncKeluhanPenyertaSnomedFields();
        $this->riwayat_pengobatan = $sourceAsesmen?->riwayat_pengobatan;
        $this->ada_riwayat_pengobatan = (bool) ($sourceAsesmen?->ada_riwayat_pengobatan ?? false);
        $this->riwayat_pengobatan_status = $sourceAsesmen?->riwayat_pengobatan_status;
        $this->riwayat_pengobatan_kfa_code = $sourceAsesmen?->riwayat_pengobatan_kfa_code;
        $this->riwayat_pengobatan_kfa_name = $sourceAsesmen?->riwayat_pengobatan_kfa_name;
        $this->ada_riwayat_penyakit = (bool) ($sourceAsesmen?->ada_riwayat_penyakit ?? false);
        $this->riwayat_penyakit_jenis = $sourceAsesmen?->riwayat_penyakit_jenis ?: 'sekarang';
        $this->riwayat_penyakit_snomed_code = $sourceAsesmen?->riwayat_penyakit_snomed_code;
        $this->riwayat_penyakit_snomed_term = $sourceAsesmen?->riwayat_penyakit_snomed_term;
        $this->riwayat_penyakit_mulai = $sourceAsesmen?->riwayat_penyakit_mulai;
        $this->riwayat_penyakit_usia = $sourceAsesmen?->riwayat_penyakit_usia;
        $this->riwayat_penyakit = $sourceAsesmen?->riwayat_penyakit;
        $this->riwayat_perjalanan_penyakit = $sourceAsesmen?->riwayat_perjalanan_penyakit;
        $this->ada_riwayat_penyakit_keluarga = (bool) ($sourceAsesmen?->ada_riwayat_penyakit_keluarga ?? false);
        $this->riwayat_penyakit_keluarga_hubungan = $sourceAsesmen?->riwayat_penyakit_keluarga_hubungan;
        $this->riwayat_penyakit_keluarga_snomed_code = $sourceAsesmen?->riwayat_penyakit_keluarga_snomed_code;
        $this->riwayat_penyakit_keluarga_snomed_term = $sourceAsesmen?->riwayat_penyakit_keluarga_snomed_term;
        $this->riwayat_penyakit_keluarga = $sourceAsesmen?->riwayat_penyakit_keluarga;
        $this->riwayat_alergi = $sourceAsesmen?->riwayat_alergi;
        foreach (['makanan', 'obat', 'lingkungan'] as $kategori) {
            $this->{"alergi_{$kategori}"} = (bool) ($sourceAsesmen?->{"alergi_{$kategori}"} ?? false);
            $this->{"alergi_{$kategori}_snomed_code"} = $sourceAsesmen?->{"alergi_{$kategori}_snomed_code"};
            $this->{"alergi_{$kategori}_snomed_term"} = $sourceAsesmen?->{"alergi_{$kategori}_snomed_term"};
            $this->{"alergi_{$kategori}_keparahan"} = $sourceAsesmen?->{"alergi_{$kategori}_keparahan"};
        }
        $this->denyut_jantung = $sourceAsesmen?->denyut_jantung;
        $this->pernapasan = $sourceAsesmen?->pernapasan;
        $this->spo2 = $sourceAsesmen?->spo2;
        $this->sistole = $sourceAsesmen?->sistole;
        $this->distole = $sourceAsesmen?->distole;
        $this->suhu = $sourceAsesmen?->suhu;
        $this->berat_badan = $sourceAsesmen?->berat_badan;
        $this->tinggi_badan = $sourceAsesmen?->tinggi_badan;
        $this->bsa = $sourceAsesmen?->bsa;
        $this->bmi = $sourceAsesmen?->bmi;
        if (filled($this->berat_badan) && filled($this->tinggi_badan) && (blank($this->bsa) || blank($this->bmi))) {
            $this->calculateBsa();
        }
        $legacyKesadaranMap = [
            '1' => 'Composmentis',
            '2' => 'Somnolens',
            '3' => 'Sopor / Stupor',
            '4' => 'Koma',
        ];
        $rawKesadaran = $sourceAsesmen?->tingkat_kesadaran;
        $this->tingkat_kesadaran = $rawKesadaran !== null
            ? ($legacyKesadaranMap[(string) $rawKesadaran] ?? $rawKesadaran)
            : null;
        $this->skala_nyeri = $sourceAsesmen?->skala_nyeri;
        $this->keluhan_nyeri = $sourceAsesmen?->keluhan_nyeri;
        $this->ada_status_psikologis = (bool) ($sourceAsesmen?->ada_status_psikologis ?? false);
        $this->status_psikologi_snomed_code = $sourceAsesmen?->status_psikologi_snomed_code;
        $this->status_psikologi_snomed_term = $sourceAsesmen?->status_psikologi_snomed_term;
        $this->status_psikologi = $sourceAsesmen?->status_psikologi;
        $this->pemeriksaan_fisik_perawat = $sourceAsesmen?->pemeriksaan_fisik_perawat;
        $this->pemeriksaanFisikItems = [];
        $savedFisikItems = $sourceAsesmen?->pemeriksaan_fisik_perawat_items;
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

                        continue;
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
        $this->pemeriksaan_lab = $sourceAsesmen?->pemeriksaan_lab;
        $this->pemeriksaan_rad = $sourceAsesmen?->pemeriksaan_rad;
        $this->pemeriksaan_penunjang = $sourceAsesmen?->pemeriksaan_penunjang;
        $this->rasional_klinis = $sourceAsesmen?->rasional_klinis;
        $this->prognosis_snomed_code = $sourceAsesmen?->prognosis_snomed_code;
        $this->prognosis_snomed_term = $sourceAsesmen?->prognosis_snomed_term;
        $this->prognosis = $sourceAsesmen?->prognosis;
        $this->diagnosa = $this->splitSemicolonList($sourceAsesmen?->diagnosa);
        $this->icd1 = $sourceAsesmen?->icd1;
        $this->icd2 = $this->splitSemicolonList($sourceAsesmen?->icd2);
        $this->diagnosa_dokter = $sourceAsesmen?->diagnosa_dokter;
        $this->rencana_keperawatan = $sourceAsesmen?->rencana_keperawatan;
        $this->tujuan_perawatan_status = $sourceAsesmen?->tujuan_perawatan_status ?: 'planned';
        $this->tujuan_perawatan_deskripsi = $sourceAsesmen?->tujuan_perawatan_deskripsi;
        $this->tindakan_keperawatan = $sourceAsesmen?->tindakan_keperawatan;
        $this->instruksi_keperawatan = $sourceAsesmen?->instruksi_keperawatan ?? $this->tindakan_keperawatan;
        $this->evaluasi_keperawatan = $sourceAsesmen?->evaluasi_keperawatan;
        $this->ada_diet = (bool) ($sourceAsesmen?->ada_diet ?? false);
        $this->diet_snomed_code = $sourceAsesmen?->diet_snomed_code;
        $this->diet_snomed_term = $sourceAsesmen?->diet_snomed_term;
        $this->diet_instruksi = $sourceAsesmen?->diet_instruksi;
        $this->ada_edukasi = (bool) ($sourceAsesmen?->ada_edukasi ?? false);
        $this->edukasi_snomed_code = $sourceAsesmen?->edukasi_snomed_code;
        $this->edukasi_snomed_term = $sourceAsesmen?->edukasi_snomed_term;
        $this->edukasi = $sourceAsesmen?->edukasi;
        $this->ada_rencana_tindak_lanjut = (bool) ($sourceAsesmen?->ada_rencana_tindak_lanjut ?? false);
        $this->jadwal_kontrol = $sourceAsesmen?->jadwal_kontrol
            ? Carbon::parse($sourceAsesmen->jadwal_kontrol)->format('Y-m-d\TH:i')
            : null;
        $this->uraian_tindak_lanjut = $sourceAsesmen?->uraian_tindak_lanjut;
        $this->ada_rujukan_faskes = (bool) ($sourceAsesmen?->ada_rujukan_faskes ?? false);
        $this->rujukan_jenis_faskes = $sourceAsesmen?->rujukan_jenis_faskes;
        $this->rujukan_snomed_code = $sourceAsesmen?->rujukan_snomed_code;
        $this->rujukan_snomed_term = $sourceAsesmen?->rujukan_snomed_term;
        $this->rujukan_uraian = $sourceAsesmen?->rujukan_uraian;
        $this->kondisi_saat_keluar = $sourceAsesmen?->kondisi_saat_keluar;
        $this->cara_pulang = $sourceAsesmen?->cara_pulang ?: 'Pulang ke rumah';
    }

    protected function hydrateFormData(): void
    {
        if ($this->formLoaded || ! $this->antrian) {
            return;
        }

        $currentAsesmen = $this->asesmen ?? AsesmenRajal::where('antrian_id', (string) $this->antrian->id)->first();
        $this->asesmen = $currentAsesmen;

        $sudahDiisiPerawat = (bool) ($currentAsesmen?->status_asesmen_perawat || $currentAsesmen?->waktu_asesmen_perawat);
        $lastAsesmen = $this->findLastPerawatAsesmen();

        $this->lastAsesmenId = $lastAsesmen?->id;
        $this->riwayatSumberTanggal = $lastAsesmen?->waktu_asesmen_perawat
            ? Carbon::parse($lastAsesmen->waktu_asesmen_perawat)->format('d-m-Y H:i').' WIB'
            : ($lastAsesmen?->created_at ? $lastAsesmen->created_at->format('d-m-Y H:i').' WIB' : null);
        $this->riwayatSumberPerawat = $lastAsesmen?->pic_perawat ?: null;

        $norm = $this->resolvePatientNorm();
        $pernahBerkunjungSebelumnya = ! $sudahDiisiPerawat
            && (
                $lastAsesmen !== null
                || ($norm !== '' && Kunjungan::where('norm', $norm)
                    ->when($this->kunjungan_id, fn ($q) => $q->where('id', '<', $this->kunjungan_id))
                    ->where('status', '!=', 99)
                    ->exists())
            );

        if ($sudahDiisiPerawat) {
            $this->terisiDariRiwayat = false;
            $this->populateFieldsFromAsesmen($currentAsesmen, false, true);
        } elseif ($lastAsesmen) {
            $this->terisiDariRiwayat = true;
            $this->populateFieldsFromAsesmen($lastAsesmen, true, false);
        } else {
            $this->terisiDariRiwayat = false;
            $this->populateFieldsFromAsesmen($currentAsesmen, $pernahBerkunjungSebelumnya, false);
        }

        $this->user_perawat = $currentAsesmen?->user_perawat ?? auth()->id();

        $resepObatHeader = ResepObat::where('kodebooking', $this->antrian->kodebooking)->first();
        if ($resepObatHeader) {
            $this->iterasi = (int) ($resepObatHeader->iterasi ?? 0);
            $this->catatan_resep = (string) ($resepObatHeader->catatan_resep ?? '');
        }
        $currentDetails = ResepObatDetail::where('antrian_id', (string) $this->antrian->id)->get();
        if ($currentDetails->isNotEmpty()) {
            $this->resepObat = $currentDetails->map(fn ($detail) => [
                'obat' => $detail->nama,
                'jumlahobat' => $detail->jumlah,
                'frekuensiobat' => $detail->frekuensi,
                'waktuobat' => $detail->waktu,
                'keterangan' => $detail->keterangan,
                'is_racikan' => (bool) ($detail->is_racikan ?? false),
                'kelompok_racikan' => (string) ($detail->kelompok_racikan ?? ''),
                'nama_racikan' => (string) ($detail->nama_racikan ?? ''),
                'bentuk_racikan' => (string) ($detail->bentuk_racikan ?? 'Puyer'),
                'jumlah_racikan' => $detail->jumlah_racikan ? (string) $detail->jumlah_racikan : '',
            ])->values()->all();
            $this->resepCount = $currentDetails->count();
        }

        $this->formLoaded = true;
    }

    public function muatDariRiwayat(): void
    {
        $lastAsesmen = $this->findLastPerawatAsesmen();
        if (! $lastAsesmen) {
            $this->dispatch('app-notify', type: 'warning', title: 'Riwayat Tidak Ditemukan', message: 'Pasien belum memiliki riwayat pemeriksaan perawat sebelumnya.');

            return;
        }

        $this->lastAsesmenId = $lastAsesmen->id;
        $this->riwayatSumberTanggal = $lastAsesmen->waktu_asesmen_perawat
            ? Carbon::parse($lastAsesmen->waktu_asesmen_perawat)->format('d-m-Y H:i').' WIB'
            : ($lastAsesmen->created_at ? $lastAsesmen->created_at->format('d-m-Y H:i').' WIB' : null);
        $this->riwayatSumberPerawat = $lastAsesmen->pic_perawat ?: null;

        $this->populateFieldsFromAsesmen($lastAsesmen, true, false);
        $this->terisiDariRiwayat = true;
        $this->resetValidation();
        $this->dispatch('init-pemeriksaan-fisik-select2');
        $this->dispatch('app-notify', type: 'info', title: 'Riwayat Dimuat', message: 'Form diisi otomatis dari riwayat pemeriksaan perawat sebelumnya. Silakan sesuaikan bila ada perubahan.');
    }

    public function kosongkanForm(): void
    {
        $this->populateFieldsFromAsesmen(null, $this->lastAsesmenId !== null, false);
        $this->terisiDariRiwayat = false;
        $this->resetValidation();
        $this->dispatch('init-pemeriksaan-fisik-select2');
        $this->dispatch('app-notify', type: 'info', title: 'Form Dikosongkan', message: 'Isian form pemeriksaan perawat telah dikosongkan.');
    }

    public function bukaModal()
    {
        $this->hydrateFormData();
        $this->showModal = true;
        $this->dispatch('init-pemeriksaan-fisik-select2');
    }

    protected function splitSemicolonList(?string $value): array
    {
        if (! $value) {
            return [];
        }

        return array_values(array_filter(
            array_map('trim', explode(';', $value)),
            fn ($item) => $item !== ''
        ));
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

        $this->resepCount = count($this->resepObat);
    }

    public function tambahPemeriksaanFisik(): void
    {
        $this->pemeriksaanFisikItems[] = [
            'id' => uniqid('pf_'),
            'bagian' => '',
            'keterangan' => '',
        ];
        $this->dispatch('init-pemeriksaan-fisik-select2');
    }

    public function hapusPemeriksaanFisik(int $index): void
    {
        if (isset($this->pemeriksaanFisikItems[$index])) {
            unset($this->pemeriksaanFisikItems[$index]);
            $this->pemeriksaanFisikItems = array_values($this->pemeriksaanFisikItems);
        }
        $this->dispatch('init-pemeriksaan-fisik-select2');
    }

    public function tutupModal()
    {
        $this->showModal = false;
    }

    public function modalPemeriksaanPerawat()
    {
        $this->dispatch('modalPemeriksaanPerawat');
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
