import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Livewire\Satusehat\EncounterEdit::__invoke
 * @see app/Livewire/Satusehat/EncounterEdit.php:7
 * @route '/satusehat/encounter/{idencounter}'
 */
const EncounterEdit = (args: { idencounter: string | number } | [idencounter: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: EncounterEdit.url(args, options),
    method: 'get',
})

EncounterEdit.definition = {
    methods: ["get","head"],
    url: '/satusehat/encounter/{idencounter}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Satusehat\EncounterEdit::__invoke
 * @see app/Livewire/Satusehat/EncounterEdit.php:7
 * @route '/satusehat/encounter/{idencounter}'
 */
EncounterEdit.url = (args: { idencounter: string | number } | [idencounter: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return EncounterEdit.definition.url
            .replace('{idencounter}', parsedArgs.idencounter.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Satusehat\EncounterEdit::__invoke
 * @see app/Livewire/Satusehat/EncounterEdit.php:7
 * @route '/satusehat/encounter/{idencounter}'
 */
EncounterEdit.get = (args: { idencounter: string | number } | [idencounter: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: EncounterEdit.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Satusehat\EncounterEdit::__invoke
 * @see app/Livewire/Satusehat/EncounterEdit.php:7
 * @route '/satusehat/encounter/{idencounter}'
 */
EncounterEdit.head = (args: { idencounter: string | number } | [idencounter: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: EncounterEdit.url(args, options),
    method: 'head',
})
export default EncounterEdit