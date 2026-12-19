import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
import rajal from './rajal'
import igdB554cd from './igd'
import ranap7ac389 from './ranap'
/**
* @see \App\Livewire\Igd\PemeriksaanIgd::__invoke
 * @see app/Livewire/Igd/PemeriksaanIgd.php:7
 * @route '/igd/pemeriksaan'
 */
export const igd = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(options),
    method: 'get',
})

igd.definition = {
    methods: ["get","head"],
    url: '/igd/pemeriksaan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Igd\PemeriksaanIgd::__invoke
 * @see app/Livewire/Igd/PemeriksaanIgd.php:7
 * @route '/igd/pemeriksaan'
 */
igd.url = (options?: RouteQueryOptions) => {
    return igd.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Igd\PemeriksaanIgd::__invoke
 * @see app/Livewire/Igd/PemeriksaanIgd.php:7
 * @route '/igd/pemeriksaan'
 */
igd.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Igd\PemeriksaanIgd::__invoke
 * @see app/Livewire/Igd/PemeriksaanIgd.php:7
 * @route '/igd/pemeriksaan'
 */
igd.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: igd.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Ranap\PemeriksaanRanap::__invoke
 * @see app/Livewire/Ranap/PemeriksaanRanap.php:7
 * @route '/ranap/pemeriksaan'
 */
export const ranap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(options),
    method: 'get',
})

ranap.definition = {
    methods: ["get","head"],
    url: '/ranap/pemeriksaan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Ranap\PemeriksaanRanap::__invoke
 * @see app/Livewire/Ranap/PemeriksaanRanap.php:7
 * @route '/ranap/pemeriksaan'
 */
ranap.url = (options?: RouteQueryOptions) => {
    return ranap.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Ranap\PemeriksaanRanap::__invoke
 * @see app/Livewire/Ranap/PemeriksaanRanap.php:7
 * @route '/ranap/pemeriksaan'
 */
ranap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Ranap\PemeriksaanRanap::__invoke
 * @see app/Livewire/Ranap/PemeriksaanRanap.php:7
 * @route '/ranap/pemeriksaan'
 */
ranap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ranap.url(options),
    method: 'head',
})
const pemeriksaan = {
    rajal: Object.assign(rajal, rajal),
igd: Object.assign(igd, igdB554cd),
ranap: Object.assign(ranap, ranap7ac389),
}

export default pemeriksaan