import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:190
 * @route '/rilt/farmasi/obat'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/obat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:190
 * @route '/rilt/farmasi/obat'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:190
 * @route '/rilt/farmasi/obat'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::destroy
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:232
 * @route '/rilt/farmasi/obat/{obat}'
 */
export const destroy = (args: { obat: number | { id: number } } | [obat: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/farmasi/obat/{obat}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::destroy
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:232
 * @route '/rilt/farmasi/obat/{obat}'
 */
destroy.url = (args: { obat: number | { id: number } } | [obat: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { obat: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { obat: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    obat: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        obat: typeof args.obat === 'object'
                ? args.obat.id
                : args.obat,
                }

    return destroy.definition.url
            .replace('{obat}', parsedArgs.obat.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::destroy
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:232
 * @route '/rilt/farmasi/obat/{obat}'
 */
destroy.delete = (args: { obat: number | { id: number } } | [obat: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:239
 * @route '/rilt/farmasi/obat/import'
 */
export const importMethod = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

importMethod.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/obat/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:239
 * @route '/rilt/farmasi/obat/import'
 */
importMethod.url = (options?: RouteQueryOptions) => {
    return importMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:239
 * @route '/rilt/farmasi/obat/import'
 */
importMethod.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:247
 * @route '/rilt/farmasi/obat/export'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

exportMethod.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/obat/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:247
 * @route '/rilt/farmasi/obat/export'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:247
 * @route '/rilt/farmasi/obat/export'
 */
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:247
 * @route '/rilt/farmasi/obat/export'
 */
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::lookupKfa
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:252
 * @route '/rilt/farmasi/obat/lookup-kfa'
 */
export const lookupKfa = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lookupKfa.url(options),
    method: 'get',
})

lookupKfa.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/obat/lookup-kfa',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::lookupKfa
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:252
 * @route '/rilt/farmasi/obat/lookup-kfa'
 */
lookupKfa.url = (options?: RouteQueryOptions) => {
    return lookupKfa.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::lookupKfa
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:252
 * @route '/rilt/farmasi/obat/lookup-kfa'
 */
lookupKfa.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lookupKfa.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::lookupKfa
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:252
 * @route '/rilt/farmasi/obat/lookup-kfa'
 */
lookupKfa.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: lookupKfa.url(options),
    method: 'head',
})
const obat = {
    save: Object.assign(save, save),
destroy: Object.assign(destroy, destroy),
import: Object.assign(importMethod, importMethod),
export: Object.assign(exportMethod, exportMethod),
lookupKfa: Object.assign(lookupKfa, lookupKfa),
}

export default obat