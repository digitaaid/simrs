import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Antrian\AntreanKodebooking::__invoke
 * @see app/Livewire/Bpjs/Antrian/AntreanKodebooking.php:7
 * @route '/bpjs/antrian/antreankodebooking/{kodebooking}'
 */
const AntreanKodebooking = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AntreanKodebooking.url(args, options),
    method: 'get',
})

AntreanKodebooking.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/antreankodebooking/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Antrian\AntreanKodebooking::__invoke
 * @see app/Livewire/Bpjs/Antrian/AntreanKodebooking.php:7
 * @route '/bpjs/antrian/antreankodebooking/{kodebooking}'
 */
AntreanKodebooking.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return AntreanKodebooking.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Antrian\AntreanKodebooking::__invoke
 * @see app/Livewire/Bpjs/Antrian/AntreanKodebooking.php:7
 * @route '/bpjs/antrian/antreankodebooking/{kodebooking}'
 */
AntreanKodebooking.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AntreanKodebooking.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Antrian\AntreanKodebooking::__invoke
 * @see app/Livewire/Bpjs/Antrian/AntreanKodebooking.php:7
 * @route '/bpjs/antrian/antreankodebooking/{kodebooking}'
 */
AntreanKodebooking.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: AntreanKodebooking.url(args, options),
    method: 'head',
})
export default AntreanKodebooking