import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Livewire\Igd\KasirIgdProses::__invoke
 * @see app/Livewire/Igd/KasirIgdProses.php:7
 * @route '/rajal/kasir/proses/{kodebooking}'
 */
const KasirIgdProsesebe110d7a0d18e45d9e9817202dcaaed = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KasirIgdProsesebe110d7a0d18e45d9e9817202dcaaed.url(args, options),
    method: 'get',
})

KasirIgdProsesebe110d7a0d18e45d9e9817202dcaaed.definition = {
    methods: ["get","head"],
    url: '/rajal/kasir/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Igd\KasirIgdProses::__invoke
 * @see app/Livewire/Igd/KasirIgdProses.php:7
 * @route '/rajal/kasir/proses/{kodebooking}'
 */
KasirIgdProsesebe110d7a0d18e45d9e9817202dcaaed.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return KasirIgdProsesebe110d7a0d18e45d9e9817202dcaaed.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Igd\KasirIgdProses::__invoke
 * @see app/Livewire/Igd/KasirIgdProses.php:7
 * @route '/rajal/kasir/proses/{kodebooking}'
 */
KasirIgdProsesebe110d7a0d18e45d9e9817202dcaaed.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KasirIgdProsesebe110d7a0d18e45d9e9817202dcaaed.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Igd\KasirIgdProses::__invoke
 * @see app/Livewire/Igd/KasirIgdProses.php:7
 * @route '/rajal/kasir/proses/{kodebooking}'
 */
KasirIgdProsesebe110d7a0d18e45d9e9817202dcaaed.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: KasirIgdProsesebe110d7a0d18e45d9e9817202dcaaed.url(args, options),
    method: 'head',
})

    /**
* @see \App\Livewire\Igd\KasirIgdProses::__invoke
 * @see app/Livewire/Igd/KasirIgdProses.php:7
 * @route '/igd/kasir/proses/{kodebooking}'
 */
const KasirIgdProses17022743822bab996622abc70f71f3a1 = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KasirIgdProses17022743822bab996622abc70f71f3a1.url(args, options),
    method: 'get',
})

KasirIgdProses17022743822bab996622abc70f71f3a1.definition = {
    methods: ["get","head"],
    url: '/igd/kasir/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Igd\KasirIgdProses::__invoke
 * @see app/Livewire/Igd/KasirIgdProses.php:7
 * @route '/igd/kasir/proses/{kodebooking}'
 */
KasirIgdProses17022743822bab996622abc70f71f3a1.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return KasirIgdProses17022743822bab996622abc70f71f3a1.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Igd\KasirIgdProses::__invoke
 * @see app/Livewire/Igd/KasirIgdProses.php:7
 * @route '/igd/kasir/proses/{kodebooking}'
 */
KasirIgdProses17022743822bab996622abc70f71f3a1.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KasirIgdProses17022743822bab996622abc70f71f3a1.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Igd\KasirIgdProses::__invoke
 * @see app/Livewire/Igd/KasirIgdProses.php:7
 * @route '/igd/kasir/proses/{kodebooking}'
 */
KasirIgdProses17022743822bab996622abc70f71f3a1.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: KasirIgdProses17022743822bab996622abc70f71f3a1.url(args, options),
    method: 'head',
})

    /**
* @see \App\Livewire\Igd\KasirIgdProses::__invoke
 * @see app/Livewire/Igd/KasirIgdProses.php:7
 * @route '/ranap/kasir/proses/{kodebooking}'
 */
const KasirIgdProses5a1de13b80d8b9490f864bdc032f05fb = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KasirIgdProses5a1de13b80d8b9490f864bdc032f05fb.url(args, options),
    method: 'get',
})

KasirIgdProses5a1de13b80d8b9490f864bdc032f05fb.definition = {
    methods: ["get","head"],
    url: '/ranap/kasir/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Igd\KasirIgdProses::__invoke
 * @see app/Livewire/Igd/KasirIgdProses.php:7
 * @route '/ranap/kasir/proses/{kodebooking}'
 */
KasirIgdProses5a1de13b80d8b9490f864bdc032f05fb.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return KasirIgdProses5a1de13b80d8b9490f864bdc032f05fb.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Igd\KasirIgdProses::__invoke
 * @see app/Livewire/Igd/KasirIgdProses.php:7
 * @route '/ranap/kasir/proses/{kodebooking}'
 */
KasirIgdProses5a1de13b80d8b9490f864bdc032f05fb.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KasirIgdProses5a1de13b80d8b9490f864bdc032f05fb.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Igd\KasirIgdProses::__invoke
 * @see app/Livewire/Igd/KasirIgdProses.php:7
 * @route '/ranap/kasir/proses/{kodebooking}'
 */
KasirIgdProses5a1de13b80d8b9490f864bdc032f05fb.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: KasirIgdProses5a1de13b80d8b9490f864bdc032f05fb.url(args, options),
    method: 'head',
})

    /**
* @see \App\Livewire\Igd\KasirIgdProses::__invoke
 * @see app/Livewire/Igd/KasirIgdProses.php:7
 * @route '/pelayanan-kasir/proses/{kodebooking}'
 */
const KasirIgdProses80ffa3867d2d15e3d8395020b8060735 = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KasirIgdProses80ffa3867d2d15e3d8395020b8060735.url(args, options),
    method: 'get',
})

KasirIgdProses80ffa3867d2d15e3d8395020b8060735.definition = {
    methods: ["get","head"],
    url: '/pelayanan-kasir/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Igd\KasirIgdProses::__invoke
 * @see app/Livewire/Igd/KasirIgdProses.php:7
 * @route '/pelayanan-kasir/proses/{kodebooking}'
 */
KasirIgdProses80ffa3867d2d15e3d8395020b8060735.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return KasirIgdProses80ffa3867d2d15e3d8395020b8060735.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Igd\KasirIgdProses::__invoke
 * @see app/Livewire/Igd/KasirIgdProses.php:7
 * @route '/pelayanan-kasir/proses/{kodebooking}'
 */
KasirIgdProses80ffa3867d2d15e3d8395020b8060735.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KasirIgdProses80ffa3867d2d15e3d8395020b8060735.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Igd\KasirIgdProses::__invoke
 * @see app/Livewire/Igd/KasirIgdProses.php:7
 * @route '/pelayanan-kasir/proses/{kodebooking}'
 */
KasirIgdProses80ffa3867d2d15e3d8395020b8060735.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: KasirIgdProses80ffa3867d2d15e3d8395020b8060735.url(args, options),
    method: 'head',
})

/**
* Multiple routes resolve to \App\Livewire\Igd\KasirIgdProses::KasirIgdProses, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `KasirIgdProses['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
const KasirIgdProses = {
    '/rajal/kasir/proses/{kodebooking}': KasirIgdProsesebe110d7a0d18e45d9e9817202dcaaed,
    '/igd/kasir/proses/{kodebooking}': KasirIgdProses17022743822bab996622abc70f71f3a1,
    '/ranap/kasir/proses/{kodebooking}': KasirIgdProses5a1de13b80d8b9490f864bdc032f05fb,
    '/pelayanan-kasir/proses/{kodebooking}': KasirIgdProses80ffa3867d2d15e3d8395020b8060735,
}

export default KasirIgdProses