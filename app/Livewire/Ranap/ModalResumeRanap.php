<?php

namespace App\Livewire\Ranap;

use App\Http\Controllers\VclaimController;
use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\ResumeRanap;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalResumeRanap extends Component
{
    public $kunjungan;
    public $resume;
    public $dokters = [];
    public $showModal = false;

    // Header Rawat Inap
    public $tgl_masuk;
    public $jam_masuk;
    public $tgl_keluar;
    public $jam_keluar;
    public $ruang_rawat;
    public $dokter_dpjp;

    // Isi Resume Medis (RM11.1-RI)
    public $diagnosis_masuk;
    public $anamnesis;
    public $pemeriksaan_fisik;
    public $riwayat_alergi;
    public $alasan_dirawat;
    public $pemeriksaan_penunjang;

    public $diagnosis_primer;
    public $kode_icd10_utama;

    // [['diagnosa' => '', 'kode_icd10' => '']]
    public $diagnosis_sekunder_list = [];

    // [['tindakan' => '', 'tanggal' => '', 'kode_icd9' => '']]
    public $tindakan_list = [];

    public $pengobatan;
    public $kondisi_pulang;
    public $cara_pulang;
    public $dirujukke;
    public $cara_pulang_lainnya;
    public $noSuratMeninggal;

    // Anjuran setelah pulang
    public $anjuran_kontrol_poli;
    public $tgl_kontrol_date;
    public $jam_kontrol;

    // Obat yang dibawa pulang: [['nama_obat' => '', 'dosis' => '', 'aturan_pakai' => '', 'jumlah' => '', 'keterangan' => '']]
    public $obat_pulang = [];

    // Tanda tangan / tanggal resume
    public $tgl_resume;
    public $ttd_pasien;
    public $ttd_dokter;

    // Pencarian ICD-10 & ICD-9-CM (VClaim)
    public $searchingIcdUtama = false;
    public $icdUtamaResults = [];
    public $searchingIcdSekunder = [];
    public $icdSekunderResults = [];
    public $searchingIcd9 = [];
    public $icd9Results = [];

    public function mount(Kunjungan $kunjungan)
    {
        $this->kunjungan = $kunjungan->loadMissing([
            'pasien',
            'units',
            'beds',
            'dokters',
            'asesmenranap',
            'resume_ranap',
            'resepfarmasidetails',
        ]);
        $this->dokters = Dokter::orderBy('nama')->pluck('nama', 'nama')->toArray();
        $this->resume = $this->kunjungan->resume_ranap;

        $this->loadFormData();
    }

    protected function loadFormData(): void
    {
        $kunjungan = $this->kunjungan;
        $resume = $this->resume;

        if ($resume) {
            $this->tgl_resume = $resume->tgl_resume
                ? Carbon::parse($resume->tgl_resume)->format('Y-m-d')
                : now()->format('Y-m-d');
            $this->tgl_masuk = $resume->tgl_masuk
                ? Carbon::parse($resume->tgl_masuk)->format('Y-m-d')
                : ($kunjungan->tgl_masuk ? Carbon::parse($kunjungan->tgl_masuk)->format('Y-m-d') : null);
            $this->jam_masuk = $resume->jam_masuk
                ?? ($kunjungan->tgl_masuk ? Carbon::parse($kunjungan->tgl_masuk)->format('H.i') : null);
            $this->tgl_keluar = $resume->tgl_keluar
                ? Carbon::parse($resume->tgl_keluar)->format('Y-m-d')
                : ($kunjungan->tgl_pulang ? Carbon::parse($kunjungan->tgl_pulang)->format('Y-m-d') : null);
            $this->jam_keluar = $resume->jam_keluar
                ?? ($kunjungan->tgl_pulang ? Carbon::parse($kunjungan->tgl_pulang)->format('H.i') : null);
            $this->ruang_rawat = $resume->ruang_rawat ?? $this->defaultRuangRawat();
            $this->dokter_dpjp = $resume->dokter_dpjp ?? $resume->ttd_dokter ?? $kunjungan->dokters?->nama;

            $this->diagnosis_masuk = $resume->diagnosis_masuk;
            $this->anamnesis = $resume->anamnesis;
            $this->pemeriksaan_fisik = $resume->pemeriksaan_fisik;
            $this->riwayat_alergi = $resume->riwayat_alergi;
            $this->alasan_dirawat = $resume->alasan_dirawat;
            $this->pemeriksaan_penunjang = $resume->pemeriksaan_penunjang;
            $this->diagnosis_primer = $resume->diagnosis_primer;
            $this->kode_icd10_utama = $resume->kode_icd10_utama;

            $sekunderList = is_array($resume->diagnosis_sekunder_list) ? $resume->diagnosis_sekunder_list : [];
            if (empty($sekunderList) && !empty($resume->diagnosis_sekunder)) {
                $sekunderList = [['diagnosa' => $resume->diagnosis_sekunder, 'kode_icd10' => '']];
            }
            while (count($sekunderList) < 2) {
                $sekunderList[] = ['diagnosa' => '', 'kode_icd10' => ''];
            }
            $this->diagnosis_sekunder_list = array_values($sekunderList);

            $tindakanList = is_array($resume->tindakan_list) ? $resume->tindakan_list : [];
            if (empty($tindakanList) && !empty($resume->tindakan_operasi)) {
                $tindakanList = [['tindakan' => $resume->tindakan_operasi, 'tanggal' => '', 'kode_icd9' => '']];
            }
            while (count($tindakanList) < 2) {
                $tindakanList[] = ['tindakan' => '', 'tanggal' => '', 'kode_icd9' => ''];
            }
            $this->tindakan_list = array_values($tindakanList);

            $this->pengobatan = $resume->pengobatan;
            $this->kondisi_pulang = $resume->kondisi_pulang;
            $this->cara_pulang = $resume->cara_pulang;
            $this->dirujukke = $resume->dirujukke;
            $this->cara_pulang_lainnya = $resume->cara_pulang_lainnya;
            $this->noSuratMeninggal = $resume->noSuratMeninggal;

            $this->anjuran_kontrol_poli = $resume->anjuran_kontrol_poli;
            $this->tgl_kontrol_date = $resume->tgl_kontrol
                ? Carbon::parse($resume->tgl_kontrol)->format('Y-m-d')
                : null;
            $this->jam_kontrol = $resume->jam_kontrol
                ?? ($resume->tgl_kontrol ? Carbon::parse($resume->tgl_kontrol)->format('H.i') : null);

            $obatList = is_array($resume->obat_pulang) ? $resume->obat_pulang : [];
            if (empty($obatList)) {
                $obatList = [
                    ['nama_obat' => '', 'dosis' => '', 'aturan_pakai' => '', 'jumlah' => '', 'keterangan' => ''],
                    ['nama_obat' => '', 'dosis' => '', 'aturan_pakai' => '', 'jumlah' => '', 'keterangan' => ''],
                    ['nama_obat' => '', 'dosis' => '', 'aturan_pakai' => '', 'jumlah' => '', 'keterangan' => ''],
                ];
            }
            $this->obat_pulang = array_values($obatList);

            $this->ttd_pasien = $resume->ttd_pasien;
            $this->ttd_dokter = $resume->ttd_dokter;
        } else {
            $this->tgl_resume = now()->format('Y-m-d');
            $this->tgl_masuk = $kunjungan->tgl_masuk
                ? Carbon::parse($kunjungan->tgl_masuk)->format('Y-m-d')
                : now()->format('Y-m-d');
            $this->jam_masuk = $kunjungan->tgl_masuk
                ? Carbon::parse($kunjungan->tgl_masuk)->format('H.i')
                : now()->format('H.i');
            $this->tgl_keluar = $kunjungan->tgl_pulang
                ? Carbon::parse($kunjungan->tgl_pulang)->format('Y-m-d')
                : null;
            $this->jam_keluar = $kunjungan->tgl_pulang
                ? Carbon::parse($kunjungan->tgl_pulang)->format('H.i')
                : null;
            $this->ruang_rawat = $this->defaultRuangRawat();
            $this->dokter_dpjp = $kunjungan->asesmenranap?->dokter_dpjp ?? $kunjungan->dokters?->nama;

            $this->diagnosis_sekunder_list = [
                ['diagnosa' => '', 'kode_icd10' => ''],
                ['diagnosa' => '', 'kode_icd10' => ''],
            ];
            $this->tindakan_list = [
                ['tindakan' => '', 'tanggal' => '', 'kode_icd9' => ''],
                ['tindakan' => '', 'tanggal' => '', 'kode_icd9' => ''],
            ];
            $this->obat_pulang = [
                ['nama_obat' => '', 'dosis' => '', 'aturan_pakai' => '', 'jumlah' => '', 'keterangan' => ''],
                ['nama_obat' => '', 'dosis' => '', 'aturan_pakai' => '', 'jumlah' => '', 'keterangan' => ''],
                ['nama_obat' => '', 'dosis' => '', 'aturan_pakai' => '', 'jumlah' => '', 'keterangan' => ''],
            ];

            // Pre-fill dari Asesmen Medis Rawat Inap bila tersedia
            $asesmen = $kunjungan->asesmenranap;
            if ($asesmen) {
                $this->diagnosis_masuk = $asesmen->diagnosa_masuk;
                $this->anamnesis = trim(implode("\n", array_filter([
                    $asesmen->keluhan_utama,
                    $asesmen->riwayat_penyakit_sekarang,
                ])));
                $this->riwayat_alergi = $asesmen->status_alergi === 'Ada'
                    ? ($asesmen->alergi_keterangan ?: 'Ada')
                    : ($asesmen->status_alergi ?: '-');

                $ttvParts = array_filter([
                    ($asesmen->sistole || $asesmen->diastole) ? "TD: {$asesmen->sistole}/{$asesmen->diastole}" : null,
                    $asesmen->nadi ? "N: {$asesmen->nadi}" : null,
                    $asesmen->pernafasan ? "RR: {$asesmen->pernafasan} x/m" : null,
                    $asesmen->suhu ? "S: {$asesmen->suhu}" : null,
                    $asesmen->spo2 ? "SpO2: {$asesmen->spo2}%" : null,
                    $asesmen->keadaan_umum ? "KU: {$asesmen->keadaan_umum}" : null,
                ]);
                $this->pemeriksaan_fisik = trim(implode("\n", array_filter([
                    !empty($ttvParts) ? implode(', ', $ttvParts) : null,
                    $asesmen->pemeriksaan_fisik,
                ])));

                $this->pemeriksaan_penunjang = trim(implode("\n", array_filter([
                    $asesmen->penunjang_lab ? "Lab: {$asesmen->penunjang_lab}" : null,
                    $asesmen->penunjang_rad ? "Rad: {$asesmen->penunjang_rad}" : null,
                    $asesmen->penunjang_lainnya,
                ])));

                $this->pengobatan = $asesmen->rencana_terapi;
            }
        }
    }

    protected function defaultRuangRawat(): ?string
    {
        $parts = array_filter([
            $this->kunjungan->units?->nama,
            $this->kunjungan->beds?->nomorbed ? 'Bed ' . $this->kunjungan->beds->nomorbed : null,
        ]);
        return !empty($parts) ? implode(' / ', $parts) : null;
    }

    public function bukaModal()
    {
        $this->showModal = true;
    }

    public function tutupModal()
    {
        $this->showModal = false;
    }

    public function addDiagnosisSekunder()
    {
        $this->diagnosis_sekunder_list[] = ['diagnosa' => '', 'kode_icd10' => ''];
    }

    public function removeDiagnosisSekunder($index)
    {
        unset($this->diagnosis_sekunder_list[$index]);
        $this->diagnosis_sekunder_list = array_values($this->diagnosis_sekunder_list);
        if (empty($this->diagnosis_sekunder_list)) {
            $this->diagnosis_sekunder_list = [['diagnosa' => '', 'kode_icd10' => '']];
        }
    }

    public function addTindakan()
    {
        $this->tindakan_list[] = ['tindakan' => '', 'tanggal' => '', 'kode_icd9' => ''];
    }

    public function removeTindakan($index)
    {
        unset($this->tindakan_list[$index]);
        $this->tindakan_list = array_values($this->tindakan_list);
        if (empty($this->tindakan_list)) {
            $this->tindakan_list = [['tindakan' => '', 'tanggal' => '', 'kode_icd9' => '']];
        }
    }

    public function addObatPulang()
    {
        $this->obat_pulang[] = ['nama_obat' => '', 'dosis' => '', 'aturan_pakai' => '', 'jumlah' => '', 'keterangan' => ''];
    }

    public function removeObatPulang($index)
    {
        unset($this->obat_pulang[$index]);
        $this->obat_pulang = array_values($this->obat_pulang);
        if (empty($this->obat_pulang)) {
            $this->obat_pulang = [['nama_obat' => '', 'dosis' => '', 'aturan_pakai' => '', 'jumlah' => '', 'keterangan' => '']];
        }
    }

    public function ambilDariResep()
    {
        $details = $this->kunjungan->resepfarmasidetails()
            ->where(function ($q) {
                $q->whereNull('status_serah')
                    ->orWhere('status_serah', '!=', \App\Models\ResepFarmasiDetail::STATUS_TEBUS_LUAR);
            })
            ->where('jumlah', '>', 0)
            ->orderByDesc('id')
            ->get();

        if ($details->isEmpty()) {
            return flash('Belum ada data resep farmasi yang diserahkan pada kunjungan ini.', 'warning');
        }

        // Deduplikasi obat lintas multi-resep harian Ranap (ambil aturan pakai terbaru per nama obat)
        $grouped = [];
        foreach ($details as $detail) {
            $namaKey = mb_strtolower(trim((string) ($detail->nama ?? '')));
            if ($namaKey === '' || isset($grouped[$namaKey])) {
                continue;
            }
            $dosis = trim(implode(' ', array_filter([$detail->dosis_nilai, $detail->dosis_unit])));
            $aturan = trim(implode(' ', array_filter([$detail->frekuensi, $detail->waktu])));
            $grouped[$namaKey] = [
                'nama_obat' => $detail->nama ?? '',
                'dosis' => $dosis,
                'aturan_pakai' => $aturan,
                'jumlah' => $detail->jumlah ? (string) $detail->jumlah : '',
                'keterangan' => $detail->keterangan ?? '',
            ];
        }

        $this->obat_pulang = array_values($grouped);
        return flash('Daftar obat (' . count($this->obat_pulang) . ' jenis obat unik) berhasil diambil dari Resep Farmasi.', 'success');
    }

    // Pencarian ICD-10 Utama
    public function cariIcdUtama()
    {
        $keyword = trim((string) $this->kode_icd10_utama);
        if (mb_strlen($keyword) < 3) {
            $this->icdUtamaResults = [];
            $this->searchingIcdUtama = false;
            return;
        }

        $this->searchingIcdUtama = true;
        $this->icdUtamaResults = [];
        try {
            $api = new VclaimController();
            $res = $api->ref_diagnosa(new Request(['diagnosa' => $keyword]));
            if (($res->metadata->code ?? null) == 200) {
                foreach (($res->response->diagnosa ?? []) as $value) {
                    $this->icdUtamaResults[] = [
                        'kode' => $value->kode,
                        'nama' => $value->nama,
                    ];
                }
            }
            $this->searchingIcdUtama = !empty($this->icdUtamaResults);
        } catch (\Throwable $th) {
            $this->searchingIcdUtama = false;
        }
    }

    public function pilihIcdUtama($item)
    {
        $this->kode_icd10_utama = $item['kode'];
        if (empty(trim((string) $this->diagnosis_primer))) {
            $this->diagnosis_primer = $item['nama'];
        }
        $this->searchingIcdUtama = false;
        $this->icdUtamaResults = [];
    }

    // Pencarian ICD-10 Sekunder
    public function cariIcdSekunder($index)
    {
        $keyword = trim((string) ($this->diagnosis_sekunder_list[$index]['kode_icd10'] ?? ''));
        if (mb_strlen($keyword) < 3) {
            $this->icdSekunderResults[$index] = [];
            $this->searchingIcdSekunder[$index] = false;
            return;
        }

        $this->searchingIcdSekunder[$index] = true;
        $this->icdSekunderResults[$index] = [];
        try {
            $api = new VclaimController();
            $res = $api->ref_diagnosa(new Request(['diagnosa' => $keyword]));
            if (($res->metadata->code ?? null) == 200) {
                foreach (($res->response->diagnosa ?? []) as $value) {
                    $this->icdSekunderResults[$index][] = [
                        'kode' => $value->kode,
                        'nama' => $value->nama,
                    ];
                }
            }
            $this->searchingIcdSekunder[$index] = !empty($this->icdSekunderResults[$index]);
        } catch (\Throwable $th) {
            $this->searchingIcdSekunder[$index] = false;
        }
    }

    public function pilihIcdSekunder($item, $index)
    {
        $this->diagnosis_sekunder_list[$index]['kode_icd10'] = $item['kode'];
        if (empty(trim((string) ($this->diagnosis_sekunder_list[$index]['diagnosa'] ?? '')))) {
            $this->diagnosis_sekunder_list[$index]['diagnosa'] = $item['nama'];
        }
        $this->searchingIcdSekunder[$index] = false;
        $this->icdSekunderResults[$index] = [];
    }

    // Pencarian ICD-9-CM Tindakan
    public function cariIcd9($index)
    {
        $keyword = trim((string) ($this->tindakan_list[$index]['kode_icd9'] ?? ''));
        if (mb_strlen($keyword) < 3) {
            $this->icd9Results[$index] = [];
            $this->searchingIcd9[$index] = false;
            return;
        }

        $this->searchingIcd9[$index] = true;
        $this->icd9Results[$index] = [];
        try {
            $api = new VclaimController();
            $res = $api->ref_procedure(new Request(['procedure' => $keyword]));
            if (($res->metadata->code ?? null) == 200) {
                foreach (($res->response->procedure ?? []) as $proc) {
                    $this->icd9Results[$index][] = [
                        'kode' => $proc->kode,
                        'nama' => $proc->nama,
                    ];
                }
            }
            $this->searchingIcd9[$index] = !empty($this->icd9Results[$index]);
        } catch (\Throwable $th) {
            $this->searchingIcd9[$index] = false;
        }
    }

    public function pilihIcd9($item, $index)
    {
        $this->tindakan_list[$index]['kode_icd9'] = $item['kode'];
        if (empty(trim((string) ($this->tindakan_list[$index]['tindakan'] ?? '')))) {
            $this->tindakan_list[$index]['tindakan'] = $item['nama'];
        }
        $this->searchingIcd9[$index] = false;
        $this->icd9Results[$index] = [];
    }

    public function simpan()
    {
        $this->validate([
            'tgl_resume' => 'required|date',
            'diagnosis_masuk' => 'required|string',
        ], [
            'tgl_resume.required' => 'Tanggal resume wajib diisi.',
            'diagnosis_masuk.required' => 'Diagnosis masuk wajib diisi.',
        ]);

        if (!Schema::hasColumn('resume_ranaps', 'obat_pulang')) {
            return flash('Kolom baru pada tabel resume_ranaps belum dimigrasi. Silakan jalankan: php artisan migrate', 'danger');
        }

        $sekunderFiltered = array_values(array_filter(
            $this->diagnosis_sekunder_list ?? [],
            fn ($row) => trim((string) ($row['diagnosa'] ?? '')) !== '' || trim((string) ($row['kode_icd10'] ?? '')) !== ''
        ));

        $tindakanFiltered = array_values(array_filter(
            $this->tindakan_list ?? [],
            fn ($row) => trim((string) ($row['tindakan'] ?? '')) !== '' || trim((string) ($row['kode_icd9'] ?? '')) !== ''
        ));

        $obatFiltered = array_values(array_filter(
            $this->obat_pulang ?? [],
            fn ($row) => trim((string) ($row['nama_obat'] ?? '')) !== ''
        ));

        $tglKontrolDatetime = null;
        if ($this->tgl_kontrol_date) {
            $jam = $this->jam_kontrol ? str_replace('.', ':', $this->jam_kontrol) : '08:00';
            try {
                $tglKontrolDatetime = Carbon::parse($this->tgl_kontrol_date . ' ' . $jam);
            } catch (\Throwable $th) {
                $tglKontrolDatetime = Carbon::parse($this->tgl_kontrol_date);
            }
        }

        $diagnosisSekunderText = implode("\n", array_filter(array_map(
            fn ($row) => trim(($row['diagnosa'] ?? '') . (!empty($row['kode_icd10']) ? " (ICD-10: {$row['kode_icd10']})" : '')),
            $sekunderFiltered
        )));

        $tindakanText = implode("\n", array_filter(array_map(
            fn ($row) => trim(($row['tindakan'] ?? '') . (!empty($row['tanggal']) ? " [{$row['tanggal']}]" : '') . (!empty($row['kode_icd9']) ? " (ICD-9-CM: {$row['kode_icd9']})" : '')),
            $tindakanFiltered
        )));

        $this->resume = ResumeRanap::updateOrCreate(
            [
                'kunjungan_id' => $this->kunjungan->id,
                'kodekunjungan' => $this->kunjungan->kode,
            ],
            [
                'norm' => $this->kunjungan->norm,
                'tgl_resume' => $this->tgl_resume,
                'tgl_masuk' => $this->tgl_masuk ?: null,
                'jam_masuk' => $this->jam_masuk ?: null,
                'tgl_keluar' => $this->tgl_keluar ?: null,
                'jam_keluar' => $this->jam_keluar ?: null,
                'ruang_rawat' => $this->ruang_rawat ?: null,
                'dokter_dpjp' => $this->dokter_dpjp ?: null,
                'diagnosis_masuk' => $this->diagnosis_masuk,
                'anamnesis' => $this->anamnesis,
                'pemeriksaan_fisik' => $this->pemeriksaan_fisik,
                'riwayat_alergi' => $this->riwayat_alergi,
                'alasan_dirawat' => $this->alasan_dirawat,
                'pemeriksaan_penunjang' => $this->pemeriksaan_penunjang,
                'diagnosis_primer' => $this->diagnosis_primer,
                'kode_icd10_utama' => $this->kode_icd10_utama,
                'diagnosis_sekunder' => $diagnosisSekunderText ?: null,
                'diagnosis_sekunder_list' => $sekunderFiltered,
                'tindakan_operasi' => $tindakanText ?: null,
                'tindakan_list' => $tindakanFiltered,
                'pengobatan' => $this->pengobatan,
                'kondisi_pulang' => $this->kondisi_pulang,
                'cara_pulang' => $this->cara_pulang,
                'dirujukke' => $this->cara_pulang == '3' ? $this->dirujukke : null,
                'cara_pulang_lainnya' => $this->cara_pulang == '6' ? $this->cara_pulang_lainnya : null,
                'noSuratMeninggal' => $this->noSuratMeninggal,
                'anjuran_kontrol_poli' => $this->anjuran_kontrol_poli,
                'tgl_kontrol' => $tglKontrolDatetime,
                'jam_kontrol' => $this->jam_kontrol ?: null,
                'obat_pulang' => $obatFiltered,
                'ttd_pasien' => $this->ttd_pasien,
                'ttd_dokter' => $this->dokter_dpjp ?: $this->ttd_dokter,
                'user' => Auth::id() ?? '0',
                'pic' => Auth::user()?->name ?? 'System',
            ]
        );

        $this->showModal = false;
        $this->dispatch('refreshPage');
        return flash('Resume Medis Rawat Inap (RM11.1-RI) berhasil disimpan.', 'success');
    }

    public function render()
    {
        return view('livewire.ranap.modal-resume-ranap');
    }
}
