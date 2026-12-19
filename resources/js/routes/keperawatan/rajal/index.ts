import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Livewire\Rajal\KeperawatanRajal::__invoke
 * @see app/Livewire/Rajal/KeperawatanRajal.php:7
 * @route '/rajal/keperawatan'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rajal/keperawatan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rajal\KeperawatanRajal::__invoke
 * @see app/Livewire/Rajal/KeperawatanRajal.php:7
 * @route '/rajal/keperawatan'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Rajal\KeperawatanRajal::__invoke
 * @see app/Livewire/Rajal/KeperawatanRajal.php:7
 * @route '/rajal/keperawatan'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Rajal\KeperawatanRajal::__invoke
 * @see app/Livewire/Rajal/KeperawatanRajal.php:7
 * @route '/rajal/keperawatan'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Rajal\KeperawatanRajalProses::__invoke
 * @see app/Livewire/Rajal/KeperawatanRajalProses.php:7
 * @route '/rajal/keperawatan/proses/{kodebooking}'
 */
export const proses = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(args, options),
    method: 'get',
})

proses.definition = {
    methods: ["get","head"],
    url: '/rajal/keperawatan/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rajal\KeperawatanRajalProses::__invoke
 * @see app/Livewire/Rajal/KeperawatanRajalProses.php:7
 * @route '/rajal/keperawatan/proses/{kodebooking}'
 */
proses.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return proses.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Rajal\KeperawatanRajalProses::__invoke
 * @see app/Livewire/Rajal/KeperawatanRajalProses.php:7
 * @route '/rajal/keperawatan/proses/{kodebooking}'
 */
proses.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Rajal\KeperawatanRajalProses::__invoke
 * @see app/Livewire/Rajal/KeperawatanRajalProses.php:7
 * @route '/rajal/keperawatan/proses/{kodebooking}'
 */
proses.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: proses.url(args, options),
    method: 'head',
})
const rajal = {
    index: Object.assign(index, index),
proses: Object.assign(proses, proses),
}

export default rajal