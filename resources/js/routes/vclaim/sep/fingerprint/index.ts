import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::status
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1340
 * @route '/bpjs/vclaim/sep/fingerprint/status'
 */
export const status = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: status.url(options),
    method: 'post',
})

status.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/fingerprint/status',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::status
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1340
 * @route '/bpjs/vclaim/sep/fingerprint/status'
 */
status.url = (options?: RouteQueryOptions) => {
    return status.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::status
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1340
 * @route '/bpjs/vclaim/sep/fingerprint/status'
 */
status.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: status.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::list
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1369
 * @route '/bpjs/vclaim/sep/fingerprint/list'
 */
export const list = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: list.url(options),
    method: 'post',
})

list.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/fingerprint/list',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::list
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1369
 * @route '/bpjs/vclaim/sep/fingerprint/list'
 */
list.url = (options?: RouteQueryOptions) => {
    return list.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::list
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1369
 * @route '/bpjs/vclaim/sep/fingerprint/list'
 */
list.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: list.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::randomQuestion
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1399
 * @route '/bpjs/vclaim/sep/fingerprint/random-question'
 */
export const randomQuestion = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: randomQuestion.url(options),
    method: 'post',
})

randomQuestion.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/fingerprint/random-question',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::randomQuestion
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1399
 * @route '/bpjs/vclaim/sep/fingerprint/random-question'
 */
randomQuestion.url = (options?: RouteQueryOptions) => {
    return randomQuestion.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::randomQuestion
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1399
 * @route '/bpjs/vclaim/sep/fingerprint/random-question'
 */
randomQuestion.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: randomQuestion.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::randomAnswer
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1428
 * @route '/bpjs/vclaim/sep/fingerprint/random-answer'
 */
export const randomAnswer = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: randomAnswer.url(options),
    method: 'post',
})

randomAnswer.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/fingerprint/random-answer',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::randomAnswer
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1428
 * @route '/bpjs/vclaim/sep/fingerprint/random-answer'
 */
randomAnswer.url = (options?: RouteQueryOptions) => {
    return randomAnswer.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::randomAnswer
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1428
 * @route '/bpjs/vclaim/sep/fingerprint/random-answer'
 */
randomAnswer.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: randomAnswer.url(options),
    method: 'post',
})
const fingerprint = {
    status: Object.assign(status, status),
list: Object.assign(list, list),
randomQuestion: Object.assign(randomQuestion, randomQuestion),
randomAnswer: Object.assign(randomAnswer, randomAnswer),
}

export default fingerprint