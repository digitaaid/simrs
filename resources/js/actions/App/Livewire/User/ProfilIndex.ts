import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\User\ProfilIndex::__invoke
 * @see app/Livewire/User/ProfilIndex.php:7
 * @route '/profil'
 */
const ProfilIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ProfilIndex.url(options),
    method: 'get',
})

ProfilIndex.definition = {
    methods: ["get","head"],
    url: '/profil',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\User\ProfilIndex::__invoke
 * @see app/Livewire/User/ProfilIndex.php:7
 * @route '/profil'
 */
ProfilIndex.url = (options?: RouteQueryOptions) => {
    return ProfilIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\User\ProfilIndex::__invoke
 * @see app/Livewire/User/ProfilIndex.php:7
 * @route '/profil'
 */
ProfilIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ProfilIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\User\ProfilIndex::__invoke
 * @see app/Livewire/User/ProfilIndex.php:7
 * @route '/profil'
 */
ProfilIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ProfilIndex.url(options),
    method: 'head',
})
export default ProfilIndex