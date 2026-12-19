<?php

namespace App\Livewire\Ranap;

use App\Models\CpptRanap;
use App\Models\Dokter;
use App\Models\Kunjungan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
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

    public $feedbackMessage;
    public $feedbackType = 'success';

    public function mount(Kunjungan $kunjungan)
    {
        $relations = ['dokters'];
        if (Schema::hasTable('asesmen_ranaps')) {
            $relations[] = 'asesmenranap';
        }
        $this->kunjungan = $kunjungan->loadMissing($relations);
        $this->dokters = Dokter::orderBy('nama')->pluck('nama', 'nama')->toArray();
        $this->loadData();
    }

    public function loadData()
    {
        if (!Schema::hasTable('cppt_ranaps')) {
            $this->inputs = collect();
            return;
        }

        $this->inputs = CpptRanap::where('kunjungan_id', $this->kunjungan->id)
            ->orderBy('tgl_input', 'asc')
            ->get();
    }

    public function inputCppt()
    {
        $this->resetForm();
        $this->feedbackMessage = null;
        $this->tgl_input = now()->format('Y-m-d\TH:i');
        $this->nama_ppa = Auth::user()?->name;
        $this->dokter_dpjp = (Schema::hasTable('asesmen_ranaps') ? $this->kunjungan->asesmenranap?->dokter_dpjp : null)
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
        $this->feedbackMessage = null;

        $this->validate([
            'tgl_input' => 'required|date',
            'profesi' => 'required|string',
        ], [
            'tgl_input.required' => 'Tanggal & Jam wajib diisi.',
            'tgl_input.date' => 'Format Tanggal & Jam tidak valid.',
            'profesi.required' => 'Profesional Pemberi Asuhan (PPA) wajib dipilih.',
        ]);

        if (!Schema::hasTable('cppt_ranaps')) {
            $msg = 'Tabel cppt_ranaps belum dimigrasi. Silakan jalankan: php artisan migrate';
            $this->setFeedback($msg, 'danger');
            flash($msg, 'danger');
            return;
        }

        try {
            $payload = [
                'kunjungan_id' => $this->kunjungan->id,
                'kodekunjungan' => $this->kunjungan->kode ?? '-',
                'norm' => $this->kunjungan->norm ?? '-',
                'tgl_input' => Carbon::parse($this->tgl_input)->format('Y-m-d H:i:s'),
                'profesi' => $this->profesi,
                'subjective' => $this->subjective,
                'objective' => $this->objective,
                'assessment' => $this->assessment,
                'plan' => $this->plan,
                'instruksi' => $this->instruksi,
                'dokter_dpjp' => $this->dokter_dpjp,
                'user' => (string) (Auth::id() ?? '0'),
                'pic' => Auth::user()?->name ?? 'System',
            ];

            if (Schema::hasColumn('cppt_ranaps', 'nama_ppa')) {
                $payload['nama_ppa'] = $this->nama_ppa ?: Auth::user()?->name;
            }
            if (Schema::hasColumn('cppt_ranaps', 'sasaran')) {
                $payload['sasaran'] = $this->sasaran;
            }
            if (Schema::hasColumn('cppt_ranaps', 'review_dpjp')) {
                $payload['review_dpjp'] = $this->review_dpjp;
            }
            if (Schema::hasColumn('cppt_ranaps', 'verifikasi_dpjp_tgl')) {
                $payload['verifikasi_dpjp_tgl'] = $this->verifikasi_dpjp_tgl
                    ? Carbon::parse($this->verifikasi_dpjp_tgl)->format('Y-m-d H:i:s')
                    : null;
            }
            if (Schema::hasColumn('cppt_ranaps', 'status_verifikasi')) {
                $payload['status_verifikasi'] = (bool) ($this->status_verifikasi || $this->verifikasi_dpjp_tgl);
            }

            CpptRanap::updateOrCreate(
                ['id' => $this->cpptId],
                $payload
            );

            $this->showModal = false;
            $this->resetForm();
            $this->loadData();
            $this->dispatch('refreshPage');

            $msg = 'CPPT Rawat Inap (RM6-RI) berhasil disimpan.';
            $this->setFeedback($msg, 'success');
            flash($msg, 'success');
        } catch (\Throwable $e) {
            Log::error('Gagal menyimpan CPPT Rawat Inap', [
                'kunjungan_id' => $this->kunjungan?->id,
                'error' => $e->getMessage(),
            ]);
            $msg = 'Gagal menyimpan CPPT Rawat Inap: ' . $e->getMessage();
            $this->setFeedback($msg, 'danger');
            flash($msg, 'danger');
        }
    }

    protected function setFeedback(string $message, string $type = 'success'): void
    {
        $this->feedbackMessage = $message;
        $this->feedbackType = $type;
    }

    public function clearFeedback(): void
    {
        $this->feedbackMessage = null;
    }

    public function editCppt($id)
    {
        $this->resetForm();
        $this->feedbackMessage = null;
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
            $msg = 'Kolom verifikasi belum dimigrasi. Silakan jalankan: php artisan migrate';
            $this->setFeedback($msg, 'danger');
            flash($msg, 'danger');
            return;
        }

        try {
            $cppt = CpptRanap::findOrFail($id);
            $dpjp = $cppt->dokter_dpjp
                ?: ((Schema::hasTable('asesmen_ranaps') ? $this->kunjungan->asesmenranap?->dokter_dpjp : null)
                    ?? $this->kunjungan->dokters?->nama
                    ?? Auth::user()?->name);

            $cppt->update([
                'dokter_dpjp' => $dpjp,
                'verifikasi_dpjp_tgl' => now(),
                'status_verifikasi' => true,
            ]);

            $this->loadData();
            $this->dispatch('refreshPage');

            $msg = 'CPPT berhasil diverifikasi oleh DPJP.';
            $this->setFeedback($msg, 'success');
            flash($msg, 'success');
        } catch (\Throwable $e) {
            Log::error('Gagal verifikasi DPJP CPPT Rawat Inap', ['error' => $e->getMessage()]);
            $msg = 'Gagal verifikasi CPPT: ' . $e->getMessage();
            $this->setFeedback($msg, 'danger');
            flash($msg, 'danger');
        }
    }

    public function hapusCppt($id)
    {
        try {
            $cppt = CpptRanap::findOrFail($id);
            $cppt->delete();
            $this->loadData();
            $this->dispatch('refreshPage');

            $msg = 'CPPT Rawat Inap berhasil dihapus.';
            $this->setFeedback($msg, 'success');
            flash($msg, 'success');
        } catch (\Throwable $e) {
            Log::error('Gagal menghapus CPPT Rawat Inap', ['error' => $e->getMessage()]);
            $msg = 'Gagal menghapus CPPT: ' . $e->getMessage();
            $this->setFeedback($msg, 'danger');
            flash($msg, 'danger');
        }
    }

    public function render()
    {
        return view('livewire.ranap.modal-cppt-ranap');
    }
}
