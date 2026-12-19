import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Livewire\Farmasi\StokOpnameIndex::__invoke
 * @see app/Livewire/Farmasi/StokOpnameIndex.php:7
 * @route '/stok-opname'
 */
export const alias = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: alias.url(options),
    method: 'get',
})

alias.definition = {
    methods: ["get","head"],
    url: '/stok-opname',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\StokOpnameIndex::__invoke
 * @see app/Livewire/Farmasi/StokOpnameIndex.php:7
 * @route '/stok-opname'
 */
alias.url = (options?: RouteQueryOptions) => {
    return alias.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\StokOpnameIndex::__invoke
 * @see app/Livewire/Farmasi/StokOpnameIndex.php:7
 * @route '/stok-opname'
 */
alias.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: alias.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\StokOpnameIndex::__invoke
 * @see app/Livewire/Farmasi/StokOpnameIndex.php:7
 * @route '/stok-opname'
 */
alias.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: alias.url(options),
    method: 'head',
})
const opname = {
    alias: Object.assign(alias, alias),
}

export default opname