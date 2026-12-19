import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Rajal\KasirRajal::__invoke
 * @see app/Livewire/Rajal/KasirRajal.php:7
 * @route '/rajal/kasir'
 */
const KasirRajal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KasirRajal.url(options),
    method: 'get',
})

KasirRajal.definition = {
    methods: ["get","head"],
    url: '/rajal/kasir',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rajal\KasirRajal::__invoke
 * @see app/Livewire/Rajal/KasirRajal.php:7
 * @route '/rajal/kasir'
 */
KasirRajal.url = (options?: RouteQueryOptions) => {
    return KasirRajal.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Rajal\KasirRajal::__invoke
 * @see app/Livewire/Rajal/KasirRajal.php:7
 * @route '/rajal/kasir'
 */
KasirRajal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KasirRajal.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Rajal\KasirRajal::__invoke
 * @see app/Livewire/Rajal/KasirRajal.php:7
 * @route '/rajal/kasir'
 */
KasirRajal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: KasirRajal.url(options),
    method: 'head',
})
export default KasirRajal