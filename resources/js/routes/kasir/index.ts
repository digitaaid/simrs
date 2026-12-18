import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../wayfinder'
import rajal from './rajal'
import igdB554cd from './igd'
import ranap7ac389 from './ranap'
import laporan from './laporan'
/**
* @see \App\Livewire\Igd\KasirIgd::__invoke
 * @see app/Livewire/Igd/KasirIgd.php:7
 * @route '/igd/kasir'
 */
export const igd = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(options),
    method: 'get',
})

igd.definition = {
    methods: ["get","head"],
    url: '/igd/kasir',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Igd\KasirIgd::__invoke
 * @see app/Livewire/Igd/KasirIgd.php:7
 * @route '/igd/kasir'
 */
igd.url = (options?: RouteQueryOptions) => {
    return igd.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Igd\KasirIgd::__invoke
 * @see app/Livewire/Igd/KasirIgd.php:7
 * @route '/igd/kasir'
 */
igd.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Igd\KasirIgd::__invoke
 * @see app/Livewire/Igd/KasirIgd.php:7
 * @route '/igd/kasir'
 */
igd.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: igd.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Igd\KasirIgd::__invoke
 * @see app/Livewire/Igd/KasirIgd.php:7
 * @route '/ranap/kasir'
 */
export const ranap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(options),
    method: 'get',
})

ranap.definition = {
    methods: ["get","head"],
    url: '/ranap/kasir',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Igd\KasirIgd::__invoke
 * @see app/Livewire/Igd/KasirIgd.php:7
 * @route '/ranap/kasir'
 */
ranap.url = (options?: RouteQueryOptions) => {
    return ranap.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Igd\KasirIgd::__invoke
 * @see app/Livewire/Igd/KasirIgd.php:7
 * @route '/ranap/kasir'
 */
ranap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Igd\KasirIgd::__invoke
 * @see app/Livewire/Igd/KasirIgd.php:7
 * @route '/ranap/kasir'
 */
ranap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ranap.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Igd\KasirIgdProses::__invoke
 * @see app/Livewire/Igd/KasirIgdProses.php:7
 * @route '/pelayanan-kasir/proses/{kodebooking}'
 */
export const proses = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(args, options),
    method: 'get',
})

proses.definition = {
    methods: ["get","head"],
    url: '/pelayanan-kasir/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Igd\KasirIgdProses::__invoke
 * @see app/Livewire/Igd/KasirIgdProses.php:7
 * @route '/pelayanan-kasir/proses/{kodebooking}'
 */
proses.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return proses.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Igd\KasirIgdProses::__invoke
 * @see app/Livewire/Igd/KasirIgdProses.php:7
 * @route '/pelayanan-kasir/proses/{kodebooking}'
 */
proses.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Igd\KasirIgdProses::__invoke
 * @see app/Livewire/Igd/KasirIgdProses.php:7
 * @route '/pelayanan-kasir/proses/{kodebooking}'
 */
proses.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: proses.url(args, options),
    method: 'head',
})
const kasir = {
    rajal: Object.assign(rajal, rajal),
igd: Object.assign(igd, igdB554cd),
ranap: Object.assign(ranap, ranap7ac389),
proses: Object.assign(proses, proses),
laporan: Object.assign(laporan, laporan),
}

export default kasir