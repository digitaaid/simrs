<?php

namespace App\Livewire\Ranap;

use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\ResumeKeperawatanRanap;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class ModalResumeKeperawatanRanap extends Component
{
    public $kunjungan;
    public $resume;
    public $dokters = [];
    public $showModal = false;

    public $tgl_keluar;
    public $jam_keluar;
    public $ruang_rawat;
    public $dokter_dpjp;

    // 1. Keadaan Umum
    public $suhu, $nadi, $rr, $td;
    public $diet_nutrisi = [];
    public $diet_khusus_ket;
    public $bab = [];
    public $bak = [];
    public $kateter_tgl;
    public $luka_operasi = [];
    public $luka_cairan_ket;
    public $transfer_mobilisasi = [];
    public $alat_bantu = [];
    public $alat_bantu_lain;

    // Kebidanan
    public $kontra_uterus = 'Tidak';
    public $tinggi_fundus_uteri;
    public $vulva = [];
    public $luka_perineum;
    public $lochea_jumlah;
    public $lochea_warna;
    public $lochea_bau;

    // 2. Edukasi
    public $edukasi = [];

    // 3. Diagnosa Keperawatan & 4. Anjuran
    public $diagnosa_keperawatan = ['a' => '', 'b' => '', 'c' => '', 'd' => ''];
    public $anjuran_perawatan = ['a' => '', 'b' => '', 'c' => '', 'd' => ''];

    // 5. Manajemen Nyeri
    public $nyeri_obat;
    public $nyeri_efek_samping;
    public $nyeri_bertambah;

    // 6. Barang Diserahkan
    public $barang_diserahkan = [
        'lab' => '',
        'rontgen' => '',
        'ct_scan' => '',
        'mri_mra' => '',
        'usg' => '',
        'surat_sakit' => '',
        'lainnya' => '',
        'surat_asuransi' => 'Tidak',
        'resume_pulang' => 'Ya',
        'buku_bayi' => 'Tidak',
        'kartu_gol_darah_bayi' => 'Tidak',
        'surat_lahir' => 'Tidak',
        'bayi_diserahkan_oleh' => '',
    ];

    // 7. Rencana Kontrol
    public $rencana_kontrol = [
        ['tanggal' => '', 'hari' => '', 'jam' => '', 'poliklinik' => '', 'bagian' => ''],
        ['tanggal' => '', 'hari' => '', 'jam' => '', 'poliklinik' => '', 'bagian' => ''],
    ];

    // Penyerahan
    public $tgl_penyerahan;
    public $jam_penyerahan;
    public $perawat_bidan;
    public $penerima_keluarga;

    protected $listeners = ['refreshPage' => 'loadData'];

    public function mount(Kunjungan $kunjungan)
    {
        $this->kunjungan = $kunjungan;
        $this->dokters = Dokter::orderBy('nama')->pluck('nama', 'nama')->toArray();
        $this->loadData();
    }

    public function loadData()
    {
        $this->resume = Schema::hasTable('resume_keperawatan_ranaps')
            ? ResumeKeperawatanRanap::where('kunjungan_id', $this->kunjungan->id)->first()
            : null;

        $defaultRuang = trim(
            ($this->kunjungan->beds->namaruang ?? $this->kunjungan->units->nama ?? '') .
            ($this->kunjungan->beds?->nomorbed ? ' - ' . $this->kunjungan->beds->nomorbed : '') .
            ($this->kunjungan->kelas ? ' / Kelas ' . $this->kunjungan->kelas : '')
        );

        if ($this->resume) {
            $this->tgl_keluar = $this->resume->tgl_keluar ? $this->resume->tgl_keluar->format('Y-m-d') : null;
            $this->jam_keluar = $this->resume->jam_keluar;
            $this->ruang_rawat = $this->resume->ruang_rawat ?: $defaultRuang;
            $this->dokter_dpjp = $this->resume->dokter_dpjp ?: ($this->kunjungan->dokters->nama ?? null);

            $this->suhu = $this->resume->suhu;
            $this->nadi = $this->resume->nadi;
            $this->rr = $this->resume->rr;
            $this->td = $this->resume->td;
            $this->diet_nutrisi = $this->resume->diet_nutrisi ?? [];
            $this->diet_khusus_ket = $this->resume->diet_khusus_ket;
            $this->bab = $this->resume->bab ?? [];
            $this->bak = $this->resume->bak ?? [];
            $this->kateter_tgl = $this->resume->kateter_tgl;
            $this->luka_operasi = $this->resume->luka_operasi ?? [];
            $this->luka_cairan_ket = $this->resume->luka_cairan_ket;
            $this->transfer_mobilisasi = $this->resume->transfer_mobilisasi ?? [];
            $this->alat_bantu = $this->resume->alat_bantu ?? [];
            $this->alat_bantu_lain = $this->resume->alat_bantu_lain;

            $this->kontra_uterus = $this->resume->kontra_uterus ?: 'Tidak';
            $this->tinggi_fundus_uteri = $this->resume->tinggi_fundus_uteri;
            $this->vulva = $this->resume->vulva ?? [];
            $this->luka_perineum = $this->resume->luka_perineum;
            $this->lochea_jumlah = $this->resume->lochea_jumlah;
            $this->lochea_warna = $this->resume->lochea_warna;
            $this->lochea_bau = $this->resume->lochea_bau;

            $this->edukasi = $this->resume->edukasi ?? [];
            $this->diagnosa_keperawatan = array_merge(['a' => '', 'b' => '', 'c' => '', 'd' => ''], $this->resume->diagnosa_keperawatan ?? []);
            $this->anjuran_perawatan = array_merge(['a' => '', 'b' => '', 'c' => '', 'd' => ''], $this->resume->anjuran_perawatan ?? []);

            $this->nyeri_obat = $this->resume->nyeri_obat;
            $this->nyeri_efek_samping = $this->resume->nyeri_efek_samping;
            $this->nyeri_bertambah = $this->resume->nyeri_bertambah;

            $this->barang_diserahkan = array_merge($this->barang_diserahkan, $this->resume->barang_diserahkan ?? []);
            $this->rencana_kontrol = !empty($this->resume->rencana_kontrol)
                ? $this->resume->rencana_kontrol
                : [
                    ['tanggal' => '', 'hari' => '', 'jam' => '', 'poliklinik' => '', 'bagian' => ''],
                    ['tanggal' => '', 'hari' => '', 'jam' => '', 'poliklinik' => '', 'bagian' => ''],
                ];

            $this->tgl_penyerahan = $this->resume->tgl_penyerahan ? $this->resume->tgl_penyerahan->format('Y-m-d') : now()->format('Y-m-d');
            $this->jam_penyerahan = $this->resume->jam_penyerahan ?: now()->format('H:i');
            $this->perawat_bidan = $this->resume->perawat_bidan ?: Auth::user()?->name;
            $this->penerima_keluarga = $this->resume->penerima_keluarga;
        } else {
            $this->tgl_keluar = $this->kunjungan->tgl_pulang
                ? Carbon::parse($this->kunjungan->tgl_pulang)->format('Y-m-d')
                : now()->format('Y-m-d');
            $this->jam_keluar = now()->format('H:i');
            $this->ruang_rawat = $defaultRuang;
            $this->dokter_dpjp = $this->kunjungan->dokters->nama ?? null;
            $this->tgl_penyerahan = now()->format('Y-m-d');
            $this->jam_penyerahan = now()->format('H:i');
            $this->perawat_bidan = Auth::user()?->name;
        }
    }

    public function bukaModal()
    {
        $this->loadData();
        $this->showModal = true;
    }

    public function tutupModal()
    {
        $this->showModal = false;
    }

    public function tambahBarisKontrol()
    {
        $this->rencana_kontrol[] = ['tanggal' => '', 'hari' => '', 'jam' => '', 'poliklinik' => '', 'bagian' => ''];
    }

    public function hapusBarisKontrol($index)
    {
        unset($this->rencana_kontrol[$index]);
        $this->rencana_kontrol = array_values($this->rencana_kontrol);
    }

    public function simpan()
    {
        $this->validate([
            'tgl_keluar' => 'required|date',
        ], [
            'tgl_keluar.required' => 'Tanggal keluar wajib diisi.',
        ]);

        $this->resume = ResumeKeperawatanRanap::updateOrCreate(
            [
                'kunjungan_id' => $this->kunjungan->id,
                'kodekunjungan' => $this->kunjungan->kode,
            ],
            [
                'norm' => $this->kunjungan->norm,
                'tgl_keluar' => $this->tgl_keluar,
                'jam_keluar' => $this->jam_keluar,
                'ruang_rawat' => $this->ruang_rawat,
                'dokter_dpjp' => $this->dokter_dpjp,
                'suhu' => $this->suhu,
                'nadi' => $this->nadi,
                'rr' => $this->rr,
                'td' => $this->td,
                'diet_nutrisi' => $this->diet_nutrisi,
                'diet_khusus_ket' => $this->diet_khusus_ket,
                'bab' => $this->bab,
                'bak' => $this->bak,
                'kateter_tgl' => $this->kateter_tgl,
                'luka_operasi' => $this->luka_operasi,
                'luka_cairan_ket' => $this->luka_cairan_ket,
                'transfer_mobilisasi' => $this->transfer_mobilisasi,
                'alat_bantu' => $this->alat_bantu,
                'alat_bantu_lain' => $this->alat_bantu_lain,
                'kontra_uterus' => $this->kontra_uterus,
                'tinggi_fundus_uteri' => $this->tinggi_fundus_uteri,
                'vulva' => $this->vulva,
                'luka_perineum' => $this->luka_perineum,
                'lochea_jumlah' => $this->lochea_jumlah,
                'lochea_warna' => $this->lochea_warna,
                'lochea_bau' => $this->lochea_bau,
                'edukasi' => $this->edukasi,
                'diagnosa_keperawatan' => $this->diagnosa_keperawatan,
                'anjuran_perawatan' => $this->anjuran_perawatan,
                'nyeri_obat' => $this->nyeri_obat,
                'nyeri_efek_samping' => $this->nyeri_efek_samping,
                'nyeri_bertambah' => $this->nyeri_bertambah,
                'barang_diserahkan' => $this->barang_diserahkan,
                'rencana_kontrol' => $this->rencana_kontrol,
                'tgl_penyerahan' => $this->tgl_penyerahan,
                'jam_penyerahan' => $this->jam_penyerahan,
                'perawat_bidan' => $this->perawat_bidan,
                'penerima_keluarga' => $this->penerima_keluarga,
                'user' => Auth::id(),
                'pic' => Auth::user()?->name,
            ]
        );

        $this->showModal = false;
        $this->dispatch('refreshPage');
        flash('Resume Keperawatan Pasien Pulang Rawat Inap (RM12-RI) berhasil disimpan.', 'success');
    }

    public function hapus()
    {
        if ($this->resume) {
            $this->resume->delete();
            $this->resume = null;
            $this->loadData();
            $this->dispatch('refreshPage');
            flash('Resume Keperawatan Rawat Inap berhasil dihapus.', 'success');
        }
    }

    public function render()
    {
        return view('livewire.ranap.modal-resume-keperawatan-ranap', [
            'edukasiOptions' => ResumeKeperawatanRanap::EDUKASI_OPTIONS,
        ]);
    }
}
