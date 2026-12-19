import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Antrian\RefJadwalDokter::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefJadwalDokter.php:7
 * @route '/bpjs/antrian/refjadwaldokter'
 */
const RefJadwalDokter = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RefJadwalDokter.url(options),
    method: 'get',
})

RefJadwalDokter.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/refjadwaldokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Antrian\RefJadwalDokter::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefJadwalDokter.php:7
 * @route '/bpjs/antrian/refjadwaldokter'
 */
RefJadwalDokter.url = (options?: RouteQueryOptions) => {
    return RefJadwalDokter.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Antrian\RefJadwalDokter::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefJadwalDokter.php:7
 * @route '/bpjs/antrian/refjadwaldokter'
 */
RefJadwalDokter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RefJadwalDokter.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Antrian\RefJadwalDokter::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefJadwalDokter.php:7
 * @route '/bpjs/antrian/refjadwaldokter'
 */
RefJadwalDokter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: RefJadwalDokter.url(options),
    method: 'head',
})
export default RefJadwalDokter