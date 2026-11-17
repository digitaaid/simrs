<?php

namespace App\Livewire\Satusehat;

use App\Http\Controllers\CondititionController;
use App\Http\Controllers\SatuSehatController;
use App\Models\Kunjungan;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class CondititionIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $tanggalperiksa;
    public $search = '';

    public $showDetailModal = false;
    public $detailTitle = '';
    public $detailJson = '';

    public function mount()
    {
        $this->tanggalperiksa = now()->format('Y-m-d');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingTanggalperiksa()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Kunjungan::with(['pasien', 'units', 'dokters', 'asesmenrajal'])
            ->whereDate('tgl_masuk', $this->tanggalperiksa);

        if ($this->search) {
            $search = '%' . $this->search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', $search)
                    ->orWhere('norm', 'like', $search)
                    ->orWhere('nama', 'like', $search)
                    ->orWhere('idencounter', 'like', $search);
            });
        }

        $kunjungans = $query->orderBy('tgl_masuk', 'desc')->paginate(15);

        return view('livewire.satusehat.conditition-index', compact('kunjungans'))
            ->title('Satu Sehat - Condition');
    }

    public function createCondition($kode)
    {
        $kunjungan = Kunjungan::with(['pasien', 'asesmenrajal'])->firstWhere('kode', $kode);
        if (!$kunjungan) {
            flash('Data kunjungan tidak ditemukan.', 'danger');
            return;
        }

        $pasien = $kunjungan->pasien;
        $asesmen = $kunjungan->asesmenrajal;

        if (empty($pasien?->idpatient)) {
            flash('Pasien belum memiliki IHS Number (idpatient). Sync Patient terlebih dahulu.', 'danger');
            return;
        }
        if (empty($kunjungan->idencounter)) {
            flash('Kunjungan belum memiliki Encounter ID. Kirim Encounter terlebih dahulu.', 'danger');
            return;
        }
        if (empty($asesmen?->icd1)) {
            flash('Diagnosa ICD-10 (icd1) pada asesmen belum diisi.', 'warning');
            return;
        }

        $parts = explode(' - ', $asesmen->icd1, 2);
        $request = new Request([
            'patient_id' => $pasien->idpatient,
            'patient_name' => $pasien->nama,
            'encounter_id' => $kunjungan->idencounter,
            'code_idc10' => trim($parts[0]),
            'name_icd10' => trim($parts[1] ?? $parts[0]),
        ]);

        $controller = new CondititionController();
        $res = $controller->conditition_create($request);

        if (isset($res->metadata->code) && $res->metadata->code == 200) {
            flash('Condition berhasil dikirim ke Satu Sehat (ID: ' . ($res->response->id ?? '-') . ')', 'success');
        } else {
            $msg = $res->metadata->message ?? 'Gagal mengirim Condition ke Satu Sehat';
            flash($msg, 'danger');
        }
    }

    public function getConditionByEncounter($idencounter)
    {
        if (empty($idencounter)) {
            flash('Kunjungan belum memiliki Encounter ID.', 'warning');
            return;
        }

        $api = new SatuSehatController();
        $response = $api->sendSatuSehatRequest('GET', '/Condition?encounter=' . $idencounter);
        $res = $api->responseSatuSehat($response->json());

        if ($res->metadata->code == 200) {
            $this->detailTitle = 'Condition di Satu Sehat (Encounter: ' . $idencounter . ')';
            $this->detailJson = json_encode($res->response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
            $this->showDetailModal = true;
        } else {
            flash($res->metadata->message, 'danger');
        }
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->detailJson = '';
    }
}
