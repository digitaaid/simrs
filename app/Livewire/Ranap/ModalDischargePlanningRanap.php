<?php

namespace App\Livewire\Ranap;

use App\Models\DischargePlanningRanap;
use App\Models\Dokter;
use App\Models\Kunjungan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class ModalDischargePlanningRanap extends Component
{
    public $kunjungan;
    public $planning;
    public $dokters = [];
    public $showModal = false;

    public $tgl_masuk;
    public $jam_masuk;
    public $ruang_rawat;
    public $dokter_dpjp;

    public $alasan_masuk_klinik;
    public $diagnosa_medis;
    public $estimasi_rencana_pemulangan;

    public $pengaruh_pasien_keluarga = 'Tidak';
    public $pengaruh_pasien_keluarga_ket;
    public $pengaruh_pekerjaan = 'Tidak';
    public $pengaruh_pekerjaan_ket;
    public $pengaruh_keuangan = 'Tidak';
    public $pengaruh_keuangan_ket;

    public $antisipasi_masalah = 'Tidak';
    public $antisipasi_masalah_ket;

    public $bantuan_diperlukan = [];
    public $bantuan_lainnya;

    public $ada_yang_membantu = 'Ada';
    public $ada_yang_membantu_ket;

    public $tinggal_sendiri = 'Tidak';
    public $tinggal_sendiri_ket;
    public $peralatan_medis = 'Tidak';
    public $peralatan_medis_ket;
    public $alat_bantu = 'Tidak';
    public $alat_bantu_ket;
    public $perawatan_khusus = 'Tidak';
    public $perawatan_khusus_ket;
    public $masalah_kebutuhan_pribadi = 'Tidak';
    public $masalah_kebutuhan_pribadi_ket;
    public $nyeri_kronis = 'Tidak';
    public $nyeri_kronis_ket;
    public $edukasi_kesehatan = 'Tidak';
    public $edukasi_kesehatan_ket;
    public $ketrampilan_khusus = 'Tidak';
    public $ketrampilan_khusus_ket;

    public $tgl_ttd;
    public $nama_perawat;

    protected $listeners = ['refreshPage' => 'loadData'];

    public function mount(Kunjungan $kunjungan)
    {
        $this->kunjungan = $kunjungan->loadMissing(['units', 'beds', 'dokters', 'asesmenranap']);
        $this->dokters = Dokter::orderBy('nama')->pluck('nama', 'nama')->toArray();
        $this->loadData();
    }

    public function loadData()
    {
        if (!Schema::hasTable('discharge_planning_ranaps')) {
            $this->planning = null;
            $this->prefillFromKunjungan();
            return;
        }

        $this->planning = DischargePlanningRanap::where('kunjungan_id', $this->kunjungan->id)->first();
        if ($this->planning) {
            $p = $this->planning;
            $this->tgl_masuk = $p->tgl_masuk?->format('Y-m-d');
            $this->jam_masuk = $p->jam_masuk;
            $this->ruang_rawat = $p->ruang_rawat;
            $this->dokter_dpjp = $p->dokter_dpjp;
            $this->alasan_masuk_klinik = $p->alasan_masuk_klinik;
            $this->diagnosa_medis = $p->diagnosa_medis;
            $this->estimasi_rencana_pemulangan = $p->estimasi_rencana_pemulangan;

            $this->pengaruh_pasien_keluarga = $p->pengaruh_pasien_keluarga ?: 'Tidak';
            $this->pengaruh_pasien_keluarga_ket = $p->pengaruh_pasien_keluarga_ket;
            $this->pengaruh_pekerjaan = $p->pengaruh_pekerjaan ?: 'Tidak';
            $this->pengaruh_pekerjaan_ket = $p->pengaruh_pekerjaan_ket;
            $this->pengaruh_keuangan = $p->pengaruh_keuangan ?: 'Tidak';
            $this->pengaruh_keuangan_ket = $p->pengaruh_keuangan_ket;

            $this->antisipasi_masalah = $p->antisipasi_masalah ?: 'Tidak';
            $this->antisipasi_masalah_ket = $p->antisipasi_masalah_ket;
            $this->bantuan_diperlukan = is_array($p->bantuan_diperlukan) ? $p->bantuan_diperlukan : [];
            $this->bantuan_lainnya = $p->bantuan_lainnya;

            $this->ada_yang_membantu = $p->ada_yang_membantu ?: 'Ada';
            $this->ada_yang_membantu_ket = $p->ada_yang_membantu_ket;
            $this->tinggal_sendiri = $p->tinggal_sendiri ?: 'Tidak';
            $this->tinggal_sendiri_ket = $p->tinggal_sendiri_ket;
            $this->peralatan_medis = $p->peralatan_medis ?: 'Tidak';
            $this->peralatan_medis_ket = $p->peralatan_medis_ket;
            $this->alat_bantu = $p->alat_bantu ?: 'Tidak';
            $this->alat_bantu_ket = $p->alat_bantu_ket;
            $this->perawatan_khusus = $p->perawatan_khusus ?: 'Tidak';
            $this->perawatan_khusus_ket = $p->perawatan_khusus_ket;
            $this->masalah_kebutuhan_pribadi = $p->masalah_kebutuhan_pribadi ?: 'Tidak';
            $this->masalah_kebutuhan_pribadi_ket = $p->masalah_kebutuhan_pribadi_ket;
            $this->nyeri_kronis = $p->nyeri_kronis ?: 'Tidak';
            $this->nyeri_kronis_ket = $p->nyeri_kronis_ket;
            $this->edukasi_kesehatan = $p->edukasi_kesehatan ?: 'Tidak';
            $this->edukasi_kesehatan_ket = $p->edukasi_kesehatan_ket;
            $this->ketrampilan_khusus = $p->ketrampilan_khusus ?: 'Tidak';
            $this->ketrampilan_khusus_ket = $p->ketrampilan_khusus_ket;

            $this->tgl_ttd = $p->tgl_ttd?->format('Y-m-d') ?? now()->format('Y-m-d');
            $this->nama_perawat = $p->nama_perawat ?: Auth::user()?->name;
        } else {
            $this->prefillFromKunjungan();
        }
    }

    protected function prefillFromKunjungan(): void
    {
        $k = $this->kunjungan;
        $asesmen = $k->asesmenranap;

        $this->tgl_masuk = $k->tgl_masuk ? Carbon::parse($k->tgl_masuk)->format('Y-m-d') : now()->format('Y-m-d');
        $this->jam_masuk = $k->tgl_masuk ? Carbon::parse($k->tgl_masuk)->format('H.i') : now()->format('H.i');
        $this->ruang_rawat = trim(implode(' / ', array_filter([
            $k->units?->nama,
            $k->beds?->nomorbed ? 'Bed ' . $k->beds->nomorbed : null,
        ])));
        $this->dokter_dpjp = $asesmen?->dokter_dpjp ?? $k->dokters?->nama;
        $this->alasan_masuk_klinik = $asesmen?->keluhan_utama;
        $this->diagnosa_medis = $asesmen?->diagnosa_masuk;
        $this->tgl_ttd = now()->format('Y-m-d');
        $this->nama_perawat = Auth::user()?->name;
    }

    public function bukaModal()
    {
        $this->showModal = true;
    }

    public function tutupModal()
    {
        $this->showModal = false;
    }

    public function simpan()
    {
        $this->validate([
            'alasan_masuk_klinik' => 'required|string',
        ], [
            'alasan_masuk_klinik.required' => 'Alasan masuk klinik wajib diisi.',
        ]);

        if (!Schema::hasTable('discharge_planning_ranaps')) {
            return flash('Tabel discharge_planning_ranaps belum dimigrasi. Silakan jalankan: php artisan migrate', 'danger');
        }

        $this->planning = DischargePlanningRanap::updateOrCreate(
            ['kunjungan_id' => $this->kunjungan->id],
            [
                'kodekunjungan' => $this->kunjungan->kode,
                'norm' => $this->kunjungan->norm,
                'tgl_masuk' => $this->tgl_masuk ?: null,
                'jam_masuk' => $this->jam_masuk ?: null,
                'ruang_rawat' => $this->ruang_rawat ?: null,
                'dokter_dpjp' => $this->dokter_dpjp ?: null,
                'alasan_masuk_klinik' => $this->alasan_masuk_klinik,
                'diagnosa_medis' => $this->diagnosa_medis,
                'estimasi_rencana_pemulangan' => $this->estimasi_rencana_pemulangan,

                'pengaruh_pasien_keluarga' => $this->pengaruh_pasien_keluarga,
                'pengaruh_pasien_keluarga_ket' => $this->pengaruh_pasien_keluarga === 'Ya' ? $this->pengaruh_pasien_keluarga_ket : null,
                'pengaruh_pekerjaan' => $this->pengaruh_pekerjaan,
                'pengaruh_pekerjaan_ket' => $this->pengaruh_pekerjaan === 'Ya' ? $this->pengaruh_pekerjaan_ket : null,
                'pengaruh_keuangan' => $this->pengaruh_keuangan,
                'pengaruh_keuangan_ket' => $this->pengaruh_keuangan === 'Ya' ? $this->pengaruh_keuangan_ket : null,

                'antisipasi_masalah' => $this->antisipasi_masalah,
                'antisipasi_masalah_ket' => $this->antisipasi_masalah === 'Ya' ? $this->antisipasi_masalah_ket : null,
                'bantuan_diperlukan' => array_values(array_filter($this->bantuan_diperlukan ?? [])),
                'bantuan_lainnya' => $this->bantuan_lainnya,

                'ada_yang_membantu' => $this->ada_yang_membantu,
                'ada_yang_membantu_ket' => $this->ada_yang_membantu_ket,
                'tinggal_sendiri' => $this->tinggal_sendiri,
                'tinggal_sendiri_ket' => $this->tinggal_sendiri === 'Ya' ? $this->tinggal_sendiri_ket : null,
                'peralatan_medis' => $this->peralatan_medis,
                'peralatan_medis_ket' => $this->peralatan_medis === 'Ya' ? $this->peralatan_medis_ket : null,
                'alat_bantu' => $this->alat_bantu,
                'alat_bantu_ket' => $this->alat_bantu === 'Ya' ? $this->alat_bantu_ket : null,
                'perawatan_khusus' => $this->perawatan_khusus,
                'perawatan_khusus_ket' => $this->perawatan_khusus === 'Ya' ? $this->perawatan_khusus_ket : null,
                'masalah_kebutuhan_pribadi' => $this->masalah_kebutuhan_pribadi,
                'masalah_kebutuhan_pribadi_ket' => $this->masalah_kebutuhan_pribadi === 'Ya' ? $this->masalah_kebutuhan_pribadi_ket : null,
                'nyeri_kronis' => $this->nyeri_kronis,
                'nyeri_kronis_ket' => $this->nyeri_kronis === 'Ya' ? $this->nyeri_kronis_ket : null,
                'edukasi_kesehatan' => $this->edukasi_kesehatan,
                'edukasi_kesehatan_ket' => $this->edukasi_kesehatan === 'Ya' ? $this->edukasi_kesehatan_ket : null,
                'ketrampilan_khusus' => $this->ketrampilan_khusus,
                'ketrampilan_khusus_ket' => $this->ketrampilan_khusus === 'Ya' ? $this->ketrampilan_khusus_ket : null,

                'tgl_ttd' => $this->tgl_ttd ?: now()->format('Y-m-d'),
                'nama_perawat' => $this->nama_perawat ?: Auth::user()?->name,
                'user' => Auth::id() ?? '0',
                'pic' => Auth::user()?->name ?? 'System',
            ]
        );

        $this->showModal = false;
        $this->dispatch('refreshPage');
        return flash('Discharge Planning Rawat Inap (RM11-RI) berhasil disimpan.', 'success');
    }

    public function hapus()
    {
        if ($this->planning) {
            $this->planning->delete();
            $this->planning = null;
            $this->loadData();
            $this->dispatch('refreshPage');
            return flash('Discharge Planning Rawat Inap berhasil dihapus.', 'success');
        }
    }

    public function render()
    {
        return view('livewire.ranap.modal-discharge-planning-ranap');
    }
}
