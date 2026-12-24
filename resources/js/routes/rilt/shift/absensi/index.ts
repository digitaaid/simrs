import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::save
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:173
 * @route '/rilt/shift-absensi'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/shift-absensi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::save
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:173
 * @route '/rilt/shift-absensi'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::save
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:173
 * @route '/rilt/shift-absensi'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::destroy
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:199
 * @route '/rilt/shift-absensi/{shift}'
 */
export const destroy = (args: { shift: number | { id: number } } | [shift: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/shift-absensi/{shift}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::destroy
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:199
 * @route '/rilt/shift-absensi/{shift}'
 */
destroy.url = (args: { shift: number | { id: number } } | [shift: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { shift: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { shift: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    shift: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        shift: typeof args.shift === 'object'
                ? args.shift.id
                : args.shift,
                }

    return destroy.definition.url
            .replace('{shift}', parsedArgs.shift.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::destroy
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:199
 * @route '/rilt/shift-absensi/{shift}'
 */
destroy.delete = (args: { shift: number | { id: number } } | [shift: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::importMethod
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:210
 * @route '/rilt/shift-absensi/import'
 */
export const importMethod = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

importMethod.definition = {
    methods: ["post"],
    url: '/rilt/shift-absensi/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::importMethod
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:210
 * @route '/rilt/shift-absensi/import'
 */
importMethod.url = (options?: RouteQueryOptions) => {
    return importMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::importMethod
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:210
 * @route '/rilt/shift-absensi/import'
 */
importMethod.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::exportMethod
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:224
 * @route '/rilt/shift-absensi/export'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

exportMethod.definition = {
    methods: ["get","head"],
    url: '/rilt/shift-absensi/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::exportMethod
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:224
 * @route '/rilt/shift-absensi/export'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::exportMethod
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:224
 * @route '/rilt/shift-absensi/export'
 */
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::exportMethod
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:224
 * @route '/rilt/shift-absensi/export'
 */
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
})
const absensi = {
    save: Object.assign(save, save),
destroy: Object.assign(destroy, destroy),
import: Object.assign(importMethod, importMethod),
export: Object.assign(exportMethod, exportMethod),
}

export default absensi