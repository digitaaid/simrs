import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Absensi\LokasiAbsensi::__invoke
 * @see app/Livewire/Absensi/LokasiAbsensi.php:7
 * @route '/lokasi-absensi'
 */
const LokasiAbsensi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LokasiAbsensi.url(options),
    method: 'get',
})

LokasiAbsensi.definition = {
    methods: ["get","head"],
    url: '/lokasi-absensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Absensi\LokasiAbsensi::__invoke
 * @see app/Livewire/Absensi/LokasiAbsensi.php:7
 * @route '/lokasi-absensi'
 */
LokasiAbsensi.url = (options?: RouteQueryOptions) => {
    return LokasiAbsensi.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Absensi\LokasiAbsensi::__invoke
 * @see app/Livewire/Absensi/LokasiAbsensi.php:7
 * @route '/lokasi-absensi'
 */
LokasiAbsensi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LokasiAbsensi.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Absensi\LokasiAbsensi::__invoke
 * @see app/Livewire/Absensi/LokasiAbsensi.php:7
 * @route '/lokasi-absensi'
 */
LokasiAbsensi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: LokasiAbsensi.url(options),
    method: 'head',
})
export default LokasiAbsensi