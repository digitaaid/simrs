import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Ranap\KeperawatanRanap::__invoke
 * @see app/Livewire/Ranap/KeperawatanRanap.php:7
 * @route '/ranap/keperawatan'
 */
const KeperawatanRanap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KeperawatanRanap.url(options),
    method: 'get',
})

KeperawatanRanap.definition = {
    methods: ["get","head"],
    url: '/ranap/keperawatan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Ranap\KeperawatanRanap::__invoke
 * @see app/Livewire/Ranap/KeperawatanRanap.php:7
 * @route '/ranap/keperawatan'
 */
KeperawatanRanap.url = (options?: RouteQueryOptions) => {
    return KeperawatanRanap.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Ranap\KeperawatanRanap::__invoke
 * @see app/Livewire/Ranap/KeperawatanRanap.php:7
 * @route '/ranap/keperawatan'
 */
KeperawatanRanap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KeperawatanRanap.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Ranap\KeperawatanRanap::__invoke
 * @see app/Livewire/Ranap/KeperawatanRanap.php:7
 * @route '/ranap/keperawatan'
 */
KeperawatanRanap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: KeperawatanRanap.url(options),
    method: 'head',
})
export default KeperawatanRanap