import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Pendaftaran\MonitoringRajal::__invoke
 * @see app/Livewire/Pendaftaran/MonitoringRajal.php:7
 * @route '/rajal/monitoring'
 */
export const rajal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal.url(options),
    method: 'get',
})

rajal.definition = {
    methods: ["get","head"],
    url: '/rajal/monitoring',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Pendaftaran\MonitoringRajal::__invoke
 * @see app/Livewire/Pendaftaran/MonitoringRajal.php:7
 * @route '/rajal/monitoring'
 */
rajal.url = (options?: RouteQueryOptions) => {
    return rajal.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Pendaftaran\MonitoringRajal::__invoke
 * @see app/Livewire/Pendaftaran/MonitoringRajal.php:7
 * @route '/rajal/monitoring'
 */
rajal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Pendaftaran\MonitoringRajal::__invoke
 * @see app/Livewire/Pendaftaran/MonitoringRajal.php:7
 * @route '/rajal/monitoring'
 */
rajal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajal.url(options),
    method: 'head',
})
const monitoring = {
    rajal: Object.assign(rajal, rajal),
}

export default monitoring