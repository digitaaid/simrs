import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::save
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:277
 * @route '/rilt/shift-pegawai'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/shift-pegawai',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::save
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:277
 * @route '/rilt/shift-pegawai'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::save
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:277
 * @route '/rilt/shift-pegawai'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::edit
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:318
 * @route '/rilt/shift-pegawai-edit'
 */
export const edit = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/rilt/shift-pegawai-edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::edit
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:318
 * @route '/rilt/shift-pegawai-edit'
 */
edit.url = (options?: RouteQueryOptions) => {
    return edit.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::edit
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:318
 * @route '/rilt/shift-pegawai-edit'
 */
edit.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::edit
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:318
 * @route '/rilt/shift-pegawai-edit'
 */
edit.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::bulk
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:360
 * @route '/rilt/shift-pegawai-edit/bulk'
 */
export const bulk = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: bulk.url(options),
    method: 'post',
})

bulk.definition = {
    methods: ["post"],
    url: '/rilt/shift-pegawai-edit/bulk',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::bulk
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:360
 * @route '/rilt/shift-pegawai-edit/bulk'
 */
bulk.url = (options?: RouteQueryOptions) => {
    return bulk.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::bulk
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:360
 * @route '/rilt/shift-pegawai-edit/bulk'
 */
bulk.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: bulk.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::resetMasuk
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:395
 * @route '/rilt/shift-pegawai-edit/{shiftPegawai}/reset-masuk'
 */
export const resetMasuk = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resetMasuk.url(args, options),
    method: 'post',
})

resetMasuk.definition = {
    methods: ["post"],
    url: '/rilt/shift-pegawai-edit/{shiftPegawai}/reset-masuk',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::resetMasuk
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:395
 * @route '/rilt/shift-pegawai-edit/{shiftPegawai}/reset-masuk'
 */
resetMasuk.url = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { shiftPegawai: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { shiftPegawai: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    shiftPegawai: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        shiftPegawai: typeof args.shiftPegawai === 'object'
                ? args.shiftPegawai.id
                : args.shiftPegawai,
                }

    return resetMasuk.definition.url
            .replace('{shiftPegawai}', parsedArgs.shiftPegawai.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::resetMasuk
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:395
 * @route '/rilt/shift-pegawai-edit/{shiftPegawai}/reset-masuk'
 */
resetMasuk.post = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resetMasuk.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::resetPulang
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:413
 * @route '/rilt/shift-pegawai-edit/{shiftPegawai}/reset-pulang'
 */
export const resetPulang = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resetPulang.url(args, options),
    method: 'post',
})

resetPulang.definition = {
    methods: ["post"],
    url: '/rilt/shift-pegawai-edit/{shiftPegawai}/reset-pulang',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::resetPulang
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:413
 * @route '/rilt/shift-pegawai-edit/{shiftPegawai}/reset-pulang'
 */
resetPulang.url = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { shiftPegawai: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { shiftPegawai: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    shiftPegawai: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        shiftPegawai: typeof args.shiftPegawai === 'object'
                ? args.shiftPegawai.id
                : args.shiftPegawai,
                }

    return resetPulang.definition.url
            .replace('{shiftPegawai}', parsedArgs.shiftPegawai.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::resetPulang
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:413
 * @route '/rilt/shift-pegawai-edit/{shiftPegawai}/reset-pulang'
 */
resetPulang.post = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resetPulang.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::destroy
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:431
 * @route '/rilt/shift-pegawai-edit/{shiftPegawai}'
 */
export const destroy = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/shift-pegawai-edit/{shiftPegawai}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::destroy
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:431
 * @route '/rilt/shift-pegawai-edit/{shiftPegawai}'
 */
destroy.url = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { shiftPegawai: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { shiftPegawai: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    shiftPegawai: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        shiftPegawai: typeof args.shiftPegawai === 'object'
                ? args.shiftPegawai.id
                : args.shiftPegawai,
                }

    return destroy.definition.url
            .replace('{shiftPegawai}', parsedArgs.shiftPegawai.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::destroy
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:431
 * @route '/rilt/shift-pegawai-edit/{shiftPegawai}'
 */
destroy.delete = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const pegawai = {
    save: Object.assign(save, save),
edit: Object.assign(edit, edit),
bulk: Object.assign(bulk, bulk),
resetMasuk: Object.assign(resetMasuk, resetMasuk),
resetPulang: Object.assign(resetPulang, resetPulang),
destroy: Object.assign(destroy, destroy),
}

export default pegawai