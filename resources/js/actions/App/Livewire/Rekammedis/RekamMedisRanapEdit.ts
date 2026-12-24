import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Livewire\Rekammedis\RekamMedisRanapEdit::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRanapEdit.php:7
 * @route '/livewire/rekam-medis/ranap/edit/{kodebooking}'
 */
const RekamMedisRanapEdit = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RekamMedisRanapEdit.url(args, options),
    method: 'get',
})

RekamMedisRanapEdit.definition = {
    methods: ["get","head"],
    url: '/livewire/rekam-medis/ranap/edit/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rekammedis\RekamMedisRanapEdit::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRanapEdit.php:7
 * @route '/livewire/rekam-medis/ranap/edit/{kodebooking}'
 */
RekamMedisRanapEdit.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return RekamMedisRanapEdit.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Rekammedis\RekamMedisRanapEdit::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRanapEdit.php:7
 * @route '/livewire/rekam-medis/ranap/edit/{kodebooking}'
 */
RekamMedisRanapEdit.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RekamMedisRanapEdit.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Rekammedis\RekamMedisRanapEdit::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRanapEdit.php:7
 * @route '/livewire/rekam-medis/ranap/edit/{kodebooking}'
 */
RekamMedisRanapEdit.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: RekamMedisRanapEdit.url(args, options),
    method: 'head',
})
export default RekamMedisRanapEdit