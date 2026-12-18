import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Unit\UnitIndex::__invoke
 * @see app/Livewire/Unit/UnitIndex.php:7
 * @route '/unit'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/unit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Unit\UnitIndex::__invoke
 * @see app/Livewire/Unit/UnitIndex.php:7
 * @route '/unit'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Unit\UnitIndex::__invoke
 * @see app/Livewire/Unit/UnitIndex.php:7
 * @route '/unit'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Unit\UnitIndex::__invoke
 * @see app/Livewire/Unit/UnitIndex.php:7
 * @route '/unit'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const unit = {
    index: Object.assign(index, index),
}

export default unit