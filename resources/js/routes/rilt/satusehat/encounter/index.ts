import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::editPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1411
 * @route '/rilt/satusehat/encounter/edit-payload'
 */
export const editPayload = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editPayload.url(options),
    method: 'get',
})

editPayload.definition = {
    methods: ["get","head"],
    url: '/rilt/satusehat/encounter/edit-payload',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::editPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1411
 * @route '/rilt/satusehat/encounter/edit-payload'
 */
editPayload.url = (options?: RouteQueryOptions) => {
    return editPayload.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::editPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1411
 * @route '/rilt/satusehat/encounter/edit-payload'
 */
editPayload.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editPayload.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::editPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1411
 * @route '/rilt/satusehat/encounter/edit-payload'
 */
editPayload.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: editPayload.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::send
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1548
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1548
 * @route '/rilt/satusehat/encounter/send'
 */
send.url = (options?: RouteQueryOptions) => {
    return send.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::send
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1548
 * @route '/rilt/satusehat/encounter/send'
 */
send.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: send.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::update
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1755
 * @route '/rilt/satusehat/encounter/update'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/encounter/update',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::update
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1755
 * @route '/rilt/satusehat/encounter/update'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::update
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1755
 * @route '/rilt/satusehat/encounter/update'
 */
update.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::edit
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1529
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1529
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1529
 * @route '/rilt/satusehat/encounter/{idencounter}'
 */
edit.get = (args: { idencounter: string | number } | [idencounter: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::edit
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1529
 * @route '/rilt/satusehat/encounter/{idencounter}'
 */
edit.head = (args: { idencounter: string | number } | [idencounter: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})
const encounter = {
    editPayload: Object.assign(editPayload, editPayload),
send: Object.assign(send, send),
update: Object.assign(update, update),
edit: Object.assign(edit, edit),
}

export default encounter