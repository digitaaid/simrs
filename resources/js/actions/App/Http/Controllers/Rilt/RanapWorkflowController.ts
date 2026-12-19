import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::keperawatan
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:31
 * @route '/rilt/ranap/keperawatan'
 */
export const keperawatan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: keperawatan.url(options),
    method: 'get',
})

keperawatan.definition = {
    methods: ["get","head"],
    url: '/rilt/ranap/keperawatan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::keperawatan
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:31
 * @route '/rilt/ranap/keperawatan'
 */
keperawatan.url = (options?: RouteQueryOptions) => {
    return keperawatan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::keperawatan
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:31
 * @route '/rilt/ranap/keperawatan'
 */
keperawatan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: keperawatan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::keperawatan
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:31
 * @route '/rilt/ranap/keperawatan'
 */
keperawatan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: keperawatan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::bmhp
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:41
 * @route '/rilt/ranap/pemakaian-bmhp'
 */
export const bmhp = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: bmhp.url(options),
    method: 'get',
})

bmhp.definition = {
    methods: ["get","head"],
    url: '/rilt/ranap/pemakaian-bmhp',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::bmhp
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:41
 * @route '/rilt/ranap/pemakaian-bmhp'
 */
bmhp.url = (options?: RouteQueryOptions) => {
    return bmhp.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::bmhp
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:41
 * @route '/rilt/ranap/pemakaian-bmhp'
 */
bmhp.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: bmhp.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::bmhp
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:41
 * @route '/rilt/ranap/pemakaian-bmhp'
 */
bmhp.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: bmhp.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::storeBmhp
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:48
 * @route '/rilt/ranap/pemakaian-bmhp'
 */
export const storeBmhp = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeBmhp.url(options),
    method: 'post',
})

storeBmhp.definition = {
    methods: ["post"],
    url: '/rilt/ranap/pemakaian-bmhp',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::storeBmhp
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:48
 * @route '/rilt/ranap/pemakaian-bmhp'
 */
storeBmhp.url = (options?: RouteQueryOptions) => {
    return storeBmhp.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::storeBmhp
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:48
 * @route '/rilt/ranap/pemakaian-bmhp'
 */
storeBmhp.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeBmhp.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::destroyBmhp
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:56
 * @route '/rilt/ranap/pemakaian-bmhp/{id}'
 */
export const destroyBmhp = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyBmhp.url(args, options),
    method: 'delete',
})

destroyBmhp.definition = {
    methods: ["delete"],
    url: '/rilt/ranap/pemakaian-bmhp/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::destroyBmhp
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:56
 * @route '/rilt/ranap/pemakaian-bmhp/{id}'
 */
destroyBmhp.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return destroyBmhp.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::destroyBmhp
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:56
 * @route '/rilt/ranap/pemakaian-bmhp/{id}'
 */
destroyBmhp.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyBmhp.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::pemeriksaan
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:36
 * @route '/rilt/ranap/pemeriksaan'
 */
export const pemeriksaan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pemeriksaan.url(options),
    method: 'get',
})

pemeriksaan.definition = {
    methods: ["get","head"],
    url: '/rilt/ranap/pemeriksaan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::pemeriksaan
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:36
 * @route '/rilt/ranap/pemeriksaan'
 */
pemeriksaan.url = (options?: RouteQueryOptions) => {
    return pemeriksaan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::pemeriksaan
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:36
 * @route '/rilt/ranap/pemeriksaan'
 */
pemeriksaan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pemeriksaan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::pemeriksaan
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:36
 * @route '/rilt/ranap/pemeriksaan'
 */
pemeriksaan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pemeriksaan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::display
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:63
 * @route '/rilt/displayranap'
 */
export const display = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: display.url(options),
    method: 'get',
})

display.definition = {
    methods: ["get","head"],
    url: '/rilt/displayranap',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::display
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:63
 * @route '/rilt/displayranap'
 */
display.url = (options?: RouteQueryOptions) => {
    return display.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::display
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:63
 * @route '/rilt/displayranap'
 */
display.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: display.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::display
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:63
 * @route '/rilt/displayranap'
 */
display.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: display.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::beds
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:70
 * @route '/rilt/kamar-bed'
 */
export const beds = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: beds.url(options),
    method: 'get',
})

beds.definition = {
    methods: ["get","head"],
    url: '/rilt/kamar-bed',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::beds
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:70
 * @route '/rilt/kamar-bed'
 */
beds.url = (options?: RouteQueryOptions) => {
    return beds.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::beds
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:70
 * @route '/rilt/kamar-bed'
 */
beds.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: beds.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::beds
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:70
 * @route '/rilt/kamar-bed'
 */
beds.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: beds.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::storeRoom
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:77
 * @route '/rilt/kamar-bed/kamar'
 */
export const storeRoom = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeRoom.url(options),
    method: 'post',
})

storeRoom.definition = {
    methods: ["post"],
    url: '/rilt/kamar-bed/kamar',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::storeRoom
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:77
 * @route '/rilt/kamar-bed/kamar'
 */
storeRoom.url = (options?: RouteQueryOptions) => {
    return storeRoom.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::storeRoom
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:77
 * @route '/rilt/kamar-bed/kamar'
 */
storeRoom.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeRoom.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::storeBed
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:86
 * @route '/rilt/kamar-bed/bed'
 */
export const storeBed = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeBed.url(options),
    method: 'post',
})

storeBed.definition = {
    methods: ["post"],
    url: '/rilt/kamar-bed/bed',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::storeBed
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:86
 * @route '/rilt/kamar-bed/bed'
 */
storeBed.url = (options?: RouteQueryOptions) => {
    return storeBed.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::storeBed
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:86
 * @route '/rilt/kamar-bed/bed'
 */
storeBed.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeBed.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::deleteBed
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:95
 * @route '/rilt/kamar-bed/bed/{bed}'
 */
export const deleteBed = (args: { bed: number | { id: number } } | [bed: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteBed.url(args, options),
    method: 'delete',
})

deleteBed.definition = {
    methods: ["delete"],
    url: '/rilt/kamar-bed/bed/{bed}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::deleteBed
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:95
 * @route '/rilt/kamar-bed/bed/{bed}'
 */
deleteBed.url = (args: { bed: number | { id: number } } | [bed: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { bed: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { bed: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    bed: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        bed: typeof args.bed === 'object'
                ? args.bed.id
                : args.bed,
                }

    return deleteBed.definition.url
            .replace('{bed}', parsedArgs.bed.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::deleteBed
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:95
 * @route '/rilt/kamar-bed/bed/{bed}'
 */
deleteBed.delete = (args: { bed: number | { id: number } } | [bed: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteBed.url(args, options),
    method: 'delete',
})
const RanapWorkflowController = { keperawatan, bmhp, storeBmhp, destroyBmhp, pemeriksaan, display, beds, storeRoom, storeBed, deleteBed }

export default RanapWorkflowController