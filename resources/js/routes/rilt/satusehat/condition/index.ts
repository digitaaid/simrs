import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::create
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1860
 * @route '/rilt/satusehat/condition/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: create.url(options),
    method: 'post',
})

create.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/condition/create',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::create
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1860
 * @route '/rilt/satusehat/condition/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::create
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:1860
 * @route '/rilt/satusehat/condition/create'
 */
create.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: create.url(options),
    method: 'post',
})
const condition = {
    create: Object.assign(create, create),
}

export default condition