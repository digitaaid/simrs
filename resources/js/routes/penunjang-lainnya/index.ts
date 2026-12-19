import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Penunjang\HasilPenunjangIndex::__invoke
 * @see app/Livewire/Penunjang/HasilPenunjangIndex.php:7
 * @route '/penunjang-lainnya'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/penunjang-lainnya',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Penunjang\HasilPenunjangIndex::__invoke
 * @see app/Livewire/Penunjang/HasilPenunjangIndex.php:7
 * @route '/penunjang-lainnya'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Penunjang\HasilPenunjangIndex::__invoke
 * @see app/Livewire/Penunjang/HasilPenunjangIndex.php:7
 * @route '/penunjang-lainnya'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Penunjang\HasilPenunjangIndex::__invoke
 * @see app/Livewire/Penunjang/HasilPenunjangIndex.php:7
 * @route '/penunjang-lainnya'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const penunjangLainnya = {
    index: Object.assign(index, index),
}

export default penunjangLainnya