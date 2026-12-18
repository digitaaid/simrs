import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Farmasi\SatuanKemasanIndex::__invoke
 * @see app/Livewire/Farmasi/SatuanKemasanIndex.php:7
 * @route '/farmasi/satuan-kemasan'
 */
export const kemasan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kemasan.url(options),
    method: 'get',
})

kemasan.definition = {
    methods: ["get","head"],
    url: '/farmasi/satuan-kemasan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\SatuanKemasanIndex::__invoke
 * @see app/Livewire/Farmasi/SatuanKemasanIndex.php:7
 * @route '/farmasi/satuan-kemasan'
 */
kemasan.url = (options?: RouteQueryOptions) => {
    return kemasan.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\SatuanKemasanIndex::__invoke
 * @see app/Livewire/Farmasi/SatuanKemasanIndex.php:7
 * @route '/farmasi/satuan-kemasan'
 */
kemasan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kemasan.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\SatuanKemasanIndex::__invoke
 * @see app/Livewire/Farmasi/SatuanKemasanIndex.php:7
 * @route '/farmasi/satuan-kemasan'
 */
kemasan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: kemasan.url(options),
    method: 'head',
})
const satuan = {
    kemasan: Object.assign(kemasan, kemasan),
}

export default satuan