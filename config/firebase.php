<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Firebase Service Account
    |--------------------------------------------------------------------------
    |
    | Lokasi file service account Firebase (JSON). Project ID dan private key
    | dibaca langsung dari file ini, jadi tidak perlu konfigurasi tambahan.
    |
    */

    'credentials' => env('FIREBASE_CREDENTIALS', storage_path('app/firebase-auth.json')),

];
