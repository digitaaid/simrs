import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Satusehat\PatientIndex::__invoke
 * @see app/Livewire/Satusehat/PatientIndex.php:7
 * @route '/satusehat/patient'
 */
const PatientIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PatientIndex.url(options),
    method: 'get',
})

PatientIndex.definition = {
    methods: ["get","head"],
    url: '/satusehat/patient',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Satusehat\PatientIndex::__invoke
 * @see app/Livewire/Satusehat/PatientIndex.php:7
 * @route '/satusehat/patient'
 */
PatientIndex.url = (options?: RouteQueryOptions) => {
    return PatientIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Satusehat\PatientIndex::__invoke
 * @see app/Livewire/Satusehat/PatientIndex.php:7
 * @route '/satusehat/patient'
 */
PatientIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PatientIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Satusehat\PatientIndex::__invoke
 * @see app/Livewire/Satusehat/PatientIndex.php:7
 * @route '/satusehat/patient'
 */
PatientIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PatientIndex.url(options),
    method: 'head',
})
export default PatientIndex