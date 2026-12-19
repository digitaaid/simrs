import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Absensi\ShiftPegawai::__invoke
 * @see app/Livewire/Absensi/ShiftPegawai.php:7
 * @route '/shift-pegawai'
 */
const ShiftPegawai = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ShiftPegawai.url(options),
    method: 'get',
})

ShiftPegawai.definition = {
    methods: ["get","head"],
    url: '/shift-pegawai',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Absensi\ShiftPegawai::__invoke
 * @see app/Livewire/Absensi/ShiftPegawai.php:7
 * @route '/shift-pegawai'
 */
ShiftPegawai.url = (options?: RouteQueryOptions) => {
    return ShiftPegawai.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Absensi\ShiftPegawai::__invoke
 * @see app/Livewire/Absensi/ShiftPegawai.php:7
 * @route '/shift-pegawai'
 */
ShiftPegawai.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ShiftPegawai.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Absensi\ShiftPegawai::__invoke
 * @see app/Livewire/Absensi/ShiftPegawai.php:7
 * @route '/shift-pegawai'
 */
ShiftPegawai.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ShiftPegawai.url(options),
    method: 'head',
})
export default ShiftPegawai