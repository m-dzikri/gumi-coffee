<?php

return [
    'tagline' => env('GUMI_TAGLINE', 'FRESHLY BREWED TAKEAWAY • GOOD COFFEE. ZERO SNOOZE.'),
    'operating_hours' => [
        'open' => env('GUMI_OPEN_TIME', '08:00'),
        'close' => env('GUMI_CLOSE_TIME', '22:00'),
    ],
    'closed_message' => env('GUMI_CLOSED_MESSAGE', 'Mohon maaf, kedai sedang tutup saat ini. Pemesanan takeaway belum dapat diproses.'),
    'estimated_pickup_text' => env('GUMI_ESTIMATED_PICKUP_TEXT', 'Estimasi siap 10-15 menit'),
    'categories' => ['Coffee', 'Non-Coffee', 'Pastry'],
];
