import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Kasir\PelayananKasir::__invoke
 * @see app/Livewire/Kasir/PelayananKasir.php:7
 * @route '/pelayanan-kasir'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/pelayanan-kasir',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Kasir\PelayananKasir::__invoke
 * @see app/Livewire/Kasir/PelayananKasir.php:7
 * @route '/pelayanan-kasir'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Kasir\PelayananKasir::__invoke
 * @see app/Livewire/Kasir/PelayananKasir.php:7
 * @route '/pelayanan-kasir'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Kasir\PelayananKasir::__invoke
 * @see app/Livewire/Kasir/PelayananKasir.php:7
 * @route '/pelayanan-kasir'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const pelayananKasir = {
    index: Object.assign(index, index),
}

export default pelayananKasir