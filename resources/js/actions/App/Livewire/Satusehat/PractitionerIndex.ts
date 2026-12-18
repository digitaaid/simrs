import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Satusehat\PractitionerIndex::__invoke
 * @see app/Livewire/Satusehat/PractitionerIndex.php:7
 * @route '/satusehat/practitioner'
 */
const PractitionerIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PractitionerIndex.url(options),
    method: 'get',
})

PractitionerIndex.definition = {
    methods: ["get","head"],
    url: '/satusehat/practitioner',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Satusehat\PractitionerIndex::__invoke
 * @see app/Livewire/Satusehat/PractitionerIndex.php:7
 * @route '/satusehat/practitioner'
 */
PractitionerIndex.url = (options?: RouteQueryOptions) => {
    return PractitionerIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Satusehat\PractitionerIndex::__invoke
 * @see app/Livewire/Satusehat/PractitionerIndex.php:7
 * @route '/satusehat/practitioner'
 */
PractitionerIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PractitionerIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Satusehat\PractitionerIndex::__invoke
 * @see app/Livewire/Satusehat/PractitionerIndex.php:7
 * @route '/satusehat/practitioner'
 */
PractitionerIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PractitionerIndex.url(options),
    method: 'head',
})
export default PractitionerIndex