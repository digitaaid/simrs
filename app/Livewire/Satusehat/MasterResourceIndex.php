<?php

namespace App\Livewire\Satusehat;

use App\Http\Controllers\SatuSehatController;
use App\Models\PengaturanSatuSehat;
use Livewire\Component;

class MasterResourceIndex extends Component
{
    public $search = '';
    public $selectedCategory = 'ALL';
    public $selectedMethod = 'ALL';

    // Tester / Inspector state
    public $activeName = '';
    public $activeCategory = '';
    public $requestMethod = 'GET';
    public $requestUrl = '';
    public $requestBody = '';
    public $requestHeaders = [];
    public $exampleResponses = [];

    public $responseStatus = null;
    public $responseBody = '';
    public $showTesterModal = false;

    protected function loadPostmanCollection(): array
    {
        $path = public_path('satusehat/00. FHIR Resource - Contoh Penggunaan.postman_collection.json');
        if (!file_exists($path)) {
            return [];
        }

        $json = json_decode(file_get_contents($path), true);
        if (!is_array($json) || empty($json['item'])) {
            return [];
        }

        $pengaturan = PengaturanSatuSehat::first();
        $baseUrl = rtrim($pengaturan->baseUrl ?? 'https://api-satusehat-stg.dto.kemkes.go.id/fhir-r4/v1', '/');
        $authUrl = rtrim($pengaturan->authUrl ?? 'https://api-satusehat-stg.dto.kemkes.go.id/oauth2/v1', '/');
        $orgId = $pengaturan->kode ?? '';

        $items = [];
        $index = 0;

        $walk = function (array $nodes, string $category) use (&$walk, &$items, &$index, $baseUrl, $authUrl, $orgId) {
            foreach ($nodes as $node) {
                if (isset($node['item']) && is_array($node['item'])) {
                    $subCat = $category === '' ? $node['name'] : ($category === 'Resource' ? $node['name'] : $category);
                    $walk($node['item'], $subCat);
                    continue;
                }

                if (!isset($node['request'])) {
                    continue;
                }

                $req = $node['request'];
                $method = strtoupper($req['method'] ?? 'GET');
                $rawUrl = is_array($req['url'] ?? null)
                    ? ($req['url']['raw'] ?? '')
                    : ($req['url'] ?? '');

                $resolvedUrl = str_replace(
                    ['{{base_url}}', '{{auth_url}}', '{{Org_id}}'],
                    [$baseUrl, $authUrl, $orgId],
                    $rawUrl
                );

                $bodyRaw = $req['body']['raw'] ?? '';
                if ($bodyRaw && $orgId) {
                    $bodyRaw = str_replace('{{Org_id}}', $orgId, $bodyRaw);
                }

                $headers = [];
                foreach ($req['header'] ?? [] as $h) {
                    if (!empty($h['key']) && empty($h['disabled'])) {
                        $headers[$h['key']] = $h['value'] ?? '';
                    }
                }

                $examples = [];
                foreach ($node['response'] ?? [] as $resp) {
                    $examples[] = [
                        'name' => $resp['name'] ?? 'Example',
                        'code' => $resp['code'] ?? '',
                        'status' => $resp['status'] ?? '',
                        'body' => $resp['body'] ?? '',
                    ];
                }

                $items[] = [
                    'id' => $index++,
                    'category' => $category ?: 'Umum',
                    'name' => $node['name'] ?? 'Unnamed',
                    'method' => $method,
                    'raw_url' => $rawUrl,
                    'resolved_url' => $resolvedUrl,
                    'body' => $bodyRaw,
                    'headers' => $headers,
                    'examples' => $examples,
                ];
            }
        };

        $walk($json['item'], '');

        return $items;
    }

    public function openTester(int $id)
    {
        $items = $this->loadPostmanCollection();
        $found = collect($items)->firstWhere('id', $id);
        if (!$found) {
            flash('Item master resource tidak ditemukan.', 'danger');
            return;
        }

        $this->activeName = $found['name'];
        $this->activeCategory = $found['category'];
        $this->requestMethod = $found['method'];
        $this->requestUrl = $found['resolved_url'];
        $this->requestBody = $found['body'];
        $this->requestHeaders = $found['headers'];
        $this->exampleResponses = $found['examples'];
        $this->responseStatus = null;
        $this->responseBody = '';
        $this->showTesterModal = true;
    }

    public function closeTesterModal()
    {
        $this->showTesterModal = false;
    }

    public function sendRequest()
    {
        if (empty($this->requestUrl)) {
            flash('URL endpoint tidak boleh kosong.', 'warning');
            return;
        }

        try {
            $api = new SatuSehatController();
            $method = strtoupper($this->requestMethod);

            if (str_contains($this->requestUrl, '/accesstoken')) {
                $res = $api->token_generate();
                $this->responseStatus = $res->getStatusCode();
                $this->responseBody = json_encode($res->getData(true), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
                return;
            }

            $payload = null;
            if (in_array($method, ['POST', 'PUT', 'PATCH']) && trim($this->requestBody) !== '') {
                if ($method === 'PATCH') {
                    $payload = $this->requestBody;
                } else {
                    $decoded = json_decode($this->requestBody, true);
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        flash('Format JSON Body tidak valid: ' . json_last_error_msg(), 'danger');
                        return;
                    }
                    $payload = $decoded;
                }
            }

            $headers = $this->requestHeaders;
            if ($method === 'PATCH' && empty($headers['Content-Type'])) {
                $headers['Content-Type'] = 'application/json-patch+json';
            }

            $httpResponse = $api->sendSatuSehatRequest($method, $this->requestUrl, $payload, $headers);
            $this->responseStatus = $httpResponse->status();

            $json = $httpResponse->json();
            $this->responseBody = is_array($json)
                ? json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
                : $httpResponse->body();
        } catch (\Throwable $th) {
            $this->responseStatus = 500;
            $this->responseBody = $th->getMessage();
        }
    }

    public function render()
    {
        $allItems = $this->loadPostmanCollection();
        $categories = collect($allItems)->pluck('category')->unique()->values()->all();

        $filtered = collect($allItems)->filter(function ($item) {
            if ($this->selectedCategory !== 'ALL' && $item['category'] !== $this->selectedCategory) {
                return false;
            }
            if ($this->selectedMethod !== 'ALL' && $item['method'] !== $this->selectedMethod) {
                return false;
            }
            if ($this->search !== '') {
                $q = strtolower($this->search);
                return str_contains(strtolower($item['name']), $q)
                    || str_contains(strtolower($item['category']), $q)
                    || str_contains(strtolower($item['raw_url']), $q);
            }
            return true;
        })->values();

        return view('livewire.satusehat.master-resource-index', [
            'items' => $filtered,
            'categories' => $categories,
            'totalResources' => count($allItems),
            'totalCategories' => count($categories),
        ])->title('Data Master FHIR Satu Sehat');
    }
}
