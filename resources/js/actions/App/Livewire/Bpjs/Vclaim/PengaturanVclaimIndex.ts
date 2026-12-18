import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Vclaim\PengaturanVclaimIndex::__invoke
 * @see app/Livewire/Bpjs/Vclaim/PengaturanVclaimIndex.php:7
 * @route '/bpjs/vclaim/pengaturan'
 */
const PengaturanVclaimIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PengaturanVclaimIndex.url(options),
    method: 'get',
})

PengaturanVclaimIndex.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/pengaturan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Vclaim\PengaturanVclaimIndex::__invoke
 * @see app/Livewire/Bpjs/Vclaim/PengaturanVclaimIndex.php:7
 * @route '/bpjs/vclaim/pengaturan'
 */
PengaturanVclaimIndex.url = (options?: RouteQueryOptions) => {
    return PengaturanVclaimIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\PengaturanVclaimIndex::__invoke
 * @see app/Livewire/Bpjs/Vclaim/PengaturanVclaimIndex.php:7
 * @route '/bpjs/vclaim/pengaturan'
 */
PengaturanVclaimIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PengaturanVclaimIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\PengaturanVclaimIndex::__invoke
 * @see app/Livewire/Bpjs/Vclaim/PengaturanVclaimIndex.php:7
 * @route '/bpjs/vclaim/pengaturan'
 */
PengaturanVclaimIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PengaturanVclaimIndex.url(options),
    method: 'head',
})
export default PengaturanVclaimIndex