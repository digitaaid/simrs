import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Livewire\Pegawai\PegawaiIndex::__invoke
 * @see app/Livewire/Pegawai/PegawaiIndex.php:7
 * @route '/pegawai'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/pegawai',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Pegawai\PegawaiIndex::__invoke
 * @see app/Livewire/Pegawai/PegawaiIndex.php:7
 * @route '/pegawai'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Pegawai\PegawaiIndex::__invoke
 * @see app/Livewire/Pegawai/PegawaiIndex.php:7
 * @route '/pegawai'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Pegawai\PegawaiIndex::__invoke
 * @see app/Livewire/Pegawai/PegawaiIndex.php:7
 * @route '/pegawai'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Pegawai\PegawaiForm::__invoke
 * @see app/Livewire/Pegawai/PegawaiForm.php:7
 * @route '/pegawai/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/pegawai/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Pegawai\PegawaiForm::__invoke
 * @see app/Livewire/Pegawai/PegawaiForm.php:7
 * @route '/pegawai/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Pegawai\PegawaiForm::__invoke
 * @see app/Livewire/Pegawai/PegawaiForm.php:7
 * @route '/pegawai/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Pegawai\PegawaiForm::__invoke
 * @see app/Livewire/Pegawai/PegawaiForm.php:7
 * @route '/pegawai/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Pegawai\PegawaiForm::__invoke
 * @see app/Livewire/Pegawai/PegawaiForm.php:7
 * @route '/pegawai/edit/{id}'
 */
export const edit = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/pegawai/edit/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Pegawai\PegawaiForm::__invoke
 * @see app/Livewire/Pegawai/PegawaiForm.php:7
 * @route '/pegawai/edit/{id}'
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
* @see \App\Livewire\Pegawai\PegawaiForm::__invoke
 * @see app/Livewire/Pegawai/PegawaiForm.php:7
 * @route '/pegawai/edit/{id}'
 */
edit.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Pegawai\PegawaiForm::__invoke
 * @see app/Livewire/Pegawai/PegawaiForm.php:7
 * @route '/pegawai/edit/{id}'
 */
edit.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})
const pegawai = {
    index: Object.assign(index, index),
create: Object.assign(create, create),
edit: Object.assign(edit, edit),
}

export default pegawai