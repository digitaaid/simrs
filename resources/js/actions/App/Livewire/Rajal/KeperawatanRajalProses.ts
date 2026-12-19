import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Livewire\Rajal\KeperawatanRajalProses::__invoke
 * @see app/Livewire/Rajal/KeperawatanRajalProses.php:7
 * @route '/rajal/keperawatan/proses/{kodebooking}'
 */
const KeperawatanRajalProses = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KeperawatanRajalProses.url(args, options),
    method: 'get',
})

KeperawatanRajalProses.definition = {
    methods: ["get","head"],
    url: '/rajal/keperawatan/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rajal\KeperawatanRajalProses::__invoke
 * @see app/Livewire/Rajal/KeperawatanRajalProses.php:7
 * @route '/rajal/keperawatan/proses/{kodebooking}'
 */
KeperawatanRajalProses.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return KeperawatanRajalProses.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Rajal\KeperawatanRajalProses::__invoke
 * @see app/Livewire/Rajal/KeperawatanRajalProses.php:7
 * @route '/rajal/keperawatan/proses/{kodebooking}'
 */
KeperawatanRajalProses.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KeperawatanRajalProses.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Rajal\KeperawatanRajalProses::__invoke
 * @see app/Livewire/Rajal/KeperawatanRajalProses.php:7
 * @route '/rajal/keperawatan/proses/{kodebooking}'
 */
KeperawatanRajalProses.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: KeperawatanRajalProses.url(args, options),
    method: 'head',
})
export default KeperawatanRajalProses