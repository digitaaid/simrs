import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igd
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:46
 * @route '/rilt/rekam-medis/igd'
 */
export const igd = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(options),
    method: 'get',
})

igd.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/igd',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igd
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:46
 * @route '/rilt/rekam-medis/igd'
 */
igd.url = (options?: RouteQueryOptions) => {
    return igd.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igd
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:46
 * @route '/rilt/rekam-medis/igd'
 */
igd.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igd
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:46
 * @route '/rilt/rekam-medis/igd'
 */
igd.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: igd.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igdDetail
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:98
 * @route '/rilt/rekam-medis/igd/{kodebooking}'
 */
export const igdDetail = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igdDetail.url(args, options),
    method: 'get',
})

igdDetail.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/igd/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igdDetail
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:98
 * @route '/rilt/rekam-medis/igd/{kodebooking}'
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
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:98
 * @route '/rilt/rekam-medis/igd/{kodebooking}'
 */
igdDetail.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igdDetail.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igdDetail
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:98
 * @route '/rilt/rekam-medis/igd/{kodebooking}'
 */
igdDetail.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: igdDetail.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igdSave
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:187
 * @route '/rilt/rekam-medis/igd/{kodebooking}'
 */
export const igdSave = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: igdSave.url(args, options),
    method: 'post',
})

igdSave.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/igd/{kodebooking}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igdSave
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:187
 * @route '/rilt/rekam-medis/igd/{kodebooking}'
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
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:187
 * @route '/rilt/rekam-medis/igd/{kodebooking}'
 */
igdSave.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: igdSave.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajal
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:274
 * @route '/rilt/rekam-medis/rajal'
 */
export const rajal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal.url(options),
    method: 'get',
})

rajal.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/rajal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajal
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:274
 * @route '/rilt/rekam-medis/rajal'
 */
rajal.url = (options?: RouteQueryOptions) => {
    return rajal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajal
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:274
 * @route '/rilt/rekam-medis/rajal'
 */
rajal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajal
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:274
 * @route '/rilt/rekam-medis/rajal'
 */
rajal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajal.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalEdit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:796
 * @route '/rilt/rekam-medis/rajal/edit/{kodebooking}'
 */
export const rajalEdit = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalEdit.url(args, options),
    method: 'get',
})

rajalEdit.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/rajal/edit/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalEdit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:796
 * @route '/rilt/rekam-medis/rajal/edit/{kodebooking}'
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
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:796
 * @route '/rilt/rekam-medis/rajal/edit/{kodebooking}'
 */
rajalEdit.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalEdit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalEdit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:796
 * @route '/rilt/rekam-medis/rajal/edit/{kodebooking}'
 */
rajalEdit.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajalEdit.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalResepPreview
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:448
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/resep-preview'
 */
export const rajalResepPreview = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalResepPreview.url(args, options),
    method: 'get',
})

rajalResepPreview.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/resep-preview',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalResepPreview
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:448
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/resep-preview'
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
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:448
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/resep-preview'
 */
rajalResepPreview.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalResepPreview.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalResepPreview
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:448
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/resep-preview'
 */
rajalResepPreview.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajalResepPreview.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalTaskMonitor
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:624
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/task-monitor'
 */
export const rajalTaskMonitor = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalTaskMonitor.url(args, options),
    method: 'get',
})

rajalTaskMonitor.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/task-monitor',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalTaskMonitor
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:624
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/task-monitor'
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
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:624
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/task-monitor'
 */
rajalTaskMonitor.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalTaskMonitor.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalTaskMonitor
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:624
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/task-monitor'
 */
rajalTaskMonitor.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajalTaskMonitor.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalSaveTaskId
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1779
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/taskid'
 */
export const rajalSaveTaskId = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalSaveTaskId.url(args, options),
    method: 'post',
})

rajalSaveTaskId.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/taskid',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalSaveTaskId
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1779
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/taskid'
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
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1779
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/taskid'
 */
rajalSaveTaskId.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalSaveTaskId.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCekListTaskIdBpjs
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:757
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/taskid/cek-bpjs'
 */
export const rajalCekListTaskIdBpjs = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalCekListTaskIdBpjs.url(args, options),
    method: 'post',
})

rajalCekListTaskIdBpjs.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/taskid/cek-bpjs',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCekListTaskIdBpjs
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:757
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/taskid/cek-bpjs'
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
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:757
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/taskid/cek-bpjs'
 */
rajalCekListTaskIdBpjs.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalCekListTaskIdBpjs.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::syncAntrian
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2024
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/sync'
 */
const syncAntrian93a73966e9006b81ad77f55a2407e463 = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncAntrian93a73966e9006b81ad77f55a2407e463.url(args, options),
    method: 'post',
})

syncAntrian93a73966e9006b81ad77f55a2407e463.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/sync',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::syncAntrian
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2024
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/sync'
 */
syncAntrian93a73966e9006b81ad77f55a2407e463.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return syncAntrian93a73966e9006b81ad77f55a2407e463.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::syncAntrian
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2024
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/sync'
 */
syncAntrian93a73966e9006b81ad77f55a2407e463.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncAntrian93a73966e9006b81ad77f55a2407e463.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::syncAntrian
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2024
 * @route '/rilt/casemix/{kodebooking}/sync'
 */
const syncAntrian9e3651c1c0cb374a9afcb5874e2c40b2 = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncAntrian9e3651c1c0cb374a9afcb5874e2c40b2.url(args, options),
    method: 'post',
})

syncAntrian9e3651c1c0cb374a9afcb5874e2c40b2.definition = {
    methods: ["post"],
    url: '/rilt/casemix/{kodebooking}/sync',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::syncAntrian
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2024
 * @route '/rilt/casemix/{kodebooking}/sync'
 */
syncAntrian9e3651c1c0cb374a9afcb5874e2c40b2.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return syncAntrian9e3651c1c0cb374a9afcb5874e2c40b2.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::syncAntrian
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2024
 * @route '/rilt/casemix/{kodebooking}/sync'
 */
syncAntrian9e3651c1c0cb374a9afcb5874e2c40b2.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncAntrian9e3651c1c0cb374a9afcb5874e2c40b2.url(args, options),
    method: 'post',
})

/**
* Multiple routes resolve to \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::syncAntrian, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `syncAntrian['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
export const syncAntrian = {
    '/rilt/rekam-medis/rajal/{kodebooking}/sync': syncAntrian93a73966e9006b81ad77f55a2407e463,
    '/rilt/casemix/{kodebooking}/sync': syncAntrian9e3651c1c0cb374a9afcb5874e2c40b2,
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalAction
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1815
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/action'
 */
export const rajalAction = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalAction.url(args, options),
    method: 'post',
})

rajalAction.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/action',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalAction
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1815
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/action'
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
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1815
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/action'
 */
rajalAction.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalAction.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalSaveAsesmen
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1198
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/asesmen'
 */
export const rajalSaveAsesmen = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalSaveAsesmen.url(args, options),
    method: 'post',
})

rajalSaveAsesmen.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/asesmen',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalSaveAsesmen
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1198
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/asesmen'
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
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1198
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/asesmen'
 */
rajalSaveAsesmen.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalSaveAsesmen.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalSyncPatientIhs
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1452
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/sync-patient-ihs'
 */
export const rajalSyncPatientIhs = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalSyncPatientIhs.url(args, options),
    method: 'post',
})

rajalSyncPatientIhs.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/sync-patient-ihs',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalSyncPatientIhs
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1452
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/sync-patient-ihs'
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
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1452
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/sync-patient-ihs'
 */
rajalSyncPatientIhs.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalSyncPatientIhs.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalRegisterPatientSatusehat
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1513
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/register-patient-satusehat'
 */
export const rajalRegisterPatientSatusehat = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalRegisterPatientSatusehat.url(args, options),
    method: 'post',
})

rajalRegisterPatientSatusehat.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/register-patient-satusehat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalRegisterPatientSatusehat
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1513
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/register-patient-satusehat'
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
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1513
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/register-patient-satusehat'
 */
rajalRegisterPatientSatusehat.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalRegisterPatientSatusehat.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalWilayah
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1493
 * @route '/rilt/rekam-medis/rajal/wilayah'
 */
export const rajalWilayah = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalWilayah.url(options),
    method: 'get',
})

rajalWilayah.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/rajal/wilayah',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalWilayah
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1493
 * @route '/rilt/rekam-medis/rajal/wilayah'
 */
rajalWilayah.url = (options?: RouteQueryOptions) => {
    return rajalWilayah.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalWilayah
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1493
 * @route '/rilt/rekam-medis/rajal/wilayah'
 */
rajalWilayah.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalWilayah.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalWilayah
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1493
 * @route '/rilt/rekam-medis/rajal/wilayah'
 */
rajalWilayah.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajalWilayah.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalKirimBundleSatusehat
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1611
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/kirim-bundle-satusehat'
 */
export const rajalKirimBundleSatusehat = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalKirimBundleSatusehat.url(args, options),
    method: 'post',
})

rajalKirimBundleSatusehat.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/kirim-bundle-satusehat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalKirimBundleSatusehat
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1611
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/kirim-bundle-satusehat'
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
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1611
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/kirim-bundle-satusehat'
 */
rajalKirimBundleSatusehat.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rajalKirimBundleSatusehat.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariIcd9
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1637
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-icd9'
 */
export const rajalCariIcd9 = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalCariIcd9.url(args, options),
    method: 'get',
})

rajalCariIcd9.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/cari-icd9',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariIcd9
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1637
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-icd9'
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
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1637
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-icd9'
 */
rajalCariIcd9.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalCariIcd9.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariIcd9
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1637
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-icd9'
 */
rajalCariIcd9.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajalCariIcd9.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariIcd10
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1677
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-icd10'
 */
export const rajalCariIcd10 = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalCariIcd10.url(args, options),
    method: 'get',
})

rajalCariIcd10.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/cari-icd10',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariIcd10
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1677
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-icd10'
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
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1677
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-icd10'
 */
rajalCariIcd10.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalCariIcd10.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariIcd10
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1677
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-icd10'
 */
rajalCariIcd10.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajalCariIcd10.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariTerminologi
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1717
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-terminologi'
 */
export const rajalCariTerminologi = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalCariTerminologi.url(args, options),
    method: 'get',
})

rajalCariTerminologi.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/cari-terminologi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariTerminologi
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1717
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-terminologi'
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
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1717
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-terminologi'
 */
rajalCariTerminologi.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalCariTerminologi.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajalCariTerminologi
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1717
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-terminologi'
 */
rajalCariTerminologi.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajalCariTerminologi.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranap
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1851
 * @route '/rilt/rekam-medis/ranap'
 */
export const ranap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(options),
    method: 'get',
})

ranap.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/ranap',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranap
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1851
 * @route '/rilt/rekam-medis/ranap'
 */
ranap.url = (options?: RouteQueryOptions) => {
    return ranap.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranap
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1851
 * @route '/rilt/rekam-medis/ranap'
 */
ranap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranap
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1851
 * @route '/rilt/rekam-medis/ranap'
 */
ranap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ranap.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranapEdit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1910
 * @route '/rilt/rekam-medis/ranap/edit/{kodebooking}'
 */
export const ranapEdit = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranapEdit.url(args, options),
    method: 'get',
})

ranapEdit.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/ranap/edit/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranapEdit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1910
 * @route '/rilt/rekam-medis/ranap/edit/{kodebooking}'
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
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1910
 * @route '/rilt/rekam-medis/ranap/edit/{kodebooking}'
 */
ranapEdit.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranapEdit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranapEdit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1910
 * @route '/rilt/rekam-medis/ranap/edit/{kodebooking}'
 */
ranapEdit.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ranapEdit.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranapBatal
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1964
 * @route '/rilt/rekam-medis/ranap/{kodebooking}/batal'
 */
export const ranapBatal = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: ranapBatal.url(args, options),
    method: 'post',
})

ranapBatal.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/ranap/{kodebooking}/batal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranapBatal
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1964
 * @route '/rilt/rekam-medis/ranap/{kodebooking}/batal'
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
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1964
 * @route '/rilt/rekam-medis/ranap/{kodebooking}/batal'
 */
ranapBatal.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: ranapBatal.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::casemix
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1979
 * @route '/rilt/casemix'
 */
export const casemix = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: casemix.url(options),
    method: 'get',
})

casemix.definition = {
    methods: ["get","head"],
    url: '/rilt/casemix',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::casemix
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1979
 * @route '/rilt/casemix'
 */
casemix.url = (options?: RouteQueryOptions) => {
    return casemix.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::casemix
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1979
 * @route '/rilt/casemix'
 */
casemix.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: casemix.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::casemix
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1979
 * @route '/rilt/casemix'
 */
casemix.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: casemix.url(options),
    method: 'head',
})
const RekamMedisRiltController = { igd, igdDetail, igdSave, rajal, rajalEdit, rajalResepPreview, rajalTaskMonitor, rajalSaveTaskId, rajalCekListTaskIdBpjs, syncAntrian, rajalAction, rajalSaveAsesmen, rajalSyncPatientIhs, rajalRegisterPatientSatusehat, rajalWilayah, rajalKirimBundleSatusehat, rajalCariIcd9, rajalCariIcd10, rajalCariTerminologi, ranap, ranapEdit, ranapBatal, casemix }

export default RekamMedisRiltController