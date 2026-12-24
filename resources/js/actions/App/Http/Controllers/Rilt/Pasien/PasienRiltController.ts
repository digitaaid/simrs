import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::printLabel
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:528
 * @route '/pasien/print_label_pasien'
 */
const printLabel24e2e34579c28878b6268e2a89565e10 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printLabel24e2e34579c28878b6268e2a89565e10.url(options),
    method: 'get',
})

printLabel24e2e34579c28878b6268e2a89565e10.definition = {
    methods: ["get","head"],
    url: '/pasien/print_label_pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::printLabel
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:528
 * @route '/pasien/print_label_pasien'
 */
printLabel24e2e34579c28878b6268e2a89565e10.url = (options?: RouteQueryOptions) => {
    return printLabel24e2e34579c28878b6268e2a89565e10.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::printLabel
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:528
 * @route '/pasien/print_label_pasien'
 */
printLabel24e2e34579c28878b6268e2a89565e10.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printLabel24e2e34579c28878b6268e2a89565e10.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::printLabel
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:528
 * @route '/pasien/print_label_pasien'
 */
printLabel24e2e34579c28878b6268e2a89565e10.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: printLabel24e2e34579c28878b6268e2a89565e10.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::printLabel
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:528
 * @route '/pasien/print-label'
 */
const printLabelb3b7ddf920e0719ba3fb7ea624f5307f = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printLabelb3b7ddf920e0719ba3fb7ea624f5307f.url(options),
    method: 'get',
})

printLabelb3b7ddf920e0719ba3fb7ea624f5307f.definition = {
    methods: ["get","head"],
    url: '/pasien/print-label',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::printLabel
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:528
 * @route '/pasien/print-label'
 */
printLabelb3b7ddf920e0719ba3fb7ea624f5307f.url = (options?: RouteQueryOptions) => {
    return printLabelb3b7ddf920e0719ba3fb7ea624f5307f.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::printLabel
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:528
 * @route '/pasien/print-label'
 */
printLabelb3b7ddf920e0719ba3fb7ea624f5307f.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printLabelb3b7ddf920e0719ba3fb7ea624f5307f.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::printLabel
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:528
 * @route '/pasien/print-label'
 */
printLabelb3b7ddf920e0719ba3fb7ea624f5307f.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: printLabelb3b7ddf920e0719ba3fb7ea624f5307f.url(options),
    method: 'head',
})

/**
* Multiple routes resolve to \App\Http\Controllers\Rilt\Pasien\PasienRiltController::printLabel, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `printLabel['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
export const printLabel = {
    '/pasien/print_label_pasien': printLabel24e2e34579c28878b6268e2a89565e10,
    '/pasien/print-label': printLabelb3b7ddf920e0719ba3fb7ea624f5307f,
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::index
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:37
 * @route '/pasien'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::index
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:37
 * @route '/pasien'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::index
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:37
 * @route '/pasien'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::index
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:37
 * @route '/pasien'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::create
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:139
 * @route '/pasien/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/pasien/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::create
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:139
 * @route '/pasien/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::create
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:139
 * @route '/pasien/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::create
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:139
 * @route '/pasien/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::edit
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:150
 * @route '/pasien/edit/{norm}'
 */
export const edit = (args: { norm: string | number } | [norm: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/pasien/edit/{norm}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::edit
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:150
 * @route '/pasien/edit/{norm}'
 */
edit.url = (args: { norm: string | number } | [norm: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { norm: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    norm: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        norm: args.norm,
                }

    return edit.definition.url
            .replace('{norm}', parsedArgs.norm.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::edit
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:150
 * @route '/pasien/edit/{norm}'
 */
edit.get = (args: { norm: string | number } | [norm: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::edit
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:150
 * @route '/pasien/edit/{norm}'
 */
edit.head = (args: { norm: string | number } | [norm: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::save
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:202
 * @route '/pasien'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/pasien',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::save
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:202
 * @route '/pasien'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::save
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:202
 * @route '/pasien'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::destroy
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:314
 * @route '/pasien/{pasien}'
 */
export const destroy = (args: { pasien: number | { id: number } } | [pasien: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/pasien/{pasien}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::destroy
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:314
 * @route '/pasien/{pasien}'
 */
destroy.url = (args: { pasien: number | { id: number } } | [pasien: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { pasien: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { pasien: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    pasien: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        pasien: typeof args.pasien === 'object'
                ? args.pasien.id
                : args.pasien,
                }

    return destroy.definition.url
            .replace('{pasien}', parsedArgs.pasien.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::destroy
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:314
 * @route '/pasien/{pasien}'
 */
destroy.delete = (args: { pasien: number | { id: number } } | [pasien: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::lookupBpjs
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:325
 * @route '/pasien/lookup-bpjs'
 */
export const lookupBpjs = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookupBpjs.url(options),
    method: 'post',
})

lookupBpjs.definition = {
    methods: ["post"],
    url: '/pasien/lookup-bpjs',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::lookupBpjs
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:325
 * @route '/pasien/lookup-bpjs'
 */
lookupBpjs.url = (options?: RouteQueryOptions) => {
    return lookupBpjs.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::lookupBpjs
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:325
 * @route '/pasien/lookup-bpjs'
 */
lookupBpjs.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookupBpjs.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::lookupSatuSehat
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:372
 * @route '/pasien/lookup-satusehat'
 */
export const lookupSatuSehat = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookupSatuSehat.url(options),
    method: 'post',
})

lookupSatuSehat.definition = {
    methods: ["post"],
    url: '/pasien/lookup-satusehat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::lookupSatuSehat
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:372
 * @route '/pasien/lookup-satusehat'
 */
lookupSatuSehat.url = (options?: RouteQueryOptions) => {
    return lookupSatuSehat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::lookupSatuSehat
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:372
 * @route '/pasien/lookup-satusehat'
 */
lookupSatuSehat.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookupSatuSehat.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::wilayah
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:407
 * @route '/pasien/wilayah'
 */
export const wilayah = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: wilayah.url(options),
    method: 'get',
})

wilayah.definition = {
    methods: ["get","head"],
    url: '/pasien/wilayah',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::wilayah
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:407
 * @route '/pasien/wilayah'
 */
wilayah.url = (options?: RouteQueryOptions) => {
    return wilayah.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::wilayah
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:407
 * @route '/pasien/wilayah'
 */
wilayah.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: wilayah.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::wilayah
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:407
 * @route '/pasien/wilayah'
 */
wilayah.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: wilayah.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:470
 * @route '/pasien/import'
 */
export const importMethod = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

importMethod.definition = {
    methods: ["post"],
    url: '/pasien/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:470
 * @route '/pasien/import'
 */
importMethod.url = (options?: RouteQueryOptions) => {
    return importMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:470
 * @route '/pasien/import'
 */
importMethod.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:481
 * @route '/pasien/export'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

exportMethod.definition = {
    methods: ["get","head"],
    url: '/pasien/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:481
 * @route '/pasien/export'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:481
 * @route '/pasien/export'
 */
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:481
 * @route '/pasien/export'
 */
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::label
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:489
 * @route '/label-pasien'
 */
export const label = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: label.url(options),
    method: 'get',
})

label.definition = {
    methods: ["get","head"],
    url: '/label-pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::label
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:489
 * @route '/label-pasien'
 */
label.url = (options?: RouteQueryOptions) => {
    return label.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::label
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:489
 * @route '/label-pasien'
 */
label.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: label.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::label
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:489
 * @route '/label-pasien'
 */
label.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: label.url(options),
    method: 'head',
})
const PasienRiltController = { printLabel, index, create, edit, save, destroy, lookupBpjs, lookupSatuSehat, wilayah, importMethod, exportMethod, label, import: importMethod, export: exportMethod }

export default PasienRiltController