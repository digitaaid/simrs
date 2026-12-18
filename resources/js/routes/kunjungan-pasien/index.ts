import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Livewire\Kunjungan\KunjunganIndex::__invoke
 * @see app/Livewire/Kunjungan/KunjunganIndex.php:7
 * @route '/kunjungan-pasien'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/kunjungan-pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Kunjungan\KunjunganIndex::__invoke
 * @see app/Livewire/Kunjungan/KunjunganIndex.php:7
 * @route '/kunjungan-pasien'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Kunjungan\KunjunganIndex::__invoke
 * @see app/Livewire/Kunjungan/KunjunganIndex.php:7
 * @route '/kunjungan-pasien'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Kunjungan\KunjunganIndex::__invoke
 * @see app/Livewire/Kunjungan/KunjunganIndex.php:7
 * @route '/kunjungan-pasien'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Kunjungan\KunjunganForm::__invoke
 * @see app/Livewire/Kunjungan/KunjunganForm.php:7
 * @route '/kunjungan-pasien/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/kunjungan-pasien/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Kunjungan\KunjunganForm::__invoke
 * @see app/Livewire/Kunjungan/KunjunganForm.php:7
 * @route '/kunjungan-pasien/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Kunjungan\KunjunganForm::__invoke
 * @see app/Livewire/Kunjungan/KunjunganForm.php:7
 * @route '/kunjungan-pasien/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Kunjungan\KunjunganForm::__invoke
 * @see app/Livewire/Kunjungan/KunjunganForm.php:7
 * @route '/kunjungan-pasien/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Kunjungan\KunjunganForm::__invoke
 * @see app/Livewire/Kunjungan/KunjunganForm.php:7
 * @route '/kunjungan-pasien/edit/{id}'
 */
export const edit = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/kunjungan-pasien/edit/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Kunjungan\KunjunganForm::__invoke
 * @see app/Livewire/Kunjungan/KunjunganForm.php:7
 * @route '/kunjungan-pasien/edit/{id}'
 */
edit.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return edit.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Kunjungan\KunjunganForm::__invoke
 * @see app/Livewire/Kunjungan/KunjunganForm.php:7
 * @route '/kunjungan-pasien/edit/{id}'
 */
edit.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Kunjungan\KunjunganForm::__invoke
 * @see app/Livewire/Kunjungan/KunjunganForm.php:7
 * @route '/kunjungan-pasien/edit/{id}'
 */
edit.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})
const kunjunganPasien = {
    index: Object.assign(index, index),
create: Object.assign(create, create),
edit: Object.assign(edit, edit),
}

export default kunjunganPasien