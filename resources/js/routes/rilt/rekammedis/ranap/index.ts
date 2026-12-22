import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::edit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1910
 * @route '/rilt/rekam-medis/ranap/edit/{kodebooking}'
 */
export const edit = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/ranap/edit/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::edit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1910
 * @route '/rilt/rekam-medis/ranap/edit/{kodebooking}'
 */
edit.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return edit.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::edit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1910
 * @route '/rilt/rekam-medis/ranap/edit/{kodebooking}'
 */
edit.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::edit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1910
 * @route '/rilt/rekam-medis/ranap/edit/{kodebooking}'
 */
edit.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::batal
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1964
 * @route '/rilt/rekam-medis/ranap/{kodebooking}/batal'
 */
export const batal = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batal.url(args, options),
    method: 'post',
})

batal.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/ranap/{kodebooking}/batal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::batal
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1964
 * @route '/rilt/rekam-medis/ranap/{kodebooking}/batal'
 */
batal.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return batal.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::batal
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1964
 * @route '/rilt/rekam-medis/ranap/{kodebooking}/batal'
 */
batal.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batal.url(args, options),
    method: 'post',
})
const ranap = {
    edit: Object.assign(edit, edit),
batal: Object.assign(batal, batal),
}

export default ranap