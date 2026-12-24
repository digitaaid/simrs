import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Livewire\Rekammedis\RekamMedisRajalEdit::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRajalEdit.php:7
 * @route '/livewire/rekam-medis/rajal/edit/{kodebooking}'
 */
const RekamMedisRajalEdit = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RekamMedisRajalEdit.url(args, options),
    method: 'get',
})

RekamMedisRajalEdit.definition = {
    methods: ["get","head"],
    url: '/livewire/rekam-medis/rajal/edit/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rekammedis\RekamMedisRajalEdit::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRajalEdit.php:7
 * @route '/livewire/rekam-medis/rajal/edit/{kodebooking}'
 */
RekamMedisRajalEdit.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return RekamMedisRajalEdit.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Rekammedis\RekamMedisRajalEdit::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRajalEdit.php:7
 * @route '/livewire/rekam-medis/rajal/edit/{kodebooking}'
 */
RekamMedisRajalEdit.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RekamMedisRajalEdit.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Rekammedis\RekamMedisRajalEdit::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRajalEdit.php:7
 * @route '/livewire/rekam-medis/rajal/edit/{kodebooking}'
 */
RekamMedisRajalEdit.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: RekamMedisRajalEdit.url(args, options),
    method: 'head',
})
export default RekamMedisRajalEdit