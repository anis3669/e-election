<?php

return [
    // Set to false on a public demo host that has no SMTP configured.
    'require_verified_email' => env('ELECTION_REQUIRE_VERIFIED_EMAIL', true),

    // Shows demo credentials on the landing page and enables the nightly reset.
    'demo' => env('DEMO_MODE', false),
];
