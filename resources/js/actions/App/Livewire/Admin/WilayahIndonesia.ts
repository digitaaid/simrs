import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Admin\WilayahIndonesia::__invoke
 * @see app/Livewire/Admin/WilayahIndonesia.php:7
 * @route '/wilayah-indonesia'
 */
const WilayahIndonesia = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: WilayahIndonesia.url(options),
    method: 'get',
})

WilayahIndonesia.definition = {
    methods: ["get","head"],
    url: '/wilayah-indonesia',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Admin\WilayahIndonesia::__invoke
 * @see app/Livewire/Admin/WilayahIndonesia.php:7
 * @route '/wilayah-indonesia'
 */
WilayahIndonesia.url = (options?: RouteQueryOptions) => {
    return WilayahIndonesia.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Admin\WilayahIndonesia::__invoke
 * @see app/Livewire/Admin/WilayahIndonesia.php:7
 * @route '/wilayah-indonesia'
 */
WilayahIndonesia.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: WilayahIndonesia.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Admin\WilayahIndonesia::__invoke
 * @see app/Livewire/Admin/WilayahIndonesia.php:7
 * @route '/wilayah-indonesia'
 */
WilayahIndonesia.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: WilayahIndonesia.url(options),
    method: 'head',
})
export default WilayahIndonesia