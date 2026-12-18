import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Livewire\Satusehat\EncounterEdit::__invoke
 * @see app/Livewire/Satusehat/EncounterEdit.php:7
 * @route '/satusehat/encounter/{idencounter}'
 */
export const edit = (args: { idencounter: string | number } | [idencounter: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/satusehat/encounter/{idencounter}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Satusehat\EncounterEdit::__invoke
 * @see app/Livewire/Satusehat/EncounterEdit.php:7
 * @route '/satusehat/encounter/{idencounter}'
 */
edit.url = (args: { idencounter: string | number } | [idencounter: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { idencounter: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    idencounter: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        idencounter: args.idencounter,
                }

    return edit.definition.url
            .replace('{idencounter}', parsedArgs.idencounter.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Satusehat\EncounterEdit::__invoke
 * @see app/Livewire/Satusehat/EncounterEdit.php:7
 * @route '/satusehat/encounter/{idencounter}'
 */
edit.get = (args: { idencounter: string | number } | [idencounter: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Satusehat\EncounterEdit::__invoke
 * @see app/Livewire/Satusehat/EncounterEdit.php:7
 * @route '/satusehat/encounter/{idencounter}'
 */
edit.head = (args: { idencounter: string | number } | [idencounter: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})
const encounter = {
    edit: Object.assign(edit, edit),
}

export default encounter