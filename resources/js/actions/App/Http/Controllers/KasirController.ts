import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\KasirController::printLaporanKasir
 * @see app/Http/Controllers/KasirController.php:219
 * @route '/pelayanan-kasir/laporan/print/{id}'
 */
export const printLaporanKasir = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printLaporanKasir.url(args, options),
    method: 'get',
})

printLaporanKasir.definition = {
    methods: ["get","head"],
    url: '/pelayanan-kasir/laporan/print/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\KasirController::printLaporanKasir
 * @see app/Http/Controllers/KasirController.php:219
 * @route '/pelayanan-kasir/laporan/print/{id}'
 */
printLaporanKasir.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return printLaporanKasir.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\KasirController::printLaporanKasir
 * @see app/Http/Controllers/KasirController.php:219
 * @route '/pelayanan-kasir/laporan/print/{id}'
 */
printLaporanKasir.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printLaporanKasir.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\KasirController::printLaporanKasir
 * @see app/Http/Controllers/KasirController.php:219
 * @route '/pelayanan-kasir/laporan/print/{id}'
 */
printLaporanKasir.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: printLaporanKasir.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\KasirController::print_nota_penjualanobat
 * @see app/Http/Controllers/KasirController.php:208
 * @route '/apoteker/print_nota_penjualanobat/{kode}'
 */
export const print_nota_penjualanobat = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_nota_penjualanobat.url(args, options),
    method: 'get',
})

print_nota_penjualanobat.definition = {
    methods: ["get","head"],
    url: '/apoteker/print_nota_penjualanobat/{kode}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\KasirController::print_nota_penjualanobat
 * @see app/Http/Controllers/KasirController.php:208
 * @route '/apoteker/print_nota_penjualanobat/{kode}'
 */
print_nota_penjualanobat.url = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return print_nota_penjualanobat.definition.url
            .replace('{kode}', parsedArgs.kode.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\KasirController::print_nota_penjualanobat
 * @see app/Http/Controllers/KasirController.php:208
 * @route '/apoteker/print_nota_penjualanobat/{kode}'
 */
print_nota_penjualanobat.get = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_nota_penjualanobat.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\KasirController::print_nota_penjualanobat
 * @see app/Http/Controllers/KasirController.php:208
 * @route '/apoteker/print_nota_penjualanobat/{kode}'
 */
print_nota_penjualanobat.head = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_nota_penjualanobat.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\KasirController::print_notarajal
 * @see app/Http/Controllers/KasirController.php:16
 * @route '/kasir/print_notarajal/{kodebooking}'
 */
export const print_notarajal = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_notarajal.url(args, options),
    method: 'get',
})

print_notarajal.definition = {
    methods: ["get","head"],
    url: '/kasir/print_notarajal/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\KasirController::print_notarajal
 * @see app/Http/Controllers/KasirController.php:16
 * @route '/kasir/print_notarajal/{kodebooking}'
 */
print_notarajal.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return print_notarajal.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\KasirController::print_notarajal
 * @see app/Http/Controllers/KasirController.php:16
 * @route '/kasir/print_notarajal/{kodebooking}'
 */
print_notarajal.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_notarajal.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\KasirController::print_notarajal
 * @see app/Http/Controllers/KasirController.php:16
 * @route '/kasir/print_notarajal/{kodebooking}'
 */
print_notarajal.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_notarajal.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\KasirController::print_notarajalf
 * @see app/Http/Controllers/KasirController.php:21
 * @route '/kasir/print_notarajalf/{kodebooking}'
 */
export const print_notarajalf = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_notarajalf.url(args, options),
    method: 'get',
})

print_notarajalf.definition = {
    methods: ["get","head"],
    url: '/kasir/print_notarajalf/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\KasirController::print_notarajalf
 * @see app/Http/Controllers/KasirController.php:21
 * @route '/kasir/print_notarajalf/{kodebooking}'
 */
print_notarajalf.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return print_notarajalf.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\KasirController::print_notarajalf
 * @see app/Http/Controllers/KasirController.php:21
 * @route '/kasir/print_notarajalf/{kodebooking}'
 */
print_notarajalf.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_notarajalf.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\KasirController::print_notarajalf
 * @see app/Http/Controllers/KasirController.php:21
 * @route '/kasir/print_notarajalf/{kodebooking}'
 */
print_notarajalf.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_notarajalf.url(args, options),
    method: 'head',
})
const KasirController = { printLaporanKasir, print_nota_penjualanobat, print_notarajal, print_notarajalf }

export default KasirController