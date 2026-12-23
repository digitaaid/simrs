import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::edit
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1248
 * @route '/rilt/satusehat/encounter/{idencounter}'
 */
export const edit = (args: { idencounter: string | number } | [idencounter: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/rilt/satusehat/encounter/{idencounter}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::edit
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1248
 * @route '/rilt/satusehat/encounter/{idencounter}'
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
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::edit
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1248
 * @route '/rilt/satusehat/encounter/{idencounter}'
 */
edit.get = (args: { idencounter: string | number } | [idencounter: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::edit
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1248
 * @route '/rilt/satusehat/encounter/{idencounter}'
 */
edit.head = (args: { idencounter: string | number } | [idencounter: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::send
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1267
 * @route '/rilt/satusehat/encounter/send'
 */
export const send = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: send.url(options),
    method: 'post',
})

send.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/encounter/send',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::send
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1267
 * @route '/rilt/satusehat/encounter/send'
 */
send.url = (options?: RouteQueryOptions) => {
    return send.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::send
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1267
 * @route '/rilt/satusehat/encounter/send'
 */
send.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: send.url(options),
    method: 'post',
})
const encounter = {
    edit: Object.assign(edit, edit),
send: Object.assign(send, send),
}

export default encounter