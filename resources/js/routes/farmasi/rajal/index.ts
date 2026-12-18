import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/rajal/farmasi'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rajal/farmasi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/rajal/farmasi'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/rajal/farmasi'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/rajal/farmasi'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const rajal = {
    index: Object.assign(index, index),
}

export default rajal