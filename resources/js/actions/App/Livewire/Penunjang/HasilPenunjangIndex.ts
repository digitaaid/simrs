import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Penunjang\HasilPenunjangIndex::__invoke
 * @see app/Livewire/Penunjang/HasilPenunjangIndex.php:7
 * @route '/penunjang-lainnya'
 */
const HasilPenunjangIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: HasilPenunjangIndex.url(options),
    method: 'get',
})

HasilPenunjangIndex.definition = {
    methods: ["get","head"],
    url: '/penunjang-lainnya',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Penunjang\HasilPenunjangIndex::__invoke
 * @see app/Livewire/Penunjang/HasilPenunjangIndex.php:7
 * @route '/penunjang-lainnya'
 */
HasilPenunjangIndex.url = (options?: RouteQueryOptions) => {
    return HasilPenunjangIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Penunjang\HasilPenunjangIndex::__invoke
 * @see app/Livewire/Penunjang/HasilPenunjangIndex.php:7
 * @route '/penunjang-lainnya'
 */
HasilPenunjangIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: HasilPenunjangIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Penunjang\HasilPenunjangIndex::__invoke
 * @see app/Livewire/Penunjang/HasilPenunjangIndex.php:7
 * @route '/penunjang-lainnya'
 */
HasilPenunjangIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: HasilPenunjangIndex.url(options),
    method: 'head',
})
export default HasilPenunjangIndex