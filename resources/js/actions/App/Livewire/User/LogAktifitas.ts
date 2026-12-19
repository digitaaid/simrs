import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\User\LogAktifitas::__invoke
 * @see app/Livewire/User/LogAktifitas.php:7
 * @route '/log-aktifitas'
 */
const LogAktifitas = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LogAktifitas.url(options),
    method: 'get',
})

LogAktifitas.definition = {
    methods: ["get","head"],
    url: '/log-aktifitas',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\User\LogAktifitas::__invoke
 * @see app/Livewire/User/LogAktifitas.php:7
 * @route '/log-aktifitas'
 */
LogAktifitas.url = (options?: RouteQueryOptions) => {
    return LogAktifitas.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\User\LogAktifitas::__invoke
 * @see app/Livewire/User/LogAktifitas.php:7
 * @route '/log-aktifitas'
 */
LogAktifitas.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LogAktifitas.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\User\LogAktifitas::__invoke
 * @see app/Livewire/User/LogAktifitas.php:7
 * @route '/log-aktifitas'
 */
LogAktifitas.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: LogAktifitas.url(options),
    method: 'head',
})
export default LogAktifitas