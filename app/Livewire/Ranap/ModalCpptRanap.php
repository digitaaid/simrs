<?php

namespace App\Livewire\Ranap;

use App\Models\CpptRanap;
use App\Models\Dokter;
use App\Models\Kunjungan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class ModalCpptRanap extends Component
{
    public $kunjungan;
    public $inputs;
    public $dokters = [];
    public $showModal = false;

    public $cpptId;
    public $tgl_input;
    public $profesi;
    public $nama_ppa;
    public $subjective;
    public $objective;
    public $assessment;
    public $plan;
    public $sasaran;
    public $instruksi;
    public $dokter_dpjp;
    public $review_dpjp;
    public $verifikasi_dpjp_tgl;
    public $status_verifikasi = false;

    protected $listeners = ['refreshPage' => 'loadData'];

    public function mount(Kunjungan $kunjungan)
    {
        $this->kunjungan = $kunjungan->loadMissing(['dokters', 'asesmenranap']);
        $this->dokters = Dokter::orderBy('nama')->pluck('nama', 'nama')->toArray();
        $this->loadData();
    }

    public function loadData()
    {
        $this->inputs = CpptRanap::where('kunjungan_id', $this->kunjungan->id)
            ->orderBy('tgl_input', 'asc')
            ->get();
    }

    public function inputCppt()
    {
        $this->resetForm();
        $this->tgl_input = now()->format('Y-m-d\TH:i');
        $this->nama_ppa = Auth::user()?->name;
        $this->dokter_dpjp = $this->kunjungan->asesmenranap?->dokter_dpjp
            ?? $this->kunjungan->dokters?->nama;
        $this->showModal = true;
    }

    public function tutupModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    protected function resetForm()
    {
        $this->reset([
            'cpptId',
            'tgl_input',
            'profesi',
            'nama_ppa',
            'subjective',
            'objective',
            'assessment',
            'plan',
            'sasaran',
            'instruksi',
            'dokter_dpjp',
            'review_dpjp',
            'verifikasi_dpjp_tgl',
            'status_verifikasi',
        ]);
        $this->resetValidation();
    }

    public function simpan()
    {
        $this->validate([
            'tgl_input' => 'required',
            'profesi' => 'required|string',
        ], [
            'tgl_input.required' => 'Tanggal & Jam wajib diisi.',
            'profesi.required' => 'Profesional Pemberi Asuhan (PPA) wajib dipilih.',
        ]);

        if (!Schema::hasColumn('cppt_ranaps', 'sasaran')) {
            return flash('Kolom baru pada tabel cppt_ranaps belum dimigrasi. Silakan jalankan: php artisan migrate', 'danger');
        }

        CpptRanap::updateOrCreate(
            ['id' => $this->cpptId],
            [
                'kunjungan_id' => $this->kunjungan->id,
                'kodekunjungan' => $this->kunjungan->kode,
                'norm' => $this->kunjungan->norm,
                'tgl_input' => Carbon::parse($this->tgl_input)->format('Y-m-d H:i:s'),
                'profesi' => $this->profesi,
                'nama_ppa' => $this->nama_ppa ?: Auth::user()?->name,
                'subjective' => $this->subjective,
                'objective' => $this->objective,
                'assessment' => $this->assessment,
                'plan' => $this->plan,
                'sasaran' => $this->sasaran,
                'instruksi' => $this->instruksi,
                'dokter_dpjp' => $this->dokter_dpjp,
                'review_dpjp' => $this->review_dpjp,
                'verifikasi_dpjp_tgl' => $this->verifikasi_dpjp_tgl
                    ? Carbon::parse($this->verifikasi_dpjp_tgl)->format('Y-m-d H:i:s')
                    : null,
                'status_verifikasi' => (bool) ($this->status_verifikasi || $this->verifikasi_dpjp_tgl),
                'user' => Auth::id() ?? '0',
                'pic' => Auth::user()?->name ?? 'System',
            ]
        );

        $this->showModal = false;
        $this->resetForm();
        $this->loadData();
        $this->dispatch('refreshPage');
        return flash('CPPT Rawat Inap (RM6-RI) berhasil disimpan.', 'success');
    }

    public function editCppt($id)
    {
        $this->resetForm();
        $cppt = CpptRanap::findOrFail($id);
        $this->cpptId = $cppt->id;
        $this->tgl_input = $cppt->tgl_input ? Carbon::parse($cppt->tgl_input)->format('Y-m-d\TH:i') : null;
        $this->profesi = $cppt->profesi;
        $this->nama_ppa = $cppt->nama_ppa ?: $cppt->pic;
        $this->subjective = $cppt->subjective;
        $this->objective = $cppt->objective;
        $this->assessment = $cppt->assessment;
        $this->plan = $cppt->plan;
        $this->sasaran = $cppt->sasaran;
        $this->instruksi = $cppt->instruksi;
        $this->dokter_dpjp = $cppt->dokter_dpjp;
        $this->review_dpjp = $cppt->review_dpjp;
        $this->verifikasi_dpjp_tgl = $cppt->verifikasi_dpjp_tgl
            ? Carbon::parse($cppt->verifikasi_dpjp_tgl)->format('Y-m-d\TH:i')
            : null;
        $this->status_verifikasi = (bool) $cppt->status_verifikasi;
        $this->showModal = true;
    }

    public function verifikasiDpjp($id)
    {
        if (!Schema::hasColumn('cppt_ranaps', 'status_verifikasi')) {
            return flash('Kolom verifikasi belum dimigrasi. Silakan jalankan: php artisan migrate', 'danger');
        }

        $cppt = CpptRanap::findOrFail($id);
        $dpjp = $cppt->dokter_dpjp
            ?: ($this->kunjungan->asesmenranap?->dokter_dpjp ?? $this->kunjungan->dokters?->nama ?? Auth::user()?->name);

        $cppt->update([
            'dokter_dpjp' => $dpjp,
            'verifikasi_dpjp_tgl' => now(),
            'status_verifikasi' => true,
        ]);

        $this->loadData();
        $this->dispatch('refreshPage');
        return flash('CPPT berhasil diverifikasi oleh DPJP.', 'success');
    }

    public function hapusCppt($id)
    {
        $cppt = CpptRanap::findOrFail($id);
        $cppt->delete();
        $this->loadData();
        $this->dispatch('refreshPage');
        return flash('CPPT Rawat Inap berhasil dihapus.', 'success');
    }

    public function render()
    {
        return view('livewire.ranap.modal-cppt-ranap');
    }
}
