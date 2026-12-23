import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
import master07b3d0 from './master'
import patient106853 from './patient'
import practitioner810d3d from './practitioner'
import organization578ad3 from './organization'
import location9f75ed from './location'
import encounter2cf0f2 from './encounter'
import conditionE2420b from './condition'
import pengaturan151a91 from './pengaturan'
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::master
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:40
 * @route '/rilt/satusehat/master-resource'
 */
export const master = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: master.url(options),
    method: 'get',
})

master.definition = {
    methods: ["get","head"],
    url: '/rilt/satusehat/master-resource',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::master
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:40
 * @route '/rilt/satusehat/master-resource'
 */
master.url = (options?: RouteQueryOptions) => {
    return master.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::master
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:40
 * @route '/rilt/satusehat/master-resource'
 */
master.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: master.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::master
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:40
 * @route '/rilt/satusehat/master-resource'
 */
master.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: master.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patient
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:109
 * @route '/rilt/satusehat/patient'
 */
export const patient = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: patient.url(options),
    method: 'get',
})

patient.definition = {
    methods: ["get","head"],
    url: '/rilt/satusehat/patient',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patient
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:109
 * @route '/rilt/satusehat/patient'
 */
patient.url = (options?: RouteQueryOptions) => {
    return patient.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patient
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:109
 * @route '/rilt/satusehat/patient'
 */
patient.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: patient.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patient
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:109
 * @route '/rilt/satusehat/patient'
 */
patient.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: patient.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitioner
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:440
 * @route '/rilt/satusehat/practitioner'
 */
export const practitioner = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: practitioner.url(options),
    method: 'get',
})

practitioner.definition = {
    methods: ["get","head"],
    url: '/rilt/satusehat/practitioner',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitioner
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:440
 * @route '/rilt/satusehat/practitioner'
 */
practitioner.url = (options?: RouteQueryOptions) => {
    return practitioner.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitioner
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:440
 * @route '/rilt/satusehat/practitioner'
 */
practitioner.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: practitioner.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitioner
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:440
 * @route '/rilt/satusehat/practitioner'
 */
practitioner.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: practitioner.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organization
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:635
 * @route '/rilt/satusehat/organization'
 */
export const organization = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: organization.url(options),
    method: 'get',
})

organization.definition = {
    methods: ["get","head"],
    url: '/rilt/satusehat/organization',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organization
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:635
 * @route '/rilt/satusehat/organization'
 */
organization.url = (options?: RouteQueryOptions) => {
    return organization.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organization
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:635
 * @route '/rilt/satusehat/organization'
 */
organization.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: organization.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organization
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:635
 * @route '/rilt/satusehat/organization'
 */
organization.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: organization.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::location
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:907
 * @route '/rilt/satusehat/location'
 */
export const location = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: location.url(options),
    method: 'get',
})

location.definition = {
    methods: ["get","head"],
    url: '/rilt/satusehat/location',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::location
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:907
 * @route '/rilt/satusehat/location'
 */
location.url = (options?: RouteQueryOptions) => {
    return location.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::location
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:907
 * @route '/rilt/satusehat/location'
 */
location.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: location.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::location
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:907
 * @route '/rilt/satusehat/location'
 */
location.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: location.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounter
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1212
 * @route '/rilt/satusehat/encounter'
 */
export const encounter = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: encounter.url(options),
    method: 'get',
})

encounter.definition = {
    methods: ["get","head"],
    url: '/rilt/satusehat/encounter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounter
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1212
 * @route '/rilt/satusehat/encounter'
 */
encounter.url = (options?: RouteQueryOptions) => {
    return encounter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounter
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1212
 * @route '/rilt/satusehat/encounter'
 */
encounter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: encounter.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounter
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1212
 * @route '/rilt/satusehat/encounter'
 */
encounter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: encounter.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::condition
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1832
 * @route '/rilt/satusehat/condition'
 */
export const condition = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: condition.url(options),
    method: 'get',
})

condition.definition = {
    methods: ["get","head"],
    url: '/rilt/satusehat/condition',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::condition
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1832
 * @route '/rilt/satusehat/condition'
 */
condition.url = (options?: RouteQueryOptions) => {
    return condition.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::condition
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1832
 * @route '/rilt/satusehat/condition'
 */
condition.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: condition.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::condition
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1832
 * @route '/rilt/satusehat/condition'
 */
condition.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: condition.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1904
 * @route '/rilt/satusehat/pengaturan'
 */
export const pengaturan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengaturan.url(options),
    method: 'get',
})

pengaturan.definition = {
    methods: ["get","head"],
    url: '/rilt/satusehat/pengaturan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1904
 * @route '/rilt/satusehat/pengaturan'
 */
pengaturan.url = (options?: RouteQueryOptions) => {
    return pengaturan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1904
 * @route '/rilt/satusehat/pengaturan'
 */
pengaturan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengaturan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1904
 * @route '/rilt/satusehat/pengaturan'
 */
pengaturan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pengaturan.url(options),
    method: 'head',
})
const satusehat = {
    master: Object.assign(master, master07b3d0),
patient: Object.assign(patient, patient106853),
practitioner: Object.assign(practitioner, practitioner810d3d),
organization: Object.assign(organization, organization578ad3),
location: Object.assign(location, location9f75ed),
encounter: Object.assign(encounter, encounter2cf0f2),
condition: Object.assign(condition, conditionE2420b),
pengaturan: Object.assign(pengaturan, pengaturan151a91),
}

export default satusehat