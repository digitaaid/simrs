import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Livewire\Rajal\PendaftaranRajal::__invoke
 * @see app/Livewire/Rajal/PendaftaranRajal.php:7
 * @route '/rajal/pendaftaran'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rajal/pendaftaran',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rajal\PendaftaranRajal::__invoke
 * @see app/Livewire/Rajal/PendaftaranRajal.php:7
 * @route '/rajal/pendaftaran'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Rajal\PendaftaranRajal::__invoke
 * @see app/Livewire/Rajal/PendaftaranRajal.php:7
 * @route '/rajal/pendaftaran'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Rajal\PendaftaranRajal::__invoke
 * @see app/Livewire/Rajal/PendaftaranRajal.php:7
 * @route '/rajal/pendaftaran'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Rajal\PendaftaranRajalProses::__invoke
 * @see app/Livewire/Rajal/PendaftaranRajalProses.php:7
 * @route '/rajal/pendaftaran/proses/{kodebooking}'
 */
export const proses = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(args, options),
    method: 'get',
})

proses.definition = {
    methods: ["get","head"],
    url: '/rajal/pendaftaran/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rajal\PendaftaranRajalProses::__invoke
 * @see app/Livewire/Rajal/PendaftaranRajalProses.php:7
 * @route '/rajal/pendaftaran/proses/{kodebooking}'
 */
proses.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return proses.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Rajal\PendaftaranRajalProses::__invoke
 * @see app/Livewire/Rajal/PendaftaranRajalProses.php:7
 * @route '/rajal/pendaftaran/proses/{kodebooking}'
 */
proses.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Rajal\PendaftaranRajalProses::__invoke
 * @see app/Livewire/Rajal/PendaftaranRajalProses.php:7
 * @route '/rajal/pendaftaran/proses/{kodebooking}'
 */
proses.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: proses.url(args, options),
    method: 'head',
})

/**
* @see \App\Livewire\Jadwaldokter\JadwalDokterIndex::__invoke
 * @see app/Livewire/Jadwaldokter/JadwalDokterIndex.php:7
 * @route '/rajal/pendaftaran/jadwaldokter'
 */
export const jadwaldokter = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: jadwaldokter.url(options),
    method: 'get',
})

jadwaldokter.definition = {
    methods: ["get","head"],
    url: '/rajal/pendaftaran/jadwaldokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Jadwaldokter\JadwalDokterIndex::__invoke
 * @see app/Livewire/Jadwaldokter/JadwalDokterIndex.php:7
 * @route '/rajal/pendaftaran/jadwaldokter'
 */
jadwaldokter.url = (options?: RouteQueryOptions) => {
    return jadwaldokter.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Jadwaldokter\JadwalDokterIndex::__invoke
 * @see app/Livewire/Jadwaldokter/JadwalDokterIndex.php:7
 * @route '/rajal/pendaftaran/jadwaldokter'
 */
jadwaldokter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: jadwaldokter.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Jadwaldokter\JadwalDokterIndex::__invoke
 * @see app/Livewire/Jadwaldokter/JadwalDokterIndex.php:7
 * @route '/rajal/pendaftaran/jadwaldokter'
 */
jadwaldokter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: jadwaldokter.url(options),
    method: 'head',
})
const rajal = {
    index: Object.assign(index, index),
proses: Object.assign(proses, proses),
jadwaldokter: Object.assign(jadwaldokter, jadwaldokter),
}

export default rajal