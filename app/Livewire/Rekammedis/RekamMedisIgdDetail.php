<?php

namespace App\Livewire\Rekammedis;

use App\Models\AsesmenIgd;
use App\Models\AsesmenKeperawatanIgd;
use App\Models\DischargePlanningIgd;
use App\Models\Dokter;
use App\Models\Jaminan;
use App\Models\Kunjungan;
use App\Models\KunjunganDiagnosa;
use App\Models\Layanan;
use App\Models\PenunjangOrder;
use App\Models\ResepFarmasiDetail;
use App\Models\TriaseIgd;
use App\Models\Unit;
use App\Services\SatusehatIgdBundleService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class RekamMedisIgdDetail extends Component
{
    public $kunjungan;
    protected $listeners = ['modalCppt', 'modalSEP', 'modalSK', 'modalLayanan', 'formKunjungan', 'formPasien', 'refreshPage' => '$refresh'];
    public $showBundlePreview = false;
    public $bundlePreviewJson = '';
    public $readiness = [];
    public $bundleChecklist = [];

    // Editable fields untuk Rekam Medis & Casemix
    public $units = [], $dokters = [], $jaminans = [];
    public $unit, $dokter, $cara_masuk, $jaminan, $sep, $nomorreferensi;
    public $encounter_status = 'in-progress';
    public $tgl_masuk, $tgl_pulang, $status_pulang, $alasan_pulang;
    public $diagnosas_edit = [];
    public $sistole, $diastole, $nadi, $pernafasan, $suhu, $gcs_e, $gcs_v, $gcs_m;
    public $risiko_jatuh_kesimpulan;
    public $rencana_asuhan, $instruksi;
    public $layanans_edit = [];
    public $penunjang_edit = [];
    public $obat_edit = [];
    public $kriteria_pemulangan, $lanjutan_perawatan, $kontrol_tanggal, $kontrol_unit;

    public function mount($kodebooking)
    {
        $this->loadData($kodebooking);
    }

    protected function loadData(string $kodebooking): void
    {
        $relations = [
            'pasien',
            'jaminans',
            'units',
            'dokters',
            'pic1',
            'pic2',
            'pic3',
            'triaseigd',
            'asesmenigd',
            'asesmenkeperawatanigd',
            'observasiigd',
            'dischargeplanningigd',
            'resumemedisigd',
            'diagnosas',
            'lokasiHistories',
            'penunjangOrders',
            'layanans',
            'resepobat.resepobatdetails',
            'resepfarmasi.resepfarmasidetails',
            'resepfarmasidetails',
            'satusehatLogs',
        ];
        if (Schema::hasTable('hand_over_ranaps')) {
            $relations[] = 'hand_over_ranap';
        }
        if (Schema::hasTable('grafik_ranaps')) {
            $relations[] = 'grafik_ranap';
        }

        $this->kunjungan = Kunjungan::with($relations)->where('kode', $kodebooking)->firstOrFail();

        // Populate master options & editable fields
        $this->units = Unit::where('jenis', 'Pelayanan IGD')->pluck('nama', 'kode')->toArray();
        $this->dokters = Dokter::where('status', 1)->pluck('nama', 'kode')->toArray();
        $this->jaminans = Jaminan::pluck('nama', 'kode')->toArray();

        $this->unit = $this->kunjungan->unit;
        $this->dokter = $this->kunjungan->dokter;
        $this->cara_masuk = $this->kunjungan->cara_masuk;
        $this->jaminan = $this->kunjungan->jaminan;
        $this->sep = $this->kunjungan->sep;
        $this->nomorreferensi = $this->kunjungan->nomorreferensi;
        $this->encounter_status = $this->kunjungan->tgl_pulang ? 'finished' : 'in-progress';
        $this->tgl_masuk = $this->kunjungan->tgl_masuk ? Carbon::parse($this->kunjungan->tgl_masuk)->format('Y-m-d\TH:i') : null;
        $this->tgl_pulang = $this->kunjungan->tgl_pulang ? Carbon::parse($this->kunjungan->tgl_pulang)->format('Y-m-d\TH:i') : null;
        $this->status_pulang = $this->kunjungan->status_pulang;
        $this->alasan_pulang = $this->kunjungan->alasan_pulang;

        $this->diagnosas_edit = $this->kunjungan->diagnosas->map(fn ($d) => [
            'jenis' => $d->jenis,
            'kode_icd10' => $d->kode_icd10,
            'nama_icd10' => $d->nama_icd10,
            'verification_status' => $d->verification_status,
        ])->toArray();
        if (empty($this->diagnosas_edit)) {
            $this->diagnosas_edit = [[
                'jenis' => 'kerja',
                'kode_icd10' => '',
                'nama_icd10' => $this->kunjungan->asesmenigd?->diagnosa_kerja ?? '',
                'verification_status' => 'confirmed',
            ]];
        }

        $triase = $this->kunjungan->triaseigd;
        $asesmen = $this->kunjungan->asesmenigd;
        $askep = $this->kunjungan->asesmenkeperawatanigd;
        $dp = $this->kunjungan->dischargeplanningigd;

        $this->sistole = $triase?->sistole ?? $asesmen?->sistole;
        $this->diastole = $triase?->diastole ?? $asesmen?->diastole;
        $this->nadi = $triase?->nadi ?? $asesmen?->nadi;
        $this->pernafasan = $triase?->pernafasan ?? $asesmen?->pernafasan;
        $this->suhu = $triase?->suhu ?? $asesmen?->suhu;
        $this->gcs_e = $triase?->gcs_e ?? $asesmen?->gcs_e;
        $this->gcs_v = $triase?->gcs_v ?? $asesmen?->gcs_v;
        $this->gcs_m = $triase?->gcs_m ?? $asesmen?->gcs_m;
        $this->risiko_jatuh_kesimpulan = $askep?->risiko_jatuh['kesimpulan'] ?? null;

        $this->rencana_asuhan = $asesmen?->rencana_asuhan;
        $this->instruksi = $asesmen?->instruksi;

        $this->layanans_edit = $this->kunjungan->layanans->map(fn ($l) => [
            'id' => $l->id,
            'kode_icd9' => $l->kode_icd9,
            'nama' => $l->nama,
            'pelaksana' => $l->pelaksana ?? $l->pic,
        ])->toArray();

        $this->penunjang_edit = $this->kunjungan->penunjangOrders->map(fn ($o) => [
            'id' => $o->id,
            'jenis' => $o->jenis,
            'kode_loinc' => $o->kode_loinc,
            'nama_pemeriksaan' => $o->nama_pemeriksaan,
            'nilai_hasil' => $o->nilai_hasil,
            'interpretasi' => $o->interpretasi,
        ])->toArray();

        $this->obat_edit = $this->kunjungan->resepfarmasidetails->map(fn ($r) => [
            'id' => $r->id,
            'kode_kfa' => $r->kode_kfa,
            'nama' => $r->nama,
            'jumlah' => $r->jumlah,
            'frekuensi' => $r->frekuensi,
            'waktu' => $r->waktu,
        ])->toArray();

        $this->kriteria_pemulangan = $dp?->kriteria_pemulangan;
        $this->lanjutan_perawatan = $dp?->lanjutan_perawatan;
        $this->kontrol_tanggal = $dp?->kontrol_tanggal?->format('Y-m-d');
        $this->kontrol_unit = $dp?->kontrol_unit;

        $service = new SatusehatIgdBundleService();
        $this->readiness = $service->checkReadiness($this->kunjungan);
        $this->bundleChecklist = $service->getBundleChecklist($this->kunjungan);
    }

    public function tambahDiagnosa()
    {
        $this->diagnosas_edit[] = [
            'jenis' => 'kerja',
            'kode_icd10' => '',
            'nama_icd10' => '',
            'verification_status' => 'confirmed',
        ];
    }

    public function hapusDiagnosa(int $index)
    {
        if (isset($this->diagnosas_edit[$index])) {
            unset($this->diagnosas_edit[$index]);
            $this->diagnosas_edit = array_values($this->diagnosas_edit);
        }
    }

    public function simpanPerubahanRmIgd()
    {
        // 1. Update Kunjungan (Encounter)
        $this->kunjungan->update([
            'unit' => $this->unit ?: $this->kunjungan->unit,
            'dokter' => $this->dokter ?: $this->kunjungan->dokter,
            'cara_masuk' => $this->cara_masuk ?: $this->kunjungan->cara_masuk,
            'jaminan' => $this->jaminan ?: $this->kunjungan->jaminan,
            'sep' => $this->sep,
            'nomorreferensi' => $this->nomorreferensi,
            'tgl_masuk' => $this->tgl_masuk ? Carbon::parse($this->tgl_masuk) : $this->kunjungan->tgl_masuk,
            'tgl_pulang' => $this->tgl_pulang ? Carbon::parse($this->tgl_pulang) : null,
            'status_pulang' => $this->status_pulang,
            'alasan_pulang' => $this->alasan_pulang,
        ]);

        // 2. Update Diagnosis ICD-10
        if (Schema::hasTable('kunjungan_diagnosas')) {
            KunjunganDiagnosa::where('kunjungan_id', $this->kunjungan->id)->delete();
            foreach ($this->diagnosas_edit as $row) {
                if (!empty($row['kode_icd10']) || !empty($row['nama_icd10'])) {
                    KunjunganDiagnosa::create([
                        'kunjungan_id' => $this->kunjungan->id,
                        'kodekunjungan' => $this->kunjungan->kode,
                        'jenis' => $row['jenis'] ?? 'kerja',
                        'kode_icd10' => strtoupper(trim($row['kode_icd10'] ?? '')),
                        'nama_icd10' => trim($row['nama_icd10'] ?? ''),
                        'verification_status' => $row['verification_status'] ?? 'confirmed',
                        'user_id' => Auth::id(),
                    ]);
                }
            }
        }

        // 3. Update Vital Signs & CarePlan di AsesmenIgd (dan TriaseIgd jika ada)
        $td = ($this->sistole || $this->diastole) ? trim("{$this->sistole}/{$this->diastole}", '/') : null;
        if (Schema::hasTable('asesmen_igds')) {
            AsesmenIgd::updateOrCreate(
                ['kunjungan_id' => $this->kunjungan->id],
                [
                    'kodekunjungan' => $this->kunjungan->kode,
                    'sistole' => $this->sistole,
                    'diastole' => $this->diastole,
                    'tekanan_darah' => $td,
                    'nadi' => $this->nadi,
                    'pernafasan' => $this->pernafasan,
                    'suhu' => $this->suhu,
                    'gcs_e' => $this->gcs_e,
                    'gcs_v' => $this->gcs_v,
                    'gcs_m' => $this->gcs_m,
                    'rencana_asuhan' => $this->rencana_asuhan,
                    'instruksi' => $this->instruksi,
                ]
            );
        }
        if (Schema::hasTable('triase_igds') && $this->kunjungan->triaseigd) {
            $this->kunjungan->triaseigd->update([
                'sistole' => $this->sistole,
                'diastole' => $this->diastole,
                'tekanan_darah' => $td,
                'nadi' => $this->nadi,
                'pernafasan' => $this->pernafasan,
                'suhu' => $this->suhu,
                'gcs_e' => $this->gcs_e,
                'gcs_v' => $this->gcs_v,
                'gcs_m' => $this->gcs_m,
            ]);
        }

        // 4. Update Risiko Jatuh di AsesmenKeperawatanIgd jika diisi
        if (Schema::hasTable('asesmen_keperawatan_igds') && $this->risiko_jatuh_kesimpulan) {
            $askep = AsesmenKeperawatanIgd::firstOrNew(['kunjungan_id' => $this->kunjungan->id]);
            $askep->kodekunjungan = $this->kunjungan->kode;
            $rj = $askep->risiko_jatuh ?? [];
            $rj['kesimpulan'] = $this->risiko_jatuh_kesimpulan;
            $askep->risiko_jatuh = $rj;
            $askep->save();
        }

        // 5. Update Layanan (ICD-9 & Pelaksana)
        foreach ($this->layanans_edit as $row) {
            if (!empty($row['id'])) {
                Layanan::where('id', $row['id'])->where('kunjungan_id', $this->kunjungan->id)->update([
                    'kode_icd9' => $row['kode_icd9'] ?: null,
                    'nama' => $row['nama'],
                    'pelaksana' => $row['pelaksana'] ?: null,
                ]);
            }
        }

        // 6. Update Penunjang (LOINC, Hasil, Interpretasi)
        foreach ($this->penunjang_edit as $row) {
            if (!empty($row['id'])) {
                PenunjangOrder::where('id', $row['id'])->where('kunjungan_id', $this->kunjungan->id)->update([
                    'kode_loinc' => $row['kode_loinc'] ?: null,
                    'nama_pemeriksaan' => $row['nama_pemeriksaan'],
                    'nilai_hasil' => $row['nilai_hasil'] ?: null,
                    'interpretasi' => $row['interpretasi'] ?: null,
                ]);
            }
        }

        // 7. Update Obat Farmasi (Kode KFA & Aturan)
        foreach ($this->obat_edit as $row) {
            if (!empty($row['id'])) {
                ResepFarmasiDetail::where('id', $row['id'])->where('kunjungan_id', $this->kunjungan->id)->update([
                    'kode_kfa' => $row['kode_kfa'] ?: null,
                    'nama' => $row['nama'],
                    'frekuensi' => $row['frekuensi'] ?: null,
                    'waktu' => $row['waktu'] ?: null,
                ]);
            }
        }

        // 8. Update Discharge Planning
        if (Schema::hasTable('discharge_planning_igds') && ($this->kriteria_pemulangan || $this->lanjutan_perawatan || $this->kontrol_tanggal || $this->kontrol_unit)) {
            DischargePlanningIgd::updateOrCreate(
                ['kunjungan_id' => $this->kunjungan->id],
                [
                    'kodekunjungan' => $this->kunjungan->kode,
                    'kriteria_pemulangan' => $this->kriteria_pemulangan,
                    'lanjutan_perawatan' => $this->lanjutan_perawatan,
                    'kontrol_tanggal' => $this->kontrol_tanggal ?: null,
                    'kontrol_unit' => $this->kontrol_unit,
                    'pic' => Auth::user()?->name,
                    'user' => Auth::id(),
                ]
            );
        }

        $this->loadData($this->kunjungan->kode);
        return flash('Perubahan data RM IGD berhasil disimpan.', 'success');
    }

    public function toggleBundlePreview()
    {
        $this->showBundlePreview = !$this->showBundlePreview;
        if ($this->showBundlePreview) {
            $service = new SatusehatIgdBundleService();
            $bundle = $service->buildBundle($this->kunjungan);
            $this->bundlePreviewJson = json_encode($bundle, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        }
    }

    public function kirimBundleSatuSehat()
    {
        $service = new SatusehatIgdBundleService();
        $result = $service->sendBundle($this->kunjungan);
        $this->loadData($this->kunjungan->kode);

        return flash($result['message'], $result['ok'] ? 'success' : 'danger');
    }

    public function batal()
    {
        if ($this->kunjungan) {
            $this->kunjungan->update([
                'status' => 99,
                'user1' => Auth::id(),
            ]);
            flash('Kunjungan IGD ' . $this->kunjungan->nama . ' telah dibatalkan.', 'success');
            return redirect()->to(route('rekammedis.igd') . '?tanggal=' . ($this->kunjungan->tgl_masuk ? Carbon::parse($this->kunjungan->tgl_masuk)->format('Y-m-d') : now()->format('Y-m-d')));
        }
    }

    public function render()
    {
        return view('livewire.rekammedis.rekam-medis-igd-detail')
            ->title('Detail RM IGD - ' . ($this->kunjungan?->nama ?? ''));
    }
}
