import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Farmasi\SatuanKemasanIndex::__invoke
 * @see app/Livewire/Farmasi/SatuanKemasanIndex.php:7
 * @route '/farmasi/satuan-kemasan'
 */
const SatuanKemasanIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: SatuanKemasanIndex.url(options),
    method: 'get',
})

SatuanKemasanIndex.definition = {
    methods: ["get","head"],
    url: '/farmasi/satuan-kemasan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\SatuanKemasanIndex::__invoke
 * @see app/Livewire/Farmasi/SatuanKemasanIndex.php:7
 * @route '/farmasi/satuan-kemasan'
 */
SatuanKemasanIndex.url = (options?: RouteQueryOptions) => {
    return SatuanKemasanIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\SatuanKemasanIndex::__invoke
 * @see app/Livewire/Farmasi/SatuanKemasanIndex.php:7
 * @route '/farmasi/satuan-kemasan'
 */
SatuanKemasanIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: SatuanKemasanIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\SatuanKemasanIndex::__invoke
 * @see app/Livewire/Farmasi/SatuanKemasanIndex.php:7
 * @route '/farmasi/satuan-kemasan'
 */
SatuanKemasanIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: SatuanKemasanIndex.url(options),
    method: 'head',
})
export default SatuanKemasanIndex