import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Livewire\Absensi\ShiftPegawaiEdit::__invoke
 * @see app/Livewire/Absensi/ShiftPegawaiEdit.php:7
 * @route '/shift-pegawai-edit'
 */
export const edit = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/shift-pegawai-edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Absensi\ShiftPegawaiEdit::__invoke
 * @see app/Livewire/Absensi/ShiftPegawaiEdit.php:7
 * @route '/shift-pegawai-edit'
 */
edit.url = (options?: RouteQueryOptions) => {
    return edit.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Absensi\ShiftPegawaiEdit::__invoke
 * @see app/Livewire/Absensi/ShiftPegawaiEdit.php:7
 * @route '/shift-pegawai-edit'
 */
edit.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Absensi\ShiftPegawaiEdit::__invoke
 * @see app/Livewire/Absensi/ShiftPegawaiEdit.php:7
 * @route '/shift-pegawai-edit'
 */
edit.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(options),
    method: 'head',
})
const pegawai = {
    edit: Object.assign(edit, edit),
}

export default pegawai