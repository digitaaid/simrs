import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Ranap\PendaftaranRanap::__invoke
 * @see app/Livewire/Ranap/PendaftaranRanap.php:7
 * @route '/ranap/pendaftaran'
 */
const PendaftaranRanap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PendaftaranRanap.url(options),
    method: 'get',
})

PendaftaranRanap.definition = {
    methods: ["get","head"],
    url: '/ranap/pendaftaran',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Ranap\PendaftaranRanap::__invoke
 * @see app/Livewire/Ranap/PendaftaranRanap.php:7
 * @route '/ranap/pendaftaran'
 */
PendaftaranRanap.url = (options?: RouteQueryOptions) => {
    return PendaftaranRanap.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Ranap\PendaftaranRanap::__invoke
 * @see app/Livewire/Ranap/PendaftaranRanap.php:7
 * @route '/ranap/pendaftaran'
 */
PendaftaranRanap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PendaftaranRanap.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Ranap\PendaftaranRanap::__invoke
 * @see app/Livewire/Ranap/PendaftaranRanap.php:7
 * @route '/ranap/pendaftaran'
 */
PendaftaranRanap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PendaftaranRanap.url(options),
    method: 'head',
})
export default PendaftaranRanap