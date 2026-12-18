import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Livewire\Igd\PemeriksaanIgdProses::__invoke
 * @see app/Livewire/Igd/PemeriksaanIgdProses.php:7
 * @route '/igd/pemeriksaan/proses/{kodebooking}'
 */
const PemeriksaanIgdProses = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PemeriksaanIgdProses.url(args, options),
    method: 'get',
})

PemeriksaanIgdProses.definition = {
    methods: ["get","head"],
    url: '/igd/pemeriksaan/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Igd\PemeriksaanIgdProses::__invoke
 * @see app/Livewire/Igd/PemeriksaanIgdProses.php:7
 * @route '/igd/pemeriksaan/proses/{kodebooking}'
 */
PemeriksaanIgdProses.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return PemeriksaanIgdProses.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Igd\PemeriksaanIgdProses::__invoke
 * @see app/Livewire/Igd/PemeriksaanIgdProses.php:7
 * @route '/igd/pemeriksaan/proses/{kodebooking}'
 */
PemeriksaanIgdProses.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PemeriksaanIgdProses.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Igd\PemeriksaanIgdProses::__invoke
 * @see app/Livewire/Igd/PemeriksaanIgdProses.php:7
 * @route '/igd/pemeriksaan/proses/{kodebooking}'
 */
PemeriksaanIgdProses.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PemeriksaanIgdProses.url(args, options),
    method: 'head',
})
export default PemeriksaanIgdProses