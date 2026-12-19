import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Absensi\ShiftPegawaiEdit::__invoke
 * @see app/Livewire/Absensi/ShiftPegawaiEdit.php:7
 * @route '/shift-pegawai-edit'
 */
const ShiftPegawaiEdit = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ShiftPegawaiEdit.url(options),
    method: 'get',
})

ShiftPegawaiEdit.definition = {
    methods: ["get","head"],
    url: '/shift-pegawai-edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Absensi\ShiftPegawaiEdit::__invoke
 * @see app/Livewire/Absensi/ShiftPegawaiEdit.php:7
 * @route '/shift-pegawai-edit'
 */
ShiftPegawaiEdit.url = (options?: RouteQueryOptions) => {
    return ShiftPegawaiEdit.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Absensi\ShiftPegawaiEdit::__invoke
 * @see app/Livewire/Absensi/ShiftPegawaiEdit.php:7
 * @route '/shift-pegawai-edit'
 */
ShiftPegawaiEdit.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ShiftPegawaiEdit.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Absensi\ShiftPegawaiEdit::__invoke
 * @see app/Livewire/Absensi/ShiftPegawaiEdit.php:7
 * @route '/shift-pegawai-edit'
 */
ShiftPegawaiEdit.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ShiftPegawaiEdit.url(options),
    method: 'head',
})
export default ShiftPegawaiEdit