import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Rajal\CasemixRajal::__invoke
 * @see app/Livewire/Rajal/CasemixRajal.php:7
 * @route '/rajal/casemix'
 */
export const rajal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal.url(options),
    method: 'get',
})

rajal.definition = {
    methods: ["get","head"],
    url: '/rajal/casemix',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rajal\CasemixRajal::__invoke
 * @see app/Livewire/Rajal/CasemixRajal.php:7
 * @route '/rajal/casemix'
 */
rajal.url = (options?: RouteQueryOptions) => {
    return rajal.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Rajal\CasemixRajal::__invoke
 * @see app/Livewire/Rajal/CasemixRajal.php:7
 * @route '/rajal/casemix'
 */
rajal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Rajal\CasemixRajal::__invoke
 * @see app/Livewire/Rajal/CasemixRajal.php:7
 * @route '/rajal/casemix'
 */
rajal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajal.url(options),
    method: 'head',
})
const casemix = {
    rajal: Object.assign(rajal, rajal),
}

export default casemix