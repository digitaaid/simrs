import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:47
 * @route '/rilt/farmasi/satuan-kemasan'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/satuan-kemasan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:47
 * @route '/rilt/farmasi/satuan-kemasan'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:47
 * @route '/rilt/farmasi/satuan-kemasan'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::destroy
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:57
 * @route '/rilt/farmasi/satuan-kemasan/{satuan}'
 */
export const destroy = (args: { satuan: number | { id: number } } | [satuan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/farmasi/satuan-kemasan/{satuan}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::destroy
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:57
 * @route '/rilt/farmasi/satuan-kemasan/{satuan}'
 */
destroy.url = (args: { satuan: number | { id: number } } | [satuan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { satuan: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { satuan: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    satuan: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        satuan: typeof args.satuan === 'object'
                ? args.satuan.id
                : args.satuan,
                }

    return destroy.definition.url
            .replace('{satuan}', parsedArgs.satuan.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::destroy
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:57
 * @route '/rilt/farmasi/satuan-kemasan/{satuan}'
 */
destroy.delete = (args: { satuan: number | { id: number } } | [satuan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:64
 * @route '/rilt/farmasi/satuan-kemasan/import'
 */
export const importMethod = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

importMethod.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/satuan-kemasan/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:64
 * @route '/rilt/farmasi/satuan-kemasan/import'
 */
importMethod.url = (options?: RouteQueryOptions) => {
    return importMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:64
 * @route '/rilt/farmasi/satuan-kemasan/import'
 */
importMethod.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:72
 * @route '/rilt/farmasi/satuan-kemasan/export'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

exportMethod.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/satuan-kemasan/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:72
 * @route '/rilt/farmasi/satuan-kemasan/export'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:72
 * @route '/rilt/farmasi/satuan-kemasan/export'
 */
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:72
 * @route '/rilt/farmasi/satuan-kemasan/export'
 */
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
})
const satuanKemasan = {
    save: Object.assign(save, save),
destroy: Object.assign(destroy, destroy),
import: Object.assign(importMethod, importMethod),
export: Object.assign(exportMethod, exportMethod),
}

export default satuanKemasan