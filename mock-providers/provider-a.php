<?php

declare(strict_types=1);

require __DIR__ . '/common.php';

const KNOWN_POSTCODES = ['SW1A1AA', 'M11AE', 'LS14AP', 'B11BB', 'CF101EP'];
const POSTCODES_WITHOUT_SERVICE = ['ZE10AA'];
const SLOW_POSTCODE = 'M11AE';
const HANGING_POSTCODE = 'LS14AP';

const DEALS = [
    [
        'ref' => 'NIM-FF900-18',
        'isp' => 'Nimbus Fibre',
        'name' => 'Full Fibre 900',
        'download' => '900Mbps',
        'upload' => '110Mbps',
        'contract' => '18m',
        'monthly' => '32.99',
        'setup' => '0.00',
        'promo' => ['monthly' => '24.99', 'months' => 6],
    ],
    [
        'ref' => 'KES-SF80-24',
        'isp' => 'Kestrel Broadband',
        'name' => 'Superfast 80',
        'download' => '80Mbps',
        'upload' => '20Mbps',
        'contract' => '24m',
        'monthly' => '27.50',
        'promo' => null,
    ],
    [
        'ref' => 'ORB-GIG-12',
        'isp' => 'Orbit Net',
        'name' => 'Gigabit',
        'download' => '1 Gbps',
        'upload' => '1 Gbps',
        'contract' => '12m',
        'monthly' => '45.00',
        'setup' => '49.99',
        'promo' => null,
    ],
    [
        'ref' => 'HTH-FIB74-ROLL',
        'isp' => 'Hearth Telecom',
        'name' => 'Fibre 74 Rolling',
        'download' => '74Mbps',
        'upload' => '19Mbps',
        'contract' => 'rolling',
        'monthly' => '29.00',
        'setup' => '60.00',
        'promo' => null,
    ],
    [
        'ref' => 'LRK-FF500-24',
        'isp' => 'Larkspur Fibre',
        'name' => 'Full Fibre 500',
        'download' => '500Mbps',
        'upload' => '75Mbps',
        'contract' => '24m',
        'monthly' => '29.99',
        'setup' => '0.00',
        'promo' => ['monthly' => '19.99', 'months' => 12],
    ],
];

resetCountersIfRequested();

if (requestPath() !== '/v1/deals') {
    respondJson(404, ['error' => 'not_found']);
}

if (($_SERVER['HTTP_X_API_KEY'] ?? null) !== getenv('PROVIDER_A_API_KEY')) {
    respondJson(401, ['error' => 'unauthorised']);
}

$postcode = strtoupper(str_replace(' ', '', (string) ($_GET['postcode'] ?? '')));

if ($postcode === '') {
    respondJson(400, ['error' => 'postcode_required']);
}

usleep(200_000);

if ($postcode === SLOW_POSTCODE) {
    sleep(3);
}

if ($postcode === HANGING_POSTCODE) {
    sleep(8);
}

if (in_array($postcode, POSTCODES_WITHOUT_SERVICE, true)) {
    respondJson(200, ['deals' => []]);
}

if (!in_array($postcode, KNOWN_POSTCODES, true)) {
    respondJson(404, ['error' => 'postcode_not_found']);
}

respondJson(200, ['deals' => DEALS]);
