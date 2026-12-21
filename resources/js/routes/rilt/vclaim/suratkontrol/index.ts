import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::deleteMethod
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:369
 * @route '/rilt/bpjs/vclaim/surat-kontrol'
 */
export const deleteMethod = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(options),
    method: 'delete',
})

deleteMethod.definition = {
    methods: ["delete"],
    url: '/rilt/bpjs/vclaim/surat-kontrol',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::deleteMethod
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:369
 * @route '/rilt/bpjs/vclaim/surat-kontrol'
 */
deleteMethod.url = (options?: RouteQueryOptions) => {
    return deleteMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::deleteMethod
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:369
 * @route '/rilt/bpjs/vclaim/surat-kontrol'
 */
deleteMethod.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(options),
    method: 'delete',
})
const suratkontrol = {
    delete: Object.assign(deleteMethod, deleteMethod),
}

export default suratkontrol