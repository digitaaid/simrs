import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Admin\HealthCheckIndex::__invoke
 * @see app/Livewire/Admin/HealthCheckIndex.php:7
 * @route '/health-check'
 */
const HealthCheckIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: HealthCheckIndex.url(options),
    method: 'get',
})

HealthCheckIndex.definition = {
    methods: ["get","head"],
    url: '/health-check',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Admin\HealthCheckIndex::__invoke
 * @see app/Livewire/Admin/HealthCheckIndex.php:7
 * @route '/health-check'
 */
HealthCheckIndex.url = (options?: RouteQueryOptions) => {
    return HealthCheckIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Admin\HealthCheckIndex::__invoke
 * @see app/Livewire/Admin/HealthCheckIndex.php:7
 * @route '/health-check'
 */
HealthCheckIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: HealthCheckIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Admin\HealthCheckIndex::__invoke
 * @see app/Livewire/Admin/HealthCheckIndex.php:7
 * @route '/health-check'
 */
HealthCheckIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: HealthCheckIndex.url(options),
    method: 'head',
})
export default HealthCheckIndex