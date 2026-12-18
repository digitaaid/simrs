import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Igd\PemeriksaanIgd::__invoke
 * @see app/Livewire/Igd/PemeriksaanIgd.php:7
 * @route '/igd/pemeriksaan'
 */
const PemeriksaanIgd = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PemeriksaanIgd.url(options),
    method: 'get',
})

PemeriksaanIgd.definition = {
    methods: ["get","head"],
    url: '/igd/pemeriksaan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Igd\PemeriksaanIgd::__invoke
 * @see app/Livewire/Igd/PemeriksaanIgd.php:7
 * @route '/igd/pemeriksaan'
 */
PemeriksaanIgd.url = (options?: RouteQueryOptions) => {
    return PemeriksaanIgd.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Igd\PemeriksaanIgd::__invoke
 * @see app/Livewire/Igd/PemeriksaanIgd.php:7
 * @route '/igd/pemeriksaan'
 */
PemeriksaanIgd.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PemeriksaanIgd.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Igd\PemeriksaanIgd::__invoke
 * @see app/Livewire/Igd/PemeriksaanIgd.php:7
 * @route '/igd/pemeriksaan'
 */
PemeriksaanIgd.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PemeriksaanIgd.url(options),
    method: 'head',
})
export default PemeriksaanIgd