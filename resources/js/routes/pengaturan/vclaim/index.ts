import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Vclaim\PengaturanVclaimIndex::__invoke
 * @see app/Livewire/Bpjs/Vclaim/PengaturanVclaimIndex.php:7
 * @route '/bpjs/vclaim/pengaturan'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/pengaturan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Vclaim\PengaturanVclaimIndex::__invoke
 * @see app/Livewire/Bpjs/Vclaim/PengaturanVclaimIndex.php:7
 * @route '/bpjs/vclaim/pengaturan'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\PengaturanVclaimIndex::__invoke
 * @see app/Livewire/Bpjs/Vclaim/PengaturanVclaimIndex.php:7
 * @route '/bpjs/vclaim/pengaturan'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\PengaturanVclaimIndex::__invoke
 * @see app/Livewire/Bpjs/Vclaim/PengaturanVclaimIndex.php:7
 * @route '/bpjs/vclaim/pengaturan'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const vclaim = {
    index: Object.assign(index, index),
}

export default vclaim