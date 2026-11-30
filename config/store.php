<?php

return [
    // Nomor WhatsApp toko, format internasional tanpa + (62 = Indonesia). Ubah lewat .env: STORE_WHATSAPP
    'whatsapp' => preg_replace('/\D/', '', (string) env('STORE_WHATSAPP', '6281200000001')),

    // Jam kerja (WIB). Hari: 0 = Minggu ... 6 = Sabtu. 'open' null = tutup.
    'timezone' => 'Asia/Jakarta',
    'hours' => [
        ['label' => 'Senin - Jumat', 'days' => [1, 2, 3, 4, 5], 'open' => '08:00', 'close' => '20:00'],
        ['label' => 'Sabtu',         'days' => [6],              'open' => '08:00', 'close' => '17:00'],
        ['label' => 'Minggu & hari libur', 'days' => [0],        'open' => null,    'close' => null],
    ],
];
