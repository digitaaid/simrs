import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::satuanKemasan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:35
 * @route '/rilt/farmasi/satuan-kemasan'
 */
export const satuanKemasan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: satuanKemasan.url(options),
    method: 'get',
})

satuanKemasan.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/satuan-kemasan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::satuanKemasan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:35
 * @route '/rilt/farmasi/satuan-kemasan'
 */
satuanKemasan.url = (options?: RouteQueryOptions) => {
    return satuanKemasan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::satuanKemasan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:35
 * @route '/rilt/farmasi/satuan-kemasan'
 */
satuanKemasan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: satuanKemasan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::satuanKemasan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:35
 * @route '/rilt/farmasi/satuan-kemasan'
 */
satuanKemasan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: satuanKemasan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::saveSatuanKemasan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:47
 * @route '/rilt/farmasi/satuan-kemasan'
 */
export const saveSatuanKemasan = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveSatuanKemasan.url(options),
    method: 'post',
})

saveSatuanKemasan.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/satuan-kemasan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::saveSatuanKemasan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:47
 * @route '/rilt/farmasi/satuan-kemasan'
 */
saveSatuanKemasan.url = (options?: RouteQueryOptions) => {
    return saveSatuanKemasan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::saveSatuanKemasan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:47
 * @route '/rilt/farmasi/satuan-kemasan'
 */
saveSatuanKemasan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveSatuanKemasan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::destroySatuanKemasan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:57
 * @route '/rilt/farmasi/satuan-kemasan/{satuan}'
 */
export const destroySatuanKemasan = (args: { satuan: number | { id: number } } | [satuan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroySatuanKemasan.url(args, options),
    method: 'delete',
})

destroySatuanKemasan.definition = {
    methods: ["delete"],
    url: '/rilt/farmasi/satuan-kemasan/{satuan}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::destroySatuanKemasan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:57
 * @route '/rilt/farmasi/satuan-kemasan/{satuan}'
 */
destroySatuanKemasan.url = (args: { satuan: number | { id: number } } | [satuan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return destroySatuanKemasan.definition.url
            .replace('{satuan}', parsedArgs.satuan.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::destroySatuanKemasan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:57
 * @route '/rilt/farmasi/satuan-kemasan/{satuan}'
 */
destroySatuanKemasan.delete = (args: { satuan: number | { id: number } } | [satuan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroySatuanKemasan.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::importSatuanKemasan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:64
 * @route '/rilt/farmasi/satuan-kemasan/import'
 */
export const importSatuanKemasan = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importSatuanKemasan.url(options),
    method: 'post',
})

importSatuanKemasan.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/satuan-kemasan/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::importSatuanKemasan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:64
 * @route '/rilt/farmasi/satuan-kemasan/import'
 */
importSatuanKemasan.url = (options?: RouteQueryOptions) => {
    return importSatuanKemasan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::importSatuanKemasan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:64
 * @route '/rilt/farmasi/satuan-kemasan/import'
 */
importSatuanKemasan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importSatuanKemasan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportSatuanKemasan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:72
 * @route '/rilt/farmasi/satuan-kemasan/export'
 */
export const exportSatuanKemasan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportSatuanKemasan.url(options),
    method: 'get',
})

exportSatuanKemasan.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/satuan-kemasan/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportSatuanKemasan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:72
 * @route '/rilt/farmasi/satuan-kemasan/export'
 */
exportSatuanKemasan.url = (options?: RouteQueryOptions) => {
    return exportSatuanKemasan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportSatuanKemasan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:72
 * @route '/rilt/farmasi/satuan-kemasan/export'
 */
exportSatuanKemasan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportSatuanKemasan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportSatuanKemasan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:72
 * @route '/rilt/farmasi/satuan-kemasan/export'
 */
exportSatuanKemasan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportSatuanKemasan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::supplierObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:77
 * @route '/rilt/farmasi/supplier-obat'
 */
export const supplierObat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: supplierObat.url(options),
    method: 'get',
})

supplierObat.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/supplier-obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::supplierObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:77
 * @route '/rilt/farmasi/supplier-obat'
 */
supplierObat.url = (options?: RouteQueryOptions) => {
    return supplierObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::supplierObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:77
 * @route '/rilt/farmasi/supplier-obat'
 */
supplierObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: supplierObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::supplierObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:77
 * @route '/rilt/farmasi/supplier-obat'
 */
supplierObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: supplierObat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::saveSupplierObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:97
 * @route '/rilt/farmasi/supplier-obat'
 */
export const saveSupplierObat = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveSupplierObat.url(options),
    method: 'post',
})

saveSupplierObat.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/supplier-obat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::saveSupplierObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:97
 * @route '/rilt/farmasi/supplier-obat'
 */
saveSupplierObat.url = (options?: RouteQueryOptions) => {
    return saveSupplierObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::saveSupplierObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:97
 * @route '/rilt/farmasi/supplier-obat'
 */
saveSupplierObat.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveSupplierObat.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::destroySupplierObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:126
 * @route '/rilt/farmasi/supplier-obat/{supplier}'
 */
export const destroySupplierObat = (args: { supplier: number | { id: number } } | [supplier: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroySupplierObat.url(args, options),
    method: 'delete',
})

destroySupplierObat.definition = {
    methods: ["delete"],
    url: '/rilt/farmasi/supplier-obat/{supplier}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::destroySupplierObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:126
 * @route '/rilt/farmasi/supplier-obat/{supplier}'
 */
destroySupplierObat.url = (args: { supplier: number | { id: number } } | [supplier: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return destroySupplierObat.definition.url
            .replace('{supplier}', parsedArgs.supplier.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::destroySupplierObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:126
 * @route '/rilt/farmasi/supplier-obat/{supplier}'
 */
destroySupplierObat.delete = (args: { supplier: number | { id: number } } | [supplier: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroySupplierObat.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::importSupplierObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:133
 * @route '/rilt/farmasi/supplier-obat/import'
 */
export const importSupplierObat = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importSupplierObat.url(options),
    method: 'post',
})

importSupplierObat.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/supplier-obat/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::importSupplierObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:133
 * @route '/rilt/farmasi/supplier-obat/import'
 */
importSupplierObat.url = (options?: RouteQueryOptions) => {
    return importSupplierObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::importSupplierObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:133
 * @route '/rilt/farmasi/supplier-obat/import'
 */
importSupplierObat.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importSupplierObat.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportSupplierObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:141
 * @route '/rilt/farmasi/supplier-obat/export'
 */
export const exportSupplierObat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportSupplierObat.url(options),
    method: 'get',
})

exportSupplierObat.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/supplier-obat/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportSupplierObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:141
 * @route '/rilt/farmasi/supplier-obat/export'
 */
exportSupplierObat.url = (options?: RouteQueryOptions) => {
    return exportSupplierObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportSupplierObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:141
 * @route '/rilt/farmasi/supplier-obat/export'
 */
exportSupplierObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportSupplierObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportSupplierObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:141
 * @route '/rilt/farmasi/supplier-obat/export'
 */
exportSupplierObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportSupplierObat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::obat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:146
 * @route '/rilt/farmasi/obat'
 */
export const obat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: obat.url(options),
    method: 'get',
})

obat.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::obat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:146
 * @route '/rilt/farmasi/obat'
 */
obat.url = (options?: RouteQueryOptions) => {
    return obat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::obat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:146
 * @route '/rilt/farmasi/obat'
 */
obat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: obat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::obat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:146
 * @route '/rilt/farmasi/obat'
 */
obat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: obat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::saveObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:190
 * @route '/rilt/farmasi/obat'
 */
export const saveObat = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveObat.url(options),
    method: 'post',
})

saveObat.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/obat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::saveObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:190
 * @route '/rilt/farmasi/obat'
 */
saveObat.url = (options?: RouteQueryOptions) => {
    return saveObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::saveObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:190
 * @route '/rilt/farmasi/obat'
 */
saveObat.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveObat.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::destroyObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:232
 * @route '/rilt/farmasi/obat/{obat}'
 */
export const destroyObat = (args: { obat: number | { id: number } } | [obat: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyObat.url(args, options),
    method: 'delete',
})

destroyObat.definition = {
    methods: ["delete"],
    url: '/rilt/farmasi/obat/{obat}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::destroyObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:232
 * @route '/rilt/farmasi/obat/{obat}'
 */
destroyObat.url = (args: { obat: number | { id: number } } | [obat: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return destroyObat.definition.url
            .replace('{obat}', parsedArgs.obat.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::destroyObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:232
 * @route '/rilt/farmasi/obat/{obat}'
 */
destroyObat.delete = (args: { obat: number | { id: number } } | [obat: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyObat.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::importObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:239
 * @route '/rilt/farmasi/obat/import'
 */
export const importObat = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importObat.url(options),
    method: 'post',
})

importObat.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/obat/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::importObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:239
 * @route '/rilt/farmasi/obat/import'
 */
importObat.url = (options?: RouteQueryOptions) => {
    return importObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::importObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:239
 * @route '/rilt/farmasi/obat/import'
 */
importObat.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importObat.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:247
 * @route '/rilt/farmasi/obat/export'
 */
export const exportObat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportObat.url(options),
    method: 'get',
})

exportObat.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/obat/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:247
 * @route '/rilt/farmasi/obat/export'
 */
exportObat.url = (options?: RouteQueryOptions) => {
    return exportObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:247
 * @route '/rilt/farmasi/obat/export'
 */
exportObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::exportObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:247
 * @route '/rilt/farmasi/obat/export'
 */
exportObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportObat.url(options),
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

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::stokObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:278
 * @route '/rilt/farmasi/stok-obat'
 */
export const stokObat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: stokObat.url(options),
    method: 'get',
})

stokObat.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/stok-obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::stokObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:278
 * @route '/rilt/farmasi/stok-obat'
 */
stokObat.url = (options?: RouteQueryOptions) => {
    return stokObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::stokObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:278
 * @route '/rilt/farmasi/stok-obat'
 */
stokObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: stokObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::stokObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:278
 * @route '/rilt/farmasi/stok-obat'
 */
stokObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: stokObat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::saveStokObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:309
 * @route '/rilt/farmasi/stok-obat'
 */
export const saveStokObat = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveStokObat.url(options),
    method: 'post',
})

saveStokObat.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/stok-obat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::saveStokObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:309
 * @route '/rilt/farmasi/stok-obat'
 */
saveStokObat.url = (options?: RouteQueryOptions) => {
    return saveStokObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::saveStokObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:309
 * @route '/rilt/farmasi/stok-obat'
 */
saveStokObat.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveStokObat.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::pemesananObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:370
 * @route '/rilt/farmasi/pemesanan-obat'
 */
export const pemesananObat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pemesananObat.url(options),
    method: 'get',
})

pemesananObat.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/pemesanan-obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::pemesananObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:370
 * @route '/rilt/farmasi/pemesanan-obat'
 */
pemesananObat.url = (options?: RouteQueryOptions) => {
    return pemesananObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::pemesananObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:370
 * @route '/rilt/farmasi/pemesanan-obat'
 */
pemesananObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pemesananObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::pemesananObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:370
 * @route '/rilt/farmasi/pemesanan-obat'
 */
pemesananObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pemesananObat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::terimaPemesanan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:388
 * @route '/rilt/farmasi/pemesanan-obat/{pemesanan}/terima'
 */
export const terimaPemesanan = (args: { pemesanan: number | { id: number } } | [pemesanan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: terimaPemesanan.url(args, options),
    method: 'post',
})

terimaPemesanan.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/pemesanan-obat/{pemesanan}/terima',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::terimaPemesanan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:388
 * @route '/rilt/farmasi/pemesanan-obat/{pemesanan}/terima'
 */
terimaPemesanan.url = (args: { pemesanan: number | { id: number } } | [pemesanan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { pemesanan: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { pemesanan: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    pemesanan: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        pemesanan: typeof args.pemesanan === 'object'
                ? args.pemesanan.id
                : args.pemesanan,
                }

    return terimaPemesanan.definition.url
            .replace('{pemesanan}', parsedArgs.pemesanan.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::terimaPemesanan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:388
 * @route '/rilt/farmasi/pemesanan-obat/{pemesanan}/terima'
 */
terimaPemesanan.post = (args: { pemesanan: number | { id: number } } | [pemesanan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: terimaPemesanan.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::stokOpname
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:449
 * @route '/rilt/farmasi/stok-opname'
 */
export const stokOpname = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: stokOpname.url(options),
    method: 'get',
})

stokOpname.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/stok-opname',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::stokOpname
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:449
 * @route '/rilt/farmasi/stok-opname'
 */
stokOpname.url = (options?: RouteQueryOptions) => {
    return stokOpname.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::stokOpname
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:449
 * @route '/rilt/farmasi/stok-opname'
 */
stokOpname.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: stokOpname.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::stokOpname
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:449
 * @route '/rilt/farmasi/stok-opname'
 */
stokOpname.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: stokOpname.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::saveStokOpname
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:477
 * @route '/rilt/farmasi/stok-opname'
 */
export const saveStokOpname = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveStokOpname.url(options),
    method: 'post',
})

saveStokOpname.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/stok-opname',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::saveStokOpname
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:477
 * @route '/rilt/farmasi/stok-opname'
 */
saveStokOpname.url = (options?: RouteQueryOptions) => {
    return saveStokOpname.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::saveStokOpname
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:477
 * @route '/rilt/farmasi/stok-opname'
 */
saveStokOpname.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveStokOpname.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::normalisasiStokMinus
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:527
 * @route '/rilt/farmasi/stok-opname/normalisasi'
 */
export const normalisasiStokMinus = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: normalisasiStokMinus.url(options),
    method: 'post',
})

normalisasiStokMinus.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/stok-opname/normalisasi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::normalisasiStokMinus
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:527
 * @route '/rilt/farmasi/stok-opname/normalisasi'
 */
normalisasiStokMinus.url = (options?: RouteQueryOptions) => {
    return normalisasiStokMinus.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::normalisasiStokMinus
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:527
 * @route '/rilt/farmasi/stok-opname/normalisasi'
 */
normalisasiStokMinus.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: normalisasiStokMinus.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::mutasiDepo
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:567
 * @route '/rilt/farmasi/mutasi-depo'
 */
export const mutasiDepo = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: mutasiDepo.url(options),
    method: 'get',
})

mutasiDepo.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/mutasi-depo',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::mutasiDepo
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:567
 * @route '/rilt/farmasi/mutasi-depo'
 */
mutasiDepo.url = (options?: RouteQueryOptions) => {
    return mutasiDepo.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::mutasiDepo
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:567
 * @route '/rilt/farmasi/mutasi-depo'
 */
mutasiDepo.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: mutasiDepo.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::mutasiDepo
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:567
 * @route '/rilt/farmasi/mutasi-depo'
 */
mutasiDepo.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: mutasiDepo.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::requestMutasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:594
 * @route '/rilt/farmasi/mutasi-depo'
 */
export const requestMutasi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: requestMutasi.url(options),
    method: 'post',
})

requestMutasi.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/mutasi-depo',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::requestMutasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:594
 * @route '/rilt/farmasi/mutasi-depo'
 */
requestMutasi.url = (options?: RouteQueryOptions) => {
    return requestMutasi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::requestMutasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:594
 * @route '/rilt/farmasi/mutasi-depo'
 */
requestMutasi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: requestMutasi.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::approveMutasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:610
 * @route '/rilt/farmasi/mutasi-depo/{mutasi}/approve'
 */
export const approveMutasi = (args: { mutasi: number | { id: number } } | [mutasi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: approveMutasi.url(args, options),
    method: 'post',
})

approveMutasi.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/mutasi-depo/{mutasi}/approve',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::approveMutasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:610
 * @route '/rilt/farmasi/mutasi-depo/{mutasi}/approve'
 */
approveMutasi.url = (args: { mutasi: number | { id: number } } | [mutasi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { mutasi: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { mutasi: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    mutasi: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        mutasi: typeof args.mutasi === 'object'
                ? args.mutasi.id
                : args.mutasi,
                }

    return approveMutasi.definition.url
            .replace('{mutasi}', parsedArgs.mutasi.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::approveMutasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:610
 * @route '/rilt/farmasi/mutasi-depo/{mutasi}/approve'
 */
approveMutasi.post = (args: { mutasi: number | { id: number } } | [mutasi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: approveMutasi.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::tolakMutasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:622
 * @route '/rilt/farmasi/mutasi-depo/{mutasi}/tolak'
 */
export const tolakMutasi = (args: { mutasi: number | { id: number } } | [mutasi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: tolakMutasi.url(args, options),
    method: 'post',
})

tolakMutasi.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/mutasi-depo/{mutasi}/tolak',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::tolakMutasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:622
 * @route '/rilt/farmasi/mutasi-depo/{mutasi}/tolak'
 */
tolakMutasi.url = (args: { mutasi: number | { id: number } } | [mutasi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { mutasi: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { mutasi: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    mutasi: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        mutasi: typeof args.mutasi === 'object'
                ? args.mutasi.id
                : args.mutasi,
                }

    return tolakMutasi.definition.url
            .replace('{mutasi}', parsedArgs.mutasi.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::tolakMutasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:622
 * @route '/rilt/farmasi/mutasi-depo/{mutasi}/tolak'
 */
tolakMutasi.post = (args: { mutasi: number | { id: number } } | [mutasi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: tolakMutasi.url(args, options),
    method: 'post',
})
const FarmasiMasterRiltController = { satuanKemasan, saveSatuanKemasan, destroySatuanKemasan, importSatuanKemasan, exportSatuanKemasan, supplierObat, saveSupplierObat, destroySupplierObat, importSupplierObat, exportSupplierObat, obat, saveObat, destroyObat, importObat, exportObat, lookupKfa, stokObat, saveStokObat, pemesananObat, terimaPemesanan, stokOpname, saveStokOpname, normalisasiStokMinus, mutasiDepo, requestMutasi, approveMutasi, tolakMutasi }

export default FarmasiMasterRiltController