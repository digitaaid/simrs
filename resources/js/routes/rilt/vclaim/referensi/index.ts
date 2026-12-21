import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::search
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:297
 * @route '/rilt/bpjs/vclaim/referensi/search'
 */
export const search = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: search.url(options),
    method: 'post',
})

search.definition = {
    methods: ["post"],
    url: '/rilt/bpjs/vclaim/referensi/search',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::search
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:297
 * @route '/rilt/bpjs/vclaim/referensi/search'
 */
search.url = (options?: RouteQueryOptions) => {
    return search.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::search
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:297
 * @route '/rilt/bpjs/vclaim/referensi/search'
 */
search.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: search.url(options),
    method: 'post',
})
const referensi = {
    search: Object.assign(search, search),
}

export default referensi