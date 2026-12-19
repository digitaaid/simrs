import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Ranap\PemeriksaanRanap::__invoke
 * @see app/Livewire/Ranap/PemeriksaanRanap.php:7
 * @route '/ranap/pemeriksaan'
 */
const PemeriksaanRanap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PemeriksaanRanap.url(options),
    method: 'get',
})

PemeriksaanRanap.definition = {
    methods: ["get","head"],
    url: '/ranap/pemeriksaan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Ranap\PemeriksaanRanap::__invoke
 * @see app/Livewire/Ranap/PemeriksaanRanap.php:7
 * @route '/ranap/pemeriksaan'
 */
PemeriksaanRanap.url = (options?: RouteQueryOptions) => {
    return PemeriksaanRanap.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Ranap\PemeriksaanRanap::__invoke
 * @see app/Livewire/Ranap/PemeriksaanRanap.php:7
 * @route '/ranap/pemeriksaan'
 */
PemeriksaanRanap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PemeriksaanRanap.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Ranap\PemeriksaanRanap::__invoke
 * @see app/Livewire/Ranap/PemeriksaanRanap.php:7
 * @route '/ranap/pemeriksaan'
 */
PemeriksaanRanap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PemeriksaanRanap.url(options),
    method: 'head',
})
export default PemeriksaanRanap