<?php

return [
    // Ambil dari dashboard Midtrans: Settings > Access Keys (pakai mode SANDBOX dulu)
    'server_key' => env('MIDTRANS_SERVER_KEY'),
    'client_key' => env('MIDTRANS_CLIENT_KEY'),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),

    // Batas waktu bayar (menit). PC ditahan selama waktu ini.
    'menit_kedaluwarsa' => 15,
];