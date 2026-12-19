import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Kasir\PelayananKasir::__invoke
 * @see app/Livewire/Kasir/PelayananKasir.php:7
 * @route '/pelayanan-kasir'
 */
const PelayananKasir = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PelayananKasir.url(options),
    method: 'get',
})

PelayananKasir.definition = {
    methods: ["get","head"],
    url: '/pelayanan-kasir',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Kasir\PelayananKasir::__invoke
 * @see app/Livewire/Kasir/PelayananKasir.php:7
 * @route '/pelayanan-kasir'
 */
PelayananKasir.url = (options?: RouteQueryOptions) => {
    return PelayananKasir.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Kasir\PelayananKasir::__invoke
 * @see app/Livewire/Kasir/PelayananKasir.php:7
 * @route '/pelayanan-kasir'
 */
PelayananKasir.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PelayananKasir.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Kasir\PelayananKasir::__invoke
 * @see app/Livewire/Kasir/PelayananKasir.php:7
 * @route '/pelayanan-kasir'
 */
PelayananKasir.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PelayananKasir.url(options),
    method: 'head',
})
export default PelayananKasir