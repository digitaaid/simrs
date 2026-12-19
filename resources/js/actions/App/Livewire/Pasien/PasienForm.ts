import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Livewire\Pasien\PasienForm::__invoke
 * @see app/Livewire/Pasien/PasienForm.php:7
 * @route '/pasien/create'
 */
const PasienForm50d4994c097edd5af2763bb7af4ee011 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PasienForm50d4994c097edd5af2763bb7af4ee011.url(options),
    method: 'get',
})

PasienForm50d4994c097edd5af2763bb7af4ee011.definition = {
    methods: ["get","head"],
    url: '/pasien/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Pasien\PasienForm::__invoke
 * @see app/Livewire/Pasien/PasienForm.php:7
 * @route '/pasien/create'
 */
PasienForm50d4994c097edd5af2763bb7af4ee011.url = (options?: RouteQueryOptions) => {
    return PasienForm50d4994c097edd5af2763bb7af4ee011.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Pasien\PasienForm::__invoke
 * @see app/Livewire/Pasien/PasienForm.php:7
 * @route '/pasien/create'
 */
PasienForm50d4994c097edd5af2763bb7af4ee011.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PasienForm50d4994c097edd5af2763bb7af4ee011.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Pasien\PasienForm::__invoke
 * @see app/Livewire/Pasien/PasienForm.php:7
 * @route '/pasien/create'
 */
PasienForm50d4994c097edd5af2763bb7af4ee011.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PasienForm50d4994c097edd5af2763bb7af4ee011.url(options),
    method: 'head',
})

    /**
* @see \App\Livewire\Pasien\PasienForm::__invoke
 * @see app/Livewire/Pasien/PasienForm.php:7
 * @route '/pasien/edit/{norm}'
 */
const PasienFormd45fef81e241542c760e065609e624c4 = (args: { norm: string | number } | [norm: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PasienFormd45fef81e241542c760e065609e624c4.url(args, options),
    method: 'get',
})

PasienFormd45fef81e241542c760e065609e624c4.definition = {
    methods: ["get","head"],
    url: '/pasien/edit/{norm}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Pasien\PasienForm::__invoke
 * @see app/Livewire/Pasien/PasienForm.php:7
 * @route '/pasien/edit/{norm}'
 */
PasienFormd45fef81e241542c760e065609e624c4.url = (args: { norm: string | number } | [norm: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return PasienFormd45fef81e241542c760e065609e624c4.definition.url
            .replace('{norm}', parsedArgs.norm.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Pasien\PasienForm::__invoke
 * @see app/Livewire/Pasien/PasienForm.php:7
 * @route '/pasien/edit/{norm}'
 */
PasienFormd45fef81e241542c760e065609e624c4.get = (args: { norm: string | number } | [norm: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PasienFormd45fef81e241542c760e065609e624c4.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Pasien\PasienForm::__invoke
 * @see app/Livewire/Pasien/PasienForm.php:7
 * @route '/pasien/edit/{norm}'
 */
PasienFormd45fef81e241542c760e065609e624c4.head = (args: { norm: string | number } | [norm: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PasienFormd45fef81e241542c760e065609e624c4.url(args, options),
    method: 'head',
})

/**
* Multiple routes resolve to \App\Livewire\Pasien\PasienForm::PasienForm, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `PasienForm['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
const PasienForm = {
    '/pasien/create': PasienForm50d4994c097edd5af2763bb7af4ee011,
    '/pasien/edit/{norm}': PasienFormd45fef81e241542c760e065609e624c4,
}

export default PasienForm