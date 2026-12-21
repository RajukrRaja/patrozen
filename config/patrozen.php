<?php

return [
    // Verified official profile URLs for schema.org sameAs.
    // Add Patrozen/Panatomics social profile URLs here when available.
    'same_as' => array_values(array_filter(array_map('trim', explode(',', (string) env('PATROZEN_SAME_AS', ''))))),
    'email' => env('PATROZEN_CONTACT_EMAIL', 'info@patrozen.com'),
];
