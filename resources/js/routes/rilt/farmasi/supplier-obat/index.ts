import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:97
 * @route '/rilt/farmasi/supplier-obat'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/supplier-obat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:97
 * @route '/rilt/farmasi/supplier-obat'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:97
 * @route '/rilt/farmasi/supplier-obat'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::destroy
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:126
 * @route '/rilt/farmasi/supplier-obat/{supplier}'
 */
export const destroy = (args: { supplier: number | { id: number } } | [supplier: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/farmasi/supplier-obat/{supplier}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::destroy
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:126
 * @route '/rilt/farmasi/supplier-obat/{supplier}'
 */
destroy.url = (args: { supplier: number | { id: number } } | [supplier: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { supplier: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { supplier: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    supplier: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        supplier: typeof args.supplier === 'object'
                ? args.supplier.id
                : args.supplier,
                }

    return destroy.definition.url
            .replace('{supplier}', parsedArgs.supplier.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::destroy
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:126
 * @route '/rilt/farmasi/supplier-obat/{supplier}'
 */
destroy.delete = (args: { supplier: number | { id: number } } | [supplier: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:133
 * @route '/rilt/farmasi/supplier-obat/import'
 */
export const importMethod = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

importMethod.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/supplier-obat/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:133
 * @route '/rilt/farmasi/supplier-obat/import'
 */
importMethod.url = (options?: RouteQueryOptions) => {
    return importMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:133
 * @route '/rilt/farmasi/supplier-obat/import'
 */
importMethod.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:141
 * @route '/rilt/farmasi/supplier-obat/export'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

exportMethod.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/supplier-obat/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:141
 * @route '/rilt/farmasi/supplier-obat/export'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:141
 * @route '/rilt/farmasi/supplier-obat/export'
 */
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:141
 * @route '/rilt/farmasi/supplier-obat/export'
 */
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
})
const supplierObat = {
    save: Object.assign(save, save),
destroy: Object.assign(destroy, destroy),
import: Object.assign(importMethod, importMethod),
export: Object.assign(exportMethod, exportMethod),
}

export default supplierObat