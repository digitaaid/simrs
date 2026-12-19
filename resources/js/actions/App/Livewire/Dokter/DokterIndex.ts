import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Dokter\DokterIndex::__invoke
 * @see app/Livewire/Dokter/DokterIndex.php:7
 * @route '/dokter'
 */
const DokterIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: DokterIndex.url(options),
    method: 'get',
})

DokterIndex.definition = {
    methods: ["get","head"],
    url: '/dokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Dokter\DokterIndex::__invoke
 * @see app/Livewire/Dokter/DokterIndex.php:7
 * @route '/dokter'
 */
DokterIndex.url = (options?: RouteQueryOptions) => {
    return DokterIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Dokter\DokterIndex::__invoke
 * @see app/Livewire/Dokter/DokterIndex.php:7
 * @route '/dokter'
 */
DokterIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: DokterIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Dokter\DokterIndex::__invoke
 * @see app/Livewire/Dokter/DokterIndex.php:7
 * @route '/dokter'
 */
DokterIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: DokterIndex.url(options),
    method: 'head',
})
export default DokterIndex