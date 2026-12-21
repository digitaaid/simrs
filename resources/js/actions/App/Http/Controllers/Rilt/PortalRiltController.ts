import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::monitoringRajal
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:174
 * @route '/rilt/monitoring-rajal'
 */
export const monitoringRajal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringRajal.url(options),
    method: 'get',
})

monitoringRajal.definition = {
    methods: ["get","head"],
    url: '/rilt/monitoring-rajal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::monitoringRajal
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:174
 * @route '/rilt/monitoring-rajal'
 */
monitoringRajal.url = (options?: RouteQueryOptions) => {
    return monitoringRajal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::monitoringRajal
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:174
 * @route '/rilt/monitoring-rajal'
 */
monitoringRajal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringRajal.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::monitoringRajal
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:174
 * @route '/rilt/monitoring-rajal'
 */
monitoringRajal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: monitoringRajal.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::diagnosa
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:204
 * @route '/rilt/diagnosa'
 */
export const diagnosa = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: diagnosa.url(options),
    method: 'get',
})

diagnosa.definition = {
    methods: ["get","head"],
    url: '/rilt/diagnosa',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::diagnosa
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:204
 * @route '/rilt/diagnosa'
 */
diagnosa.url = (options?: RouteQueryOptions) => {
    return diagnosa.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::diagnosa
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:204
 * @route '/rilt/diagnosa'
 */
diagnosa.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: diagnosa.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::diagnosa
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:204
 * @route '/rilt/diagnosa'
 */
diagnosa.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: diagnosa.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::saveDiagnosa
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:223
 * @route '/rilt/diagnosa'
 */
export const saveDiagnosa = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveDiagnosa.url(options),
    method: 'post',
})

saveDiagnosa.definition = {
    methods: ["post"],
    url: '/rilt/diagnosa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::saveDiagnosa
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:223
 * @route '/rilt/diagnosa'
 */
saveDiagnosa.url = (options?: RouteQueryOptions) => {
    return saveDiagnosa.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::saveDiagnosa
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:223
 * @route '/rilt/diagnosa'
 */
saveDiagnosa.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveDiagnosa.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::destroyDiagnosa
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:237
 * @route '/rilt/diagnosa/{diagnosa}'
 */
export const destroyDiagnosa = (args: { diagnosa: number | { id: number } } | [diagnosa: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyDiagnosa.url(args, options),
    method: 'delete',
})

destroyDiagnosa.definition = {
    methods: ["delete"],
    url: '/rilt/diagnosa/{diagnosa}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::destroyDiagnosa
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:237
 * @route '/rilt/diagnosa/{diagnosa}'
 */
destroyDiagnosa.url = (args: { diagnosa: number | { id: number } } | [diagnosa: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { diagnosa: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { diagnosa: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    diagnosa: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        diagnosa: typeof args.diagnosa === 'object'
                ? args.diagnosa.id
                : args.diagnosa,
                }

    return destroyDiagnosa.definition.url
            .replace('{diagnosa}', parsedArgs.diagnosa.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::destroyDiagnosa
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:237
 * @route '/rilt/diagnosa/{diagnosa}'
 */
destroyDiagnosa.delete = (args: { diagnosa: number | { id: number } } | [diagnosa: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyDiagnosa.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::bankDarah
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:247
 * @route '/rilt/bank-darah'
 */
export const bankDarah = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: bankDarah.url(options),
    method: 'get',
})

bankDarah.definition = {
    methods: ["get","head"],
    url: '/rilt/bank-darah',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::bankDarah
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:247
 * @route '/rilt/bank-darah'
 */
bankDarah.url = (options?: RouteQueryOptions) => {
    return bankDarah.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::bankDarah
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:247
 * @route '/rilt/bank-darah'
 */
bankDarah.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: bankDarah.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::bankDarah
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:247
 * @route '/rilt/bank-darah'
 */
bankDarah.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: bankDarah.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::home
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:26
 * @route '/rilt/home'
 */
export const home = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: home.url(options),
    method: 'get',
})

home.definition = {
    methods: ["get","head"],
    url: '/rilt/home',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::home
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:26
 * @route '/rilt/home'
 */
home.url = (options?: RouteQueryOptions) => {
    return home.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::home
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:26
 * @route '/rilt/home'
 */
home.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: home.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::home
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:26
 * @route '/rilt/home'
 */
home.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: home.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::anjungan
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:44
 * @route '/rilt/anjunganantrian'
 */
export const anjungan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: anjungan.url(options),
    method: 'get',
})

anjungan.definition = {
    methods: ["get","head"],
    url: '/rilt/anjunganantrian',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::anjungan
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:44
 * @route '/rilt/anjunganantrian'
 */
anjungan.url = (options?: RouteQueryOptions) => {
    return anjungan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::anjungan
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:44
 * @route '/rilt/anjunganantrian'
 */
anjungan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: anjungan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::anjungan
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:44
 * @route '/rilt/anjunganantrian'
 */
anjungan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: anjungan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::displayAntrian
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:59
 * @route '/rilt/displayantrian'
 */
export const displayAntrian = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displayAntrian.url(options),
    method: 'get',
})

displayAntrian.definition = {
    methods: ["get","head"],
    url: '/rilt/displayantrian',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::displayAntrian
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:59
 * @route '/rilt/displayantrian'
 */
displayAntrian.url = (options?: RouteQueryOptions) => {
    return displayAntrian.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::displayAntrian
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:59
 * @route '/rilt/displayantrian'
 */
displayAntrian.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displayAntrian.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::displayAntrian
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:59
 * @route '/rilt/displayantrian'
 */
displayAntrian.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: displayAntrian.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::displayAntrianFarmasi
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:87
 * @route '/rilt/displayantrianfarmasi'
 */
export const displayAntrianFarmasi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displayAntrianFarmasi.url(options),
    method: 'get',
})

displayAntrianFarmasi.definition = {
    methods: ["get","head"],
    url: '/rilt/displayantrianfarmasi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::displayAntrianFarmasi
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:87
 * @route '/rilt/displayantrianfarmasi'
 */
displayAntrianFarmasi.url = (options?: RouteQueryOptions) => {
    return displayAntrianFarmasi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::displayAntrianFarmasi
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:87
 * @route '/rilt/displayantrianfarmasi'
 */
displayAntrianFarmasi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displayAntrianFarmasi.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::displayAntrianFarmasi
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:87
 * @route '/rilt/displayantrianfarmasi'
 */
displayAntrianFarmasi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: displayAntrianFarmasi.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::dashboard
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:113
 * @route '/rilt/dashboard'
 */
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})

dashboard.definition = {
    methods: ["get","head"],
    url: '/rilt/dashboard',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::dashboard
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:113
 * @route '/rilt/dashboard'
 */
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::dashboard
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:113
 * @route '/rilt/dashboard'
 */
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::dashboard
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:113
 * @route '/rilt/dashboard'
 */
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
})
const PortalRiltController = { monitoringRajal, diagnosa, saveDiagnosa, destroyDiagnosa, bankDarah, home, anjungan, displayAntrian, displayAntrianFarmasi, dashboard }

export default PortalRiltController