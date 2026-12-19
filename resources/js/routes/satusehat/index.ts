import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
import encounter2cf0f2 from './encounter'
/**
* @see \App\Livewire\Satusehat\TokenIndex::__invoke
 * @see app/Livewire/Satusehat/TokenIndex.php:7
 * @route '/satusehat/token'
 */
export const token = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: token.url(options),
    method: 'get',
})

token.definition = {
    methods: ["get","head"],
    url: '/satusehat/token',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Satusehat\TokenIndex::__invoke
 * @see app/Livewire/Satusehat/TokenIndex.php:7
 * @route '/satusehat/token'
 */
token.url = (options?: RouteQueryOptions) => {
    return token.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Satusehat\TokenIndex::__invoke
 * @see app/Livewire/Satusehat/TokenIndex.php:7
 * @route '/satusehat/token'
 */
token.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: token.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Satusehat\TokenIndex::__invoke
 * @see app/Livewire/Satusehat/TokenIndex.php:7
 * @route '/satusehat/token'
 */
token.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: token.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Satusehat\MasterResourceIndex::__invoke
 * @see app/Livewire/Satusehat/MasterResourceIndex.php:7
 * @route '/satusehat/master-resource'
 */
export const master = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: master.url(options),
    method: 'get',
})

master.definition = {
    methods: ["get","head"],
    url: '/satusehat/master-resource',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Satusehat\MasterResourceIndex::__invoke
 * @see app/Livewire/Satusehat/MasterResourceIndex.php:7
 * @route '/satusehat/master-resource'
 */
master.url = (options?: RouteQueryOptions) => {
    return master.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Satusehat\MasterResourceIndex::__invoke
 * @see app/Livewire/Satusehat/MasterResourceIndex.php:7
 * @route '/satusehat/master-resource'
 */
master.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: master.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Satusehat\MasterResourceIndex::__invoke
 * @see app/Livewire/Satusehat/MasterResourceIndex.php:7
 * @route '/satusehat/master-resource'
 */
master.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: master.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Satusehat\PatientIndex::__invoke
 * @see app/Livewire/Satusehat/PatientIndex.php:7
 * @route '/satusehat/patient'
 */
export const patient = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: patient.url(options),
    method: 'get',
})

patient.definition = {
    methods: ["get","head"],
    url: '/satusehat/patient',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Satusehat\PatientIndex::__invoke
 * @see app/Livewire/Satusehat/PatientIndex.php:7
 * @route '/satusehat/patient'
 */
patient.url = (options?: RouteQueryOptions) => {
    return patient.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Satusehat\PatientIndex::__invoke
 * @see app/Livewire/Satusehat/PatientIndex.php:7
 * @route '/satusehat/patient'
 */
patient.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: patient.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Satusehat\PatientIndex::__invoke
 * @see app/Livewire/Satusehat/PatientIndex.php:7
 * @route '/satusehat/patient'
 */
patient.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: patient.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Satusehat\PractitionerIndex::__invoke
 * @see app/Livewire/Satusehat/PractitionerIndex.php:7
 * @route '/satusehat/practitioner'
 */
export const practitioner = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: practitioner.url(options),
    method: 'get',
})

practitioner.definition = {
    methods: ["get","head"],
    url: '/satusehat/practitioner',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Satusehat\PractitionerIndex::__invoke
 * @see app/Livewire/Satusehat/PractitionerIndex.php:7
 * @route '/satusehat/practitioner'
 */
practitioner.url = (options?: RouteQueryOptions) => {
    return practitioner.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Satusehat\PractitionerIndex::__invoke
 * @see app/Livewire/Satusehat/PractitionerIndex.php:7
 * @route '/satusehat/practitioner'
 */
practitioner.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: practitioner.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Satusehat\PractitionerIndex::__invoke
 * @see app/Livewire/Satusehat/PractitionerIndex.php:7
 * @route '/satusehat/practitioner'
 */
practitioner.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: practitioner.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Satusehat\OrganizationIndex::__invoke
 * @see app/Livewire/Satusehat/OrganizationIndex.php:7
 * @route '/satusehat/organization'
 */
export const organization = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: organization.url(options),
    method: 'get',
})

organization.definition = {
    methods: ["get","head"],
    url: '/satusehat/organization',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Satusehat\OrganizationIndex::__invoke
 * @see app/Livewire/Satusehat/OrganizationIndex.php:7
 * @route '/satusehat/organization'
 */
organization.url = (options?: RouteQueryOptions) => {
    return organization.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Satusehat\OrganizationIndex::__invoke
 * @see app/Livewire/Satusehat/OrganizationIndex.php:7
 * @route '/satusehat/organization'
 */
organization.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: organization.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Satusehat\OrganizationIndex::__invoke
 * @see app/Livewire/Satusehat/OrganizationIndex.php:7
 * @route '/satusehat/organization'
 */
organization.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: organization.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Satusehat\LocationIndex::__invoke
 * @see app/Livewire/Satusehat/LocationIndex.php:7
 * @route '/satusehat/location'
 */
export const location = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: location.url(options),
    method: 'get',
})

location.definition = {
    methods: ["get","head"],
    url: '/satusehat/location',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Satusehat\LocationIndex::__invoke
 * @see app/Livewire/Satusehat/LocationIndex.php:7
 * @route '/satusehat/location'
 */
location.url = (options?: RouteQueryOptions) => {
    return location.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Satusehat\LocationIndex::__invoke
 * @see app/Livewire/Satusehat/LocationIndex.php:7
 * @route '/satusehat/location'
 */
location.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: location.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Satusehat\LocationIndex::__invoke
 * @see app/Livewire/Satusehat/LocationIndex.php:7
 * @route '/satusehat/location'
 */
location.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: location.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Satusehat\EncounterIndex::__invoke
 * @see app/Livewire/Satusehat/EncounterIndex.php:7
 * @route '/satusehat/encounter'
 */
export const encounter = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: encounter.url(options),
    method: 'get',
})

encounter.definition = {
    methods: ["get","head"],
    url: '/satusehat/encounter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Satusehat\EncounterIndex::__invoke
 * @see app/Livewire/Satusehat/EncounterIndex.php:7
 * @route '/satusehat/encounter'
 */
encounter.url = (options?: RouteQueryOptions) => {
    return encounter.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Satusehat\EncounterIndex::__invoke
 * @see app/Livewire/Satusehat/EncounterIndex.php:7
 * @route '/satusehat/encounter'
 */
encounter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: encounter.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Satusehat\EncounterIndex::__invoke
 * @see app/Livewire/Satusehat/EncounterIndex.php:7
 * @route '/satusehat/encounter'
 */
encounter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: encounter.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Satusehat\CondititionIndex::__invoke
 * @see app/Livewire/Satusehat/CondititionIndex.php:7
 * @route '/satusehat/condition'
 */
export const condition = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: condition.url(options),
    method: 'get',
})

condition.definition = {
    methods: ["get","head"],
    url: '/satusehat/condition',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Satusehat\CondititionIndex::__invoke
 * @see app/Livewire/Satusehat/CondititionIndex.php:7
 * @route '/satusehat/condition'
 */
condition.url = (options?: RouteQueryOptions) => {
    return condition.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Satusehat\CondititionIndex::__invoke
 * @see app/Livewire/Satusehat/CondititionIndex.php:7
 * @route '/satusehat/condition'
 */
condition.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: condition.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Satusehat\CondititionIndex::__invoke
 * @see app/Livewire/Satusehat/CondititionIndex.php:7
 * @route '/satusehat/condition'
 */
condition.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: condition.url(options),
    method: 'head',
})
const satusehat = {
    token: Object.assign(token, token),
master: Object.assign(master, master),
patient: Object.assign(patient, patient),
practitioner: Object.assign(practitioner, practitioner),
organization: Object.assign(organization, organization),
location: Object.assign(location, location),
encounter: Object.assign(encounter, encounter2cf0f2),
condition: Object.assign(condition, condition),
}

export default satusehat