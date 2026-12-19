import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Livewire\Pasien\PasienIndex::__invoke
 * @see app/Livewire/Pasien/PasienIndex.php:7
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
* @see \App\Livewire\Pasien\PasienIndex::__invoke
 * @see app/Livewire/Pasien/PasienIndex.php:7
 * @route '/pasien'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Pasien\PasienIndex::__invoke
 * @see app/Livewire/Pasien/PasienIndex.php:7
 * @route '/pasien'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Pasien\PasienIndex::__invoke
 * @see app/Livewire/Pasien/PasienIndex.php:7
 * @route '/pasien'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Pasien\PasienLabel::__invoke
 * @see app/Livewire/Pasien/PasienLabel.php:7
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
* @see \App\Livewire\Pasien\PasienLabel::__invoke
 * @see app/Livewire/Pasien/PasienLabel.php:7
 * @route '/label-pasien'
 */
label.url = (options?: RouteQueryOptions) => {
    return label.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Pasien\PasienLabel::__invoke
 * @see app/Livewire/Pasien/PasienLabel.php:7
 * @route '/label-pasien'
 */
label.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: label.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Pasien\PasienLabel::__invoke
 * @see app/Livewire/Pasien/PasienLabel.php:7
 * @route '/label-pasien'
 */
label.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: label.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Pasien\PasienForm::__invoke
 * @see app/Livewire/Pasien/PasienForm.php:7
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
* @see \App\Livewire\Pasien\PasienForm::__invoke
 * @see app/Livewire/Pasien/PasienForm.php:7
 * @route '/pasien/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Pasien\PasienForm::__invoke
 * @see app/Livewire/Pasien/PasienForm.php:7
 * @route '/pasien/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Pasien\PasienForm::__invoke
 * @see app/Livewire/Pasien/PasienForm.php:7
 * @route '/pasien/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Pasien\PasienForm::__invoke
 * @see app/Livewire/Pasien/PasienForm.php:7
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
* @see \App\Livewire\Pasien\PasienForm::__invoke
 * @see app/Livewire/Pasien/PasienForm.php:7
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
* @see \App\Livewire\Pasien\PasienForm::__invoke
 * @see app/Livewire/Pasien/PasienForm.php:7
 * @route '/pasien/edit/{norm}'
 */
edit.get = (args: { norm: string | number } | [norm: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Pasien\PasienForm::__invoke
 * @see app/Livewire/Pasien/PasienForm.php:7
 * @route '/pasien/edit/{norm}'
 */
edit.head = (args: { norm: string | number } | [norm: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})
const pasien = {
    index: Object.assign(index, index),
label: Object.assign(label, label),
create: Object.assign(create, create),
edit: Object.assign(edit, edit),
}

export default pasien