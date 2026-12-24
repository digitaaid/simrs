import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
import taskidDf6a5b from './taskid'
import asesmen from './asesmen'
import layanan from './layanan'
import berkasBpjs from './berkas-bpjs'
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::edit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:804
 * @route '/rilt/rekam-medis/rajal/edit/{kodebooking}'
 */
export const edit = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/rajal/edit/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::edit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:804
 * @route '/rilt/rekam-medis/rajal/edit/{kodebooking}'
 */
edit.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return edit.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::edit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:804
 * @route '/rilt/rekam-medis/rajal/edit/{kodebooking}'
 */
edit.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::edit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:804
 * @route '/rilt/rekam-medis/rajal/edit/{kodebooking}'
 */
edit.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::resepPreview
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:455
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/resep-preview'
 */
export const resepPreview = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: resepPreview.url(args, options),
    method: 'get',
})

resepPreview.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/resep-preview',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::resepPreview
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:455
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/resep-preview'
 */
resepPreview.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return resepPreview.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::resepPreview
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:455
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/resep-preview'
 */
resepPreview.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: resepPreview.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::resepPreview
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:455
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/resep-preview'
 */
resepPreview.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: resepPreview.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::taskMonitor
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:632
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/task-monitor'
 */
export const taskMonitor = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: taskMonitor.url(args, options),
    method: 'get',
})

taskMonitor.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/task-monitor',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::taskMonitor
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:632
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/task-monitor'
 */
taskMonitor.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return taskMonitor.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::taskMonitor
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:632
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/task-monitor'
 */
taskMonitor.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: taskMonitor.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::taskMonitor
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:632
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/task-monitor'
 */
taskMonitor.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: taskMonitor.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::taskid
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1787
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/taskid'
 */
export const taskid = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: taskid.url(args, options),
    method: 'post',
})

taskid.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/taskid',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::taskid
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1787
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/taskid'
 */
taskid.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return taskid.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::taskid
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1787
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/taskid'
 */
taskid.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: taskid.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::sync
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2894
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/sync'
 */
export const sync = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sync.url(args, options),
    method: 'post',
})

sync.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/sync',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::sync
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2894
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/sync'
 */
sync.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return sync.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::sync
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2894
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/sync'
 */
sync.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sync.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::action
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1823
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/action'
 */
export const action = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action.url(args, options),
    method: 'post',
})

action.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/action',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::action
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1823
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/action'
 */
action.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return action.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::action
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1823
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/action'
 */
action.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::syncPatientIhs
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1460
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/sync-patient-ihs'
 */
export const syncPatientIhs = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncPatientIhs.url(args, options),
    method: 'post',
})

syncPatientIhs.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/sync-patient-ihs',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::syncPatientIhs
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1460
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/sync-patient-ihs'
 */
syncPatientIhs.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return syncPatientIhs.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::syncPatientIhs
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1460
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/sync-patient-ihs'
 */
syncPatientIhs.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncPatientIhs.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::registerPatientSatusehat
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1521
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/register-patient-satusehat'
 */
export const registerPatientSatusehat = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: registerPatientSatusehat.url(args, options),
    method: 'post',
})

registerPatientSatusehat.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/register-patient-satusehat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::registerPatientSatusehat
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1521
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/register-patient-satusehat'
 */
registerPatientSatusehat.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return registerPatientSatusehat.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::registerPatientSatusehat
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1521
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/register-patient-satusehat'
 */
registerPatientSatusehat.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: registerPatientSatusehat.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::wilayah
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1501
 * @route '/rilt/rekam-medis/rajal/wilayah'
 */
export const wilayah = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: wilayah.url(options),
    method: 'get',
})

wilayah.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/rajal/wilayah',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::wilayah
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1501
 * @route '/rilt/rekam-medis/rajal/wilayah'
 */
wilayah.url = (options?: RouteQueryOptions) => {
    return wilayah.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::wilayah
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1501
 * @route '/rilt/rekam-medis/rajal/wilayah'
 */
wilayah.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: wilayah.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::wilayah
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1501
 * @route '/rilt/rekam-medis/rajal/wilayah'
 */
wilayah.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: wilayah.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::kirimBundleSatusehat
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1619
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/kirim-bundle-satusehat'
 */
export const kirimBundleSatusehat = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: kirimBundleSatusehat.url(args, options),
    method: 'post',
})

kirimBundleSatusehat.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/kirim-bundle-satusehat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::kirimBundleSatusehat
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1619
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/kirim-bundle-satusehat'
 */
kirimBundleSatusehat.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return kirimBundleSatusehat.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::kirimBundleSatusehat
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1619
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/kirim-bundle-satusehat'
 */
kirimBundleSatusehat.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: kirimBundleSatusehat.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cariIcd9
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1645
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-icd9'
 */
export const cariIcd9 = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariIcd9.url(args, options),
    method: 'get',
})

cariIcd9.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/cari-icd9',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cariIcd9
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1645
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-icd9'
 */
cariIcd9.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return cariIcd9.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cariIcd9
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1645
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-icd9'
 */
cariIcd9.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariIcd9.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cariIcd9
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1645
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-icd9'
 */
cariIcd9.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariIcd9.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cariIcd10
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1685
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-icd10'
 */
export const cariIcd10 = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariIcd10.url(args, options),
    method: 'get',
})

cariIcd10.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/cari-icd10',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cariIcd10
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1685
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-icd10'
 */
cariIcd10.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return cariIcd10.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cariIcd10
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1685
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-icd10'
 */
cariIcd10.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariIcd10.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cariIcd10
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1685
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-icd10'
 */
cariIcd10.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariIcd10.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cariTerminologi
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1725
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-terminologi'
 */
export const cariTerminologi = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariTerminologi.url(args, options),
    method: 'get',
})

cariTerminologi.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/cari-terminologi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cariTerminologi
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1725
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-terminologi'
 */
cariTerminologi.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return cariTerminologi.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cariTerminologi
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1725
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-terminologi'
 */
cariTerminologi.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariTerminologi.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cariTerminologi
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1725
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/cari-terminologi'
 */
cariTerminologi.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariTerminologi.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::icare
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1859
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/icare'
 */
export const icare = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: icare.url(args, options),
    method: 'post',
})

icare.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/icare',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::icare
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1859
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/icare'
 */
icare.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return icare.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::icare
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1859
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/icare'
 */
icare.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: icare.url(args, options),
    method: 'post',
})
const rajal = {
    edit: Object.assign(edit, edit),
resepPreview: Object.assign(resepPreview, resepPreview),
taskMonitor: Object.assign(taskMonitor, taskMonitor),
taskid: Object.assign(taskid, taskidDf6a5b),
sync: Object.assign(sync, sync),
action: Object.assign(action, action),
asesmen: Object.assign(asesmen, asesmen),
syncPatientIhs: Object.assign(syncPatientIhs, syncPatientIhs),
registerPatientSatusehat: Object.assign(registerPatientSatusehat, registerPatientSatusehat),
wilayah: Object.assign(wilayah, wilayah),
kirimBundleSatusehat: Object.assign(kirimBundleSatusehat, kirimBundleSatusehat),
cariIcd9: Object.assign(cariIcd9, cariIcd9),
cariIcd10: Object.assign(cariIcd10, cariIcd10),
cariTerminologi: Object.assign(cariTerminologi, cariTerminologi),
icare: Object.assign(icare, icare),
layanan: Object.assign(layanan, layanan),
berkasBpjs: Object.assign(berkasBpjs, berkasBpjs),
}

export default rajal