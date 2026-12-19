import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Kunjungan\KunjunganIndex::__invoke
 * @see app/Livewire/Kunjungan/KunjunganIndex.php:7
 * @route '/kunjungan-pasien'
 */
const KunjunganIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KunjunganIndex.url(options),
    method: 'get',
})

KunjunganIndex.definition = {
    methods: ["get","head"],
    url: '/kunjungan-pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Kunjungan\KunjunganIndex::__invoke
 * @see app/Livewire/Kunjungan/KunjunganIndex.php:7
 * @route '/kunjungan-pasien'
 */
KunjunganIndex.url = (options?: RouteQueryOptions) => {
    return KunjunganIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Kunjungan\KunjunganIndex::__invoke
 * @see app/Livewire/Kunjungan/KunjunganIndex.php:7
 * @route '/kunjungan-pasien'
 */
KunjunganIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KunjunganIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Kunjungan\KunjunganIndex::__invoke
 * @see app/Livewire/Kunjungan/KunjunganIndex.php:7
 * @route '/kunjungan-pasien'
 */
KunjunganIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: KunjunganIndex.url(options),
    method: 'head',
})
export default KunjunganIndex