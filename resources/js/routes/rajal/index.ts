import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Perawat\PemakaianBmhpIndex::__invoke
 * @see app/Livewire/Perawat/PemakaianBmhpIndex.php:7
 * @route '/rajal/pemakaian-bmhp'
 */
export const pemakaianBmhp = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pemakaianBmhp.url(options),
    method: 'get',
})

pemakaianBmhp.definition = {
    methods: ["get","head"],
    url: '/rajal/pemakaian-bmhp',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Perawat\PemakaianBmhpIndex::__invoke
 * @see app/Livewire/Perawat/PemakaianBmhpIndex.php:7
 * @route '/rajal/pemakaian-bmhp'
 */
pemakaianBmhp.url = (options?: RouteQueryOptions) => {
    return pemakaianBmhp.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Perawat\PemakaianBmhpIndex::__invoke
 * @see app/Livewire/Perawat/PemakaianBmhpIndex.php:7
 * @route '/rajal/pemakaian-bmhp'
 */
pemakaianBmhp.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pemakaianBmhp.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Perawat\PemakaianBmhpIndex::__invoke
 * @see app/Livewire/Perawat/PemakaianBmhpIndex.php:7
 * @route '/rajal/pemakaian-bmhp'
 */
pemakaianBmhp.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pemakaianBmhp.url(options),
    method: 'head',
})
const rajal = {
    pemakaianBmhp: Object.assign(pemakaianBmhp, pemakaianBmhp),
}

export default rajal