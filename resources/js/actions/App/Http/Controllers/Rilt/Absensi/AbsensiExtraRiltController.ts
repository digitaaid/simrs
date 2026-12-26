import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::lemburPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:24
 * @route '/lembur-pegawai'
 */
export const lemburPegawai = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lemburPegawai.url(options),
    method: 'get',
})

lemburPegawai.definition = {
    methods: ["get","head"],
    url: '/lembur-pegawai',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::lemburPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:24
 * @route '/lembur-pegawai'
 */
lemburPegawai.url = (options?: RouteQueryOptions) => {
    return lemburPegawai.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::lemburPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:24
 * @route '/lembur-pegawai'
 */
lemburPegawai.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lemburPegawai.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::lemburPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:24
 * @route '/lembur-pegawai'
 */
lemburPegawai.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: lemburPegawai.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::approveLembur
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:90
 * @route '/lembur-pegawai/{lembur}/approve'
 */
export const approveLembur = (args: { lembur: string | number | { id: string | number } } | [lembur: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: approveLembur.url(args, options),
    method: 'post',
})

approveLembur.definition = {
    methods: ["post"],
    url: '/lembur-pegawai/{lembur}/approve',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::approveLembur
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:90
 * @route '/lembur-pegawai/{lembur}/approve'
 */
approveLembur.url = (args: { lembur: string | number | { id: string | number } } | [lembur: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { lembur: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { lembur: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    lembur: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        lembur: typeof args.lembur === 'object'
                ? args.lembur.id
                : args.lembur,
                }

    return approveLembur.definition.url
            .replace('{lembur}', parsedArgs.lembur.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::approveLembur
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:90
 * @route '/lembur-pegawai/{lembur}/approve'
 */
approveLembur.post = (args: { lembur: string | number | { id: string | number } } | [lembur: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: approveLembur.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::rejectLembur
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:95
 * @route '/lembur-pegawai/{lembur}/reject'
 */
export const rejectLembur = (args: { lembur: string | number | { id: string | number } } | [lembur: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rejectLembur.url(args, options),
    method: 'post',
})

rejectLembur.definition = {
    methods: ["post"],
    url: '/lembur-pegawai/{lembur}/reject',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::rejectLembur
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:95
 * @route '/lembur-pegawai/{lembur}/reject'
 */
rejectLembur.url = (args: { lembur: string | number | { id: string | number } } | [lembur: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { lembur: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { lembur: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    lembur: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        lembur: typeof args.lembur === 'object'
                ? args.lembur.id
                : args.lembur,
                }

    return rejectLembur.definition.url
            .replace('{lembur}', parsedArgs.lembur.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::rejectLembur
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:95
 * @route '/lembur-pegawai/{lembur}/reject'
 */
rejectLembur.post = (args: { lembur: string | number | { id: string | number } } | [lembur: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rejectLembur.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::cutiPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:105
 * @route '/cuti-pegawai'
 */
export const cutiPegawai = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cutiPegawai.url(options),
    method: 'get',
})

cutiPegawai.definition = {
    methods: ["get","head"],
    url: '/cuti-pegawai',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::cutiPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:105
 * @route '/cuti-pegawai'
 */
cutiPegawai.url = (options?: RouteQueryOptions) => {
    return cutiPegawai.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::cutiPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:105
 * @route '/cuti-pegawai'
 */
cutiPegawai.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cutiPegawai.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::cutiPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:105
 * @route '/cuti-pegawai'
 */
cutiPegawai.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cutiPegawai.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::approveCuti
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:183
 * @route '/cuti-pegawai/{cuti}/approve'
 */
export const approveCuti = (args: { cuti: string | number | { id: string | number } } | [cuti: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: approveCuti.url(args, options),
    method: 'post',
})

approveCuti.definition = {
    methods: ["post"],
    url: '/cuti-pegawai/{cuti}/approve',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::approveCuti
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:183
 * @route '/cuti-pegawai/{cuti}/approve'
 */
approveCuti.url = (args: { cuti: string | number | { id: string | number } } | [cuti: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { cuti: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { cuti: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    cuti: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        cuti: typeof args.cuti === 'object'
                ? args.cuti.id
                : args.cuti,
                }

    return approveCuti.definition.url
            .replace('{cuti}', parsedArgs.cuti.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::approveCuti
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:183
 * @route '/cuti-pegawai/{cuti}/approve'
 */
approveCuti.post = (args: { cuti: string | number | { id: string | number } } | [cuti: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: approveCuti.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::rejectCuti
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:188
 * @route '/cuti-pegawai/{cuti}/reject'
 */
export const rejectCuti = (args: { cuti: string | number | { id: string | number } } | [cuti: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rejectCuti.url(args, options),
    method: 'post',
})

rejectCuti.definition = {
    methods: ["post"],
    url: '/cuti-pegawai/{cuti}/reject',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::rejectCuti
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:188
 * @route '/cuti-pegawai/{cuti}/reject'
 */
rejectCuti.url = (args: { cuti: string | number | { id: string | number } } | [cuti: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { cuti: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { cuti: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    cuti: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        cuti: typeof args.cuti === 'object'
                ? args.cuti.id
                : args.cuti,
                }

    return rejectCuti.definition.url
            .replace('{cuti}', parsedArgs.cuti.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::rejectCuti
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:188
 * @route '/cuti-pegawai/{cuti}/reject'
 */
rejectCuti.post = (args: { cuti: string | number | { id: string | number } } | [cuti: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rejectCuti.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::lembur
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:19
 * @route '/lembur-index'
 */
export const lembur = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lembur.url(options),
    method: 'get',
})

lembur.definition = {
    methods: ["get","head"],
    url: '/lembur-index',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::lembur
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:19
 * @route '/lembur-index'
 */
lembur.url = (options?: RouteQueryOptions) => {
    return lembur.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::lembur
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:19
 * @route '/lembur-index'
 */
lembur.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lembur.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::lembur
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:19
 * @route '/lembur-index'
 */
lembur.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: lembur.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::storeLembur
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:29
 * @route '/lembur-index'
 */
export const storeLembur = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeLembur.url(options),
    method: 'post',
})

storeLembur.definition = {
    methods: ["post"],
    url: '/lembur-index',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::storeLembur
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:29
 * @route '/lembur-index'
 */
storeLembur.url = (options?: RouteQueryOptions) => {
    return storeLembur.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::storeLembur
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:29
 * @route '/lembur-index'
 */
storeLembur.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeLembur.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::destroyLembur
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:71
 * @route '/lembur-index/{lembur}'
 */
export const destroyLembur = (args: { lembur: string | number | { id: string | number } } | [lembur: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyLembur.url(args, options),
    method: 'delete',
})

destroyLembur.definition = {
    methods: ["delete"],
    url: '/lembur-index/{lembur}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::destroyLembur
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:71
 * @route '/lembur-index/{lembur}'
 */
destroyLembur.url = (args: { lembur: string | number | { id: string | number } } | [lembur: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { lembur: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { lembur: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    lembur: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        lembur: typeof args.lembur === 'object'
                ? args.lembur.id
                : args.lembur,
                }

    return destroyLembur.definition.url
            .replace('{lembur}', parsedArgs.lembur.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::destroyLembur
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:71
 * @route '/lembur-index/{lembur}'
 */
destroyLembur.delete = (args: { lembur: string | number | { id: string | number } } | [lembur: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyLembur.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::cuti
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:100
 * @route '/cuti-index'
 */
export const cuti = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cuti.url(options),
    method: 'get',
})

cuti.definition = {
    methods: ["get","head"],
    url: '/cuti-index',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::cuti
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:100
 * @route '/cuti-index'
 */
cuti.url = (options?: RouteQueryOptions) => {
    return cuti.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::cuti
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:100
 * @route '/cuti-index'
 */
cuti.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cuti.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::cuti
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:100
 * @route '/cuti-index'
 */
cuti.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cuti.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::storeCuti
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:110
 * @route '/cuti-index'
 */
export const storeCuti = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeCuti.url(options),
    method: 'post',
})

storeCuti.definition = {
    methods: ["post"],
    url: '/cuti-index',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::storeCuti
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:110
 * @route '/cuti-index'
 */
storeCuti.url = (options?: RouteQueryOptions) => {
    return storeCuti.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::storeCuti
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:110
 * @route '/cuti-index'
 */
storeCuti.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeCuti.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::destroyCuti
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:164
 * @route '/cuti-index/{cuti}'
 */
export const destroyCuti = (args: { cuti: string | number | { id: string | number } } | [cuti: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyCuti.url(args, options),
    method: 'delete',
})

destroyCuti.definition = {
    methods: ["delete"],
    url: '/cuti-index/{cuti}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::destroyCuti
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:164
 * @route '/cuti-index/{cuti}'
 */
destroyCuti.url = (args: { cuti: string | number | { id: string | number } } | [cuti: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { cuti: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { cuti: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    cuti: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        cuti: typeof args.cuti === 'object'
                ? args.cuti.id
                : args.cuti,
                }

    return destroyCuti.definition.url
            .replace('{cuti}', parsedArgs.cuti.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::destroyCuti
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:164
 * @route '/cuti-index/{cuti}'
 */
destroyCuti.delete = (args: { cuti: string | number | { id: string | number } } | [cuti: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyCuti.url(args, options),
    method: 'delete',
})
const AbsensiExtraRiltController = { lemburPegawai, approveLembur, rejectLembur, cutiPegawai, approveCuti, rejectCuti, lembur, storeLembur, destroyLembur, cuti, storeCuti, destroyCuti }

export default AbsensiExtraRiltController