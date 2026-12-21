<?php

declare(strict_types=1);

namespace App\Livewire\Terminologi;

use App\Services\TerminologiService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TerminologiIndex extends Component
{
    public string $type = 'snomed';

    public ?string $errorMessage = null;

    public string $query = '';

    public string $source = 'all';

    public string $domain = 'all';

    public string $productType = 'farmasi';

    public string $scope = 'observation';

    public string $mode = 'code';

    public int $limit = 25;

    public int $offset = 0;

    public int $page = 1;

    public array $results = [];

    public int $total = 0;

    public bool $searched = false;

    // Lookup Detail Modal
    public string $lookupCodeInput = '';

    public ?array $detailItem = null;

    public ?string $detailType = null;

    public ?string $detailCode = null;

    public bool $showDetailModal = false;

    /**
     * Metadata tampilan per tipe terminologi.
     *
     * @var array<string, array{title: string, label: string, icon: string, placeholder: string, lookupPlaceholder: string}>
     */
    private const META = [
        'snomed' => [
            'title' => 'Terminologi SNOMED CT',
            'label' => 'SNOMED CT',
            'icon' => 'fas fa-notes-medical',
            'placeholder' => 'Contoh: fever, headache, diabetes',
            'lookupPlaceholder' => '386661006',
        ],
        'kfa' => [
            'title' => 'Terminologi KFA',
            'label' => 'KFA (Kamus Farmasi & Alkes)',
            'icon' => 'fas fa-pills',
            'placeholder' => 'Contoh: paracetamol, amoxicillin',
            'lookupPlaceholder' => '93001001',
        ],
        'loinc' => [
            'title' => 'Terminologi LOINC',
            'label' => 'LOINC',
            'icon' => 'fas fa-vials',
            'placeholder' => 'Contoh: hemoglobin, glucose, leukocyte',
            'lookupPlaceholder' => '718-7',
        ],
        'kptl' => [
            'title' => 'Terminologi KPTL',
            'label' => 'KPTL',
            'icon' => 'fas fa-procedures',
            'placeholder' => 'Contoh: 12027 atau nama tindakan',
            'lookupPlaceholder' => '12027',
        ],
        'icd10' => [
            'title' => 'Terminologi ICD-10',
            'label' => 'ICD-10',
            'icon' => 'fas fa-diagnoses',
            'placeholder' => 'Contoh: A09, fever, hypertension',
            'lookupPlaceholder' => 'A09',
        ],
        'icd9' => [
            'title' => 'Terminologi ICD-9',
            'label' => 'ICD-9',
            'icon' => 'fas fa-stethoscope',
            'placeholder' => 'Contoh: 99.04, appendectomy, transfusion',
            'lookupPlaceholder' => '99.04',
        ],
    ];

    public function mount(string $type = 'snomed'): void
    {
        $this->authorizeAccess();

        if (! in_array($type, TerminologiService::SUPPORTED_TYPES, true)) {
            abort(404);
        }

        $this->type = $type;
        $this->limit = in_array($type, ['kfa', 'kptl'], true) ? 20 : 25;
    }

    public function testKoneksi(TerminologiService $service): void
    {
        $this->authorizeAccess();
        $this->errorMessage = null;

        $token = $service->getToken(true);
        if ($token) {
            $this->dispatch('terminologi-toast', type: 'success', message: 'Koneksi & token API Terminologi berhasil diverifikasi.');

            return;
        }

        $this->errorMessage = 'Gagal terhubung atau mendapatkan token dari API Terminologi.';
        $this->dispatch('terminologi-toast', type: 'error', message: $this->errorMessage);
    }

    public function search(TerminologiService $service, int $offsetOrPage = 0): void
    {
        $this->authorizeAccess();
        $this->errorMessage = null;
        $this->query = trim($this->query);
        $label = $this->meta()['label'];

        $this->validate([
            'query' => 'required|string|min:2',
        ], [
            'query.required' => "Kata kunci {$label} wajib diisi.",
            'query.min' => "Kata kunci {$label} minimal 2 karakter.",
        ]);

        $this->searched = true;

        if ($this->type === 'kfa') {
            $this->page = max(1, $offsetOrPage);
        } else {
            $this->offset = max(0, $offsetOrPage);
        }

        $res = $service->search($this->type, $this->buildSearchParams());

        if (! $res['ok']) {
            $this->results = [];
            $this->total = 0;
            $this->errorMessage = $res['message'];
            $this->dispatch('terminologi-toast', type: 'error', message: $res['message']);

            return;
        }

        $this->results = $service->extractItems($res['data']);
        $this->total = $service->extractTotal($res['data'], count($this->results));
        $this->notifySearchResult(count($this->results), $label);
    }

    public function lookupByInput(TerminologiService $service): void
    {
        $this->authorizeAccess();
        $code = trim($this->lookupCodeInput);

        if ($code === '') {
            $this->dispatch('terminologi-toast', type: 'warning', message: 'Masukkan kode yang ingin di-lookup terlebih dahulu.');

            return;
        }

        $this->lookupCode($service, $code);
    }

    public function lookupCode(TerminologiService $service, string $code): void
    {
        $this->authorizeAccess();
        $this->errorMessage = null;

        $res = $service->lookup($this->type, $code, $this->source);
        if (! $res['ok']) {
            $this->dispatch('terminologi-toast', type: 'error', message: $res['message']);

            return;
        }

        $detail = $service->extractDetail($res['data']);
        if (! $detail) {
            $this->dispatch('terminologi-toast', type: 'warning', message: "Detail kode {$code} tidak ditemukan.");

            return;
        }

        $this->detailType = $this->meta()['label'];
        $this->detailCode = $code;
        $this->detailItem = $detail;
        $this->showDetailModal = true;
    }

    public function closeDetailModal(): void
    {
        $this->showDetailModal = false;
        $this->detailItem = null;
        $this->detailType = null;
        $this->detailCode = null;
    }

    public function resetForm(): void
    {
        $this->errorMessage = null;
        $this->lookupCodeInput = '';
        $this->reset(['query', 'results', 'total', 'offset', 'searched']);
        $this->page = 1;
    }

    /**
     * Bangun parameter query sesuai tipe terminologi aktif.
     *
     * @return array<string, mixed>
     */
    private function buildSearchParams(): array
    {
        return match ($this->type) {
            'snomed' => [
                'q' => $this->query,
                'source' => $this->source,
                'domain' => $this->domain,
                'count' => $this->limit,
                'offset' => $this->offset,
            ],
            'kfa' => [
                'q' => $this->query,
                'source' => $this->source,
                'product_type' => $this->productType,
                'page' => $this->page,
                'size' => $this->limit,
            ],
            'loinc' => [
                'q' => $this->query,
                'source' => $this->source,
                'scope' => $this->scope,
                'count' => $this->limit,
                'offset' => $this->offset,
            ],
            'kptl' => [
                'q' => $this->query,
                'source' => $this->source,
                'mode' => $this->mode,
                'limit' => $this->limit,
                'offset' => $this->offset,
            ],
            default => [
                'q' => $this->query,
                'source' => $this->source,
                'count' => $this->limit,
                'offset' => $this->offset,
            ],
        };
    }

    /**
     * @return array{title: string, label: string, icon: string, placeholder: string, lookupPlaceholder: string}
     */
    private function meta(): array
    {
        return self::META[$this->type] ?? self::META['snomed'];
    }

    private function notifySearchResult(int $count, string $label): void
    {
        if ($count === 0) {
            $this->dispatch('terminologi-toast', type: 'info', message: "Tidak ada data {$label} yang cocok.");

            return;
        }

        $this->dispatch('terminologi-toast', type: 'success', message: "Ditemukan {$count} data {$label}.");
    }

    private function authorizeAccess(): void
    {
        $user = Auth::user();
        if (! $user || ! $user->hasAnyPermission(['inacbg', 'satusehat', 'rekam-medis'])) {
            abort(403, 'Anda tidak memiliki akses ke menu Terminologi.');
        }
    }

    public function render()
    {
        $meta = $this->meta();

        return view('livewire.terminologi.terminologi-index', [
            'meta' => $meta,
        ])->title($meta['title']);
    }
}
