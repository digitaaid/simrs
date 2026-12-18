import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Absensi\ShiftAbsensi::__invoke
 * @see app/Livewire/Absensi/ShiftAbsensi.php:7
 * @route '/shift-absensi'
 */
const ShiftAbsensi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ShiftAbsensi.url(options),
    method: 'get',
})

ShiftAbsensi.definition = {
    methods: ["get","head"],
    url: '/shift-absensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Absensi\ShiftAbsensi::__invoke
 * @see app/Livewire/Absensi/ShiftAbsensi.php:7
 * @route '/shift-absensi'
 */
ShiftAbsensi.url = (options?: RouteQueryOptions) => {
    return ShiftAbsensi.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Absensi\ShiftAbsensi::__invoke
 * @see app/Livewire/Absensi/ShiftAbsensi.php:7
 * @route '/shift-absensi'
 */
ShiftAbsensi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ShiftAbsensi.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Absensi\ShiftAbsensi::__invoke
 * @see app/Livewire/Absensi/ShiftAbsensi.php:7
 * @route '/shift-absensi'
 */
ShiftAbsensi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ShiftAbsensi.url(options),
    method: 'head',
})
export default ShiftAbsensi