import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\PendaftaranController::antrianonline
 * @see app/Http/Controllers/PendaftaranController.php:16
 * @route '/antrianonline/{kodebooking}'
 */
export const antrianonline = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antrianonline.url(args, options),
    method: 'get',
})

antrianonline.definition = {
    methods: ["get","head"],
    url: '/antrianonline/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\PendaftaranController::antrianonline
 * @see app/Http/Controllers/PendaftaranController.php:16
 * @route '/antrianonline/{kodebooking}'
 */
antrianonline.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return antrianonline.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\PendaftaranController::antrianonline
 * @see app/Http/Controllers/PendaftaranController.php:16
 * @route '/antrianonline/{kodebooking}'
 */
antrianonline.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antrianonline.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\PendaftaranController::antrianonline
 * @see app/Http/Controllers/PendaftaranController.php:16
 * @route '/antrianonline/{kodebooking}'
 */
antrianonline.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: antrianonline.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\PendaftaranController::printkarcis
 * @see app/Http/Controllers/PendaftaranController.php:9
 * @route '/livewire/anjunganantrian/print/{kodebooking}'
 */
export const printkarcis = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printkarcis.url(args, options),
    method: 'get',
})

printkarcis.definition = {
    methods: ["get","head"],
    url: '/livewire/anjunganantrian/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\PendaftaranController::printkarcis
 * @see app/Http/Controllers/PendaftaranController.php:9
 * @route '/livewire/anjunganantrian/print/{kodebooking}'
 */
printkarcis.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return printkarcis.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\PendaftaranController::printkarcis
 * @see app/Http/Controllers/PendaftaranController.php:9
 * @route '/livewire/anjunganantrian/print/{kodebooking}'
 */
printkarcis.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printkarcis.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\PendaftaranController::printkarcis
 * @see app/Http/Controllers/PendaftaranController.php:9
 * @route '/livewire/anjunganantrian/print/{kodebooking}'
 */
printkarcis.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: printkarcis.url(args, options),
    method: 'head',
})
const PendaftaranController = { antrianonline, printkarcis }

export default PendaftaranController