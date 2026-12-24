import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igd
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:62
 * @route '/rekam-medis/igd'
 */
export const igd = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(options),
    method: 'get',
})

igd.definition = {
    methods: ["get","head"],
    url: '/rekam-medis/igd',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igd
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:62
 * @route '/rekam-medis/igd'
 */
igd.url = (options?: RouteQueryOptions) => {
    return igd.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igd
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:62
 * @route '/rekam-medis/igd'
 */
igd.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igd
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:62
 * @route '/rekam-medis/igd'
 */
igd.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: igd.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igdDetail
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:114
 * @route '/rekam-medis/igd/{kodebooking}'
 */
export const igdDetail = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igdDetail.url(args, options),
    method: 'get',
})

igdDetail.definition = {
    methods: ["get","head"],
    url: '/rekam-medis/igd/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igdDetail
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:114
 * @route '/rekam-medis/igd/{kodebooking}'
 */
igdDetail.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return igdDetail.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igdDetail
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:114
 * @route '/rekam-medis/igd/{kodebooking}'
 */
igdDetail.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igdDetail.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igdDetail
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:114
 * @route '/rekam-medis/igd/{kodebooking}'
 */
igdDetail.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: igdDetail.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igdSave
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:222
 * @route '/rekam-medis/igd/{kodebooking}'
 */
export const igdSave = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: igdSave.url(args, options),
    method: 'post',
})

igdSave.definition = {
    methods: ["post"],
    url: '/rekam-medis/igd/{kodebooking}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igdSave
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:222
 * @route '/rekam-medis/igd/{kodebooking}'
 */
igdSave.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return igdSave.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igdSave
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:222
 * @route '/rekam-medis/igd/{kodebooking}'
 */
igdSave.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: igdSave.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajal
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:309
 * @route '/rekam-medis/rajal'
 */
export const rajal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal.url(options),
    method: 'get',
})

rajal.definition = {
    methods: ["get","head"],
    url: '/rekam-medis/rajal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajal
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:309
 * @route '/rekam-medis/rajal'
 */
rajal.url = (options?: RouteQueryOptions) => {
    return rajal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajal
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:309
 * @route '/rekam-medis/rajal'
 */
rajal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajal
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:309
 * @route '/rekam-medis/rajal'
 */
rajal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajal.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalEdit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:832
 * @route '/rekam-medis/rajal/edit/{kodebooking}'
 */
export const rajalEdit = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalEdit.url(args, options),
    method: 'get',
})

rajalEdit.definition = {
    methods: ["get","head"],
    url: '/rekam-medis/rajal/edit/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalEdit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:832
 * @route '/rekam-medis/rajal/edit/{kodebooking}'
 */
rajalEdit.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalEdit.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalEdit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:832
 * @route '/rekam-medis/rajal/edit/{kodebooking}'
 */
rajalEdit.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalEdit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalEdit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:832
 * @route '/rekam-medis/rajal/edit/{kodebooking}'
 */
rajalEdit.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajalEdit.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalResepPreview
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:483
 * @route '/rekam-medis/rajal/{kodebooking}/resep-preview'
 */
export const rajalResepPreview = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalResepPreview.url(args, options),
    method: 'get',
})

rajalResepPreview.definition = {
    methods: ["get","head"],
    url: '/rekam-medis/rajal/{kodebooking}/resep-preview',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalResepPreview
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:483
 * @route '/rekam-medis/rajal/{kodebooking}/resep-preview'
 */
rajalResepPreview.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalResepPreview.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalResepPreview
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:483
 * @route '/rekam-medis/rajal/{kodebooking}/resep-preview'
 */
rajalResepPreview.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalResepPreview.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalResepPreview
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:483
 * @route '/rekam-medis/rajal/{kodebooking}/resep-preview'
 */
rajalResepPreview.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajalResepPreview.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalTaskMonitor
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:660
 * @route '/rekam-medis/rajal/{kodebooking}/task-monitor'
 */
export const rajalTaskMonitor = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalTaskMonitor.url(args, options),
    method: 'get',
})

rajalTaskMonitor.definition = {
    methods: ["get","head"],
    url: '/rekam-medis/rajal/{kodebooking}/task-monitor',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalTaskMonitor
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:660
 * @route '/rekam-medis/rajal/{kodebooking}/task-monitor'
 */
rajalTaskMonitor.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalTaskMonitor.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalTaskMonitor
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:660
 * @route '/rekam-medis/rajal/{kodebooking}/task-monitor'
 */
rajalTaskMonitor.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalTaskMonitor.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalTaskMonitor
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:660
 * @route '/rekam-medis/rajal/{kodebooking}/task-monitor'
 */
rajalTaskMonitor.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajalTaskMonitor.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalSaveTaskId
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1914
 * @route '/rekam-medis/rajal/{kodebooking}/taskid'
 */
export const rajalSaveTaskId = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalSaveTaskId.url(args, options),
    method: 'post',
})

rajalSaveTaskId.definition = {
    methods: ["post"],
    url: '/rekam-medis/rajal/{kodebooking}/taskid',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalSaveTaskId
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1914
 * @route '/rekam-medis/rajal/{kodebooking}/taskid'
 */
rajalSaveTaskId.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalSaveTaskId.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalSaveTaskId
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1914
 * @route '/rekam-medis/rajal/{kodebooking}/taskid'
 */
rajalSaveTaskId.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalSaveTaskId.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCekListTaskIdBpjs
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:793
 * @route '/rekam-medis/rajal/{kodebooking}/taskid/cek-bpjs'
 */
export const rajalCekListTaskIdBpjs = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalCekListTaskIdBpjs.url(args, options),
    method: 'post',
})

rajalCekListTaskIdBpjs.definition = {
    methods: ["post"],
    url: '/rekam-medis/rajal/{kodebooking}/taskid/cek-bpjs',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCekListTaskIdBpjs
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:793
 * @route '/rekam-medis/rajal/{kodebooking}/taskid/cek-bpjs'
 */
rajalCekListTaskIdBpjs.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalCekListTaskIdBpjs.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCekListTaskIdBpjs
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:793
 * @route '/rekam-medis/rajal/{kodebooking}/taskid/cek-bpjs'
 */
rajalCekListTaskIdBpjs.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalCekListTaskIdBpjs.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::syncAntrian
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3060
 * @route '/rekam-medis/rajal/{kodebooking}/sync'
 */
const syncAntrianc02043f1b299e2f45a1d22e5ceedf342 = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncAntrianc02043f1b299e2f45a1d22e5ceedf342.url(args, options),
    method: 'post',
})

syncAntrianc02043f1b299e2f45a1d22e5ceedf342.definition = {
    methods: ["post"],
    url: '/rekam-medis/rajal/{kodebooking}/sync',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::syncAntrian
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3060
 * @route '/rekam-medis/rajal/{kodebooking}/sync'
 */
syncAntrianc02043f1b299e2f45a1d22e5ceedf342.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return syncAntrianc02043f1b299e2f45a1d22e5ceedf342.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::syncAntrian
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3060
 * @route '/rekam-medis/rajal/{kodebooking}/sync'
 */
syncAntrianc02043f1b299e2f45a1d22e5ceedf342.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncAntrianc02043f1b299e2f45a1d22e5ceedf342.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::syncAntrian
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3060
 * @route '/casemix/{kodebooking}/sync'
 */
const syncAntrian59fa678842555fcf5edcf41cf9391853 = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncAntrian59fa678842555fcf5edcf41cf9391853.url(args, options),
    method: 'post',
})

syncAntrian59fa678842555fcf5edcf41cf9391853.definition = {
    methods: ["post"],
    url: '/casemix/{kodebooking}/sync',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::syncAntrian
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3060
 * @route '/casemix/{kodebooking}/sync'
 */
syncAntrian59fa678842555fcf5edcf41cf9391853.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return syncAntrian59fa678842555fcf5edcf41cf9391853.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::syncAntrian
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3060
 * @route '/casemix/{kodebooking}/sync'
 */
syncAntrian59fa678842555fcf5edcf41cf9391853.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncAntrian59fa678842555fcf5edcf41cf9391853.url(args, options),
    method: 'post',
})

/**
* Multiple routes resolve to \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::syncAntrian, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `syncAntrian['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
export const syncAntrian = {
    '/rekam-medis/rajal/{kodebooking}/sync': syncAntrianc02043f1b299e2f45a1d22e5ceedf342,
    '/casemix/{kodebooking}/sync': syncAntrian59fa678842555fcf5edcf41cf9391853,
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalAction
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1950
 * @route '/rekam-medis/rajal/{kodebooking}/action'
 */
export const rajalAction = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalAction.url(args, options),
    method: 'post',
})

rajalAction.definition = {
    methods: ["post"],
    url: '/rekam-medis/rajal/{kodebooking}/action',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalAction
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1950
 * @route '/rekam-medis/rajal/{kodebooking}/action'
 */
rajalAction.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalAction.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalAction
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1950
 * @route '/rekam-medis/rajal/{kodebooking}/action'
 */
rajalAction.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalAction.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalSaveAsesmen
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1333
 * @route '/rekam-medis/rajal/{kodebooking}/asesmen'
 */
export const rajalSaveAsesmen = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalSaveAsesmen.url(args, options),
    method: 'post',
})

rajalSaveAsesmen.definition = {
    methods: ["post"],
    url: '/rekam-medis/rajal/{kodebooking}/asesmen',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalSaveAsesmen
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1333
 * @route '/rekam-medis/rajal/{kodebooking}/asesmen'
 */
rajalSaveAsesmen.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalSaveAsesmen.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalSaveAsesmen
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1333
 * @route '/rekam-medis/rajal/{kodebooking}/asesmen'
 */
rajalSaveAsesmen.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalSaveAsesmen.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalSyncPatientIhs
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1587
 * @route '/rekam-medis/rajal/{kodebooking}/sync-patient-ihs'
 */
export const rajalSyncPatientIhs = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalSyncPatientIhs.url(args, options),
    method: 'post',
})

rajalSyncPatientIhs.definition = {
    methods: ["post"],
    url: '/rekam-medis/rajal/{kodebooking}/sync-patient-ihs',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalSyncPatientIhs
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1587
 * @route '/rekam-medis/rajal/{kodebooking}/sync-patient-ihs'
 */
rajalSyncPatientIhs.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalSyncPatientIhs.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalSyncPatientIhs
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1587
 * @route '/rekam-medis/rajal/{kodebooking}/sync-patient-ihs'
 */
rajalSyncPatientIhs.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalSyncPatientIhs.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalRegisterPatientSatusehat
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1648
 * @route '/rekam-medis/rajal/{kodebooking}/register-patient-satusehat'
 */
export const rajalRegisterPatientSatusehat = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalRegisterPatientSatusehat.url(args, options),
    method: 'post',
})

rajalRegisterPatientSatusehat.definition = {
    methods: ["post"],
    url: '/rekam-medis/rajal/{kodebooking}/register-patient-satusehat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalRegisterPatientSatusehat
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1648
 * @route '/rekam-medis/rajal/{kodebooking}/register-patient-satusehat'
 */
rajalRegisterPatientSatusehat.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalRegisterPatientSatusehat.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalRegisterPatientSatusehat
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1648
 * @route '/rekam-medis/rajal/{kodebooking}/register-patient-satusehat'
 */
rajalRegisterPatientSatusehat.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalRegisterPatientSatusehat.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalWilayah
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1628
 * @route '/rekam-medis/rajal/wilayah'
 */
export const rajalWilayah = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalWilayah.url(options),
    method: 'get',
})

rajalWilayah.definition = {
    methods: ["get","head"],
    url: '/rekam-medis/rajal/wilayah',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalWilayah
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1628
 * @route '/rekam-medis/rajal/wilayah'
 */
rajalWilayah.url = (options?: RouteQueryOptions) => {
    return rajalWilayah.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalWilayah
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1628
 * @route '/rekam-medis/rajal/wilayah'
 */
rajalWilayah.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalWilayah.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalWilayah
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1628
 * @route '/rekam-medis/rajal/wilayah'
 */
rajalWilayah.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajalWilayah.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalKirimBundleSatusehat
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1746
 * @route '/rekam-medis/rajal/{kodebooking}/kirim-bundle-satusehat'
 */
export const rajalKirimBundleSatusehat = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalKirimBundleSatusehat.url(args, options),
    method: 'post',
})

rajalKirimBundleSatusehat.definition = {
    methods: ["post"],
    url: '/rekam-medis/rajal/{kodebooking}/kirim-bundle-satusehat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalKirimBundleSatusehat
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1746
 * @route '/rekam-medis/rajal/{kodebooking}/kirim-bundle-satusehat'
 */
rajalKirimBundleSatusehat.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalKirimBundleSatusehat.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalKirimBundleSatusehat
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1746
 * @route '/rekam-medis/rajal/{kodebooking}/kirim-bundle-satusehat'
 */
rajalKirimBundleSatusehat.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalKirimBundleSatusehat.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariIcd9
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1772
 * @route '/rekam-medis/rajal/{kodebooking}/cari-icd9'
 */
export const rajalCariIcd9 = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalCariIcd9.url(args, options),
    method: 'get',
})

rajalCariIcd9.definition = {
    methods: ["get","head"],
    url: '/rekam-medis/rajal/{kodebooking}/cari-icd9',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariIcd9
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1772
 * @route '/rekam-medis/rajal/{kodebooking}/cari-icd9'
 */
rajalCariIcd9.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalCariIcd9.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariIcd9
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1772
 * @route '/rekam-medis/rajal/{kodebooking}/cari-icd9'
 */
rajalCariIcd9.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalCariIcd9.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariIcd9
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1772
 * @route '/rekam-medis/rajal/{kodebooking}/cari-icd9'
 */
rajalCariIcd9.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajalCariIcd9.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariIcd10
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1812
 * @route '/rekam-medis/rajal/{kodebooking}/cari-icd10'
 */
export const rajalCariIcd10 = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalCariIcd10.url(args, options),
    method: 'get',
})

rajalCariIcd10.definition = {
    methods: ["get","head"],
    url: '/rekam-medis/rajal/{kodebooking}/cari-icd10',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariIcd10
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1812
 * @route '/rekam-medis/rajal/{kodebooking}/cari-icd10'
 */
rajalCariIcd10.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalCariIcd10.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariIcd10
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1812
 * @route '/rekam-medis/rajal/{kodebooking}/cari-icd10'
 */
rajalCariIcd10.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalCariIcd10.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariIcd10
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1812
 * @route '/rekam-medis/rajal/{kodebooking}/cari-icd10'
 */
rajalCariIcd10.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajalCariIcd10.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariTerminologi
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1852
 * @route '/rekam-medis/rajal/{kodebooking}/cari-terminologi'
 */
export const rajalCariTerminologi = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalCariTerminologi.url(args, options),
    method: 'get',
})

rajalCariTerminologi.definition = {
    methods: ["get","head"],
    url: '/rekam-medis/rajal/{kodebooking}/cari-terminologi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariTerminologi
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1852
 * @route '/rekam-medis/rajal/{kodebooking}/cari-terminologi'
 */
rajalCariTerminologi.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalCariTerminologi.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariTerminologi
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1852
 * @route '/rekam-medis/rajal/{kodebooking}/cari-terminologi'
 */
rajalCariTerminologi.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalCariTerminologi.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariTerminologi
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1852
 * @route '/rekam-medis/rajal/{kodebooking}/cari-terminologi'
 */
rajalCariTerminologi.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajalCariTerminologi.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalIcare
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1986
 * @route '/rekam-medis/rajal/{kodebooking}/icare'
 */
export const rajalIcare = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalIcare.url(args, options),
    method: 'post',
})

rajalIcare.definition = {
    methods: ["post"],
    url: '/rekam-medis/rajal/{kodebooking}/icare',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalIcare
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1986
 * @route '/rekam-medis/rajal/{kodebooking}/icare'
 */
rajalIcare.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalIcare.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalIcare
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1986
 * @route '/rekam-medis/rajal/{kodebooking}/icare'
 */
rajalIcare.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalIcare.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalLayananList
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2246
 * @route '/rekam-medis/rajal/{kodebooking}/layanan'
 */
export const rajalLayananList = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalLayananList.url(args, options),
    method: 'get',
})

rajalLayananList.definition = {
    methods: ["get","head"],
    url: '/rekam-medis/rajal/{kodebooking}/layanan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalLayananList
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2246
 * @route '/rekam-medis/rajal/{kodebooking}/layanan'
 */
rajalLayananList.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalLayananList.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalLayananList
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2246
 * @route '/rekam-medis/rajal/{kodebooking}/layanan'
 */
rajalLayananList.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalLayananList.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalLayananList
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2246
 * @route '/rekam-medis/rajal/{kodebooking}/layanan'
 */
rajalLayananList.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajalLayananList.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariTindakan
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2285
 * @route '/rekam-medis/rajal/{kodebooking}/layanan/cari-tindakan'
 */
export const rajalCariTindakan = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalCariTindakan.url(args, options),
    method: 'get',
})

rajalCariTindakan.definition = {
    methods: ["get","head"],
    url: '/rekam-medis/rajal/{kodebooking}/layanan/cari-tindakan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariTindakan
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2285
 * @route '/rekam-medis/rajal/{kodebooking}/layanan/cari-tindakan'
 */
rajalCariTindakan.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalCariTindakan.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariTindakan
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2285
 * @route '/rekam-medis/rajal/{kodebooking}/layanan/cari-tindakan'
 */
rajalCariTindakan.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalCariTindakan.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariTindakan
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2285
 * @route '/rekam-medis/rajal/{kodebooking}/layanan/cari-tindakan'
 */
rajalCariTindakan.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajalCariTindakan.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariBmhp
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2310
 * @route '/rekam-medis/rajal/{kodebooking}/layanan/cari-bmhp'
 */
export const rajalCariBmhp = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalCariBmhp.url(args, options),
    method: 'get',
})

rajalCariBmhp.definition = {
    methods: ["get","head"],
    url: '/rekam-medis/rajal/{kodebooking}/layanan/cari-bmhp',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariBmhp
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2310
 * @route '/rekam-medis/rajal/{kodebooking}/layanan/cari-bmhp'
 */
rajalCariBmhp.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalCariBmhp.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariBmhp
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2310
 * @route '/rekam-medis/rajal/{kodebooking}/layanan/cari-bmhp'
 */
rajalCariBmhp.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalCariBmhp.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariBmhp
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2310
 * @route '/rekam-medis/rajal/{kodebooking}/layanan/cari-bmhp'
 */
rajalCariBmhp.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajalCariBmhp.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalLayananStore
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2336
 * @route '/rekam-medis/rajal/{kodebooking}/layanan'
 */
export const rajalLayananStore = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalLayananStore.url(args, options),
    method: 'post',
})

rajalLayananStore.definition = {
    methods: ["post"],
    url: '/rekam-medis/rajal/{kodebooking}/layanan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalLayananStore
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2336
 * @route '/rekam-medis/rajal/{kodebooking}/layanan'
 */
rajalLayananStore.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalLayananStore.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalLayananStore
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2336
 * @route '/rekam-medis/rajal/{kodebooking}/layanan'
 */
rajalLayananStore.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalLayananStore.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalLayananUpdate
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2466
 * @route '/rekam-medis/rajal/{kodebooking}/layanan/{layanan}'
 */
export const rajalLayananUpdate = (args: { kodebooking: string | number, layanan: number | { id: number } } | [kodebooking: string | number, layanan: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: rajalLayananUpdate.url(args, options),
    method: 'patch',
})

rajalLayananUpdate.definition = {
    methods: ["patch"],
    url: '/rekam-medis/rajal/{kodebooking}/layanan/{layanan}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalLayananUpdate
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2466
 * @route '/rekam-medis/rajal/{kodebooking}/layanan/{layanan}'
 */
rajalLayananUpdate.url = (args: { kodebooking: string | number, layanan: number | { id: number } } | [kodebooking: string | number, layanan: number | { id: number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                    layanan: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                                layanan: typeof args.layanan === 'object'
                ? args.layanan.id
                : args.layanan,
                }

    return rajalLayananUpdate.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace('{layanan}', parsedArgs.layanan.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalLayananUpdate
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2466
 * @route '/rekam-medis/rajal/{kodebooking}/layanan/{layanan}'
 */
rajalLayananUpdate.patch = (args: { kodebooking: string | number, layanan: number | { id: number } } | [kodebooking: string | number, layanan: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: rajalLayananUpdate.url(args, options),
    method: 'patch',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalLayananDestroy
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2556
 * @route '/rekam-medis/rajal/{kodebooking}/layanan/{layanan}'
 */
export const rajalLayananDestroy = (args: { kodebooking: string | number, layanan: number | { id: number } } | [kodebooking: string | number, layanan: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: rajalLayananDestroy.url(args, options),
    method: 'delete',
})

rajalLayananDestroy.definition = {
    methods: ["delete"],
    url: '/rekam-medis/rajal/{kodebooking}/layanan/{layanan}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalLayananDestroy
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2556
 * @route '/rekam-medis/rajal/{kodebooking}/layanan/{layanan}'
 */
rajalLayananDestroy.url = (args: { kodebooking: string | number, layanan: number | { id: number } } | [kodebooking: string | number, layanan: number | { id: number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                    layanan: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                                layanan: typeof args.layanan === 'object'
                ? args.layanan.id
                : args.layanan,
                }

    return rajalLayananDestroy.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace('{layanan}', parsedArgs.layanan.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalLayananDestroy
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2556
 * @route '/rekam-medis/rajal/{kodebooking}/layanan/{layanan}'
 */
rajalLayananDestroy.delete = (args: { kodebooking: string | number, layanan: number | { id: number } } | [kodebooking: string | number, layanan: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: rajalLayananDestroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalBerkasBpjsDetail
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2608
 * @route '/rekam-medis/rajal/{kodebooking}/berkas-bpjs'
 */
export const rajalBerkasBpjsDetail = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalBerkasBpjsDetail.url(args, options),
    method: 'get',
})

rajalBerkasBpjsDetail.definition = {
    methods: ["get","head"],
    url: '/rekam-medis/rajal/{kodebooking}/berkas-bpjs',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalBerkasBpjsDetail
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2608
 * @route '/rekam-medis/rajal/{kodebooking}/berkas-bpjs'
 */
rajalBerkasBpjsDetail.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalBerkasBpjsDetail.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalBerkasBpjsDetail
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2608
 * @route '/rekam-medis/rajal/{kodebooking}/berkas-bpjs'
 */
rajalBerkasBpjsDetail.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalBerkasBpjsDetail.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalBerkasBpjsDetail
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2608
 * @route '/rekam-medis/rajal/{kodebooking}/berkas-bpjs'
 */
rajalBerkasBpjsDetail.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajalBerkasBpjsDetail.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalBpjsPeserta
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2674
 * @route '/rekam-medis/rajal/{kodebooking}/berkas-bpjs/peserta'
 */
export const rajalBpjsPeserta = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalBpjsPeserta.url(args, options),
    method: 'post',
})

rajalBpjsPeserta.definition = {
    methods: ["post"],
    url: '/rekam-medis/rajal/{kodebooking}/berkas-bpjs/peserta',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalBpjsPeserta
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2674
 * @route '/rekam-medis/rajal/{kodebooking}/berkas-bpjs/peserta'
 */
rajalBpjsPeserta.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalBpjsPeserta.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalBpjsPeserta
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2674
 * @route '/rekam-medis/rajal/{kodebooking}/berkas-bpjs/peserta'
 */
rajalBpjsPeserta.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalBpjsPeserta.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalBpjsRujukan
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2709
 * @route '/rekam-medis/rajal/{kodebooking}/berkas-bpjs/rujukan'
 */
export const rajalBpjsRujukan = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalBpjsRujukan.url(args, options),
    method: 'post',
})

rajalBpjsRujukan.definition = {
    methods: ["post"],
    url: '/rekam-medis/rajal/{kodebooking}/berkas-bpjs/rujukan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalBpjsRujukan
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2709
 * @route '/rekam-medis/rajal/{kodebooking}/berkas-bpjs/rujukan'
 */
rajalBpjsRujukan.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalBpjsRujukan.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalBpjsRujukan
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2709
 * @route '/rekam-medis/rajal/{kodebooking}/berkas-bpjs/rujukan'
 */
rajalBpjsRujukan.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalBpjsRujukan.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalBpjsSepHistori
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2757
 * @route '/rekam-medis/rajal/{kodebooking}/berkas-bpjs/sep-histori'
 */
export const rajalBpjsSepHistori = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalBpjsSepHistori.url(args, options),
    method: 'post',
})

rajalBpjsSepHistori.definition = {
    methods: ["post"],
    url: '/rekam-medis/rajal/{kodebooking}/berkas-bpjs/sep-histori',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalBpjsSepHistori
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2757
 * @route '/rekam-medis/rajal/{kodebooking}/berkas-bpjs/sep-histori'
 */
rajalBpjsSepHistori.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalBpjsSepHistori.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalBpjsSepHistori
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2757
 * @route '/rekam-medis/rajal/{kodebooking}/berkas-bpjs/sep-histori'
 */
rajalBpjsSepHistori.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalBpjsSepHistori.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalBpjsHapusSep
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2796
 * @route '/rekam-medis/rajal/{kodebooking}/berkas-bpjs/sep'
 */
export const rajalBpjsHapusSep = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: rajalBpjsHapusSep.url(args, options),
    method: 'delete',
})

rajalBpjsHapusSep.definition = {
    methods: ["delete"],
    url: '/rekam-medis/rajal/{kodebooking}/berkas-bpjs/sep',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalBpjsHapusSep
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2796
 * @route '/rekam-medis/rajal/{kodebooking}/berkas-bpjs/sep'
 */
rajalBpjsHapusSep.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalBpjsHapusSep.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalBpjsHapusSep
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2796
 * @route '/rekam-medis/rajal/{kodebooking}/berkas-bpjs/sep'
 */
rajalBpjsHapusSep.delete = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: rajalBpjsHapusSep.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangShow
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3117
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang'
 */
export const rajalPenunjangShow = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalPenunjangShow.url(args, options),
    method: 'get',
})

rajalPenunjangShow.definition = {
    methods: ["get","head"],
    url: '/rekam-medis/rajal/{kodebooking}/penunjang',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangShow
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3117
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang'
 */
rajalPenunjangShow.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalPenunjangShow.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangShow
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3117
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang'
 */
rajalPenunjangShow.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalPenunjangShow.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangShow
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3117
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang'
 */
rajalPenunjangShow.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajalPenunjangShow.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangSaveExpertise
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3131
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/expertise'
 */
export const rajalPenunjangSaveExpertise = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalPenunjangSaveExpertise.url(args, options),
    method: 'post',
})

rajalPenunjangSaveExpertise.definition = {
    methods: ["post"],
    url: '/rekam-medis/rajal/{kodebooking}/penunjang/expertise',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangSaveExpertise
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3131
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/expertise'
 */
rajalPenunjangSaveExpertise.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalPenunjangSaveExpertise.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangSaveExpertise
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3131
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/expertise'
 */
rajalPenunjangSaveExpertise.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalPenunjangSaveExpertise.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangUploadBerkas
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3178
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/berkas'
 */
export const rajalPenunjangUploadBerkas = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalPenunjangUploadBerkas.url(args, options),
    method: 'post',
})

rajalPenunjangUploadBerkas.definition = {
    methods: ["post"],
    url: '/rekam-medis/rajal/{kodebooking}/penunjang/berkas',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangUploadBerkas
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3178
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/berkas'
 */
rajalPenunjangUploadBerkas.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajalPenunjangUploadBerkas.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangUploadBerkas
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3178
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/berkas'
 */
rajalPenunjangUploadBerkas.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalPenunjangUploadBerkas.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangDeleteBerkas
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3226
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/berkas/{berkas}'
 */
export const rajalPenunjangDeleteBerkas = (args: { kodebooking: string | number, berkas: string | number } | [kodebooking: string | number, berkas: string | number ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: rajalPenunjangDeleteBerkas.url(args, options),
    method: 'delete',
})

rajalPenunjangDeleteBerkas.definition = {
    methods: ["delete"],
    url: '/rekam-medis/rajal/{kodebooking}/penunjang/berkas/{berkas}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangDeleteBerkas
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3226
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/berkas/{berkas}'
 */
rajalPenunjangDeleteBerkas.url = (args: { kodebooking: string | number, berkas: string | number } | [kodebooking: string | number, berkas: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                    berkas: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                                berkas: args.berkas,
                }

    return rajalPenunjangDeleteBerkas.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace('{berkas}', parsedArgs.berkas.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangDeleteBerkas
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3226
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/berkas/{berkas}'
 */
rajalPenunjangDeleteBerkas.delete = (args: { kodebooking: string | number, berkas: string | number } | [kodebooking: string | number, berkas: string | number ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: rajalPenunjangDeleteBerkas.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangHasilIndex
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3253
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}'
 */
export const rajalPenunjangHasilIndex = (args: { kodebooking: string | number, jenis: string | number } | [kodebooking: string | number, jenis: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalPenunjangHasilIndex.url(args, options),
    method: 'get',
})

rajalPenunjangHasilIndex.definition = {
    methods: ["get","head"],
    url: '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangHasilIndex
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3253
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}'
 */
rajalPenunjangHasilIndex.url = (args: { kodebooking: string | number, jenis: string | number } | [kodebooking: string | number, jenis: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                    jenis: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                                jenis: args.jenis,
                }

    return rajalPenunjangHasilIndex.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace('{jenis}', parsedArgs.jenis.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangHasilIndex
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3253
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}'
 */
rajalPenunjangHasilIndex.get = (args: { kodebooking: string | number, jenis: string | number } | [kodebooking: string | number, jenis: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalPenunjangHasilIndex.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangHasilIndex
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3253
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}'
 */
rajalPenunjangHasilIndex.head = (args: { kodebooking: string | number, jenis: string | number } | [kodebooking: string | number, jenis: string | number ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajalPenunjangHasilIndex.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangHasilStore
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3339
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}'
 */
export const rajalPenunjangHasilStore = (args: { kodebooking: string | number, jenis: string | number } | [kodebooking: string | number, jenis: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalPenunjangHasilStore.url(args, options),
    method: 'post',
})

rajalPenunjangHasilStore.definition = {
    methods: ["post"],
    url: '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangHasilStore
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3339
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}'
 */
rajalPenunjangHasilStore.url = (args: { kodebooking: string | number, jenis: string | number } | [kodebooking: string | number, jenis: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                    jenis: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                                jenis: args.jenis,
                }

    return rajalPenunjangHasilStore.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace('{jenis}', parsedArgs.jenis.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangHasilStore
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3339
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}'
 */
rajalPenunjangHasilStore.post = (args: { kodebooking: string | number, jenis: string | number } | [kodebooking: string | number, jenis: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalPenunjangHasilStore.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangHasilDestroy
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3429
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}/{id}'
 */
export const rajalPenunjangHasilDestroy = (args: { kodebooking: string | number, jenis: string | number, id: string | number } | [kodebooking: string | number, jenis: string | number, id: string | number ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: rajalPenunjangHasilDestroy.url(args, options),
    method: 'delete',
})

rajalPenunjangHasilDestroy.definition = {
    methods: ["delete"],
    url: '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangHasilDestroy
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3429
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}/{id}'
 */
rajalPenunjangHasilDestroy.url = (args: { kodebooking: string | number, jenis: string | number, id: string | number } | [kodebooking: string | number, jenis: string | number, id: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                    jenis: args[1],
                    id: args[2],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                                jenis: args.jenis,
                                id: args.id,
                }

    return rajalPenunjangHasilDestroy.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace('{jenis}', parsedArgs.jenis.toString())
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalPenunjangHasilDestroy
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3429
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}/{id}'
 */
rajalPenunjangHasilDestroy.delete = (args: { kodebooking: string | number, jenis: string | number, id: string | number } | [kodebooking: string | number, jenis: string | number, id: string | number ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: rajalPenunjangHasilDestroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranap
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2848
 * @route '/rekam-medis/ranap'
 */
export const ranap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(options),
    method: 'get',
})

ranap.definition = {
    methods: ["get","head"],
    url: '/rekam-medis/ranap',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranap
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2848
 * @route '/rekam-medis/ranap'
 */
ranap.url = (options?: RouteQueryOptions) => {
    return ranap.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranap
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2848
 * @route '/rekam-medis/ranap'
 */
ranap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranap
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2848
 * @route '/rekam-medis/ranap'
 */
ranap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ranap.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranapEdit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2907
 * @route '/rekam-medis/ranap/edit/{kodebooking}'
 */
export const ranapEdit = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranapEdit.url(args, options),
    method: 'get',
})

ranapEdit.definition = {
    methods: ["get","head"],
    url: '/rekam-medis/ranap/edit/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranapEdit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2907
 * @route '/rekam-medis/ranap/edit/{kodebooking}'
 */
ranapEdit.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return ranapEdit.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranapEdit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2907
 * @route '/rekam-medis/ranap/edit/{kodebooking}'
 */
ranapEdit.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranapEdit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranapEdit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2907
 * @route '/rekam-medis/ranap/edit/{kodebooking}'
 */
ranapEdit.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ranapEdit.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranapBatal
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2961
 * @route '/rekam-medis/ranap/{kodebooking}/batal'
 */
export const ranapBatal = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: ranapBatal.url(args, options),
    method: 'post',
})

ranapBatal.definition = {
    methods: ["post"],
    url: '/rekam-medis/ranap/{kodebooking}/batal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranapBatal
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2961
 * @route '/rekam-medis/ranap/{kodebooking}/batal'
 */
ranapBatal.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return ranapBatal.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranapBatal
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2961
 * @route '/rekam-medis/ranap/{kodebooking}/batal'
 */
ranapBatal.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: ranapBatal.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::casemix
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2976
 * @route '/casemix'
 */
export const casemix = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: casemix.url(options),
    method: 'get',
})

casemix.definition = {
    methods: ["get","head"],
    url: '/casemix',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::casemix
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2976
 * @route '/casemix'
 */
casemix.url = (options?: RouteQueryOptions) => {
    return casemix.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::casemix
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2976
 * @route '/casemix'
 */
casemix.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: casemix.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::casemix
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2976
 * @route '/casemix'
 */
casemix.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: casemix.url(options),
    method: 'head',
})
const RekamMedisRiltController = { igd, igdDetail, igdSave, rajal, rajalEdit, rajalResepPreview, rajalTaskMonitor, rajalSaveTaskId, rajalCekListTaskIdBpjs, syncAntrian, rajalAction, rajalSaveAsesmen, rajalSyncPatientIhs, rajalRegisterPatientSatusehat, rajalWilayah, rajalKirimBundleSatusehat, rajalCariIcd9, rajalCariIcd10, rajalCariTerminologi, rajalIcare, rajalLayananList, rajalCariTindakan, rajalCariBmhp, rajalLayananStore, rajalLayananUpdate, rajalLayananDestroy, rajalBerkasBpjsDetail, rajalBpjsPeserta, rajalBpjsRujukan, rajalBpjsSepHistori, rajalBpjsHapusSep, rajalPenunjangShow, rajalPenunjangSaveExpertise, rajalPenunjangUploadBerkas, rajalPenunjangDeleteBerkas, rajalPenunjangHasilIndex, rajalPenunjangHasilStore, rajalPenunjangHasilDestroy, ranap, ranapEdit, ranapBatal, casemix }

export default RekamMedisRiltController