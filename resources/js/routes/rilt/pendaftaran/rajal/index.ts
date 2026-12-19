import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
import proses30ac47 from './proses'
import api from './api'
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalController::index
 * @see app/Http/Controllers/Rilt/PendaftaranRajalController.php:28
 * @route '/rilt/rajal/pendaftaran'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/pendaftaran',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalController::index
 * @see app/Http/Controllers/Rilt/PendaftaranRajalController.php:28
 * @route '/rilt/rajal/pendaftaran'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalController::index
 * @see app/Http/Controllers/Rilt/PendaftaranRajalController.php:28
 * @route '/rilt/rajal/pendaftaran'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalController::index
 * @see app/Http/Controllers/Rilt/PendaftaranRajalController.php:28
 * @route '/rilt/rajal/pendaftaran'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalController::toggleFlag
 * @see app/Http/Controllers/Rilt/PendaftaranRajalController.php:46
 * @route '/rilt/rajal/pendaftaran/kunjungan/{kunjungan}/flag'
 */
export const toggleFlag = (args: { kunjungan: number | { id: number } } | [kunjungan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: toggleFlag.url(args, options),
    method: 'patch',
})

toggleFlag.definition = {
    methods: ["patch"],
    url: '/rilt/rajal/pendaftaran/kunjungan/{kunjungan}/flag',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalController::toggleFlag
 * @see app/Http/Controllers/Rilt/PendaftaranRajalController.php:46
 * @route '/rilt/rajal/pendaftaran/kunjungan/{kunjungan}/flag'
 */
toggleFlag.url = (args: { kunjungan: number | { id: number } } | [kunjungan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kunjungan: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { kunjungan: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    kunjungan: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kunjungan: typeof args.kunjungan === 'object'
                ? args.kunjungan.id
                : args.kunjungan,
                }

    return toggleFlag.definition.url
            .replace('{kunjungan}', parsedArgs.kunjungan.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalController::toggleFlag
 * @see app/Http/Controllers/Rilt/PendaftaranRajalController.php:46
 * @route '/rilt/rajal/pendaftaran/kunjungan/{kunjungan}/flag'
 */
toggleFlag.patch = (args: { kunjungan: number | { id: number } } | [kunjungan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: toggleFlag.url(args, options),
    method: 'patch',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalController::laporanWa
 * @see app/Http/Controllers/Rilt/PendaftaranRajalController.php:60
 * @route '/rilt/rajal/pendaftaran/laporan-wa'
 */
export const laporanWa = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: laporanWa.url(options),
    method: 'get',
})

laporanWa.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/pendaftaran/laporan-wa',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalController::laporanWa
 * @see app/Http/Controllers/Rilt/PendaftaranRajalController.php:60
 * @route '/rilt/rajal/pendaftaran/laporan-wa'
 */
laporanWa.url = (options?: RouteQueryOptions) => {
    return laporanWa.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalController::laporanWa
 * @see app/Http/Controllers/Rilt/PendaftaranRajalController.php:60
 * @route '/rilt/rajal/pendaftaran/laporan-wa'
 */
laporanWa.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: laporanWa.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalController::laporanWa
 * @see app/Http/Controllers/Rilt/PendaftaranRajalController.php:60
 * @route '/rilt/rajal/pendaftaran/laporan-wa'
 */
laporanWa.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: laporanWa.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalController::exportMethod
 * @see app/Http/Controllers/Rilt/PendaftaranRajalController.php:73
 * @route '/rilt/rajal/pendaftaran/export'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

exportMethod.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/pendaftaran/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalController::exportMethod
 * @see app/Http/Controllers/Rilt/PendaftaranRajalController.php:73
 * @route '/rilt/rajal/pendaftaran/export'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalController::exportMethod
 * @see app/Http/Controllers/Rilt/PendaftaranRajalController.php:73
 * @route '/rilt/rajal/pendaftaran/export'
 */
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalController::exportMethod
 * @see app/Http/Controllers/Rilt/PendaftaranRajalController.php:73
 * @route '/rilt/rajal/pendaftaran/export'
 */
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::proses
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:27
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}'
 */
export const proses = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(args, options),
    method: 'get',
})

proses.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/pendaftaran/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::proses
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:27
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}'
 */
proses.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return proses.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::proses
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:27
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}'
 */
proses.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::proses
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:27
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}'
 */
proses.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: proses.url(args, options),
    method: 'head',
})
const rajal = {
    index: Object.assign(index, index),
toggleFlag: Object.assign(toggleFlag, toggleFlag),
laporanWa: Object.assign(laporanWa, laporanWa),
export: Object.assign(exportMethod, exportMethod),
proses: Object.assign(proses, proses30ac47),
api: Object.assign(api, api),
}

export default rajal