import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
import opname21cf14 from './opname'
/**
* @see \App\Livewire\Farmasi\StokOpnameIndex::__invoke
 * @see app/Livewire/Farmasi/StokOpnameIndex.php:7
 * @route '/farmasi/stok-opname'
 */
export const opname = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: opname.url(options),
    method: 'get',
})

opname.definition = {
    methods: ["get","head"],
    url: '/farmasi/stok-opname',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\StokOpnameIndex::__invoke
 * @see app/Livewire/Farmasi/StokOpnameIndex.php:7
 * @route '/farmasi/stok-opname'
 */
opname.url = (options?: RouteQueryOptions) => {
    return opname.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\StokOpnameIndex::__invoke
 * @see app/Livewire/Farmasi/StokOpnameIndex.php:7
 * @route '/farmasi/stok-opname'
 */
opname.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: opname.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\StokOpnameIndex::__invoke
 * @see app/Livewire/Farmasi/StokOpnameIndex.php:7
 * @route '/farmasi/stok-opname'
 */
opname.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: opname.url(options),
    method: 'head',
})
const stok = {
    opname: Object.assign(opname, opname21cf14),
}

export default stok