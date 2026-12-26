import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::detail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1099
 * @route '/bpjs/vclaim/rujukan/keluar/detail'
 */
export const detail = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: detail.url(options),
    method: 'post',
})

detail.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/rujukan/keluar/detail',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::detail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1099
 * @route '/bpjs/vclaim/rujukan/keluar/detail'
 */
detail.url = (options?: RouteQueryOptions) => {
    return detail.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::detail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1099
 * @route '/bpjs/vclaim/rujukan/keluar/detail'
 */
detail.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: detail.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::print
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1130
 * @route '/bpjs/vclaim/rujukan/keluar/{noRujukan}/print'
 */
export const print = (args: { noRujukan: string | number } | [noRujukan: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print.url(args, options),
    method: 'get',
})

print.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/rujukan/keluar/{noRujukan}/print',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::print
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1130
 * @route '/bpjs/vclaim/rujukan/keluar/{noRujukan}/print'
 */
print.url = (args: { noRujukan: string | number } | [noRujukan: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { noRujukan: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    noRujukan: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        noRujukan: args.noRujukan,
                }

    return print.definition.url
            .replace('{noRujukan}', parsedArgs.noRujukan.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::print
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1130
 * @route '/bpjs/vclaim/rujukan/keluar/{noRujukan}/print'
 */
print.get = (args: { noRujukan: string | number } | [noRujukan: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::print
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1130
 * @route '/bpjs/vclaim/rujukan/keluar/{noRujukan}/print'
 */
print.head = (args: { noRujukan: string | number } | [noRujukan: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print.url(args, options),
    method: 'head',
})
const keluar = {
    detail: Object.assign(detail, detail),
print: Object.assign(print, print),
}

export default keluar