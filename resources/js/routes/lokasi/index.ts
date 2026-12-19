import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Absensi\LokasiSaya::__invoke
 * @see app/Livewire/Absensi/LokasiSaya.php:7
 * @route '/lokasi-saya'
 */
export const saya = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: saya.url(options),
    method: 'get',
})

saya.definition = {
    methods: ["get","head"],
    url: '/lokasi-saya',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Absensi\LokasiSaya::__invoke
 * @see app/Livewire/Absensi/LokasiSaya.php:7
 * @route '/lokasi-saya'
 */
saya.url = (options?: RouteQueryOptions) => {
    return saya.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Absensi\LokasiSaya::__invoke
 * @see app/Livewire/Absensi/LokasiSaya.php:7
 * @route '/lokasi-saya'
 */
saya.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: saya.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Absensi\LokasiSaya::__invoke
 * @see app/Livewire/Absensi/LokasiSaya.php:7
 * @route '/lokasi-saya'
 */
saya.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: saya.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Absensi\LokasiAbsensi::__invoke
 * @see app/Livewire/Absensi/LokasiAbsensi.php:7
 * @route '/lokasi-absensi'
 */
export const absensi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: absensi.url(options),
    method: 'get',
})

absensi.definition = {
    methods: ["get","head"],
    url: '/lokasi-absensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Absensi\LokasiAbsensi::__invoke
 * @see app/Livewire/Absensi/LokasiAbsensi.php:7
 * @route '/lokasi-absensi'
 */
absensi.url = (options?: RouteQueryOptions) => {
    return absensi.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Absensi\LokasiAbsensi::__invoke
 * @see app/Livewire/Absensi/LokasiAbsensi.php:7
 * @route '/lokasi-absensi'
 */
absensi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: absensi.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Absensi\LokasiAbsensi::__invoke
 * @see app/Livewire/Absensi/LokasiAbsensi.php:7
 * @route '/lokasi-absensi'
 */
absensi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: absensi.url(options),
    method: 'head',
})
const lokasi = {
    saya: Object.assign(saya, saya),
absensi: Object.assign(absensi, absensi),
}

export default lokasi