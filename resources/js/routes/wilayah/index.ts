import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Admin\WilayahIndonesia::__invoke
 * @see app/Livewire/Admin/WilayahIndonesia.php:7
 * @route '/wilayah-indonesia'
 */
export const indonesia = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indonesia.url(options),
    method: 'get',
})

indonesia.definition = {
    methods: ["get","head"],
    url: '/wilayah-indonesia',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Admin\WilayahIndonesia::__invoke
 * @see app/Livewire/Admin/WilayahIndonesia.php:7
 * @route '/wilayah-indonesia'
 */
indonesia.url = (options?: RouteQueryOptions) => {
    return indonesia.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Admin\WilayahIndonesia::__invoke
 * @see app/Livewire/Admin/WilayahIndonesia.php:7
 * @route '/wilayah-indonesia'
 */
indonesia.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indonesia.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Admin\WilayahIndonesia::__invoke
 * @see app/Livewire/Admin/WilayahIndonesia.php:7
 * @route '/wilayah-indonesia'
 */
indonesia.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: indonesia.url(options),
    method: 'head',
})
const wilayah = {
    indonesia: Object.assign(indonesia, indonesia),
}

export default wilayah