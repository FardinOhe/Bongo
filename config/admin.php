<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Admin panel login (created by the AdminUserSeeder)
    |--------------------------------------------------------------------------
    |
    | Used only to CREATE the first admin account when it doesn't exist yet.
    | Changing these later does not change an existing account — use the
    | "Change password" page in the admin panel instead.
    |
    */

    'name' => env('ADMIN_NAME', 'Bongo Overseas Admin'),

    'email' => env('ADMIN_EMAIL', 'info@bongo.com'),

    'password' => env('ADMIN_PASSWORD', ''),

];
