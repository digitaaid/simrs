import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Kodemedis\PengaturanKodemedisIndex::__invoke
 * @see app/Livewire/Kodemedis/PengaturanKodemedisIndex.php:7
 * @route '/kodemedis/pengaturan'
 */
const PengaturanKodemedisIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PengaturanKodemedisIndex.url(options),
    method: 'get',
})

PengaturanKodemedisIndex.definition = {
    methods: ["get","head"],
    url: '/kodemedis/pengaturan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Kodemedis\PengaturanKodemedisIndex::__invoke
 * @see app/Livewire/Kodemedis/PengaturanKodemedisIndex.php:7
 * @route '/kodemedis/pengaturan'
 */
PengaturanKodemedisIndex.url = (options?: RouteQueryOptions) => {
    return PengaturanKodemedisIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Kodemedis\PengaturanKodemedisIndex::__invoke
 * @see app/Livewire/Kodemedis/PengaturanKodemedisIndex.php:7
 * @route '/kodemedis/pengaturan'
 */
PengaturanKodemedisIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PengaturanKodemedisIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Kodemedis\PengaturanKodemedisIndex::__invoke
 * @see app/Livewire/Kodemedis/PengaturanKodemedisIndex.php:7
 * @route '/kodemedis/pengaturan'
 */
PengaturanKodemedisIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PengaturanKodemedisIndex.url(options),
    method: 'head',
})
export default PengaturanKodemedisIndex