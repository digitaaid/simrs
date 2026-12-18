import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Livewire\Ranap\PendaftaranRanapProses::__invoke
 * @see app/Livewire/Ranap/PendaftaranRanapProses.php:7
 * @route '/ranap/pendaftaran/proses/{kodebooking}'
 */
const PendaftaranRanapProses = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PendaftaranRanapProses.url(args, options),
    method: 'get',
})

PendaftaranRanapProses.definition = {
    methods: ["get","head"],
    url: '/ranap/pendaftaran/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Ranap\PendaftaranRanapProses::__invoke
 * @see app/Livewire/Ranap/PendaftaranRanapProses.php:7
 * @route '/ranap/pendaftaran/proses/{kodebooking}'
 */
PendaftaranRanapProses.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return PendaftaranRanapProses.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Ranap\PendaftaranRanapProses::__invoke
 * @see app/Livewire/Ranap/PendaftaranRanapProses.php:7
 * @route '/ranap/pendaftaran/proses/{kodebooking}'
 */
PendaftaranRanapProses.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PendaftaranRanapProses.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Ranap\PendaftaranRanapProses::__invoke
 * @see app/Livewire/Ranap/PendaftaranRanapProses.php:7
 * @route '/ranap/pendaftaran/proses/{kodebooking}'
 */
PendaftaranRanapProses.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PendaftaranRanapProses.url(args, options),
    method: 'head',
})
export default PendaftaranRanapProses