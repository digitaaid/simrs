import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Pegawai\PegawaiIndex::__invoke
 * @see app/Livewire/Pegawai/PegawaiIndex.php:7
 * @route '/pegawai'
 */
const PegawaiIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PegawaiIndex.url(options),
    method: 'get',
})

PegawaiIndex.definition = {
    methods: ["get","head"],
    url: '/pegawai',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Pegawai\PegawaiIndex::__invoke
 * @see app/Livewire/Pegawai/PegawaiIndex.php:7
 * @route '/pegawai'
 */
PegawaiIndex.url = (options?: RouteQueryOptions) => {
    return PegawaiIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Pegawai\PegawaiIndex::__invoke
 * @see app/Livewire/Pegawai/PegawaiIndex.php:7
 * @route '/pegawai'
 */
PegawaiIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PegawaiIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Pegawai\PegawaiIndex::__invoke
 * @see app/Livewire/Pegawai/PegawaiIndex.php:7
 * @route '/pegawai'
 */
PegawaiIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PegawaiIndex.url(options),
    method: 'head',
})
export default PegawaiIndex