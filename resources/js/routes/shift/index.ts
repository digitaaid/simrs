import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
import pegawai998d8c from './pegawai'
/**
* @see \App\Livewire\Absensi\ShiftAbsensi::__invoke
 * @see app/Livewire/Absensi/ShiftAbsensi.php:7
 * @route '/shift-absensi'
 */
export const absensi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: absensi.url(options),
    method: 'get',
})

absensi.definition = {
    methods: ["get","head"],
    url: '/shift-absensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Absensi\ShiftAbsensi::__invoke
 * @see app/Livewire/Absensi/ShiftAbsensi.php:7
 * @route '/shift-absensi'
 */
absensi.url = (options?: RouteQueryOptions) => {
    return absensi.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Absensi\ShiftAbsensi::__invoke
 * @see app/Livewire/Absensi/ShiftAbsensi.php:7
 * @route '/shift-absensi'
 */
absensi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: absensi.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Absensi\ShiftAbsensi::__invoke
 * @see app/Livewire/Absensi/ShiftAbsensi.php:7
 * @route '/shift-absensi'
 */
absensi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: absensi.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Absensi\ShiftPegawai::__invoke
 * @see app/Livewire/Absensi/ShiftPegawai.php:7
 * @route '/shift-pegawai'
 */
export const pegawai = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pegawai.url(options),
    method: 'get',
})

pegawai.definition = {
    methods: ["get","head"],
    url: '/shift-pegawai',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Absensi\ShiftPegawai::__invoke
 * @see app/Livewire/Absensi/ShiftPegawai.php:7
 * @route '/shift-pegawai'
 */
pegawai.url = (options?: RouteQueryOptions) => {
    return pegawai.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Absensi\ShiftPegawai::__invoke
 * @see app/Livewire/Absensi/ShiftPegawai.php:7
 * @route '/shift-pegawai'
 */
pegawai.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pegawai.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Absensi\ShiftPegawai::__invoke
 * @see app/Livewire/Absensi/ShiftPegawai.php:7
 * @route '/shift-pegawai'
 */
pegawai.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pegawai.url(options),
    method: 'head',
})
const shift = {
    absensi: Object.assign(absensi, absensi),
pegawai: Object.assign(pegawai, pegawai998d8c),
}

export default shift