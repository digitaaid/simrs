import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::index
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:37
 * @route '/rilt/pasien'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::index
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:37
 * @route '/rilt/pasien'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::index
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:37
 * @route '/rilt/pasien'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::index
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:37
 * @route '/rilt/pasien'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::create
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:139
 * @route '/rilt/pasien/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/rilt/pasien/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::create
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:139
 * @route '/rilt/pasien/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::create
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:139
 * @route '/rilt/pasien/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::create
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:139
 * @route '/rilt/pasien/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::edit
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:150
 * @route '/rilt/pasien/edit/{norm}'
 */
export const edit = (args: { norm: string | number } | [norm: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/rilt/pasien/edit/{norm}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::edit
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:150
 * @route '/rilt/pasien/edit/{norm}'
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
 * @route '/rilt/pasien/edit/{norm}'
 */
edit.get = (args: { norm: string | number } | [norm: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::edit
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:150
 * @route '/rilt/pasien/edit/{norm}'
 */
edit.head = (args: { norm: string | number } | [norm: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::save
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:202
 * @route '/rilt/pasien'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/pasien',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::save
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:202
 * @route '/rilt/pasien'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::save
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:202
 * @route '/rilt/pasien'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::destroy
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:314
 * @route '/rilt/pasien/{pasien}'
 */
export const destroy = (args: { pasien: number | { id: number } } | [pasien: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/pasien/{pasien}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::destroy
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:314
 * @route '/rilt/pasien/{pasien}'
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
 * @route '/rilt/pasien/{pasien}'
 */
destroy.delete = (args: { pasien: number | { id: number } } | [pasien: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::lookupBpjs
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:325
 * @route '/rilt/pasien/lookup-bpjs'
 */
export const lookupBpjs = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookupBpjs.url(options),
    method: 'post',
})

lookupBpjs.definition = {
    methods: ["post"],
    url: '/rilt/pasien/lookup-bpjs',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::lookupBpjs
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:325
 * @route '/rilt/pasien/lookup-bpjs'
 */
lookupBpjs.url = (options?: RouteQueryOptions) => {
    return lookupBpjs.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::lookupBpjs
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:325
 * @route '/rilt/pasien/lookup-bpjs'
 */
lookupBpjs.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookupBpjs.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::lookupSatusehat
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:372
 * @route '/rilt/pasien/lookup-satusehat'
 */
export const lookupSatusehat = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookupSatusehat.url(options),
    method: 'post',
})

lookupSatusehat.definition = {
    methods: ["post"],
    url: '/rilt/pasien/lookup-satusehat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::lookupSatusehat
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:372
 * @route '/rilt/pasien/lookup-satusehat'
 */
lookupSatusehat.url = (options?: RouteQueryOptions) => {
    return lookupSatusehat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::lookupSatusehat
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:372
 * @route '/rilt/pasien/lookup-satusehat'
 */
lookupSatusehat.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookupSatusehat.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::wilayah
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:407
 * @route '/rilt/pasien/wilayah'
 */
export const wilayah = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: wilayah.url(options),
    method: 'get',
})

wilayah.definition = {
    methods: ["get","head"],
    url: '/rilt/pasien/wilayah',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::wilayah
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:407
 * @route '/rilt/pasien/wilayah'
 */
wilayah.url = (options?: RouteQueryOptions) => {
    return wilayah.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::wilayah
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:407
 * @route '/rilt/pasien/wilayah'
 */
wilayah.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: wilayah.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::wilayah
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:407
 * @route '/rilt/pasien/wilayah'
 */
wilayah.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: wilayah.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:470
 * @route '/rilt/pasien/import'
 */
export const importMethod = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

importMethod.definition = {
    methods: ["post"],
    url: '/rilt/pasien/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:470
 * @route '/rilt/pasien/import'
 */
importMethod.url = (options?: RouteQueryOptions) => {
    return importMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:470
 * @route '/rilt/pasien/import'
 */
importMethod.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:481
 * @route '/rilt/pasien/export'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

exportMethod.definition = {
    methods: ["get","head"],
    url: '/rilt/pasien/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:481
 * @route '/rilt/pasien/export'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:481
 * @route '/rilt/pasien/export'
 */
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:481
 * @route '/rilt/pasien/export'
 */
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::printLabel
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:528
 * @route '/rilt/pasien/print-label'
 */
export const printLabel = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printLabel.url(options),
    method: 'get',
})

printLabel.definition = {
    methods: ["get","head"],
    url: '/rilt/pasien/print-label',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::printLabel
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:528
 * @route '/rilt/pasien/print-label'
 */
printLabel.url = (options?: RouteQueryOptions) => {
    return printLabel.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::printLabel
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:528
 * @route '/rilt/pasien/print-label'
 */
printLabel.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printLabel.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::printLabel
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:528
 * @route '/rilt/pasien/print-label'
 */
printLabel.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: printLabel.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::label
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:489
 * @route '/rilt/label-pasien'
 */
export const label = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: label.url(options),
    method: 'get',
})

label.definition = {
    methods: ["get","head"],
    url: '/rilt/label-pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::label
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:489
 * @route '/rilt/label-pasien'
 */
label.url = (options?: RouteQueryOptions) => {
    return label.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::label
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:489
 * @route '/rilt/label-pasien'
 */
label.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: label.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::label
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:489
 * @route '/rilt/label-pasien'
 */
label.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: label.url(options),
    method: 'head',
})
const pasien = {
    index: Object.assign(index, index),
create: Object.assign(create, create),
edit: Object.assign(edit, edit),
save: Object.assign(save, save),
destroy: Object.assign(destroy, destroy),
lookupBpjs: Object.assign(lookupBpjs, lookupBpjs),
lookupSatusehat: Object.assign(lookupSatusehat, lookupSatusehat),
wilayah: Object.assign(wilayah, wilayah),
import: Object.assign(importMethod, importMethod),
export: Object.assign(exportMethod, exportMethod),
printLabel: Object.assign(printLabel, printLabel),
label: Object.assign(label, label),
}

export default pasien