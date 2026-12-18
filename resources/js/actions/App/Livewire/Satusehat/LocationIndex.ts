import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Satusehat\LocationIndex::__invoke
 * @see app/Livewire/Satusehat/LocationIndex.php:7
 * @route '/satusehat/location'
 */
const LocationIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LocationIndex.url(options),
    method: 'get',
})

LocationIndex.definition = {
    methods: ["get","head"],
    url: '/satusehat/location',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Satusehat\LocationIndex::__invoke
 * @see app/Livewire/Satusehat/LocationIndex.php:7
 * @route '/satusehat/location'
 */
LocationIndex.url = (options?: RouteQueryOptions) => {
    return LocationIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Satusehat\LocationIndex::__invoke
 * @see app/Livewire/Satusehat/LocationIndex.php:7
 * @route '/satusehat/location'
 */
LocationIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LocationIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Satusehat\LocationIndex::__invoke
 * @see app/Livewire/Satusehat/LocationIndex.php:7
 * @route '/satusehat/location'
 */
LocationIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: LocationIndex.url(options),
    method: 'head',
})
export default LocationIndex