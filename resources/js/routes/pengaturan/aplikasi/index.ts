import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Livewire\Aplikasi\PengaturanAplikasiIndex::__invoke
 * @see app/Livewire/Aplikasi/PengaturanAplikasiIndex.php:7
 * @route '/pengaturan-aplikasi'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/pengaturan-aplikasi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Aplikasi\PengaturanAplikasiIndex::__invoke
 * @see app/Livewire/Aplikasi/PengaturanAplikasiIndex.php:7
 * @route '/pengaturan-aplikasi'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Aplikasi\PengaturanAplikasiIndex::__invoke
 * @see app/Livewire/Aplikasi/PengaturanAplikasiIndex.php:7
 * @route '/pengaturan-aplikasi'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Aplikasi\PengaturanAplikasiIndex::__invoke
 * @see app/Livewire/Aplikasi/PengaturanAplikasiIndex.php:7
 * @route '/pengaturan-aplikasi'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const aplikasi = {
    index: Object.assign(index, index),
}

export default aplikasi