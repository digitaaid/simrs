import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::pegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:105
 * @route '/cuti-pegawai'
 */
export const pegawai = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pegawai.url(options),
    method: 'get',
})

pegawai.definition = {
    methods: ["get","head"],
    url: '/cuti-pegawai',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::pegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:105
 * @route '/cuti-pegawai'
 */
pegawai.url = (options?: RouteQueryOptions) => {
    return pegawai.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::pegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:105
 * @route '/cuti-pegawai'
 */
pegawai.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pegawai.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::pegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:105
 * @route '/cuti-pegawai'
 */
pegawai.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pegawai.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::approve
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:183
 * @route '/cuti-pegawai/{cuti}/approve'
 */
export const approve = (args: { cuti: string | number | { id: string | number } } | [cuti: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: approve.url(args, options),
    method: 'post',
})

approve.definition = {
    methods: ["post"],
    url: '/cuti-pegawai/{cuti}/approve',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::approve
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:183
 * @route '/cuti-pegawai/{cuti}/approve'
 */
approve.url = (args: { cuti: string | number | { id: string | number } } | [cuti: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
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

    return approve.definition.url
            .replace('{cuti}', parsedArgs.cuti.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::approve
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:183
 * @route '/cuti-pegawai/{cuti}/approve'
 */
approve.post = (args: { cuti: string | number | { id: string | number } } | [cuti: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: approve.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::reject
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:188
 * @route '/cuti-pegawai/{cuti}/reject'
 */
export const reject = (args: { cuti: string | number | { id: string | number } } | [cuti: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reject.url(args, options),
    method: 'post',
})

reject.definition = {
    methods: ["post"],
    url: '/cuti-pegawai/{cuti}/reject',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::reject
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:188
 * @route '/cuti-pegawai/{cuti}/reject'
 */
reject.url = (args: { cuti: string | number | { id: string | number } } | [cuti: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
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

    return reject.definition.url
            .replace('{cuti}', parsedArgs.cuti.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::reject
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:188
 * @route '/cuti-pegawai/{cuti}/reject'
 */
reject.post = (args: { cuti: string | number | { id: string | number } } | [cuti: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reject.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::index
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:100
 * @route '/cuti-index'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/cuti-index',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::index
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:100
 * @route '/cuti-index'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::index
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:100
 * @route '/cuti-index'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::index
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:100
 * @route '/cuti-index'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::store
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:110
 * @route '/cuti-index'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/cuti-index',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::store
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:110
 * @route '/cuti-index'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::store
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:110
 * @route '/cuti-index'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::destroy
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:164
 * @route '/cuti-index/{cuti}'
 */
export const destroy = (args: { cuti: string | number | { id: string | number } } | [cuti: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/cuti-index/{cuti}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::destroy
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:164
 * @route '/cuti-index/{cuti}'
 */
destroy.url = (args: { cuti: string | number | { id: string | number } } | [cuti: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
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

    return destroy.definition.url
            .replace('{cuti}', parsedArgs.cuti.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::destroy
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:164
 * @route '/cuti-index/{cuti}'
 */
destroy.delete = (args: { cuti: string | number | { id: string | number } } | [cuti: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const cuti = {
    pegawai: Object.assign(pegawai, pegawai),
approve: Object.assign(approve, approve),
reject: Object.assign(reject, reject),
index: Object.assign(index, index),
store: Object.assign(store, store),
destroy: Object.assign(destroy, destroy),
}

export default cuti