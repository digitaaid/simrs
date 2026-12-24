import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:141
 * @route '/rilt/apotek/penjualan_obat'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/apotek/penjualan_obat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:141
 * @route '/rilt/apotek/penjualan_obat'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:141
 * @route '/rilt/apotek/penjualan_obat'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariPasien
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:101
 * @route '/rilt/apotek/penjualan_obat/cari-pasien'
 */
export const cariPasien = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariPasien.url(options),
    method: 'get',
})

cariPasien.definition = {
    methods: ["get","head"],
    url: '/rilt/apotek/penjualan_obat/cari-pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariPasien
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:101
 * @route '/rilt/apotek/penjualan_obat/cari-pasien'
 */
cariPasien.url = (options?: RouteQueryOptions) => {
    return cariPasien.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariPasien
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:101
 * @route '/rilt/apotek/penjualan_obat/cari-pasien'
 */
cariPasien.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariPasien.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariPasien
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:101
 * @route '/rilt/apotek/penjualan_obat/cari-pasien'
 */
cariPasien.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariPasien.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::detail
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:109
 * @route '/rilt/apotek/penjualan_obat/{resep}/detail'
 */
export const detail = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: detail.url(args, options),
    method: 'get',
})

detail.definition = {
    methods: ["get","head"],
    url: '/rilt/apotek/penjualan_obat/{resep}/detail',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::detail
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:109
 * @route '/rilt/apotek/penjualan_obat/{resep}/detail'
 */
detail.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { resep: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { resep: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    resep: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        resep: typeof args.resep === 'object'
                ? args.resep.id
                : args.resep,
                }

    return detail.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::detail
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:109
 * @route '/rilt/apotek/penjualan_obat/{resep}/detail'
 */
detail.get = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: detail.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::detail
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:109
 * @route '/rilt/apotek/penjualan_obat/{resep}/detail'
 */
detail.head = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: detail.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::status
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:301
 * @route '/rilt/apotek/penjualan_obat/{resep}/status'
 */
export const status = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: status.url(args, options),
    method: 'post',
})

status.definition = {
    methods: ["post"],
    url: '/rilt/apotek/penjualan_obat/{resep}/status',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::status
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:301
 * @route '/rilt/apotek/penjualan_obat/{resep}/status'
 */
status.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { resep: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { resep: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    resep: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        resep: typeof args.resep === 'object'
                ? args.resep.id
                : args.resep,
                }

    return status.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::status
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:301
 * @route '/rilt/apotek/penjualan_obat/{resep}/status'
 */
status.post = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: status.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::destroy
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:270
 * @route '/rilt/apotek/penjualan_obat/{resep}'
 */
export const destroy = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/apotek/penjualan_obat/{resep}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::destroy
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:270
 * @route '/rilt/apotek/penjualan_obat/{resep}'
 */
destroy.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { resep: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { resep: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    resep: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        resep: typeof args.resep === 'object'
                ? args.resep.id
                : args.resep,
                }

    return destroy.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::destroy
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:270
 * @route '/rilt/apotek/penjualan_obat/{resep}'
 */
destroy.delete = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const penjualanObat = {
    save: Object.assign(save, save),
cariPasien: Object.assign(cariPasien, cariPasien),
detail: Object.assign(detail, detail),
status: Object.assign(status, status),
destroy: Object.assign(destroy, destroy),
}

export default penjualanObat