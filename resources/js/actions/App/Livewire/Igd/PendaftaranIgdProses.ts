import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Livewire\Igd\PendaftaranIgdProses::__invoke
 * @see app/Livewire/Igd/PendaftaranIgdProses.php:7
 * @route '/igd/pendaftaran/proses/{kodebooking}'
 */
const PendaftaranIgdProses = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PendaftaranIgdProses.url(args, options),
    method: 'get',
})

PendaftaranIgdProses.definition = {
    methods: ["get","head"],
    url: '/igd/pendaftaran/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Igd\PendaftaranIgdProses::__invoke
 * @see app/Livewire/Igd/PendaftaranIgdProses.php:7
 * @route '/igd/pendaftaran/proses/{kodebooking}'
 */
PendaftaranIgdProses.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return PendaftaranIgdProses.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Igd\PendaftaranIgdProses::__invoke
 * @see app/Livewire/Igd/PendaftaranIgdProses.php:7
 * @route '/igd/pendaftaran/proses/{kodebooking}'
 */
PendaftaranIgdProses.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PendaftaranIgdProses.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Igd\PendaftaranIgdProses::__invoke
 * @see app/Livewire/Igd/PendaftaranIgdProses.php:7
 * @route '/igd/pendaftaran/proses/{kodebooking}'
 */
PendaftaranIgdProses.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PendaftaranIgdProses.url(args, options),
    method: 'head',
})
export default PendaftaranIgdProses