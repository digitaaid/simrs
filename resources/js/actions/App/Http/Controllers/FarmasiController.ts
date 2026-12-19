import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\FarmasiController::print_resep
 * @see app/Http/Controllers/FarmasiController.php:15
 * @route '/farmasi/print_resep/{kodebooking}'
 */
export const print_resep = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_resep.url(args, options),
    method: 'get',
})

print_resep.definition = {
    methods: ["get","head"],
    url: '/farmasi/print_resep/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\FarmasiController::print_resep
 * @see app/Http/Controllers/FarmasiController.php:15
 * @route '/farmasi/print_resep/{kodebooking}'
 */
print_resep.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return print_resep.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\FarmasiController::print_resep
 * @see app/Http/Controllers/FarmasiController.php:15
 * @route '/farmasi/print_resep/{kodebooking}'
 */
print_resep.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_resep.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\FarmasiController::print_resep
 * @see app/Http/Controllers/FarmasiController.php:15
 * @route '/farmasi/print_resep/{kodebooking}'
 */
print_resep.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_resep.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\FarmasiController::print_resepfarmasi
 * @see app/Http/Controllers/FarmasiController.php:20
 * @route '/farmasi/print_resepfarmasi/{kodebooking}'
 */
export const print_resepfarmasi = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_resepfarmasi.url(args, options),
    method: 'get',
})

print_resepfarmasi.definition = {
    methods: ["get","head"],
    url: '/farmasi/print_resepfarmasi/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\FarmasiController::print_resepfarmasi
 * @see app/Http/Controllers/FarmasiController.php:20
 * @route '/farmasi/print_resepfarmasi/{kodebooking}'
 */
print_resepfarmasi.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return print_resepfarmasi.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\FarmasiController::print_resepfarmasi
 * @see app/Http/Controllers/FarmasiController.php:20
 * @route '/farmasi/print_resepfarmasi/{kodebooking}'
 */
print_resepfarmasi.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_resepfarmasi.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\FarmasiController::print_resepfarmasi
 * @see app/Http/Controllers/FarmasiController.php:20
 * @route '/farmasi/print_resepfarmasi/{kodebooking}'
 */
print_resepfarmasi.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_resepfarmasi.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\FarmasiController::print_copy_resep
 * @see app/Http/Controllers/FarmasiController.php:25
 * @route '/farmasi/print_copy_resep/{kodebooking}'
 */
export const print_copy_resep = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_copy_resep.url(args, options),
    method: 'get',
})

print_copy_resep.definition = {
    methods: ["get","head"],
    url: '/farmasi/print_copy_resep/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\FarmasiController::print_copy_resep
 * @see app/Http/Controllers/FarmasiController.php:25
 * @route '/farmasi/print_copy_resep/{kodebooking}'
 */
print_copy_resep.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return print_copy_resep.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\FarmasiController::print_copy_resep
 * @see app/Http/Controllers/FarmasiController.php:25
 * @route '/farmasi/print_copy_resep/{kodebooking}'
 */
print_copy_resep.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_copy_resep.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\FarmasiController::print_copy_resep
 * @see app/Http/Controllers/FarmasiController.php:25
 * @route '/farmasi/print_copy_resep/{kodebooking}'
 */
print_copy_resep.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_copy_resep.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\FarmasiController::print_penjualan_obat
 * @see app/Http/Controllers/FarmasiController.php:144
 * @route '/apoteker/print_penjualan_obat/{kode}'
 */
export const print_penjualan_obat = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_penjualan_obat.url(args, options),
    method: 'get',
})

print_penjualan_obat.definition = {
    methods: ["get","head"],
    url: '/apoteker/print_penjualan_obat/{kode}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\FarmasiController::print_penjualan_obat
 * @see app/Http/Controllers/FarmasiController.php:144
 * @route '/apoteker/print_penjualan_obat/{kode}'
 */
print_penjualan_obat.url = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kode: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kode: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kode: args.kode,
                }

    return print_penjualan_obat.definition.url
            .replace('{kode}', parsedArgs.kode.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\FarmasiController::print_penjualan_obat
 * @see app/Http/Controllers/FarmasiController.php:144
 * @route '/apoteker/print_penjualan_obat/{kode}'
 */
print_penjualan_obat.get = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_penjualan_obat.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\FarmasiController::print_penjualan_obat
 * @see app/Http/Controllers/FarmasiController.php:144
 * @route '/apoteker/print_penjualan_obat/{kode}'
 */
print_penjualan_obat.head = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_penjualan_obat.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\FarmasiController::print_etiket
 * @see app/Http/Controllers/FarmasiController.php:157
 * @route '/farmasi/print_etiket'
 */
export const print_etiket = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_etiket.url(options),
    method: 'get',
})

print_etiket.definition = {
    methods: ["get","head"],
    url: '/farmasi/print_etiket',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\FarmasiController::print_etiket
 * @see app/Http/Controllers/FarmasiController.php:157
 * @route '/farmasi/print_etiket'
 */
print_etiket.url = (options?: RouteQueryOptions) => {
    return print_etiket.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\FarmasiController::print_etiket
 * @see app/Http/Controllers/FarmasiController.php:157
 * @route '/farmasi/print_etiket'
 */
print_etiket.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_etiket.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\FarmasiController::print_etiket
 * @see app/Http/Controllers/FarmasiController.php:157
 * @route '/farmasi/print_etiket'
 */
print_etiket.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_etiket.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\FarmasiController::print_gelang
 * @see app/Http/Controllers/FarmasiController.php:221
 * @route '/farmasi/print_gelang'
 */
export const print_gelang = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_gelang.url(options),
    method: 'get',
})

print_gelang.definition = {
    methods: ["get","head"],
    url: '/farmasi/print_gelang',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\FarmasiController::print_gelang
 * @see app/Http/Controllers/FarmasiController.php:221
 * @route '/farmasi/print_gelang'
 */
print_gelang.url = (options?: RouteQueryOptions) => {
    return print_gelang.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\FarmasiController::print_gelang
 * @see app/Http/Controllers/FarmasiController.php:221
 * @route '/farmasi/print_gelang'
 */
print_gelang.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_gelang.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\FarmasiController::print_gelang
 * @see app/Http/Controllers/FarmasiController.php:221
 * @route '/farmasi/print_gelang'
 */
print_gelang.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_gelang.url(options),
    method: 'head',
})
const FarmasiController = { print_resep, print_resepfarmasi, print_copy_resep, print_penjualan_obat, print_etiket, print_gelang }

export default FarmasiController