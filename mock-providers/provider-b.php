<?php

declare(strict_types=1);

require __DIR__ . '/common.php';

const KNOWN_POSTCODES = ['SW1A1AA', 'M11AE', 'LS14AP', 'B11BB', 'CF101EP'];
const RATE_LIMITED_POSTCODE = 'B11BB';
const BROKEN_SECOND_PAGE_POSTCODE = 'CF101EP';
const PER_PAGE = 3;

const PACKAGES = [
    [
        'id' => 'pb_7f3a91',
        'provider' => ['name' => 'NIMBUS FIBRE'],
        'title' => 'Full Fibre 900 ',
        'speed' => ['down' => ['value' => 900, 'unit' => 'Mbps'], 'up' => ['value' => 110, 'unit' => 'Mbps']],
        'term_months' => 18,
        'setup_cost_pence' => 0,
        'pricing' => [
            ['from_month' => 1, 'to_month' => 6, 'pence' => 2399],
            ['from_month' => 7, 'to_month' => 18, 'pence' => 3299],
        ],
    ],
    [
        'id' => 'pb_2c81d0',
        'provider' => ['name' => 'Orbit Net'],
        'title' => 'Gigabit Plus',
        'speed' => ['down' => ['value' => 1.6, 'unit' => 'Gbps'], 'up' => ['value' => 1.6, 'unit' => 'Gbps']],
        'term_months' => 24,
        'pricing' => [
            ['from_month' => 1, 'to_month' => 12, 'pence' => 4999],
            ['from_month' => 13, 'to_month' => 24, 'pence' => 5299],
        ],
    ],
    [
        'id' => 'pb_9e4410',
        'provider' => ['name' => 'Kestrel'],
        'title' => 'Superfast 80',
        'speed' => ['down' => ['value' => 80, 'unit' => 'Mbps'], 'up' => ['value' => 20, 'unit' => 'Mbps']],
        'term_months' => 24,
        'setup_cost_pence' => 0,
        'pricing' => [
            ['from_month' => 1, 'to_month' => 24, 'pence' => 2650],
        ],
    ],
    [
        'id' => 'pb_51ab77',
        'provider' => ['name' => 'Wren Telecom'],
        'title' => 'Fibre 36',
        'speed' => ['down' => ['value' => 36, 'unit' => 'Mbps'], 'up' => ['value' => 10, 'unit' => 'Mbps']],
        'term_months' => 18,
        'setup_cost_pence' => 2999,
        'pricing' => [
            ['from_month' => 1, 'to_month' => 18, 'pence' => 2200],
        ],
    ],
    [
        'id' => 'pb_c3d2e8',
        'provider' => ['name' => 'Larkspur Fibre'],
        'title' => 'Full Fibre 1000',
        'speed' => ['down' => ['value' => 1, 'unit' => 'Gbps'], 'up' => ['value' => 115, 'unit' => 'Mbps']],
        'term_months' => 24,
        'setup_cost_pence' => 0,
        'pricing' => [
            ['from_month' => 1, 'to_month' => null, 'pence' => 3499],
        ],
    ],
];

resetCountersIfRequested();

if (!preg_match('#^/v2/postcodes/([^/]+)/packages$#', requestPath(), $matches)) {
    respondJson(404, ['error' => 'not_found']);
}

if (($_SERVER['HTTP_AUTHORIZATION'] ?? null) !== sprintf('Bearer %s', getenv('PROVIDER_B_API_KEY'))) {
    respondJson(401, ['error' => 'unauthorised']);
}

$postcode = urldecode($matches[1]);

if (!preg_match('/^[A-Z0-9]{5,7}$/', $postcode)) {
    respondJson(400, ['error' => 'invalid_postcode', 'message' => 'Postcode must be uppercase with no spaces']);
}

$page = (int) ($_GET['page'] ?? 1);

if ($page < 1) {
    respondJson(400, ['error' => 'invalid_page']);
}

usleep(150_000);

if ($postcode === RATE_LIMITED_POSTCODE && nextRequestNumber($postcode) % 2 === 1) {
    respondJson(429, ['error' => 'rate_limited'], ['Retry-After' => '1']);
}

if ($postcode === BROKEN_SECOND_PAGE_POSTCODE && $page === 2) {
    respondJson(500, ['error' => 'internal_error']);
}

$packages = in_array($postcode, KNOWN_POSTCODES, true) ? PACKAGES : [];

respondJson(200, [
    'data' => array_slice($packages, ($page - 1) * PER_PAGE, PER_PAGE),
    'meta' => [
        'page' => $page,
        'per_page' => PER_PAGE,
        'total_pages' => (int) ceil(count($packages) / PER_PAGE),
    ],
]);
