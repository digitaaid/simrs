import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::pegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:24
 * @route '/lembur-pegawai'
 */
export const pegawai = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pegawai.url(options),
    method: 'get',
})

pegawai.definition = {
    methods: ["get","head"],
    url: '/lembur-pegawai',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::pegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:24
 * @route '/lembur-pegawai'
 */
pegawai.url = (options?: RouteQueryOptions) => {
    return pegawai.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::pegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:24
 * @route '/lembur-pegawai'
 */
pegawai.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pegawai.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::pegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:24
 * @route '/lembur-pegawai'
 */
pegawai.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pegawai.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::approve
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:90
 * @route '/lembur-pegawai/{lembur}/approve'
 */
export const approve = (args: { lembur: string | number | { id: string | number } } | [lembur: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: approve.url(args, options),
    method: 'post',
})

approve.definition = {
    methods: ["post"],
    url: '/lembur-pegawai/{lembur}/approve',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::approve
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:90
 * @route '/lembur-pegawai/{lembur}/approve'
 */
approve.url = (args: { lembur: string | number | { id: string | number } } | [lembur: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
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

    return approve.definition.url
            .replace('{lembur}', parsedArgs.lembur.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::approve
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:90
 * @route '/lembur-pegawai/{lembur}/approve'
 */
approve.post = (args: { lembur: string | number | { id: string | number } } | [lembur: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: approve.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::reject
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:95
 * @route '/lembur-pegawai/{lembur}/reject'
 */
export const reject = (args: { lembur: string | number | { id: string | number } } | [lembur: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reject.url(args, options),
    method: 'post',
})

reject.definition = {
    methods: ["post"],
    url: '/lembur-pegawai/{lembur}/reject',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::reject
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:95
 * @route '/lembur-pegawai/{lembur}/reject'
 */
reject.url = (args: { lembur: string | number | { id: string | number } } | [lembur: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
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

    return reject.definition.url
            .replace('{lembur}', parsedArgs.lembur.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::reject
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:95
 * @route '/lembur-pegawai/{lembur}/reject'
 */
reject.post = (args: { lembur: string | number | { id: string | number } } | [lembur: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reject.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::index
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:19
 * @route '/lembur-index'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/lembur-index',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::index
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:19
 * @route '/lembur-index'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::index
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:19
 * @route '/lembur-index'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::index
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:19
 * @route '/lembur-index'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::store
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:29
 * @route '/lembur-index'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/lembur-index',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::store
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:29
 * @route '/lembur-index'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::store
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:29
 * @route '/lembur-index'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::destroy
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:71
 * @route '/lembur-index/{lembur}'
 */
export const destroy = (args: { lembur: string | number | { id: string | number } } | [lembur: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/lembur-index/{lembur}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::destroy
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:71
 * @route '/lembur-index/{lembur}'
 */
destroy.url = (args: { lembur: string | number | { id: string | number } } | [lembur: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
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

    return destroy.definition.url
            .replace('{lembur}', parsedArgs.lembur.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::destroy
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:71
 * @route '/lembur-index/{lembur}'
 */
destroy.delete = (args: { lembur: string | number | { id: string | number } } | [lembur: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const lembur = {
    pegawai: Object.assign(pegawai, pegawai),
approve: Object.assign(approve, approve),
reject: Object.assign(reject, reject),
index: Object.assign(index, index),
store: Object.assign(store, store),
destroy: Object.assign(destroy, destroy),
}

export default lembur