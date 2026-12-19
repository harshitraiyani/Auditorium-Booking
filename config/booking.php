<?php

return [
    // The admin gets an email when a customer sends a booking request
    'admin_email' => env('ADMIN_EMAIL', 'admin@example.com'),

    // true = a customer must verify the email before sending a booking request
    'require_verified_email' => env('REQUIRE_EMAIL_VERIFICATION', false),
];
