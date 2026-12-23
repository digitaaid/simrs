import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::masterResource
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:40
 * @route '/rilt/satusehat/master-resource'
 */
export const masterResource = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: masterResource.url(options),
    method: 'get',
})

masterResource.definition = {
    methods: ["get","head"],
    url: '/rilt/satusehat/master-resource',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::masterResource
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:40
 * @route '/rilt/satusehat/master-resource'
 */
masterResource.url = (options?: RouteQueryOptions) => {
    return masterResource.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::masterResource
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:40
 * @route '/rilt/satusehat/master-resource'
 */
masterResource.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: masterResource.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::masterResource
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:40
 * @route '/rilt/satusehat/master-resource'
 */
masterResource.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: masterResource.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::executeFhir
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:56
 * @route '/rilt/satusehat/master-resource/execute'
 */
export const executeFhir = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: executeFhir.url(options),
    method: 'post',
})

executeFhir.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/master-resource/execute',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::executeFhir
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:56
 * @route '/rilt/satusehat/master-resource/execute'
 */
executeFhir.url = (options?: RouteQueryOptions) => {
    return executeFhir.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::executeFhir
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:56
 * @route '/rilt/satusehat/master-resource/execute'
 */
executeFhir.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: executeFhir.url(options),
    method: 'post',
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
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientLookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:149
 * @route '/rilt/satusehat/patient/lookup'
 */
export const patientLookup = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: patientLookup.url(options),
    method: 'post',
})

patientLookup.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/patient/lookup',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientLookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:149
 * @route '/rilt/satusehat/patient/lookup'
 */
patientLookup.url = (options?: RouteQueryOptions) => {
    return patientLookup.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientLookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:149
 * @route '/rilt/satusehat/patient/lookup'
 */
patientLookup.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: patientLookup.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:177
 * @route '/rilt/satusehat/patient/sync'
 */
export const patientSync = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: patientSync.url(options),
    method: 'post',
})

patientSync.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/patient/sync',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:177
 * @route '/rilt/satusehat/patient/sync'
 */
patientSync.url = (options?: RouteQueryOptions) => {
    return patientSync.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:177
 * @route '/rilt/satusehat/patient/sync'
 */
patientSync.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: patientSync.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientCreatePayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:252
 * @route '/rilt/satusehat/patient/create-payload'
 */
export const patientCreatePayload = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: patientCreatePayload.url(options),
    method: 'get',
})

patientCreatePayload.definition = {
    methods: ["get","head"],
    url: '/rilt/satusehat/patient/create-payload',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientCreatePayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:252
 * @route '/rilt/satusehat/patient/create-payload'
 */
patientCreatePayload.url = (options?: RouteQueryOptions) => {
    return patientCreatePayload.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientCreatePayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:252
 * @route '/rilt/satusehat/patient/create-payload'
 */
patientCreatePayload.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: patientCreatePayload.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientCreatePayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:252
 * @route '/rilt/satusehat/patient/create-payload'
 */
patientCreatePayload.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: patientCreatePayload.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientCreate
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:318
 * @route '/rilt/satusehat/patient/create'
 */
export const patientCreate = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: patientCreate.url(options),
    method: 'post',
})

patientCreate.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/patient/create',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientCreate
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:318
 * @route '/rilt/satusehat/patient/create'
 */
patientCreate.url = (options?: RouteQueryOptions) => {
    return patientCreate.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientCreate
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:318
 * @route '/rilt/satusehat/patient/create'
 */
patientCreate.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: patientCreate.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientLogNikAccess
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:384
 * @route '/rilt/satusehat/patient/log-nik-access'
 */
export const patientLogNikAccess = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: patientLogNikAccess.url(options),
    method: 'post',
})

patientLogNikAccess.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/patient/log-nik-access',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientLogNikAccess
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:384
 * @route '/rilt/satusehat/patient/log-nik-access'
 */
patientLogNikAccess.url = (options?: RouteQueryOptions) => {
    return patientLogNikAccess.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientLogNikAccess
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:384
 * @route '/rilt/satusehat/patient/log-nik-access'
 */
patientLogNikAccess.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: patientLogNikAccess.url(options),
    method: 'post',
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
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitionerLookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:480
 * @route '/rilt/satusehat/practitioner/lookup'
 */
export const practitionerLookup = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: practitionerLookup.url(options),
    method: 'post',
})

practitionerLookup.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/practitioner/lookup',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitionerLookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:480
 * @route '/rilt/satusehat/practitioner/lookup'
 */
practitionerLookup.url = (options?: RouteQueryOptions) => {
    return practitionerLookup.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitionerLookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:480
 * @route '/rilt/satusehat/practitioner/lookup'
 */
practitionerLookup.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: practitionerLookup.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitionerSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:506
 * @route '/rilt/satusehat/practitioner/sync'
 */
export const practitionerSync = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: practitionerSync.url(options),
    method: 'post',
})

practitionerSync.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/practitioner/sync',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitionerSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:506
 * @route '/rilt/satusehat/practitioner/sync'
 */
practitionerSync.url = (options?: RouteQueryOptions) => {
    return practitionerSync.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitionerSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:506
 * @route '/rilt/satusehat/practitioner/sync'
 */
practitionerSync.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: practitionerSync.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitionerLogNikAccess
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:579
 * @route '/rilt/satusehat/practitioner/log-nik-access'
 */
export const practitionerLogNikAccess = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: practitionerLogNikAccess.url(options),
    method: 'post',
})

practitionerLogNikAccess.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/practitioner/log-nik-access',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitionerLogNikAccess
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:579
 * @route '/rilt/satusehat/practitioner/log-nik-access'
 */
practitionerLogNikAccess.url = (options?: RouteQueryOptions) => {
    return practitionerLogNikAccess.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitionerLogNikAccess
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:579
 * @route '/rilt/satusehat/practitioner/log-nik-access'
 */
practitionerLogNikAccess.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: practitionerLogNikAccess.url(options),
    method: 'post',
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
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organizationLookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:669
 * @route '/rilt/satusehat/organization/lookup'
 */
export const organizationLookup = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: organizationLookup.url(options),
    method: 'post',
})

organizationLookup.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/organization/lookup',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organizationLookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:669
 * @route '/rilt/satusehat/organization/lookup'
 */
organizationLookup.url = (options?: RouteQueryOptions) => {
    return organizationLookup.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organizationLookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:669
 * @route '/rilt/satusehat/organization/lookup'
 */
organizationLookup.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: organizationLookup.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organizationSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:705
 * @route '/rilt/satusehat/organization/sync'
 */
export const organizationSync = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: organizationSync.url(options),
    method: 'post',
})

organizationSync.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/organization/sync',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organizationSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:705
 * @route '/rilt/satusehat/organization/sync'
 */
organizationSync.url = (options?: RouteQueryOptions) => {
    return organizationSync.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organizationSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:705
 * @route '/rilt/satusehat/organization/sync'
 */
organizationSync.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: organizationSync.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organizationEditPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:761
 * @route '/rilt/satusehat/organization/edit-payload'
 */
export const organizationEditPayload = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: organizationEditPayload.url(options),
    method: 'get',
})

organizationEditPayload.definition = {
    methods: ["get","head"],
    url: '/rilt/satusehat/organization/edit-payload',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organizationEditPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:761
 * @route '/rilt/satusehat/organization/edit-payload'
 */
organizationEditPayload.url = (options?: RouteQueryOptions) => {
    return organizationEditPayload.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organizationEditPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:761
 * @route '/rilt/satusehat/organization/edit-payload'
 */
organizationEditPayload.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: organizationEditPayload.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organizationEditPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:761
 * @route '/rilt/satusehat/organization/edit-payload'
 */
organizationEditPayload.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: organizationEditPayload.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organizationUpdate
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:849
 * @route '/rilt/satusehat/organization/update'
 */
export const organizationUpdate = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: organizationUpdate.url(options),
    method: 'post',
})

organizationUpdate.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/organization/update',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organizationUpdate
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:849
 * @route '/rilt/satusehat/organization/update'
 */
organizationUpdate.url = (options?: RouteQueryOptions) => {
    return organizationUpdate.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organizationUpdate
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:849
 * @route '/rilt/satusehat/organization/update'
 */
organizationUpdate.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: organizationUpdate.url(options),
    method: 'post',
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
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::locationLookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:942
 * @route '/rilt/satusehat/location/lookup'
 */
export const locationLookup = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: locationLookup.url(options),
    method: 'post',
})

locationLookup.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/location/lookup',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::locationLookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:942
 * @route '/rilt/satusehat/location/lookup'
 */
locationLookup.url = (options?: RouteQueryOptions) => {
    return locationLookup.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::locationLookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:942
 * @route '/rilt/satusehat/location/lookup'
 */
locationLookup.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: locationLookup.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::locationSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:978
 * @route '/rilt/satusehat/location/sync'
 */
export const locationSync = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: locationSync.url(options),
    method: 'post',
})

locationSync.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/location/sync',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::locationSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:978
 * @route '/rilt/satusehat/location/sync'
 */
locationSync.url = (options?: RouteQueryOptions) => {
    return locationSync.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::locationSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:978
 * @route '/rilt/satusehat/location/sync'
 */
locationSync.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: locationSync.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::locationEditPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1044
 * @route '/rilt/satusehat/location/edit-payload'
 */
export const locationEditPayload = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: locationEditPayload.url(options),
    method: 'get',
})

locationEditPayload.definition = {
    methods: ["get","head"],
    url: '/rilt/satusehat/location/edit-payload',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::locationEditPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1044
 * @route '/rilt/satusehat/location/edit-payload'
 */
locationEditPayload.url = (options?: RouteQueryOptions) => {
    return locationEditPayload.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::locationEditPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1044
 * @route '/rilt/satusehat/location/edit-payload'
 */
locationEditPayload.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: locationEditPayload.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::locationEditPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1044
 * @route '/rilt/satusehat/location/edit-payload'
 */
locationEditPayload.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: locationEditPayload.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::locationUpdate
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1148
 * @route '/rilt/satusehat/location/update'
 */
export const locationUpdate = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: locationUpdate.url(options),
    method: 'post',
})

locationUpdate.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/location/update',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::locationUpdate
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1148
 * @route '/rilt/satusehat/location/update'
 */
locationUpdate.url = (options?: RouteQueryOptions) => {
    return locationUpdate.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::locationUpdate
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1148
 * @route '/rilt/satusehat/location/update'
 */
locationUpdate.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: locationUpdate.url(options),
    method: 'post',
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
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounterEditPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1411
 * @route '/rilt/satusehat/encounter/edit-payload'
 */
export const encounterEditPayload = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: encounterEditPayload.url(options),
    method: 'get',
})

encounterEditPayload.definition = {
    methods: ["get","head"],
    url: '/rilt/satusehat/encounter/edit-payload',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounterEditPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1411
 * @route '/rilt/satusehat/encounter/edit-payload'
 */
encounterEditPayload.url = (options?: RouteQueryOptions) => {
    return encounterEditPayload.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounterEditPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1411
 * @route '/rilt/satusehat/encounter/edit-payload'
 */
encounterEditPayload.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: encounterEditPayload.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounterEditPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1411
 * @route '/rilt/satusehat/encounter/edit-payload'
 */
encounterEditPayload.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: encounterEditPayload.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounterSend
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1548
 * @route '/rilt/satusehat/encounter/send'
 */
export const encounterSend = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: encounterSend.url(options),
    method: 'post',
})

encounterSend.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/encounter/send',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounterSend
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1548
 * @route '/rilt/satusehat/encounter/send'
 */
encounterSend.url = (options?: RouteQueryOptions) => {
    return encounterSend.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounterSend
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1548
 * @route '/rilt/satusehat/encounter/send'
 */
encounterSend.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: encounterSend.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounterUpdate
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1755
 * @route '/rilt/satusehat/encounter/update'
 */
export const encounterUpdate = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: encounterUpdate.url(options),
    method: 'post',
})

encounterUpdate.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/encounter/update',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounterUpdate
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1755
 * @route '/rilt/satusehat/encounter/update'
 */
encounterUpdate.url = (options?: RouteQueryOptions) => {
    return encounterUpdate.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounterUpdate
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1755
 * @route '/rilt/satusehat/encounter/update'
 */
encounterUpdate.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: encounterUpdate.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounterEdit
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1529
 * @route '/rilt/satusehat/encounter/{idencounter}'
 */
export const encounterEdit = (args: { idencounter: string | number } | [idencounter: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: encounterEdit.url(args, options),
    method: 'get',
})

encounterEdit.definition = {
    methods: ["get","head"],
    url: '/rilt/satusehat/encounter/{idencounter}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounterEdit
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1529
 * @route '/rilt/satusehat/encounter/{idencounter}'
 */
encounterEdit.url = (args: { idencounter: string | number } | [idencounter: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { idencounter: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    idencounter: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        idencounter: args.idencounter,
                }

    return encounterEdit.definition.url
            .replace('{idencounter}', parsedArgs.idencounter.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounterEdit
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1529
 * @route '/rilt/satusehat/encounter/{idencounter}'
 */
encounterEdit.get = (args: { idencounter: string | number } | [idencounter: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: encounterEdit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounterEdit
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1529
 * @route '/rilt/satusehat/encounter/{idencounter}'
 */
encounterEdit.head = (args: { idencounter: string | number } | [idencounter: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: encounterEdit.url(args, options),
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
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::conditionCreate
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1909
 * @route '/rilt/satusehat/condition/create'
 */
export const conditionCreate = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: conditionCreate.url(options),
    method: 'post',
})

conditionCreate.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/condition/create',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::conditionCreate
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1909
 * @route '/rilt/satusehat/condition/create'
 */
conditionCreate.url = (options?: RouteQueryOptions) => {
    return conditionCreate.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::conditionCreate
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1909
 * @route '/rilt/satusehat/condition/create'
 */
conditionCreate.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: conditionCreate.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::conditionLookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2035
 * @route '/rilt/satusehat/condition/lookup'
 */
export const conditionLookup = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: conditionLookup.url(options),
    method: 'post',
})

conditionLookup.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/condition/lookup',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::conditionLookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2035
 * @route '/rilt/satusehat/condition/lookup'
 */
conditionLookup.url = (options?: RouteQueryOptions) => {
    return conditionLookup.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::conditionLookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2035
 * @route '/rilt/satusehat/condition/lookup'
 */
conditionLookup.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: conditionLookup.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::conditionSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2116
 * @route '/rilt/satusehat/condition/sync'
 */
export const conditionSync = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: conditionSync.url(options),
    method: 'post',
})

conditionSync.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/condition/sync',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::conditionSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2116
 * @route '/rilt/satusehat/condition/sync'
 */
conditionSync.url = (options?: RouteQueryOptions) => {
    return conditionSync.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::conditionSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2116
 * @route '/rilt/satusehat/condition/sync'
 */
conditionSync.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: conditionSync.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2190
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2190
 * @route '/rilt/satusehat/pengaturan'
 */
pengaturan.url = (options?: RouteQueryOptions) => {
    return pengaturan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2190
 * @route '/rilt/satusehat/pengaturan'
 */
pengaturan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengaturan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2190
 * @route '/rilt/satusehat/pengaturan'
 */
pengaturan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pengaturan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2306
 * @route '/rilt/satusehat/pengaturan'
 */
export const updatePengaturan = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatePengaturan.url(options),
    method: 'post',
})

updatePengaturan.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/pengaturan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2306
 * @route '/rilt/satusehat/pengaturan'
 */
updatePengaturan.url = (options?: RouteQueryOptions) => {
    return updatePengaturan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2306
 * @route '/rilt/satusehat/pengaturan'
 */
updatePengaturan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatePengaturan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::revealPengaturanCredential
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2366
 * @route '/rilt/satusehat/pengaturan/reveal-credential'
 */
export const revealPengaturanCredential = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: revealPengaturanCredential.url(options),
    method: 'post',
})

revealPengaturanCredential.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/pengaturan/reveal-credential',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::revealPengaturanCredential
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2366
 * @route '/rilt/satusehat/pengaturan/reveal-credential'
 */
revealPengaturanCredential.url = (options?: RouteQueryOptions) => {
    return revealPengaturanCredential.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::revealPengaturanCredential
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2366
 * @route '/rilt/satusehat/pengaturan/reveal-credential'
 */
revealPengaturanCredential.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: revealPengaturanCredential.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::wilayahOptions
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2422
 * @route '/rilt/satusehat/pengaturan/wilayah'
 */
export const wilayahOptions = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: wilayahOptions.url(options),
    method: 'get',
})

wilayahOptions.definition = {
    methods: ["get","head"],
    url: '/rilt/satusehat/pengaturan/wilayah',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::wilayahOptions
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2422
 * @route '/rilt/satusehat/pengaturan/wilayah'
 */
wilayahOptions.url = (options?: RouteQueryOptions) => {
    return wilayahOptions.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::wilayahOptions
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2422
 * @route '/rilt/satusehat/pengaturan/wilayah'
 */
wilayahOptions.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: wilayahOptions.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::wilayahOptions
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2422
 * @route '/rilt/satusehat/pengaturan/wilayah'
 */
wilayahOptions.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: wilayahOptions.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testToken
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2504
 * @route '/rilt/satusehat/pengaturan/test-token'
 */
export const testToken = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testToken.url(options),
    method: 'post',
})

testToken.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/pengaturan/test-token',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testToken
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2504
 * @route '/rilt/satusehat/pengaturan/test-token'
 */
testToken.url = (options?: RouteQueryOptions) => {
    return testToken.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testToken
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2504
 * @route '/rilt/satusehat/pengaturan/test-token'
 */
testToken.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testToken.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2550
 * @route '/rilt/satusehat/pengaturan/test-koneksi'
 */
export const testKoneksi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

testKoneksi.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/pengaturan/test-koneksi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2550
 * @route '/rilt/satusehat/pengaturan/test-koneksi'
 */
testKoneksi.url = (options?: RouteQueryOptions) => {
    return testKoneksi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2550
 * @route '/rilt/satusehat/pengaturan/test-koneksi'
 */
testKoneksi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testPatientByNik
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2668
 * @route '/rilt/satusehat/pengaturan/test-patient'
 */
export const testPatientByNik = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testPatientByNik.url(options),
    method: 'post',
})

testPatientByNik.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/pengaturan/test-patient',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testPatientByNik
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2668
 * @route '/rilt/satusehat/pengaturan/test-patient'
 */
testPatientByNik.url = (options?: RouteQueryOptions) => {
    return testPatientByNik.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testPatientByNik
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2668
 * @route '/rilt/satusehat/pengaturan/test-patient'
 */
testPatientByNik.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testPatientByNik.url(options),
    method: 'post',
})
const SatusehatRiltController = { masterResource, executeFhir, patient, patientLookup, patientSync, patientCreatePayload, patientCreate, patientLogNikAccess, practitioner, practitionerLookup, practitionerSync, practitionerLogNikAccess, organization, organizationLookup, organizationSync, organizationEditPayload, organizationUpdate, location, locationLookup, locationSync, locationEditPayload, locationUpdate, encounter, encounterEditPayload, encounterSend, encounterUpdate, encounterEdit, condition, conditionCreate, conditionLookup, conditionSync, pengaturan, updatePengaturan, revealPengaturanCredential, wilayahOptions, testToken, testKoneksi, testPatientByNik }

export default SatusehatRiltController