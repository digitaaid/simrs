import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penerimaanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:150
 * @route '/rilt/farmasi/penerimaan-resep'
 */
export const penerimaanResep = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: penerimaanResep.url(options),
    method: 'get',
})

penerimaanResep.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/penerimaan-resep',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penerimaanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:150
 * @route '/rilt/farmasi/penerimaan-resep'
 */
penerimaanResep.url = (options?: RouteQueryOptions) => {
    return penerimaanResep.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penerimaanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:150
 * @route '/rilt/farmasi/penerimaan-resep'
 */
penerimaanResep.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: penerimaanResep.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penerimaanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:150
 * @route '/rilt/farmasi/penerimaan-resep'
 */
penerimaanResep.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: penerimaanResep.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::prosesResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:189
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/proses'
 */
export const prosesResep = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: prosesResep.url(args, options),
    method: 'post',
})

prosesResep.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/{resep}/proses',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::prosesResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:189
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/proses'
 */
prosesResep.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return prosesResep.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::prosesResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:189
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/proses'
 */
prosesResep.post = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: prosesResep.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:200
 * @route '/rilt/farmasi/cari-obat'
 */
export const cariObat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariObat.url(options),
    method: 'get',
})

cariObat.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/cari-obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:200
 * @route '/rilt/farmasi/cari-obat'
 */
cariObat.url = (options?: RouteQueryOptions) => {
    return cariObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:200
 * @route '/rilt/farmasi/cari-obat'
 */
cariObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:200
 * @route '/rilt/farmasi/cari-obat'
 */
cariObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariObat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:26
 * @route '/rilt/apotek/penjualan_obat'
 */
export const penjualanObat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: penjualanObat.url(options),
    method: 'get',
})

penjualanObat.definition = {
    methods: ["get","head"],
    url: '/rilt/apotek/penjualan_obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:26
 * @route '/rilt/apotek/penjualan_obat'
 */
penjualanObat.url = (options?: RouteQueryOptions) => {
    return penjualanObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:26
 * @route '/rilt/apotek/penjualan_obat'
 */
penjualanObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: penjualanObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:26
 * @route '/rilt/apotek/penjualan_obat'
 */
penjualanObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: penjualanObat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::simpanPenjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:62
 * @route '/rilt/apotek/penjualan_obat'
 */
export const simpanPenjualanObat = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanPenjualanObat.url(options),
    method: 'post',
})

simpanPenjualanObat.definition = {
    methods: ["post"],
    url: '/rilt/apotek/penjualan_obat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::simpanPenjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:62
 * @route '/rilt/apotek/penjualan_obat'
 */
simpanPenjualanObat.url = (options?: RouteQueryOptions) => {
    return simpanPenjualanObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::simpanPenjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:62
 * @route '/rilt/apotek/penjualan_obat'
 */
simpanPenjualanObat.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanPenjualanObat.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::updateStatusPenjualan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:139
 * @route '/rilt/apotek/penjualan_obat/{resep}/status'
 */
export const updateStatusPenjualan = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateStatusPenjualan.url(args, options),
    method: 'post',
})

updateStatusPenjualan.definition = {
    methods: ["post"],
    url: '/rilt/apotek/penjualan_obat/{resep}/status',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::updateStatusPenjualan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:139
 * @route '/rilt/apotek/penjualan_obat/{resep}/status'
 */
updateStatusPenjualan.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return updateStatusPenjualan.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::updateStatusPenjualan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:139
 * @route '/rilt/apotek/penjualan_obat/{resep}/status'
 */
updateStatusPenjualan.post = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateStatusPenjualan.url(args, options),
    method: 'post',
})
const FarmasiPelayananRiltController = { penerimaanResep, prosesResep, cariObat, penjualanObat, simpanPenjualanObat, updateStatusPenjualan }

export default FarmasiPelayananRiltController