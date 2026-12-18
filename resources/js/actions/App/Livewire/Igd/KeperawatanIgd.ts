import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Igd\KeperawatanIgd::__invoke
 * @see app/Livewire/Igd/KeperawatanIgd.php:7
 * @route '/igd/keperawatan'
 */
const KeperawatanIgd = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KeperawatanIgd.url(options),
    method: 'get',
})

KeperawatanIgd.definition = {
    methods: ["get","head"],
    url: '/igd/keperawatan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Igd\KeperawatanIgd::__invoke
 * @see app/Livewire/Igd/KeperawatanIgd.php:7
 * @route '/igd/keperawatan'
 */
KeperawatanIgd.url = (options?: RouteQueryOptions) => {
    return KeperawatanIgd.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Igd\KeperawatanIgd::__invoke
 * @see app/Livewire/Igd/KeperawatanIgd.php:7
 * @route '/igd/keperawatan'
 */
KeperawatanIgd.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KeperawatanIgd.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Igd\KeperawatanIgd::__invoke
 * @see app/Livewire/Igd/KeperawatanIgd.php:7
 * @route '/igd/keperawatan'
 */
KeperawatanIgd.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: KeperawatanIgd.url(options),
    method: 'head',
})
export default KeperawatanIgd