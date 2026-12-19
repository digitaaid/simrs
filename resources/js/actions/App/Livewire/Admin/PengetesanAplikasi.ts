import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Admin\PengetesanAplikasi::__invoke
 * @see app/Livewire/Admin/PengetesanAplikasi.php:7
 * @route '/pengetesan-aplikasi'
 */
const PengetesanAplikasi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PengetesanAplikasi.url(options),
    method: 'get',
})

PengetesanAplikasi.definition = {
    methods: ["get","head"],
    url: '/pengetesan-aplikasi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Admin\PengetesanAplikasi::__invoke
 * @see app/Livewire/Admin/PengetesanAplikasi.php:7
 * @route '/pengetesan-aplikasi'
 */
PengetesanAplikasi.url = (options?: RouteQueryOptions) => {
    return PengetesanAplikasi.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Admin\PengetesanAplikasi::__invoke
 * @see app/Livewire/Admin/PengetesanAplikasi.php:7
 * @route '/pengetesan-aplikasi'
 */
PengetesanAplikasi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PengetesanAplikasi.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Admin\PengetesanAplikasi::__invoke
 * @see app/Livewire/Admin/PengetesanAplikasi.php:7
 * @route '/pengetesan-aplikasi'
 */
PengetesanAplikasi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PengetesanAplikasi.url(options),
    method: 'head',
})
export default PengetesanAplikasi