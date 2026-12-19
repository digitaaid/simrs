import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Farmasi\ObatIndex::__invoke
 * @see app/Livewire/Farmasi/ObatIndex.php:7
 * @route '/farmasi/obat'
 */
const ObatIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ObatIndex.url(options),
    method: 'get',
})

ObatIndex.definition = {
    methods: ["get","head"],
    url: '/farmasi/obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\ObatIndex::__invoke
 * @see app/Livewire/Farmasi/ObatIndex.php:7
 * @route '/farmasi/obat'
 */
ObatIndex.url = (options?: RouteQueryOptions) => {
    return ObatIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\ObatIndex::__invoke
 * @see app/Livewire/Farmasi/ObatIndex.php:7
 * @route '/farmasi/obat'
 */
ObatIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ObatIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\ObatIndex::__invoke
 * @see app/Livewire/Farmasi/ObatIndex.php:7
 * @route '/farmasi/obat'
 */
ObatIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ObatIndex.url(options),
    method: 'head',
})
export default ObatIndex