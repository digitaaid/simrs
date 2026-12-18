import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Livewire\Rajal\PemeriksaanRajalProses::__invoke
 * @see app/Livewire/Rajal/PemeriksaanRajalProses.php:7
 * @route '/rajal/pemeriksaan/proses/{kodebooking}'
 */
const PemeriksaanRajalProses = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PemeriksaanRajalProses.url(args, options),
    method: 'get',
})

PemeriksaanRajalProses.definition = {
    methods: ["get","head"],
    url: '/rajal/pemeriksaan/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rajal\PemeriksaanRajalProses::__invoke
 * @see app/Livewire/Rajal/PemeriksaanRajalProses.php:7
 * @route '/rajal/pemeriksaan/proses/{kodebooking}'
 */
PemeriksaanRajalProses.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return PemeriksaanRajalProses.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Rajal\PemeriksaanRajalProses::__invoke
 * @see app/Livewire/Rajal/PemeriksaanRajalProses.php:7
 * @route '/rajal/pemeriksaan/proses/{kodebooking}'
 */
PemeriksaanRajalProses.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PemeriksaanRajalProses.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Rajal\PemeriksaanRajalProses::__invoke
 * @see app/Livewire/Rajal/PemeriksaanRajalProses.php:7
 * @route '/rajal/pemeriksaan/proses/{kodebooking}'
 */
PemeriksaanRajalProses.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PemeriksaanRajalProses.url(args, options),
    method: 'head',
})
export default PemeriksaanRajalProses