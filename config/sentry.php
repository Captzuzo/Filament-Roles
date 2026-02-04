<?php

return [
    'dsn' => env('SENTRY_DSN'),
    'breadcrumbs' => [
        'sql_bindings' => true,
    ],
    'traces_sample_rate' => env('SENTRY_TRACES_SAMPLE_RATE', 0.0),
];
