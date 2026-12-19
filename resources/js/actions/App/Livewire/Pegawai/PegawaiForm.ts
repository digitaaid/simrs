import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Livewire\Pegawai\PegawaiForm::__invoke
 * @see app/Livewire/Pegawai/PegawaiForm.php:7
 * @route '/pegawai/create'
 */
const PegawaiForm4305eb5713c0881c3c13a326b61d0975 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PegawaiForm4305eb5713c0881c3c13a326b61d0975.url(options),
    method: 'get',
})

PegawaiForm4305eb5713c0881c3c13a326b61d0975.definition = {
    methods: ["get","head"],
    url: '/pegawai/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Pegawai\PegawaiForm::__invoke
 * @see app/Livewire/Pegawai/PegawaiForm.php:7
 * @route '/pegawai/create'
 */
PegawaiForm4305eb5713c0881c3c13a326b61d0975.url = (options?: RouteQueryOptions) => {
    return PegawaiForm4305eb5713c0881c3c13a326b61d0975.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Pegawai\PegawaiForm::__invoke
 * @see app/Livewire/Pegawai/PegawaiForm.php:7
 * @route '/pegawai/create'
 */
PegawaiForm4305eb5713c0881c3c13a326b61d0975.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PegawaiForm4305eb5713c0881c3c13a326b61d0975.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Pegawai\PegawaiForm::__invoke
 * @see app/Livewire/Pegawai/PegawaiForm.php:7
 * @route '/pegawai/create'
 */
PegawaiForm4305eb5713c0881c3c13a326b61d0975.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PegawaiForm4305eb5713c0881c3c13a326b61d0975.url(options),
    method: 'head',
})

    /**
* @see \App\Livewire\Pegawai\PegawaiForm::__invoke
 * @see app/Livewire/Pegawai/PegawaiForm.php:7
 * @route '/pegawai/edit/{id}'
 */
const PegawaiFormac48f20d9e00b266ebe75405b2a4e9b3 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PegawaiFormac48f20d9e00b266ebe75405b2a4e9b3.url(args, options),
    method: 'get',
})

PegawaiFormac48f20d9e00b266ebe75405b2a4e9b3.definition = {
    methods: ["get","head"],
    url: '/pegawai/edit/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Pegawai\PegawaiForm::__invoke
 * @see app/Livewire/Pegawai/PegawaiForm.php:7
 * @route '/pegawai/edit/{id}'
 */
PegawaiFormac48f20d9e00b266ebe75405b2a4e9b3.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return PegawaiFormac48f20d9e00b266ebe75405b2a4e9b3.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Pegawai\PegawaiForm::__invoke
 * @see app/Livewire/Pegawai/PegawaiForm.php:7
 * @route '/pegawai/edit/{id}'
 */
PegawaiFormac48f20d9e00b266ebe75405b2a4e9b3.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PegawaiFormac48f20d9e00b266ebe75405b2a4e9b3.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Pegawai\PegawaiForm::__invoke
 * @see app/Livewire/Pegawai/PegawaiForm.php:7
 * @route '/pegawai/edit/{id}'
 */
PegawaiFormac48f20d9e00b266ebe75405b2a4e9b3.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PegawaiFormac48f20d9e00b266ebe75405b2a4e9b3.url(args, options),
    method: 'head',
})

/**
* Multiple routes resolve to \App\Livewire\Pegawai\PegawaiForm::PegawaiForm, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `PegawaiForm['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
const PegawaiForm = {
    '/pegawai/create': PegawaiForm4305eb5713c0881c3c13a326b61d0975,
    '/pegawai/edit/{id}': PegawaiFormac48f20d9e00b266ebe75405b2a4e9b3,
}

export default PegawaiForm