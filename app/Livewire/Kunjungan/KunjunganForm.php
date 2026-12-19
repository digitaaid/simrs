<?php

namespace App\Livewire\Kunjungan;

use App\Models\Dokter;
use App\Models\Jaminan;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;
use RealRashid\SweetAlert\Facades\Alert;

class KunjunganForm extends Component
{
    public $id;
    public $kunjungan;
    public $kode;
    public $counter = 1;
    public $tgl_masuk;
    public $tgl_pulang;
    public $jaminan;

    // Identitas pasien
    public $nomorkartu = '-';
    public $norm;
    public $nama;
    public $tgl_lahir;
    public $gender = 'L';
    public $kelas = '3';
    public $penjamin = '-';

    // Pelayanan
    public $unit;
    public $dokter;
    public $jeniskunjungan = '2';
    public $cara_masuk = 'gp';
    public $nomorreferensi;
    public $sep;

    // Diagnosa & Status
    public $diagnosa_awal;
    public $diagnosa1;
    public $diagnosa2;
    public $status = '1';
    public $status_pulang;
    public $alasan_pulang;
    public $keterangan;
    public $catatan;

    // Master & Pencarian Pasien
    public $units = [];
    public $dokters = [];
    public $jaminans = [];
    public $searchPasienResults = [];

    public function mount($id = null)
    {
        $this->units = Unit::orderBy('nama')->pluck('nama', 'kode')->toArray();
        $this->dokters = Dokter::orderBy('nama')->pluck('nama', 'kode')->toArray();
        $this->jaminans = Jaminan::orderBy('nama')->pluck('nama', 'kode')->toArray();

        if ($id) {
            $kunjungan = Kunjungan::findOrFail($id);
            $this->kunjungan = $kunjungan;
            $this->id = $kunjungan->id;
            $this->kode = $kunjungan->kode;
            $this->counter = $kunjungan->counter;
            $this->tgl_masuk = $kunjungan->tgl_masuk ? Carbon::parse($kunjungan->tgl_masuk)->format('Y-m-d\TH:i') : null;
            $this->tgl_pulang = $kunjungan->tgl_pulang ? Carbon::parse($kunjungan->tgl_pulang)->format('Y-m-d\TH:i') : null;
            $this->jaminan = $kunjungan->jaminan;
            $this->nomorkartu = $kunjungan->nomorkartu;
            $this->norm = $kunjungan->norm;
            $this->nama = $kunjungan->nama;
            $this->tgl_lahir = $kunjungan->tgl_lahir ? Carbon::parse($kunjungan->tgl_lahir)->format('Y-m-d') : null;
            $this->gender = $kunjungan->gender;
            $this->kelas = $kunjungan->kelas;
            $this->penjamin = $kunjungan->penjamin;
            $this->unit = $kunjungan->unit;
            $this->dokter = $kunjungan->dokter;
            $this->jeniskunjungan = (string) $kunjungan->jeniskunjungan;
            $this->cara_masuk = $kunjungan->cara_masuk;
            $this->nomorreferensi = $kunjungan->nomorreferensi;
            $this->sep = $kunjungan->sep;
            $this->diagnosa_awal = $kunjungan->diagnosa_awal;
            $this->diagnosa1 = $kunjungan->diagnosa1;
            $this->diagnosa2 = $kunjungan->diagnosa2;
            $this->status = (string) $kunjungan->status;
            $this->status_pulang = $kunjungan->status_pulang;
            $this->alasan_pulang = $kunjungan->alasan_pulang;
            $this->keterangan = $kunjungan->keterangan;
            $this->catatan = $kunjungan->catatan;
        } else {
            $this->tgl_masuk = now()->format('Y-m-d\TH:i');
            $this->jaminan = array_key_first($this->jaminans) ?: '00001';
        }
    }

    public function cariPasien()
    {
        $keyword = trim((string) $this->norm);
        if ($keyword === '') {
            flash('Masukkan No RM, NIK, atau Nama pasien terlebih dahulu.', 'warning');
            return;
        }

        $pasien = Pasien::where('norm', $keyword)->first();
        if ($pasien) {
            $this->pilihPasien($pasien->id);
            $this->searchPasienResults = [];
            return;
        }

        $this->searchPasienResults = Pasien::where('norm', 'like', '%' . $keyword . '%')
            ->orWhere('nama', 'like', '%' . $keyword . '%')
            ->orWhere('nik', 'like', '%' . $keyword . '%')
            ->orWhere('nomorkartu', 'like', '%' . $keyword . '%')
            ->limit(10)
            ->get(['id', 'norm', 'nama', 'nik', 'nomorkartu', 'tgl_lahir', 'gender'])
            ->toArray();

        if (empty($this->searchPasienResults)) {
            flash('Pasien dengan kata kunci "' . $keyword . '" tidak ditemukan.', 'danger');
        }
    }

    public function pilihPasien($pasienId)
    {
        $pasien = Pasien::find($pasienId);
        if (!$pasien) {
            return;
        }

        $this->norm = $pasien->norm;
        $this->nama = $pasien->nama;
        $this->nomorkartu = $pasien->nomorkartu ?: '-';
        $this->tgl_lahir = $pasien->tgl_lahir ? Carbon::parse($pasien->tgl_lahir)->format('Y-m-d') : null;
        $this->gender = $pasien->gender ?: 'L';
        $this->kelas = $pasien->hakkelas ?: '3';
        $this->penjamin = $pasien->jenispeserta ?: '-';

        if (!$this->id) {
            $this->counter = Kunjungan::nextCounter($pasien->norm);
        }

        $this->searchPasienResults = [];
        flash('Data pasien ' . $pasien->nama . ' (' . $pasien->norm . ') berhasil dimuat.', 'success');
    }

    public function store()
    {
        $this->validate([
            'kode' => 'nullable|string|max:100|unique:kunjungans,kode,' . ($this->id ?: 'NULL') . ',id',
            'counter' => 'required|integer|min:1',
            'tgl_masuk' => 'required|date',
            'tgl_pulang' => 'nullable|date|after_or_equal:tgl_masuk',
            'jaminan' => 'required|string|max:50',
            'nomorkartu' => 'required|string|max:50',
            'norm' => 'required|string|max:50',
            'nama' => 'required|string|max:255',
            'tgl_lahir' => 'required|date',
            'gender' => 'required|in:L,P',
            'kelas' => 'required|string|max:50',
            'penjamin' => 'required|string|max:100',
            'unit' => 'required|string|max:50',
            'dokter' => 'required|string|max:50',
            'jeniskunjungan' => 'required|in:1,2,3,4,5,6',
            'cara_masuk' => 'required|string|max:50',
            'status' => 'required|in:1,2,99',
        ]);

        if ($this->id) {
            $kunjungan = Kunjungan::findOrFail($this->id);
            $kode = trim((string) $this->kode) ?: $kunjungan->kode;
        } else {
            $kunjungan = new Kunjungan();
            $kode = trim((string) $this->kode);
            if ($kode === '') {
                $kode = 'KJ' . now()->format('YmdHis') . strtoupper(Str::random(4));
            }
            $kunjungan->user1 = Auth::user()->name ?? (string) Auth::id();
        }

        $kunjungan->kode = $kode;
        $kunjungan->counter = (int) $this->counter;
        $kunjungan->tgl_masuk = Carbon::parse($this->tgl_masuk);
        $kunjungan->tgl_pulang = $this->tgl_pulang ? Carbon::parse($this->tgl_pulang) : null;
        $kunjungan->jaminan = $this->jaminan;
        $kunjungan->nomorkartu = $this->nomorkartu ?: '-';
        $kunjungan->norm = $this->norm;
        $kunjungan->nama = $this->nama;
        $kunjungan->tgl_lahir = $this->tgl_lahir;
        $kunjungan->gender = $this->gender;
        $kunjungan->kelas = $this->kelas ?: '3';
        $kunjungan->penjamin = $this->penjamin ?: '-';
        $kunjungan->unit = $this->unit;
        $kunjungan->dokter = $this->dokter;
        $kunjungan->jeniskunjungan = $this->jeniskunjungan;
        $kunjungan->cara_masuk = $this->cara_masuk;
        $kunjungan->nomorreferensi = $this->nomorreferensi ?: null;
        $kunjungan->sep = $this->sep ?: null;
        $kunjungan->diagnosa_awal = $this->diagnosa_awal ?: null;
        $kunjungan->diagnosa1 = $this->diagnosa1 ?: null;
        $kunjungan->diagnosa2 = $this->diagnosa2 ?: null;
        $kunjungan->status = $this->status;
        $kunjungan->status_pulang = $this->status_pulang ?: null;
        $kunjungan->alasan_pulang = $this->alasan_pulang ?: null;
        $kunjungan->keterangan = $this->keterangan ?: null;
        $kunjungan->catatan = $this->catatan ?: null;
        $kunjungan->save();

        Alert::success('Success', 'Data kunjungan ' . $kunjungan->kode . ' berhasil disimpan');
        flash('Data kunjungan ' . $kunjungan->kode . ' (' . $kunjungan->nama . ') berhasil disimpan', 'success');

        return redirect()->route('kunjungan-pasien.index');
    }

    public function render()
    {
        return view('livewire.kunjungan.kunjungan-form')
            ->title($this->id ? 'Edit Kunjungan Pasien' : 'Tambah Kunjungan Pasien');
    }
}
