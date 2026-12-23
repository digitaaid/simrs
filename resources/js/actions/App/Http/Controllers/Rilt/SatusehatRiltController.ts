import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::masterResource
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:36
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:36
 * @route '/rilt/satusehat/master-resource'
 */
masterResource.url = (options?: RouteQueryOptions) => {
    return masterResource.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::masterResource
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:36
 * @route '/rilt/satusehat/master-resource'
 */
masterResource.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: masterResource.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::masterResource
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:36
 * @route '/rilt/satusehat/master-resource'
 */
masterResource.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: masterResource.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::executeFhir
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:52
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:52
 * @route '/rilt/satusehat/master-resource/execute'
 */
executeFhir.url = (options?: RouteQueryOptions) => {
    return executeFhir.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::executeFhir
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:52
 * @route '/rilt/satusehat/master-resource/execute'
 */
executeFhir.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: executeFhir.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patient
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:105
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:105
 * @route '/rilt/satusehat/patient'
 */
patient.url = (options?: RouteQueryOptions) => {
    return patient.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patient
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:105
 * @route '/rilt/satusehat/patient'
 */
patient.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: patient.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patient
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:105
 * @route '/rilt/satusehat/patient'
 */
patient.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: patient.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientLookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:145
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:145
 * @route '/rilt/satusehat/patient/lookup'
 */
patientLookup.url = (options?: RouteQueryOptions) => {
    return patientLookup.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientLookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:145
 * @route '/rilt/satusehat/patient/lookup'
 */
patientLookup.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: patientLookup.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:173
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:173
 * @route '/rilt/satusehat/patient/sync'
 */
patientSync.url = (options?: RouteQueryOptions) => {
    return patientSync.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:173
 * @route '/rilt/satusehat/patient/sync'
 */
patientSync.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: patientSync.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientCreatePayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:248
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:248
 * @route '/rilt/satusehat/patient/create-payload'
 */
patientCreatePayload.url = (options?: RouteQueryOptions) => {
    return patientCreatePayload.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientCreatePayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:248
 * @route '/rilt/satusehat/patient/create-payload'
 */
patientCreatePayload.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: patientCreatePayload.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientCreatePayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:248
 * @route '/rilt/satusehat/patient/create-payload'
 */
patientCreatePayload.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: patientCreatePayload.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientCreate
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:314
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:314
 * @route '/rilt/satusehat/patient/create'
 */
patientCreate.url = (options?: RouteQueryOptions) => {
    return patientCreate.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientCreate
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:314
 * @route '/rilt/satusehat/patient/create'
 */
patientCreate.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: patientCreate.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientLogNikAccess
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:380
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:380
 * @route '/rilt/satusehat/patient/log-nik-access'
 */
patientLogNikAccess.url = (options?: RouteQueryOptions) => {
    return patientLogNikAccess.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::patientLogNikAccess
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:380
 * @route '/rilt/satusehat/patient/log-nik-access'
 */
patientLogNikAccess.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: patientLogNikAccess.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitioner
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:436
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:436
 * @route '/rilt/satusehat/practitioner'
 */
practitioner.url = (options?: RouteQueryOptions) => {
    return practitioner.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitioner
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:436
 * @route '/rilt/satusehat/practitioner'
 */
practitioner.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: practitioner.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitioner
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:436
 * @route '/rilt/satusehat/practitioner'
 */
practitioner.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: practitioner.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitionerLookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:476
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:476
 * @route '/rilt/satusehat/practitioner/lookup'
 */
practitionerLookup.url = (options?: RouteQueryOptions) => {
    return practitionerLookup.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitionerLookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:476
 * @route '/rilt/satusehat/practitioner/lookup'
 */
practitionerLookup.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: practitionerLookup.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitionerSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:502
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:502
 * @route '/rilt/satusehat/practitioner/sync'
 */
practitionerSync.url = (options?: RouteQueryOptions) => {
    return practitionerSync.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::practitionerSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:502
 * @route '/rilt/satusehat/practitioner/sync'
 */
practitionerSync.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: practitionerSync.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organization
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:526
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:526
 * @route '/rilt/satusehat/organization'
 */
organization.url = (options?: RouteQueryOptions) => {
    return organization.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organization
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:526
 * @route '/rilt/satusehat/organization'
 */
organization.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: organization.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organization
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:526
 * @route '/rilt/satusehat/organization'
 */
organization.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: organization.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organizationSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:560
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:560
 * @route '/rilt/satusehat/organization/sync'
 */
organizationSync.url = (options?: RouteQueryOptions) => {
    return organizationSync.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::organizationSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:560
 * @route '/rilt/satusehat/organization/sync'
 */
organizationSync.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: organizationSync.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::location
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:585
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:585
 * @route '/rilt/satusehat/location'
 */
location.url = (options?: RouteQueryOptions) => {
    return location.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::location
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:585
 * @route '/rilt/satusehat/location'
 */
location.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: location.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::location
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:585
 * @route '/rilt/satusehat/location'
 */
location.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: location.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::locationSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:620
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:620
 * @route '/rilt/satusehat/location/sync'
 */
locationSync.url = (options?: RouteQueryOptions) => {
    return locationSync.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::locationSync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:620
 * @route '/rilt/satusehat/location/sync'
 */
locationSync.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: locationSync.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounter
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:646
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:646
 * @route '/rilt/satusehat/encounter'
 */
encounter.url = (options?: RouteQueryOptions) => {
    return encounter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounter
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:646
 * @route '/rilt/satusehat/encounter'
 */
encounter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: encounter.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounter
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:646
 * @route '/rilt/satusehat/encounter'
 */
encounter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: encounter.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounterEdit
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:685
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:685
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:685
 * @route '/rilt/satusehat/encounter/{idencounter}'
 */
encounterEdit.get = (args: { idencounter: string | number } | [idencounter: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: encounterEdit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounterEdit
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:685
 * @route '/rilt/satusehat/encounter/{idencounter}'
 */
encounterEdit.head = (args: { idencounter: string | number } | [idencounter: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: encounterEdit.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounterSend
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:704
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:704
 * @route '/rilt/satusehat/encounter/send'
 */
encounterSend.url = (options?: RouteQueryOptions) => {
    return encounterSend.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::encounterSend
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:704
 * @route '/rilt/satusehat/encounter/send'
 */
encounterSend.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: encounterSend.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::condition
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:729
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:729
 * @route '/rilt/satusehat/condition'
 */
condition.url = (options?: RouteQueryOptions) => {
    return condition.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::condition
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:729
 * @route '/rilt/satusehat/condition'
 */
condition.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: condition.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::condition
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:729
 * @route '/rilt/satusehat/condition'
 */
condition.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: condition.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::conditionCreate
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:757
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:757
 * @route '/rilt/satusehat/condition/create'
 */
conditionCreate.url = (options?: RouteQueryOptions) => {
    return conditionCreate.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::conditionCreate
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:757
 * @route '/rilt/satusehat/condition/create'
 */
conditionCreate.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: conditionCreate.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:801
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:801
 * @route '/rilt/satusehat/pengaturan'
 */
pengaturan.url = (options?: RouteQueryOptions) => {
    return pengaturan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:801
 * @route '/rilt/satusehat/pengaturan'
 */
pengaturan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengaturan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:801
 * @route '/rilt/satusehat/pengaturan'
 */
pengaturan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pengaturan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:917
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:917
 * @route '/rilt/satusehat/pengaturan'
 */
updatePengaturan.url = (options?: RouteQueryOptions) => {
    return updatePengaturan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:917
 * @route '/rilt/satusehat/pengaturan'
 */
updatePengaturan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatePengaturan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::revealPengaturanCredential
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:977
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:977
 * @route '/rilt/satusehat/pengaturan/reveal-credential'
 */
revealPengaturanCredential.url = (options?: RouteQueryOptions) => {
    return revealPengaturanCredential.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::revealPengaturanCredential
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:977
 * @route '/rilt/satusehat/pengaturan/reveal-credential'
 */
revealPengaturanCredential.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: revealPengaturanCredential.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::wilayahOptions
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1033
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1033
 * @route '/rilt/satusehat/pengaturan/wilayah'
 */
wilayahOptions.url = (options?: RouteQueryOptions) => {
    return wilayahOptions.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::wilayahOptions
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1033
 * @route '/rilt/satusehat/pengaturan/wilayah'
 */
wilayahOptions.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: wilayahOptions.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::wilayahOptions
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1033
 * @route '/rilt/satusehat/pengaturan/wilayah'
 */
wilayahOptions.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: wilayahOptions.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testToken
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1068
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1068
 * @route '/rilt/satusehat/pengaturan/test-token'
 */
testToken.url = (options?: RouteQueryOptions) => {
    return testToken.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testToken
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1068
 * @route '/rilt/satusehat/pengaturan/test-token'
 */
testToken.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testToken.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1114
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1114
 * @route '/rilt/satusehat/pengaturan/test-koneksi'
 */
testKoneksi.url = (options?: RouteQueryOptions) => {
    return testKoneksi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1114
 * @route '/rilt/satusehat/pengaturan/test-koneksi'
 */
testKoneksi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testPatientByNik
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1232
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1232
 * @route '/rilt/satusehat/pengaturan/test-patient'
 */
testPatientByNik.url = (options?: RouteQueryOptions) => {
    return testPatientByNik.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testPatientByNik
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1232
 * @route '/rilt/satusehat/pengaturan/test-patient'
 */
testPatientByNik.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testPatientByNik.url(options),
    method: 'post',
})
const SatusehatRiltController = { masterResource, executeFhir, patient, patientLookup, patientSync, patientCreatePayload, patientCreate, patientLogNikAccess, practitioner, practitionerLookup, practitionerSync, organization, organizationSync, location, locationSync, encounter, encounterEdit, encounterSend, condition, conditionCreate, pengaturan, updatePengaturan, revealPengaturanCredential, wilayahOptions, testToken, testKoneksi, testPatientByNik }

export default SatusehatRiltController