import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Antrian\PengaturanAntrianIndex::__invoke
 * @see app/Livewire/Bpjs/Antrian/PengaturanAntrianIndex.php:7
 * @route '/bpjs/antrian/pengaturan'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/pengaturan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Antrian\PengaturanAntrianIndex::__invoke
 * @see app/Livewire/Bpjs/Antrian/PengaturanAntrianIndex.php:7
 * @route '/bpjs/antrian/pengaturan'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Antrian\PengaturanAntrianIndex::__invoke
 * @see app/Livewire/Bpjs/Antrian/PengaturanAntrianIndex.php:7
 * @route '/bpjs/antrian/pengaturan'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Antrian\PengaturanAntrianIndex::__invoke
 * @see app/Livewire/Bpjs/Antrian/PengaturanAntrianIndex.php:7
 * @route '/bpjs/antrian/pengaturan'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const antrian = {
    index: Object.assign(index, index),
}

export default antrian