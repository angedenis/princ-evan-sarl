<?php

return [
    // Optionally override detected column names. If null, service will try to detect automatically.
    // The values below are forced mappings provided by the user (option B).
    'amount_column' => env('SOGEMAD_AMOUNT_COLUMN', 'montregle'),
    'bank_name_column' => env('SOGEMAD_BANK_NAME_COLUMN', 'libcourt'),

    // Keep debug true in development to return chosen columns in API responses
    'debug' => env('SOGEMAD_DEBUG', true),
];
