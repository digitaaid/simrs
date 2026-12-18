import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Antrian\PengaturanAntrianIndex::__invoke
 * @see app/Livewire/Bpjs/Antrian/PengaturanAntrianIndex.php:7
 * @route '/bpjs/antrian/pengaturan'
 */
const PengaturanAntrianIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PengaturanAntrianIndex.url(options),
    method: 'get',
})

PengaturanAntrianIndex.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/pengaturan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Antrian\PengaturanAntrianIndex::__invoke
 * @see app/Livewire/Bpjs/Antrian/PengaturanAntrianIndex.php:7
 * @route '/bpjs/antrian/pengaturan'
 */
PengaturanAntrianIndex.url = (options?: RouteQueryOptions) => {
    return PengaturanAntrianIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Antrian\PengaturanAntrianIndex::__invoke
 * @see app/Livewire/Bpjs/Antrian/PengaturanAntrianIndex.php:7
 * @route '/bpjs/antrian/pengaturan'
 */
PengaturanAntrianIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PengaturanAntrianIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Antrian\PengaturanAntrianIndex::__invoke
 * @see app/Livewire/Bpjs/Antrian/PengaturanAntrianIndex.php:7
 * @route '/bpjs/antrian/pengaturan'
 */
PengaturanAntrianIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PengaturanAntrianIndex.url(options),
    method: 'head',
})
export default PengaturanAntrianIndex