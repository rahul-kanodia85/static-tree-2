<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Donation Store Feature
    |--------------------------------------------------------------------------
    |
    | This feature flag controls the visibility and functionality of the
    | donation store feature. When enabled, donation types CRUD and donations
    | API will be available.
    |
    */

    'donation-store-feature' => env('DONATION_STORE_FEATURE', false),
];

