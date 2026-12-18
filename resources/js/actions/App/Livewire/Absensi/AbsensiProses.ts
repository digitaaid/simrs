import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Livewire\Absensi\AbsensiProses::__invoke
 * @see app/Livewire/Absensi/AbsensiProses.php:7
 * @route '/absensi-proses'
 */
const AbsensiProses = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AbsensiProses.url(options),
    method: 'get',
})

AbsensiProses.definition = {
    methods: ["get","head"],
    url: '/absensi-proses',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Absensi\AbsensiProses::__invoke
 * @see app/Livewire/Absensi/AbsensiProses.php:7
 * @route '/absensi-proses'
 */
AbsensiProses.url = (options?: RouteQueryOptions) => {
    return AbsensiProses.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Absensi\AbsensiProses::__invoke
 * @see app/Livewire/Absensi/AbsensiProses.php:7
 * @route '/absensi-proses'
 */
AbsensiProses.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AbsensiProses.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Absensi\AbsensiProses::__invoke
 * @see app/Livewire/Absensi/AbsensiProses.php:7
 * @route '/absensi-proses'
 */
AbsensiProses.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: AbsensiProses.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Absensi\AbsensiProses::masuk
 * @see app/Livewire/Absensi/AbsensiProses.php:18
 * @route '/absensi-masuk/{id}'
 */
export const masuk = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: masuk.url(args, options),
    method: 'put',
})

masuk.definition = {
    methods: ["put"],
    url: '/absensi-masuk/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Livewire\Absensi\AbsensiProses::masuk
 * @see app/Livewire/Absensi/AbsensiProses.php:18
 * @route '/absensi-masuk/{id}'
 */
masuk.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return masuk.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Absensi\AbsensiProses::masuk
 * @see app/Livewire/Absensi/AbsensiProses.php:18
 * @route '/absensi-masuk/{id}'
 */
masuk.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: masuk.url(args, options),
    method: 'put',
})

/**
* @see \App\Livewire\Absensi\AbsensiProses::pulang
 * @see app/Livewire/Absensi/AbsensiProses.php:56
 * @route '/absensi-pulang/{id}'
 */
export const pulang = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: pulang.url(args, options),
    method: 'put',
})

pulang.definition = {
    methods: ["put"],
    url: '/absensi-pulang/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Livewire\Absensi\AbsensiProses::pulang
 * @see app/Livewire/Absensi/AbsensiProses.php:56
 * @route '/absensi-pulang/{id}'
 */
pulang.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return pulang.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Absensi\AbsensiProses::pulang
 * @see app/Livewire/Absensi/AbsensiProses.php:56
 * @route '/absensi-pulang/{id}'
 */
pulang.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: pulang.url(args, options),
    method: 'put',
})
AbsensiProses.masuk = masuk
AbsensiProses.pulang = pulang

export default AbsensiProses