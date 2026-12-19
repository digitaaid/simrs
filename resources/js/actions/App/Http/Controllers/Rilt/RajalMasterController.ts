import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::pemeriksaan
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:18
 * @route '/rilt/rajal/pemeriksaan'
 */
export const pemeriksaan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pemeriksaan.url(options),
    method: 'get',
})

pemeriksaan.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/pemeriksaan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::pemeriksaan
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:18
 * @route '/rilt/rajal/pemeriksaan'
 */
pemeriksaan.url = (options?: RouteQueryOptions) => {
    return pemeriksaan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::pemeriksaan
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:18
 * @route '/rilt/rajal/pemeriksaan'
 */
pemeriksaan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pemeriksaan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::pemeriksaan
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:18
 * @route '/rilt/rajal/pemeriksaan'
 */
pemeriksaan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pemeriksaan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::units
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:31
 * @route '/rilt/unit'
 */
export const units = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: units.url(options),
    method: 'get',
})

units.definition = {
    methods: ["get","head"],
    url: '/rilt/unit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::units
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:31
 * @route '/rilt/unit'
 */
units.url = (options?: RouteQueryOptions) => {
    return units.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::units
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:31
 * @route '/rilt/unit'
 */
units.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: units.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::units
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:31
 * @route '/rilt/unit'
 */
units.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: units.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::saveUnit
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:38
 * @route '/rilt/unit'
 */
export const saveUnit = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveUnit.url(options),
    method: 'post',
})

saveUnit.definition = {
    methods: ["post"],
    url: '/rilt/unit',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::saveUnit
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:38
 * @route '/rilt/unit'
 */
saveUnit.url = (options?: RouteQueryOptions) => {
    return saveUnit.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::saveUnit
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:38
 * @route '/rilt/unit'
 */
saveUnit.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveUnit.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::deleteUnit
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:51
 * @route '/rilt/unit/{unit}'
 */
export const deleteUnit = (args: { unit: number | { id: number } } | [unit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteUnit.url(args, options),
    method: 'delete',
})

deleteUnit.definition = {
    methods: ["delete"],
    url: '/rilt/unit/{unit}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::deleteUnit
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:51
 * @route '/rilt/unit/{unit}'
 */
deleteUnit.url = (args: { unit: number | { id: number } } | [unit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { unit: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { unit: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    unit: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        unit: typeof args.unit === 'object'
                ? args.unit.id
                : args.unit,
                }

    return deleteUnit.definition.url
            .replace('{unit}', parsedArgs.unit.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::deleteUnit
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:51
 * @route '/rilt/unit/{unit}'
 */
deleteUnit.delete = (args: { unit: number | { id: number } } | [unit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteUnit.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::schedules
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:58
 * @route '/rilt/rajal/pendaftaran/jadwaldokter'
 */
export const schedules = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: schedules.url(options),
    method: 'get',
})

schedules.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/pendaftaran/jadwaldokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::schedules
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:58
 * @route '/rilt/rajal/pendaftaran/jadwaldokter'
 */
schedules.url = (options?: RouteQueryOptions) => {
    return schedules.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::schedules
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:58
 * @route '/rilt/rajal/pendaftaran/jadwaldokter'
 */
schedules.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: schedules.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::schedules
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:58
 * @route '/rilt/rajal/pendaftaran/jadwaldokter'
 */
schedules.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: schedules.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::saveSchedule
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:65
 * @route '/rilt/rajal/pendaftaran/jadwaldokter'
 */
export const saveSchedule = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveSchedule.url(options),
    method: 'post',
})

saveSchedule.definition = {
    methods: ["post"],
    url: '/rilt/rajal/pendaftaran/jadwaldokter',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::saveSchedule
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:65
 * @route '/rilt/rajal/pendaftaran/jadwaldokter'
 */
saveSchedule.url = (options?: RouteQueryOptions) => {
    return saveSchedule.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::saveSchedule
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:65
 * @route '/rilt/rajal/pendaftaran/jadwaldokter'
 */
saveSchedule.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveSchedule.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::deleteSchedule
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:78
 * @route '/rilt/rajal/pendaftaran/jadwaldokter/{jadwal}'
 */
export const deleteSchedule = (args: { jadwal: number | { id: number } } | [jadwal: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteSchedule.url(args, options),
    method: 'delete',
})

deleteSchedule.definition = {
    methods: ["delete"],
    url: '/rilt/rajal/pendaftaran/jadwaldokter/{jadwal}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::deleteSchedule
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:78
 * @route '/rilt/rajal/pendaftaran/jadwaldokter/{jadwal}'
 */
deleteSchedule.url = (args: { jadwal: number | { id: number } } | [jadwal: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { jadwal: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { jadwal: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    jadwal: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        jadwal: typeof args.jadwal === 'object'
                ? args.jadwal.id
                : args.jadwal,
                }

    return deleteSchedule.definition.url
            .replace('{jadwal}', parsedArgs.jadwal.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::deleteSchedule
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:78
 * @route '/rilt/rajal/pendaftaran/jadwaldokter/{jadwal}'
 */
deleteSchedule.delete = (args: { jadwal: number | { id: number } } | [jadwal: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteSchedule.url(args, options),
    method: 'delete',
})
const RajalMasterController = { pemeriksaan, units, saveUnit, deleteUnit, schedules, saveSchedule, deleteSchedule }

export default RajalMasterController