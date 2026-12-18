import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
import rajal from './rajal'
import igdB554cd from './igd'
import ranap7ac389 from './ranap'
/**
* @see \App\Livewire\Igd\PendaftaranIgd::__invoke
 * @see app/Livewire/Igd/PendaftaranIgd.php:7
 * @route '/igd/pendaftaran'
 */
export const igd = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(options),
    method: 'get',
})

igd.definition = {
    methods: ["get","head"],
    url: '/igd/pendaftaran',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Igd\PendaftaranIgd::__invoke
 * @see app/Livewire/Igd/PendaftaranIgd.php:7
 * @route '/igd/pendaftaran'
 */
igd.url = (options?: RouteQueryOptions) => {
    return igd.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Igd\PendaftaranIgd::__invoke
 * @see app/Livewire/Igd/PendaftaranIgd.php:7
 * @route '/igd/pendaftaran'
 */
igd.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Igd\PendaftaranIgd::__invoke
 * @see app/Livewire/Igd/PendaftaranIgd.php:7
 * @route '/igd/pendaftaran'
 */
igd.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: igd.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Ranap\PendaftaranRanap::__invoke
 * @see app/Livewire/Ranap/PendaftaranRanap.php:7
 * @route '/ranap/pendaftaran'
 */
export const ranap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(options),
    method: 'get',
})

ranap.definition = {
    methods: ["get","head"],
    url: '/ranap/pendaftaran',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Ranap\PendaftaranRanap::__invoke
 * @see app/Livewire/Ranap/PendaftaranRanap.php:7
 * @route '/ranap/pendaftaran'
 */
ranap.url = (options?: RouteQueryOptions) => {
    return ranap.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Ranap\PendaftaranRanap::__invoke
 * @see app/Livewire/Ranap/PendaftaranRanap.php:7
 * @route '/ranap/pendaftaran'
 */
ranap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Ranap\PendaftaranRanap::__invoke
 * @see app/Livewire/Ranap/PendaftaranRanap.php:7
 * @route '/ranap/pendaftaran'
 */
ranap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ranap.url(options),
    method: 'head',
})
const pendaftaran = {
    rajal: Object.assign(rajal, rajal),
igd: Object.assign(igd, igdB554cd),
ranap: Object.assign(ranap, ranap7ac389),
}

export default pendaftaran