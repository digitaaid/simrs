import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Jadwaldokter\JadwalDokterIndex::__invoke
 * @see app/Livewire/Jadwaldokter/JadwalDokterIndex.php:7
 * @route '/rajal/pendaftaran/jadwaldokter'
 */
const JadwalDokterIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: JadwalDokterIndex.url(options),
    method: 'get',
})

JadwalDokterIndex.definition = {
    methods: ["get","head"],
    url: '/rajal/pendaftaran/jadwaldokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Jadwaldokter\JadwalDokterIndex::__invoke
 * @see app/Livewire/Jadwaldokter/JadwalDokterIndex.php:7
 * @route '/rajal/pendaftaran/jadwaldokter'
 */
JadwalDokterIndex.url = (options?: RouteQueryOptions) => {
    return JadwalDokterIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Jadwaldokter\JadwalDokterIndex::__invoke
 * @see app/Livewire/Jadwaldokter/JadwalDokterIndex.php:7
 * @route '/rajal/pendaftaran/jadwaldokter'
 */
JadwalDokterIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: JadwalDokterIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Jadwaldokter\JadwalDokterIndex::__invoke
 * @see app/Livewire/Jadwaldokter/JadwalDokterIndex.php:7
 * @route '/rajal/pendaftaran/jadwaldokter'
 */
JadwalDokterIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: JadwalDokterIndex.url(options),
    method: 'head',
})
export default JadwalDokterIndex