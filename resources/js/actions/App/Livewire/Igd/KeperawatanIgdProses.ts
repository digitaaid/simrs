import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Livewire\Igd\KeperawatanIgdProses::__invoke
 * @see app/Livewire/Igd/KeperawatanIgdProses.php:7
 * @route '/igd/keperawatan/proses/{kodebooking}'
 */
const KeperawatanIgdProses = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KeperawatanIgdProses.url(args, options),
    method: 'get',
})

KeperawatanIgdProses.definition = {
    methods: ["get","head"],
    url: '/igd/keperawatan/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Igd\KeperawatanIgdProses::__invoke
 * @see app/Livewire/Igd/KeperawatanIgdProses.php:7
 * @route '/igd/keperawatan/proses/{kodebooking}'
 */
KeperawatanIgdProses.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return KeperawatanIgdProses.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Igd\KeperawatanIgdProses::__invoke
 * @see app/Livewire/Igd/KeperawatanIgdProses.php:7
 * @route '/igd/keperawatan/proses/{kodebooking}'
 */
KeperawatanIgdProses.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KeperawatanIgdProses.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Igd\KeperawatanIgdProses::__invoke
 * @see app/Livewire/Igd/KeperawatanIgdProses.php:7
 * @route '/igd/keperawatan/proses/{kodebooking}'
 */
KeperawatanIgdProses.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: KeperawatanIgdProses.url(args, options),
    method: 'head',
})
export default KeperawatanIgdProses