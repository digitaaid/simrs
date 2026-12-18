import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Aplikasi\PengaturanAplikasiIndex::__invoke
 * @see app/Livewire/Aplikasi/PengaturanAplikasiIndex.php:7
 * @route '/pengaturan-aplikasi'
 */
const PengaturanAplikasiIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PengaturanAplikasiIndex.url(options),
    method: 'get',
})

PengaturanAplikasiIndex.definition = {
    methods: ["get","head"],
    url: '/pengaturan-aplikasi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Aplikasi\PengaturanAplikasiIndex::__invoke
 * @see app/Livewire/Aplikasi/PengaturanAplikasiIndex.php:7
 * @route '/pengaturan-aplikasi'
 */
PengaturanAplikasiIndex.url = (options?: RouteQueryOptions) => {
    return PengaturanAplikasiIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Aplikasi\PengaturanAplikasiIndex::__invoke
 * @see app/Livewire/Aplikasi/PengaturanAplikasiIndex.php:7
 * @route '/pengaturan-aplikasi'
 */
PengaturanAplikasiIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PengaturanAplikasiIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Aplikasi\PengaturanAplikasiIndex::__invoke
 * @see app/Livewire/Aplikasi/PengaturanAplikasiIndex.php:7
 * @route '/pengaturan-aplikasi'
 */
PengaturanAplikasiIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PengaturanAplikasiIndex.url(options),
    method: 'head',
})
export default PengaturanAplikasiIndex