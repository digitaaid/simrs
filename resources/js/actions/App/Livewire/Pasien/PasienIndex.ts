import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Pasien\PasienIndex::__invoke
 * @see app/Livewire/Pasien/PasienIndex.php:7
 * @route '/pasien'
 */
const PasienIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PasienIndex.url(options),
    method: 'get',
})

PasienIndex.definition = {
    methods: ["get","head"],
    url: '/pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Pasien\PasienIndex::__invoke
 * @see app/Livewire/Pasien/PasienIndex.php:7
 * @route '/pasien'
 */
PasienIndex.url = (options?: RouteQueryOptions) => {
    return PasienIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Pasien\PasienIndex::__invoke
 * @see app/Livewire/Pasien/PasienIndex.php:7
 * @route '/pasien'
 */
PasienIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PasienIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Pasien\PasienIndex::__invoke
 * @see app/Livewire/Pasien/PasienIndex.php:7
 * @route '/pasien'
 */
PasienIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PasienIndex.url(options),
    method: 'head',
})
export default PasienIndex