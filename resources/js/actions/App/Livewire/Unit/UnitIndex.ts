import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Unit\UnitIndex::__invoke
 * @see app/Livewire/Unit/UnitIndex.php:7
 * @route '/unit'
 */
const UnitIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: UnitIndex.url(options),
    method: 'get',
})

UnitIndex.definition = {
    methods: ["get","head"],
    url: '/unit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Unit\UnitIndex::__invoke
 * @see app/Livewire/Unit/UnitIndex.php:7
 * @route '/unit'
 */
UnitIndex.url = (options?: RouteQueryOptions) => {
    return UnitIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Unit\UnitIndex::__invoke
 * @see app/Livewire/Unit/UnitIndex.php:7
 * @route '/unit'
 */
UnitIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: UnitIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Unit\UnitIndex::__invoke
 * @see app/Livewire/Unit/UnitIndex.php:7
 * @route '/unit'
 */
UnitIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: UnitIndex.url(options),
    method: 'head',
})
export default UnitIndex