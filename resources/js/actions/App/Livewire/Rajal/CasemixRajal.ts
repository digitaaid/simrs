import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Rajal\CasemixRajal::__invoke
 * @see app/Livewire/Rajal/CasemixRajal.php:7
 * @route '/rajal/casemix'
 */
const CasemixRajal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: CasemixRajal.url(options),
    method: 'get',
})

CasemixRajal.definition = {
    methods: ["get","head"],
    url: '/rajal/casemix',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rajal\CasemixRajal::__invoke
 * @see app/Livewire/Rajal/CasemixRajal.php:7
 * @route '/rajal/casemix'
 */
CasemixRajal.url = (options?: RouteQueryOptions) => {
    return CasemixRajal.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Rajal\CasemixRajal::__invoke
 * @see app/Livewire/Rajal/CasemixRajal.php:7
 * @route '/rajal/casemix'
 */
CasemixRajal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: CasemixRajal.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Rajal\CasemixRajal::__invoke
 * @see app/Livewire/Rajal/CasemixRajal.php:7
 * @route '/rajal/casemix'
 */
CasemixRajal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: CasemixRajal.url(options),
    method: 'head',
})
export default CasemixRajal