import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Absensi\LokasiSaya::__invoke
 * @see app/Livewire/Absensi/LokasiSaya.php:7
 * @route '/lokasi-saya'
 */
const LokasiSaya = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LokasiSaya.url(options),
    method: 'get',
})

LokasiSaya.definition = {
    methods: ["get","head"],
    url: '/lokasi-saya',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Absensi\LokasiSaya::__invoke
 * @see app/Livewire/Absensi/LokasiSaya.php:7
 * @route '/lokasi-saya'
 */
LokasiSaya.url = (options?: RouteQueryOptions) => {
    return LokasiSaya.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Absensi\LokasiSaya::__invoke
 * @see app/Livewire/Absensi/LokasiSaya.php:7
 * @route '/lokasi-saya'
 */
LokasiSaya.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LokasiSaya.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Absensi\LokasiSaya::__invoke
 * @see app/Livewire/Absensi/LokasiSaya.php:7
 * @route '/lokasi-saya'
 */
LokasiSaya.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: LokasiSaya.url(options),
    method: 'head',
})
export default LokasiSaya