import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Livewire\Rajal\PendaftaranRajalProses::__invoke
 * @see app/Livewire/Rajal/PendaftaranRajalProses.php:7
 * @route '/rajal/pendaftaran/proses/{kodebooking}'
 */
const PendaftaranRajalProses = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PendaftaranRajalProses.url(args, options),
    method: 'get',
})

PendaftaranRajalProses.definition = {
    methods: ["get","head"],
    url: '/rajal/pendaftaran/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rajal\PendaftaranRajalProses::__invoke
 * @see app/Livewire/Rajal/PendaftaranRajalProses.php:7
 * @route '/rajal/pendaftaran/proses/{kodebooking}'
 */
PendaftaranRajalProses.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return PendaftaranRajalProses.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Rajal\PendaftaranRajalProses::__invoke
 * @see app/Livewire/Rajal/PendaftaranRajalProses.php:7
 * @route '/rajal/pendaftaran/proses/{kodebooking}'
 */
PendaftaranRajalProses.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PendaftaranRajalProses.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Rajal\PendaftaranRajalProses::__invoke
 * @see app/Livewire/Rajal/PendaftaranRajalProses.php:7
 * @route '/rajal/pendaftaran/proses/{kodebooking}'
 */
PendaftaranRajalProses.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PendaftaranRajalProses.url(args, options),
    method: 'head',
})
export default PendaftaranRajalProses