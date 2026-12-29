<?php

return [
    'allowed_referer_hosts' => [
        '127.0.0.1', 'http://127.0.0.1',
        '127.0.0.1:8000', 'http://127.0.0.1:8000',
        'localhost', 'http://localhost',
        'demo.eci.nic.in', 'https://demo.eci.nic.in',
        'demo.eci.gov.in', 'https://demo.eci.gov.in',
    ],

    'iawc_allowed_referer_hosts' => [
        'indiaawebcentre.org', 'https://indiaawebcentre.org',
        'eci.gov.in', 'https://eci.gov.in', 'https://demo.eci.gov.in'
    ],
];
