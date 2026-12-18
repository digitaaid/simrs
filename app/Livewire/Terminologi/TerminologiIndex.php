<?php

declare(strict_types=1);

namespace App\Livewire\Terminologi;

use App\Services\TerminologiService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Pencarian Terminologi Klinis')]
class TerminologiIndex extends Component
{
    public string $activeTab = 'snomed';

    public ?string $errorMessage = null;

    // SNOMED CT
    public string $snomedQuery = '';
    public string $snomedSource = 'all';
    public string $snomedDomain = 'all';
    public int $snomedCount = 25;
    public int $snomedOffset = 0;
    public array $snomedResults = [];
    public int $snomedTotal = 0;
    public bool $snomedSearched = false;

    // KFA
    public string $kfaQuery = '';
    public string $kfaSource = 'all';
    public string $kfaProductType = 'farmasi';
    public int $kfaPage = 1;
    public int $kfaSize = 20;
    public array $kfaResults = [];
    public int $kfaTotal = 0;
    public bool $kfaSearched = false;

    // LOINC
    public string $loincQuery = '';
    public string $loincSource = 'all';
    public string $loincScope = 'observation';
    public int $loincCount = 25;
    public int $loincOffset = 0;
    public array $loincResults = [];
    public int $loincTotal = 0;
    public bool $loincSearched = false;

    // KPTL
    public string $kptlQuery = '';
    public string $kptlSource = 'all';
    public string $kptlMode = 'code';
    public int $kptlLimit = 20;
    public int $kptlOffset = 0;
    public array $kptlResults = [];
    public int $kptlTotal = 0;
    public bool $kptlSearched = false;

    // Lookup Detail Modal
    public string $lookupCodeInput = '';
    public ?array $detailItem = null;
    public ?string $detailType = null;
    public ?string $detailCode = null;
    public bool $showDetailModal = false;

    public function mount(): void
    {
        $this->authorizeAccess();
    }

    public function switchTab(string $tab): void
    {
        if (! in_array($tab, TerminologiService::SUPPORTED_TYPES, true)) {
            return;
        }

        $this->activeTab = $tab;
        $this->errorMessage = null;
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

    public function searchSnomed(TerminologiService $service, int $offset = 0): void
    {
        $this->authorizeAccess();
        $this->errorMessage = null;
        $this->snomedQuery = trim($this->snomedQuery);

        $this->validate([
            'snomedQuery' => 'required|string|min:2',
        ], [
            'snomedQuery.required' => 'Kata kunci SNOMED CT wajib diisi.',
            'snomedQuery.min' => 'Kata kunci SNOMED CT minimal 2 karakter.',
        ]);

        $this->snomedOffset = max(0, $offset);
        $this->snomedSearched = true;

        $res = $service->search('snomed', [
            'q' => $this->snomedQuery,
            'source' => $this->snomedSource,
            'domain' => $this->snomedDomain,
            'count' => $this->snomedCount,
            'offset' => $this->snomedOffset,
        ]);

        if (! $res['ok']) {
            $this->snomedResults = [];
            $this->snomedTotal = 0;
            $this->errorMessage = $res['message'];
            $this->dispatch('terminologi-toast', type: 'error', message: $res['message']);

            return;
        }

        $this->snomedResults = $service->extractItems($res['data']);
        $this->snomedTotal = $service->extractTotal($res['data'], count($this->snomedResults));
        $this->notifySearchResult(count($this->snomedResults), 'SNOMED CT');
    }

    public function searchKfa(TerminologiService $service, int $page = 1): void
    {
        $this->authorizeAccess();
        $this->errorMessage = null;
        $this->kfaQuery = trim($this->kfaQuery);

        $this->validate([
            'kfaQuery' => 'required|string|min:2',
        ], [
            'kfaQuery.required' => 'Kata kunci KFA wajib diisi.',
            'kfaQuery.min' => 'Kata kunci KFA minimal 2 karakter.',
        ]);

        $this->kfaPage = max(1, $page);
        $this->kfaSearched = true;

        $res = $service->search('kfa', [
            'q' => $this->kfaQuery,
            'source' => $this->kfaSource,
            'product_type' => $this->kfaProductType,
            'page' => $this->kfaPage,
            'size' => $this->kfaSize,
        ]);

        if (! $res['ok']) {
            $this->kfaResults = [];
            $this->kfaTotal = 0;
            $this->errorMessage = $res['message'];
            $this->dispatch('terminologi-toast', type: 'error', message: $res['message']);

            return;
        }

        $this->kfaResults = $service->extractItems($res['data']);
        $this->kfaTotal = $service->extractTotal($res['data'], count($this->kfaResults));
        $this->notifySearchResult(count($this->kfaResults), 'KFA');
    }

    public function searchLoinc(TerminologiService $service, int $offset = 0): void
    {
        $this->authorizeAccess();
        $this->errorMessage = null;
        $this->loincQuery = trim($this->loincQuery);

        $this->validate([
            'loincQuery' => 'required|string|min:2',
        ], [
            'loincQuery.required' => 'Kata kunci LOINC wajib diisi.',
            'loincQuery.min' => 'Kata kunci LOINC minimal 2 karakter.',
        ]);

        $this->loincOffset = max(0, $offset);
        $this->loincSearched = true;

        $res = $service->search('loinc', [
            'q' => $this->loincQuery,
            'source' => $this->loincSource,
            'scope' => $this->loincScope,
            'count' => $this->loincCount,
            'offset' => $this->loincOffset,
        ]);

        if (! $res['ok']) {
            $this->loincResults = [];
            $this->loincTotal = 0;
            $this->errorMessage = $res['message'];
            $this->dispatch('terminologi-toast', type: 'error', message: $res['message']);

            return;
        }

        $this->loincResults = $service->extractItems($res['data']);
        $this->loincTotal = $service->extractTotal($res['data'], count($this->loincResults));
        $this->notifySearchResult(count($this->loincResults), 'LOINC');
    }

    public function searchKptl(TerminologiService $service, int $offset = 0): void
    {
        $this->authorizeAccess();
        $this->errorMessage = null;
        $this->kptlQuery = trim($this->kptlQuery);

        $this->validate([
            'kptlQuery' => 'required|string|min:2',
        ], [
            'kptlQuery.required' => 'Kata kunci / kode KPTL wajib diisi.',
            'kptlQuery.min' => 'Kata kunci / kode KPTL minimal 2 karakter.',
        ]);

        $this->kptlOffset = max(0, $offset);
        $this->kptlSearched = true;

        $res = $service->search('kptl', [
            'q' => $this->kptlQuery,
            'source' => $this->kptlSource,
            'mode' => $this->kptlMode,
            'limit' => $this->kptlLimit,
            'offset' => $this->kptlOffset,
        ]);

        if (! $res['ok']) {
            $this->kptlResults = [];
            $this->kptlTotal = 0;
            $this->errorMessage = $res['message'];
            $this->dispatch('terminologi-toast', type: 'error', message: $res['message']);

            return;
        }

        $this->kptlResults = $service->extractItems($res['data']);
        $this->kptlTotal = $service->extractTotal($res['data'], count($this->kptlResults));
        $this->notifySearchResult(count($this->kptlResults), 'KPTL');
    }

    public function lookupByInput(TerminologiService $service): void
    {
        $this->authorizeAccess();
        $code = trim($this->lookupCodeInput);

        if ($code === '') {
            $this->dispatch('terminologi-toast', type: 'warning', message: 'Masukkan kode yang ingin di-lookup terlebih dahulu.');

            return;
        }

        $this->lookupCode($service, $this->activeTab, $code);
    }

    public function lookupCode(TerminologiService $service, string $type, string $code): void
    {
        $this->authorizeAccess();
        $this->errorMessage = null;

        $source = match ($type) {
            'snomed' => $this->snomedSource,
            'kfa' => $this->kfaSource,
            'loinc' => $this->loincSource,
            'kptl' => $this->kptlSource,
            default => 'all',
        };

        $res = $service->lookup($type, $code, $source);
        if (! $res['ok']) {
            $this->dispatch('terminologi-toast', type: 'error', message: $res['message']);

            return;
        }

        $detail = $service->extractDetail($res['data']);
        if (! $detail) {
            $this->dispatch('terminologi-toast', type: 'warning', message: "Detail kode {$code} tidak ditemukan.");

            return;
        }

        $this->detailType = strtoupper($type);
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

    public function resetTab(): void
    {
        $this->errorMessage = null;
        $this->lookupCodeInput = '';

        match ($this->activeTab) {
            'snomed' => $this->reset(['snomedQuery', 'snomedResults', 'snomedTotal', 'snomedOffset', 'snomedSearched']),
            'kfa' => $this->reset(['kfaQuery', 'kfaResults', 'kfaTotal', 'kfaPage', 'kfaSearched']),
            'loinc' => $this->reset(['loincQuery', 'loincResults', 'loincTotal', 'loincOffset', 'loincSearched']),
            'kptl' => $this->reset(['kptlQuery', 'kptlResults', 'kptlTotal', 'kptlOffset', 'kptlSearched']),
            default => null,
        };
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
        return view('livewire.terminologi.terminologi-index');
    }
}
