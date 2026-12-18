import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
import rajal from './rajal'
import igdB554cd from './igd'
import ranap7ac389 from './ranap'
/**
* @see \App\Livewire\Igd\KeperawatanIgd::__invoke
 * @see app/Livewire/Igd/KeperawatanIgd.php:7
 * @route '/igd/keperawatan'
 */
export const igd = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(options),
    method: 'get',
})

igd.definition = {
    methods: ["get","head"],
    url: '/igd/keperawatan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Igd\KeperawatanIgd::__invoke
 * @see app/Livewire/Igd/KeperawatanIgd.php:7
 * @route '/igd/keperawatan'
 */
igd.url = (options?: RouteQueryOptions) => {
    return igd.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Igd\KeperawatanIgd::__invoke
 * @see app/Livewire/Igd/KeperawatanIgd.php:7
 * @route '/igd/keperawatan'
 */
igd.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Igd\KeperawatanIgd::__invoke
 * @see app/Livewire/Igd/KeperawatanIgd.php:7
 * @route '/igd/keperawatan'
 */
igd.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: igd.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Ranap\KeperawatanRanap::__invoke
 * @see app/Livewire/Ranap/KeperawatanRanap.php:7
 * @route '/ranap/keperawatan'
 */
export const ranap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(options),
    method: 'get',
})

ranap.definition = {
    methods: ["get","head"],
    url: '/ranap/keperawatan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Ranap\KeperawatanRanap::__invoke
 * @see app/Livewire/Ranap/KeperawatanRanap.php:7
 * @route '/ranap/keperawatan'
 */
ranap.url = (options?: RouteQueryOptions) => {
    return ranap.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Ranap\KeperawatanRanap::__invoke
 * @see app/Livewire/Ranap/KeperawatanRanap.php:7
 * @route '/ranap/keperawatan'
 */
ranap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Ranap\KeperawatanRanap::__invoke
 * @see app/Livewire/Ranap/KeperawatanRanap.php:7
 * @route '/ranap/keperawatan'
 */
ranap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ranap.url(options),
    method: 'head',
})
const keperawatan = {
    rajal: Object.assign(rajal, rajal),
igd: Object.assign(igd, igdB554cd),
ranap: Object.assign(ranap, ranap7ac389),
}

export default keperawatan