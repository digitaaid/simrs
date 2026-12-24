import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Livewire\Rekammedis\RekamMedisRanapEdit::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRanapEdit.php:7
 * @route '/livewire/rekam-medis/ranap/edit/{kodebooking}'
 */
export const edit = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/livewire/rekam-medis/ranap/edit/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rekammedis\RekamMedisRanapEdit::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRanapEdit.php:7
 * @route '/livewire/rekam-medis/ranap/edit/{kodebooking}'
 */
edit.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return edit.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Rekammedis\RekamMedisRanapEdit::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRanapEdit.php:7
 * @route '/livewire/rekam-medis/ranap/edit/{kodebooking}'
 */
edit.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Rekammedis\RekamMedisRanapEdit::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRanapEdit.php:7
 * @route '/livewire/rekam-medis/ranap/edit/{kodebooking}'
 */
edit.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})
const ranap = {
    edit: Object.assign(edit, edit),
}

export default ranap