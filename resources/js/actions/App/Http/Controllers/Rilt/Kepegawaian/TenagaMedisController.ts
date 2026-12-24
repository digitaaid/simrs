import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::dokter
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:31
 * @route '/dokter'
 */
export const dokter = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dokter.url(options),
    method: 'get',
})

dokter.definition = {
    methods: ["get","head"],
    url: '/dokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::dokter
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:31
 * @route '/dokter'
 */
dokter.url = (options?: RouteQueryOptions) => {
    return dokter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::dokter
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:31
 * @route '/dokter'
 */
dokter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dokter.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::dokter
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:31
 * @route '/dokter'
 */
dokter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dokter.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::saveDokter
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:39
 * @route '/dokter'
 */
export const saveDokter = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveDokter.url(options),
    method: 'post',
})

saveDokter.definition = {
    methods: ["post"],
    url: '/dokter',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::saveDokter
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:39
 * @route '/dokter'
 */
saveDokter.url = (options?: RouteQueryOptions) => {
    return saveDokter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::saveDokter
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:39
 * @route '/dokter'
 */
saveDokter.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveDokter.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::toggleDokterStatus
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:47
 * @route '/dokter/{dokter}/toggle-status'
 */
export const toggleDokterStatus = (args: { dokter: number | { id: number } } | [dokter: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: toggleDokterStatus.url(args, options),
    method: 'post',
})

toggleDokterStatus.definition = {
    methods: ["post"],
    url: '/dokter/{dokter}/toggle-status',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::toggleDokterStatus
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:47
 * @route '/dokter/{dokter}/toggle-status'
 */
toggleDokterStatus.url = (args: { dokter: number | { id: number } } | [dokter: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { dokter: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { dokter: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    dokter: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        dokter: typeof args.dokter === 'object'
                ? args.dokter.id
                : args.dokter,
                }

    return toggleDokterStatus.definition.url
            .replace('{dokter}', parsedArgs.dokter.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::toggleDokterStatus
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:47
 * @route '/dokter/{dokter}/toggle-status'
 */
toggleDokterStatus.post = (args: { dokter: number | { id: number } } | [dokter: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: toggleDokterStatus.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::syncDokterSatuSehat
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:66
 * @route '/dokter/sync-satusehat'
 */
export const syncDokterSatuSehat = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncDokterSatuSehat.url(options),
    method: 'post',
})

syncDokterSatuSehat.definition = {
    methods: ["post"],
    url: '/dokter/sync-satusehat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::syncDokterSatuSehat
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:66
 * @route '/dokter/sync-satusehat'
 */
syncDokterSatuSehat.url = (options?: RouteQueryOptions) => {
    return syncDokterSatuSehat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::syncDokterSatuSehat
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:66
 * @route '/dokter/sync-satusehat'
 */
syncDokterSatuSehat.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncDokterSatuSehat.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::lookupPractitioner
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:185
 * @route '/dokter/lookup-practitioner'
 */
const lookupPractitioner769f8a4cbfd43f2e754ec51b0c97f9c2 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookupPractitioner769f8a4cbfd43f2e754ec51b0c97f9c2.url(options),
    method: 'post',
})

lookupPractitioner769f8a4cbfd43f2e754ec51b0c97f9c2.definition = {
    methods: ["post"],
    url: '/dokter/lookup-practitioner',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::lookupPractitioner
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:185
 * @route '/dokter/lookup-practitioner'
 */
lookupPractitioner769f8a4cbfd43f2e754ec51b0c97f9c2.url = (options?: RouteQueryOptions) => {
    return lookupPractitioner769f8a4cbfd43f2e754ec51b0c97f9c2.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::lookupPractitioner
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:185
 * @route '/dokter/lookup-practitioner'
 */
lookupPractitioner769f8a4cbfd43f2e754ec51b0c97f9c2.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookupPractitioner769f8a4cbfd43f2e754ec51b0c97f9c2.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::lookupPractitioner
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:185
 * @route '/perawat/lookup-practitioner'
 */
const lookupPractitionera422292dd6d6499c7312a0c5d552d181 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookupPractitionera422292dd6d6499c7312a0c5d552d181.url(options),
    method: 'post',
})

lookupPractitionera422292dd6d6499c7312a0c5d552d181.definition = {
    methods: ["post"],
    url: '/perawat/lookup-practitioner',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::lookupPractitioner
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:185
 * @route '/perawat/lookup-practitioner'
 */
lookupPractitionera422292dd6d6499c7312a0c5d552d181.url = (options?: RouteQueryOptions) => {
    return lookupPractitionera422292dd6d6499c7312a0c5d552d181.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::lookupPractitioner
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:185
 * @route '/perawat/lookup-practitioner'
 */
lookupPractitionera422292dd6d6499c7312a0c5d552d181.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookupPractitionera422292dd6d6499c7312a0c5d552d181.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::lookupPractitioner
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:185
 * @route '/apoteker/lookup-practitioner'
 */
const lookupPractitioner4caa609a79bff069c937296e5814085e = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookupPractitioner4caa609a79bff069c937296e5814085e.url(options),
    method: 'post',
})

lookupPractitioner4caa609a79bff069c937296e5814085e.definition = {
    methods: ["post"],
    url: '/apoteker/lookup-practitioner',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::lookupPractitioner
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:185
 * @route '/apoteker/lookup-practitioner'
 */
lookupPractitioner4caa609a79bff069c937296e5814085e.url = (options?: RouteQueryOptions) => {
    return lookupPractitioner4caa609a79bff069c937296e5814085e.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::lookupPractitioner
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:185
 * @route '/apoteker/lookup-practitioner'
 */
lookupPractitioner4caa609a79bff069c937296e5814085e.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookupPractitioner4caa609a79bff069c937296e5814085e.url(options),
    method: 'post',
})

/**
* Multiple routes resolve to \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::lookupPractitioner, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `lookupPractitioner['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
export const lookupPractitioner = {
    '/dokter/lookup-practitioner': lookupPractitioner769f8a4cbfd43f2e754ec51b0c97f9c2,
    '/perawat/lookup-practitioner': lookupPractitionera422292dd6d6499c7312a0c5d552d181,
    '/apoteker/lookup-practitioner': lookupPractitioner4caa609a79bff069c937296e5814085e,
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::importDokter
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:74
 * @route '/dokter/import'
 */
export const importDokter = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importDokter.url(options),
    method: 'post',
})

importDokter.definition = {
    methods: ["post"],
    url: '/dokter/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::importDokter
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:74
 * @route '/dokter/import'
 */
importDokter.url = (options?: RouteQueryOptions) => {
    return importDokter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::importDokter
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:74
 * @route '/dokter/import'
 */
importDokter.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importDokter.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::exportDokter
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:91
 * @route '/dokter/export'
 */
export const exportDokter = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportDokter.url(options),
    method: 'get',
})

exportDokter.definition = {
    methods: ["get","head"],
    url: '/dokter/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::exportDokter
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:91
 * @route '/dokter/export'
 */
exportDokter.url = (options?: RouteQueryOptions) => {
    return exportDokter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::exportDokter
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:91
 * @route '/dokter/export'
 */
exportDokter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportDokter.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::exportDokter
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:91
 * @route '/dokter/export'
 */
exportDokter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportDokter.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::destroyDokter
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:55
 * @route '/dokter/{dokter}'
 */
export const destroyDokter = (args: { dokter: number | { id: number } } | [dokter: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyDokter.url(args, options),
    method: 'delete',
})

destroyDokter.definition = {
    methods: ["delete"],
    url: '/dokter/{dokter}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::destroyDokter
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:55
 * @route '/dokter/{dokter}'
 */
destroyDokter.url = (args: { dokter: number | { id: number } } | [dokter: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { dokter: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { dokter: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    dokter: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        dokter: typeof args.dokter === 'object'
                ? args.dokter.id
                : args.dokter,
                }

    return destroyDokter.definition.url
            .replace('{dokter}', parsedArgs.dokter.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::destroyDokter
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:55
 * @route '/dokter/{dokter}'
 */
destroyDokter.delete = (args: { dokter: number | { id: number } } | [dokter: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyDokter.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::perawat
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:99
 * @route '/perawat'
 */
export const perawat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: perawat.url(options),
    method: 'get',
})

perawat.definition = {
    methods: ["get","head"],
    url: '/perawat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::perawat
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:99
 * @route '/perawat'
 */
perawat.url = (options?: RouteQueryOptions) => {
    return perawat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::perawat
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:99
 * @route '/perawat'
 */
perawat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: perawat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::perawat
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:99
 * @route '/perawat'
 */
perawat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: perawat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::savePerawat
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:107
 * @route '/perawat'
 */
export const savePerawat = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: savePerawat.url(options),
    method: 'post',
})

savePerawat.definition = {
    methods: ["post"],
    url: '/perawat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::savePerawat
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:107
 * @route '/perawat'
 */
savePerawat.url = (options?: RouteQueryOptions) => {
    return savePerawat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::savePerawat
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:107
 * @route '/perawat'
 */
savePerawat.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: savePerawat.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::togglePerawatStatus
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:115
 * @route '/perawat/{perawat}/toggle-status'
 */
export const togglePerawatStatus = (args: { perawat: number | { id: number } } | [perawat: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: togglePerawatStatus.url(args, options),
    method: 'post',
})

togglePerawatStatus.definition = {
    methods: ["post"],
    url: '/perawat/{perawat}/toggle-status',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::togglePerawatStatus
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:115
 * @route '/perawat/{perawat}/toggle-status'
 */
togglePerawatStatus.url = (args: { perawat: number | { id: number } } | [perawat: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { perawat: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { perawat: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    perawat: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        perawat: typeof args.perawat === 'object'
                ? args.perawat.id
                : args.perawat,
                }

    return togglePerawatStatus.definition.url
            .replace('{perawat}', parsedArgs.perawat.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::togglePerawatStatus
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:115
 * @route '/perawat/{perawat}/toggle-status'
 */
togglePerawatStatus.post = (args: { perawat: number | { id: number } } | [perawat: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: togglePerawatStatus.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::syncPerawatSatuSehat
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:134
 * @route '/perawat/sync-satusehat'
 */
export const syncPerawatSatuSehat = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncPerawatSatuSehat.url(options),
    method: 'post',
})

syncPerawatSatuSehat.definition = {
    methods: ["post"],
    url: '/perawat/sync-satusehat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::syncPerawatSatuSehat
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:134
 * @route '/perawat/sync-satusehat'
 */
syncPerawatSatuSehat.url = (options?: RouteQueryOptions) => {
    return syncPerawatSatuSehat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::syncPerawatSatuSehat
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:134
 * @route '/perawat/sync-satusehat'
 */
syncPerawatSatuSehat.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncPerawatSatuSehat.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::destroyPerawat
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:123
 * @route '/perawat/{perawat}'
 */
export const destroyPerawat = (args: { perawat: number | { id: number } } | [perawat: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyPerawat.url(args, options),
    method: 'delete',
})

destroyPerawat.definition = {
    methods: ["delete"],
    url: '/perawat/{perawat}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::destroyPerawat
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:123
 * @route '/perawat/{perawat}'
 */
destroyPerawat.url = (args: { perawat: number | { id: number } } | [perawat: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { perawat: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { perawat: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    perawat: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        perawat: typeof args.perawat === 'object'
                ? args.perawat.id
                : args.perawat,
                }

    return destroyPerawat.definition.url
            .replace('{perawat}', parsedArgs.perawat.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::destroyPerawat
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:123
 * @route '/perawat/{perawat}'
 */
destroyPerawat.delete = (args: { perawat: number | { id: number } } | [perawat: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyPerawat.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::apoteker
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:142
 * @route '/apoteker'
 */
export const apoteker = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: apoteker.url(options),
    method: 'get',
})

apoteker.definition = {
    methods: ["get","head"],
    url: '/apoteker',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::apoteker
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:142
 * @route '/apoteker'
 */
apoteker.url = (options?: RouteQueryOptions) => {
    return apoteker.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::apoteker
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:142
 * @route '/apoteker'
 */
apoteker.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: apoteker.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::apoteker
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:142
 * @route '/apoteker'
 */
apoteker.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: apoteker.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::saveApoteker
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:150
 * @route '/apoteker'
 */
export const saveApoteker = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveApoteker.url(options),
    method: 'post',
})

saveApoteker.definition = {
    methods: ["post"],
    url: '/apoteker',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::saveApoteker
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:150
 * @route '/apoteker'
 */
saveApoteker.url = (options?: RouteQueryOptions) => {
    return saveApoteker.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::saveApoteker
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:150
 * @route '/apoteker'
 */
saveApoteker.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveApoteker.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::toggleApotekerStatus
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:158
 * @route '/apoteker/{apoteker}/toggle-status'
 */
export const toggleApotekerStatus = (args: { apoteker: number | { id: number } } | [apoteker: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: toggleApotekerStatus.url(args, options),
    method: 'post',
})

toggleApotekerStatus.definition = {
    methods: ["post"],
    url: '/apoteker/{apoteker}/toggle-status',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::toggleApotekerStatus
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:158
 * @route '/apoteker/{apoteker}/toggle-status'
 */
toggleApotekerStatus.url = (args: { apoteker: number | { id: number } } | [apoteker: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { apoteker: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { apoteker: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    apoteker: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        apoteker: typeof args.apoteker === 'object'
                ? args.apoteker.id
                : args.apoteker,
                }

    return toggleApotekerStatus.definition.url
            .replace('{apoteker}', parsedArgs.apoteker.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::toggleApotekerStatus
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:158
 * @route '/apoteker/{apoteker}/toggle-status'
 */
toggleApotekerStatus.post = (args: { apoteker: number | { id: number } } | [apoteker: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: toggleApotekerStatus.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::syncApotekerSatuSehat
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:177
 * @route '/apoteker/sync-satusehat'
 */
export const syncApotekerSatuSehat = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncApotekerSatuSehat.url(options),
    method: 'post',
})

syncApotekerSatuSehat.definition = {
    methods: ["post"],
    url: '/apoteker/sync-satusehat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::syncApotekerSatuSehat
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:177
 * @route '/apoteker/sync-satusehat'
 */
syncApotekerSatuSehat.url = (options?: RouteQueryOptions) => {
    return syncApotekerSatuSehat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::syncApotekerSatuSehat
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:177
 * @route '/apoteker/sync-satusehat'
 */
syncApotekerSatuSehat.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncApotekerSatuSehat.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::destroyApoteker
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:166
 * @route '/apoteker/{apoteker}'
 */
export const destroyApoteker = (args: { apoteker: number | { id: number } } | [apoteker: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyApoteker.url(args, options),
    method: 'delete',
})

destroyApoteker.definition = {
    methods: ["delete"],
    url: '/apoteker/{apoteker}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::destroyApoteker
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:166
 * @route '/apoteker/{apoteker}'
 */
destroyApoteker.url = (args: { apoteker: number | { id: number } } | [apoteker: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { apoteker: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { apoteker: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    apoteker: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        apoteker: typeof args.apoteker === 'object'
                ? args.apoteker.id
                : args.apoteker,
                }

    return destroyApoteker.definition.url
            .replace('{apoteker}', parsedArgs.apoteker.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::destroyApoteker
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:166
 * @route '/apoteker/{apoteker}'
 */
destroyApoteker.delete = (args: { apoteker: number | { id: number } } | [apoteker: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyApoteker.url(args, options),
    method: 'delete',
})
const TenagaMedisController = { dokter, saveDokter, toggleDokterStatus, syncDokterSatuSehat, lookupPractitioner, importDokter, exportDokter, destroyDokter, perawat, savePerawat, togglePerawatStatus, syncPerawatSatuSehat, destroyPerawat, apoteker, saveApoteker, toggleApotekerStatus, syncApotekerSatuSehat, destroyApoteker }

export default TenagaMedisController