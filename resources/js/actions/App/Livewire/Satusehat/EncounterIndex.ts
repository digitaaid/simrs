import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Satusehat\EncounterIndex::__invoke
 * @see app/Livewire/Satusehat/EncounterIndex.php:7
 * @route '/satusehat/encounter'
 */
const EncounterIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: EncounterIndex.url(options),
    method: 'get',
})

EncounterIndex.definition = {
    methods: ["get","head"],
    url: '/satusehat/encounter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Satusehat\EncounterIndex::__invoke
 * @see app/Livewire/Satusehat/EncounterIndex.php:7
 * @route '/satusehat/encounter'
 */
EncounterIndex.url = (options?: RouteQueryOptions) => {
    return EncounterIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Satusehat\EncounterIndex::__invoke
 * @see app/Livewire/Satusehat/EncounterIndex.php:7
 * @route '/satusehat/encounter'
 */
EncounterIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: EncounterIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Satusehat\EncounterIndex::__invoke
 * @see app/Livewire/Satusehat/EncounterIndex.php:7
 * @route '/satusehat/encounter'
 */
EncounterIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: EncounterIndex.url(options),
    method: 'head',
})
export default EncounterIndex