import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Kamarbed\KamarBedIndex::__invoke
 * @see app/Livewire/Kamarbed/KamarBedIndex.php:7
 * @route '/kamar-bed'
 */
const KamarBedIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KamarBedIndex.url(options),
    method: 'get',
})

KamarBedIndex.definition = {
    methods: ["get","head"],
    url: '/kamar-bed',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Kamarbed\KamarBedIndex::__invoke
 * @see app/Livewire/Kamarbed/KamarBedIndex.php:7
 * @route '/kamar-bed'
 */
KamarBedIndex.url = (options?: RouteQueryOptions) => {
    return KamarBedIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Kamarbed\KamarBedIndex::__invoke
 * @see app/Livewire/Kamarbed/KamarBedIndex.php:7
 * @route '/kamar-bed'
 */
KamarBedIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KamarBedIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Kamarbed\KamarBedIndex::__invoke
 * @see app/Livewire/Kamarbed/KamarBedIndex.php:7
 * @route '/kamar-bed'
 */
KamarBedIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: KamarBedIndex.url(options),
    method: 'head',
})
export default KamarBedIndex