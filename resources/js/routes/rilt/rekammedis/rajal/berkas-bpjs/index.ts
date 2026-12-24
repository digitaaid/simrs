import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
import sep from './sep'
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::detail
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2481
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/berkas-bpjs'
 */
export const detail = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: detail.url(args, options),
    method: 'get',
})

detail.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/berkas-bpjs',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::detail
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2481
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/berkas-bpjs'
 */
detail.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return detail.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::detail
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2481
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/berkas-bpjs'
 */
detail.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: detail.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::detail
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2481
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/berkas-bpjs'
 */
detail.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: detail.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::peserta
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2547
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/berkas-bpjs/peserta'
 */
export const peserta = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: peserta.url(args, options),
    method: 'post',
})

peserta.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/berkas-bpjs/peserta',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::peserta
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2547
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/berkas-bpjs/peserta'
 */
peserta.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return peserta.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::peserta
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2547
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/berkas-bpjs/peserta'
 */
peserta.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: peserta.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rujukan
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2582
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/berkas-bpjs/rujukan'
 */
export const rujukan = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rujukan.url(args, options),
    method: 'post',
})

rujukan.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/berkas-bpjs/rujukan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rujukan
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2582
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/berkas-bpjs/rujukan'
 */
rujukan.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return rujukan.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rujukan
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2582
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/berkas-bpjs/rujukan'
 */
rujukan.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rujukan.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::sepHistori
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2630
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/berkas-bpjs/sep-histori'
 */
export const sepHistori = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepHistori.url(args, options),
    method: 'post',
})

sepHistori.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/berkas-bpjs/sep-histori',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::sepHistori
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2630
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/berkas-bpjs/sep-histori'
 */
sepHistori.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return sepHistori.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::sepHistori
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2630
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/berkas-bpjs/sep-histori'
 */
sepHistori.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepHistori.url(args, options),
    method: 'post',
})
const berkasBpjs = {
    detail: Object.assign(detail, detail),
peserta: Object.assign(peserta, peserta),
rujukan: Object.assign(rujukan, rujukan),
sepHistori: Object.assign(sepHistori, sepHistori),
sep: Object.assign(sep, sep),
}

export default berkasBpjs