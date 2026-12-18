import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Livewire\Ranap\KeperawatanRanapProses::__invoke
 * @see app/Livewire/Ranap/KeperawatanRanapProses.php:7
 * @route '/ranap/keperawatan/proses/{kodebooking}'
 */
const KeperawatanRanapProses = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KeperawatanRanapProses.url(args, options),
    method: 'get',
})

KeperawatanRanapProses.definition = {
    methods: ["get","head"],
    url: '/ranap/keperawatan/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Ranap\KeperawatanRanapProses::__invoke
 * @see app/Livewire/Ranap/KeperawatanRanapProses.php:7
 * @route '/ranap/keperawatan/proses/{kodebooking}'
 */
KeperawatanRanapProses.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return KeperawatanRanapProses.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Ranap\KeperawatanRanapProses::__invoke
 * @see app/Livewire/Ranap/KeperawatanRanapProses.php:7
 * @route '/ranap/keperawatan/proses/{kodebooking}'
 */
KeperawatanRanapProses.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KeperawatanRanapProses.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Ranap\KeperawatanRanapProses::__invoke
 * @see app/Livewire/Ranap/KeperawatanRanapProses.php:7
 * @route '/ranap/keperawatan/proses/{kodebooking}'
 */
KeperawatanRanapProses.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: KeperawatanRanapProses.url(args, options),
    method: 'head',
})
export default KeperawatanRanapProses