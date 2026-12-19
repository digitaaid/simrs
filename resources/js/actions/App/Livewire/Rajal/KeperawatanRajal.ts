import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Rajal\KeperawatanRajal::__invoke
 * @see app/Livewire/Rajal/KeperawatanRajal.php:7
 * @route '/rajal/keperawatan'
 */
const KeperawatanRajal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KeperawatanRajal.url(options),
    method: 'get',
})

KeperawatanRajal.definition = {
    methods: ["get","head"],
    url: '/rajal/keperawatan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rajal\KeperawatanRajal::__invoke
 * @see app/Livewire/Rajal/KeperawatanRajal.php:7
 * @route '/rajal/keperawatan'
 */
KeperawatanRajal.url = (options?: RouteQueryOptions) => {
    return KeperawatanRajal.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Rajal\KeperawatanRajal::__invoke
 * @see app/Livewire/Rajal/KeperawatanRajal.php:7
 * @route '/rajal/keperawatan'
 */
KeperawatanRajal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KeperawatanRajal.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Rajal\KeperawatanRajal::__invoke
 * @see app/Livewire/Rajal/KeperawatanRajal.php:7
 * @route '/rajal/keperawatan'
 */
KeperawatanRajal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: KeperawatanRajal.url(options),
    method: 'head',
})
export default KeperawatanRajal