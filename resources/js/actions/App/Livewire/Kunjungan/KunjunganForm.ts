import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Livewire\Kunjungan\KunjunganForm::__invoke
 * @see app/Livewire/Kunjungan/KunjunganForm.php:7
 * @route '/kunjungan-pasien/create'
 */
const KunjunganForm0e8113b8618635a5595911fd0bd0ea2c = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KunjunganForm0e8113b8618635a5595911fd0bd0ea2c.url(options),
    method: 'get',
})

KunjunganForm0e8113b8618635a5595911fd0bd0ea2c.definition = {
    methods: ["get","head"],
    url: '/kunjungan-pasien/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Kunjungan\KunjunganForm::__invoke
 * @see app/Livewire/Kunjungan/KunjunganForm.php:7
 * @route '/kunjungan-pasien/create'
 */
KunjunganForm0e8113b8618635a5595911fd0bd0ea2c.url = (options?: RouteQueryOptions) => {
    return KunjunganForm0e8113b8618635a5595911fd0bd0ea2c.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Kunjungan\KunjunganForm::__invoke
 * @see app/Livewire/Kunjungan/KunjunganForm.php:7
 * @route '/kunjungan-pasien/create'
 */
KunjunganForm0e8113b8618635a5595911fd0bd0ea2c.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KunjunganForm0e8113b8618635a5595911fd0bd0ea2c.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Kunjungan\KunjunganForm::__invoke
 * @see app/Livewire/Kunjungan/KunjunganForm.php:7
 * @route '/kunjungan-pasien/create'
 */
KunjunganForm0e8113b8618635a5595911fd0bd0ea2c.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: KunjunganForm0e8113b8618635a5595911fd0bd0ea2c.url(options),
    method: 'head',
})

    /**
* @see \App\Livewire\Kunjungan\KunjunganForm::__invoke
 * @see app/Livewire/Kunjungan/KunjunganForm.php:7
 * @route '/kunjungan-pasien/edit/{id}'
 */
const KunjunganForm580df6ec1bf2c2d39e3af84c20cccbee = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KunjunganForm580df6ec1bf2c2d39e3af84c20cccbee.url(args, options),
    method: 'get',
})

KunjunganForm580df6ec1bf2c2d39e3af84c20cccbee.definition = {
    methods: ["get","head"],
    url: '/kunjungan-pasien/edit/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Kunjungan\KunjunganForm::__invoke
 * @see app/Livewire/Kunjungan/KunjunganForm.php:7
 * @route '/kunjungan-pasien/edit/{id}'
 */
KunjunganForm580df6ec1bf2c2d39e3af84c20cccbee.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return KunjunganForm580df6ec1bf2c2d39e3af84c20cccbee.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Kunjungan\KunjunganForm::__invoke
 * @see app/Livewire/Kunjungan/KunjunganForm.php:7
 * @route '/kunjungan-pasien/edit/{id}'
 */
KunjunganForm580df6ec1bf2c2d39e3af84c20cccbee.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KunjunganForm580df6ec1bf2c2d39e3af84c20cccbee.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Kunjungan\KunjunganForm::__invoke
 * @see app/Livewire/Kunjungan/KunjunganForm.php:7
 * @route '/kunjungan-pasien/edit/{id}'
 */
KunjunganForm580df6ec1bf2c2d39e3af84c20cccbee.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: KunjunganForm580df6ec1bf2c2d39e3af84c20cccbee.url(args, options),
    method: 'head',
})

/**
* Multiple routes resolve to \App\Livewire\Kunjungan\KunjunganForm::KunjunganForm, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `KunjunganForm['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
const KunjunganForm = {
    '/kunjungan-pasien/create': KunjunganForm0e8113b8618635a5595911fd0bd0ea2c,
    '/kunjungan-pasien/edit/{id}': KunjunganForm580df6ec1bf2c2d39e3af84c20cccbee,
}

export default KunjunganForm