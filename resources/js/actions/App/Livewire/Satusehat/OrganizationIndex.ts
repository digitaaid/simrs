import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Satusehat\OrganizationIndex::__invoke
 * @see app/Livewire/Satusehat/OrganizationIndex.php:7
 * @route '/satusehat/organization'
 */
const OrganizationIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: OrganizationIndex.url(options),
    method: 'get',
})

OrganizationIndex.definition = {
    methods: ["get","head"],
    url: '/satusehat/organization',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Satusehat\OrganizationIndex::__invoke
 * @see app/Livewire/Satusehat/OrganizationIndex.php:7
 * @route '/satusehat/organization'
 */
OrganizationIndex.url = (options?: RouteQueryOptions) => {
    return OrganizationIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Satusehat\OrganizationIndex::__invoke
 * @see app/Livewire/Satusehat/OrganizationIndex.php:7
 * @route '/satusehat/organization'
 */
OrganizationIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: OrganizationIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Satusehat\OrganizationIndex::__invoke
 * @see app/Livewire/Satusehat/OrganizationIndex.php:7
 * @route '/satusehat/organization'
 */
OrganizationIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: OrganizationIndex.url(options),
    method: 'head',
})
export default OrganizationIndex