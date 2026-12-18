import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Livewire\Ranap\PemeriksaanRanapProses::__invoke
 * @see app/Livewire/Ranap/PemeriksaanRanapProses.php:7
 * @route '/ranap/pemeriksaan/proses/{kodebooking}'
 */
const PemeriksaanRanapProses = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PemeriksaanRanapProses.url(args, options),
    method: 'get',
})

PemeriksaanRanapProses.definition = {
    methods: ["get","head"],
    url: '/ranap/pemeriksaan/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Ranap\PemeriksaanRanapProses::__invoke
 * @see app/Livewire/Ranap/PemeriksaanRanapProses.php:7
 * @route '/ranap/pemeriksaan/proses/{kodebooking}'
 */
PemeriksaanRanapProses.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return PemeriksaanRanapProses.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Ranap\PemeriksaanRanapProses::__invoke
 * @see app/Livewire/Ranap/PemeriksaanRanapProses.php:7
 * @route '/ranap/pemeriksaan/proses/{kodebooking}'
 */
PemeriksaanRanapProses.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PemeriksaanRanapProses.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Ranap\PemeriksaanRanapProses::__invoke
 * @see app/Livewire/Ranap/PemeriksaanRanapProses.php:7
 * @route '/ranap/pemeriksaan/proses/{kodebooking}'
 */
PemeriksaanRanapProses.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PemeriksaanRanapProses.url(args, options),
    method: 'head',
})
export default PemeriksaanRanapProses