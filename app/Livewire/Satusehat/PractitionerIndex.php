<?php

namespace App\Livewire\Satusehat;

use App\Http\Controllers\PractitionerController;
use App\Models\Dokter;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class PractitionerIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $filterSync = 'all';

    // Quick lookup Satu Sehat (by NIK / IHS)
    public $lookupType = 'nik';
    public $lookupValue = '';

    // Detail modal
    public $showDetailModal = false;
    public $detailTitle = '';
    public $detailJson = '';
    public $detailSummary = [];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterSync()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Dokter::query();

        if ($this->search) {
            $search = '%' . $this->search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', $search)
                    ->orWhere('kode', 'like', $search)
                    ->orWhere('kodejkn', 'like', $search)
                    ->orWhere('nik', 'like', $search)
                    ->orWhere('idpractitioner', 'like', $search)
                    ->orWhere('sip', 'like', $search);
            });
        }

        if ($this->filterSync === 'synced') {
            $query->whereNotNull('idpractitioner')->where('idpractitioner', '!=', '');
        } elseif ($this->filterSync === 'unsynced') {
            $query->where(function ($q) {
                $q->whereNull('idpractitioner')->orWhere('idpractitioner', '');
            });
        }

        $dokters = $query->orderBy('nama', 'asc')->paginate(15);

        $totalDokter = Dokter::count();
        $totalSynced = Dokter::whereNotNull('idpractitioner')->where('idpractitioner', '!=', '')->count();
        $totalUnsynced = $totalDokter - $totalSynced;

        return view('livewire.satusehat.practitioner-index', compact(
            'dokters',
            'totalDokter',
            'totalSynced',
            'totalUnsynced'
        ))->title('Satu Sehat - Practitioner');
    }

    /**
     * GET: Cari langsung di server Satu Sehat berdasarkan NIK atau IHS/Nakes HIS Number.
     */
    public function cariSatuSehat()
    {
        if (empty($this->lookupValue)) {
            flash('Masukkan NIK atau Practitioner ID terlebih dahulu.', 'warning');
            return;
        }

        $api = new PractitionerController();
        if ($this->lookupType === 'ihs') {
            $res = $api->practitioner_by_id(new Request(['idpractitioner' => trim($this->lookupValue)]));
        } else {
            $res = $api->practitioner_by_nik(new Request(['nik' => trim($this->lookupValue)]));
        }

        if ($res->metadata->code == 200) {
            $this->openDetailFromResponse(
                'Hasil Pencarian Satu Sehat (' . strtoupper($this->lookupType) . ': ' . $this->lookupValue . ')',
                $res->response
            );
        } else {
            flash($res->metadata->message, 'danger');
        }
    }

    /**
     * GET: Sync Practitioner ID (idpractitioner) dari Satu Sehat ke database lokal berdasarkan NIK dokter.
     */
    public function syncByNik($id)
    {
        $dokter = Dokter::find($id);
        if (!$dokter || empty($dokter->nik)) {
            flash('Dokter tidak ditemukan atau belum memiliki NIK.', 'danger');
            return;
        }

        $api = new PractitionerController();
        $res = $api->get_practitioner_id(new Request(['nik' => $dokter->nik]));

        if ($res->metadata->code == 200) {
            $newId = $res->response->entry[0]->resource->id ?? null;
            flash('Berhasil sync Practitioner ID (' . $newId . ') untuk ' . $dokter->nama, 'success');
        } else {
            flash($res->metadata->message, 'danger');
        }
    }

    /**
     * GET: Lihat detail resource Practitioner dari Satu Sehat.
     */
    public function getPractitionerDetail($id)
    {
        $dokter = Dokter::find($id);
        if (!$dokter) {
            flash('Data dokter tidak ditemukan.', 'danger');
            return;
        }

        $api = new PractitionerController();
        if (!empty($dokter->idpractitioner)) {
            $res = $api->practitioner_by_id(new Request(['idpractitioner' => $dokter->idpractitioner]));
        } elseif (!empty($dokter->nik)) {
            $res = $api->practitioner_by_nik(new Request(['nik' => $dokter->nik]));
        } else {
            flash('Dokter belum memiliki NIK maupun Practitioner ID.', 'warning');
            return;
        }

        if ($res->metadata->code == 200) {
            $this->openDetailFromResponse(
                'Detail Satu Sehat - ' . $dokter->nama . ' (' . ($dokter->idpractitioner ?: $dokter->nik) . ')',
                $res->response
            );
        } else {
            flash($res->metadata->message, 'danger');
        }
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->detailJson = '';
        $this->detailSummary = [];
    }

    protected function openDetailFromResponse(string $title, $responseData)
    {
        $resource = $responseData->entry[0]->resource ?? $responseData;

        $strNumber = '-';
        if (!empty($resource->qualification[0]->identifier[0]->value)) {
            $strNumber = $resource->qualification[0]->identifier[0]->value;
        }

        $this->detailSummary = [
            'id' => $resource->id ?? '-',
            'nama' => $resource->name[0]->text ?? '-',
            'gender' => $resource->gender ?? '-',
            'birthDate' => $resource->birthDate ?? '-',
            'str' => $strNumber,
            'city' => $resource->address[0]->city ?? '-',
        ];

        $this->detailTitle = $title;
        $this->detailJson = json_encode($responseData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        $this->showDetailModal = true;
    }
}
