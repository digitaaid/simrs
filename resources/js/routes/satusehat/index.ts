import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
import master07b3d0 from './master'
import patient106853 from './patient'
import practitioner810d3d from './practitioner'
import organization578ad3 from './organization'
import location9f75ed from './location'
import encounter2cf0f2 from './encounter'
import conditionE2420b from './condition'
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
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::master
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:40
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
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::master
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:40
 * @route '/satusehat/master-resource'
 */
master.url = (options?: RouteQueryOptions) => {
    return master.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::master
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:40
 * @route '/satusehat/master-resource'
 */
master.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: master.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::master
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:40
 * @route '/satusehat/master-resource'
 */
master.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: master.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patient
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:109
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
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patient
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:109
 * @route '/satusehat/patient'
 */
patient.url = (options?: RouteQueryOptions) => {
    return patient.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patient
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:109
 * @route '/satusehat/patient'
 */
patient.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: patient.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patient
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:109
 * @route '/satusehat/patient'
 */
patient.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: patient.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitioner
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:440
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
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitioner
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:440
 * @route '/satusehat/practitioner'
 */
practitioner.url = (options?: RouteQueryOptions) => {
    return practitioner.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitioner
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:440
 * @route '/satusehat/practitioner'
 */
practitioner.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: practitioner.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitioner
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:440
 * @route '/satusehat/practitioner'
 */
practitioner.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: practitioner.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organization
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:635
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
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organization
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:635
 * @route '/satusehat/organization'
 */
organization.url = (options?: RouteQueryOptions) => {
    return organization.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organization
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:635
 * @route '/satusehat/organization'
 */
organization.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: organization.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organization
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:635
 * @route '/satusehat/organization'
 */
organization.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: organization.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::location
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:907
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
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::location
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:907
 * @route '/satusehat/location'
 */
location.url = (options?: RouteQueryOptions) => {
    return location.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::location
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:907
 * @route '/satusehat/location'
 */
location.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: location.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::location
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:907
 * @route '/satusehat/location'
 */
location.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: location.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounter
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1212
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
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounter
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1212
 * @route '/satusehat/encounter'
 */
encounter.url = (options?: RouteQueryOptions) => {
    return encounter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounter
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1212
 * @route '/satusehat/encounter'
 */
encounter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: encounter.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounter
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1212
 * @route '/satusehat/encounter'
 */
encounter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: encounter.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::condition
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1832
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
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::condition
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1832
 * @route '/satusehat/condition'
 */
condition.url = (options?: RouteQueryOptions) => {
    return condition.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::condition
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1832
 * @route '/satusehat/condition'
 */
condition.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: condition.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::condition
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1832
 * @route '/satusehat/condition'
 */
condition.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: condition.url(options),
    method: 'head',
})
const satusehat = {
    token: Object.assign(token, token),
master: Object.assign(master, master07b3d0),
patient: Object.assign(patient, patient106853),
practitioner: Object.assign(practitioner, practitioner810d3d),
organization: Object.assign(organization, organization578ad3),
location: Object.assign(location, location9f75ed),
encounter: Object.assign(encounter, encounter2cf0f2),
condition: Object.assign(condition, conditionE2420b),
}

export default satusehat