import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Perawat\PerawatIndex::__invoke
 * @see app/Livewire/Perawat/PerawatIndex.php:7
 * @route '/perawat'
 */
const PerawatIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PerawatIndex.url(options),
    method: 'get',
})

PerawatIndex.definition = {
    methods: ["get","head"],
    url: '/perawat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Perawat\PerawatIndex::__invoke
 * @see app/Livewire/Perawat/PerawatIndex.php:7
 * @route '/perawat'
 */
PerawatIndex.url = (options?: RouteQueryOptions) => {
    return PerawatIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Perawat\PerawatIndex::__invoke
 * @see app/Livewire/Perawat/PerawatIndex.php:7
 * @route '/perawat'
 */
PerawatIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PerawatIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Perawat\PerawatIndex::__invoke
 * @see app/Livewire/Perawat/PerawatIndex.php:7
 * @route '/perawat'
 */
PerawatIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PerawatIndex.url(options),
    method: 'head',
})
export default PerawatIndex