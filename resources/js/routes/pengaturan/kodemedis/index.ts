import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Livewire\Kodemedis\PengaturanKodemedisIndex::__invoke
 * @see app/Livewire/Kodemedis/PengaturanKodemedisIndex.php:7
 * @route '/kodemedis/pengaturan'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/kodemedis/pengaturan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Kodemedis\PengaturanKodemedisIndex::__invoke
 * @see app/Livewire/Kodemedis/PengaturanKodemedisIndex.php:7
 * @route '/kodemedis/pengaturan'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Kodemedis\PengaturanKodemedisIndex::__invoke
 * @see app/Livewire/Kodemedis/PengaturanKodemedisIndex.php:7
 * @route '/kodemedis/pengaturan'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Kodemedis\PengaturanKodemedisIndex::__invoke
 * @see app/Livewire/Kodemedis/PengaturanKodemedisIndex.php:7
 * @route '/kodemedis/pengaturan'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const kodemedis = {
    index: Object.assign(index, index),
}

export default kodemedis