<?php

return [
    // Status descriptions
    'status' => [
        1 => 'BARU',
        2 => 'DALAM PROSES',
        3 => 'SELESAI',
        4 => 'DITUTUP',
    ],

    'actions' => [
        1 => 'LIHAT',
        2 => 'TAMBAH',
        3 => 'KEMASKINI',
        4 => 'PADAM',
    ],

    'actions_rev' => [
        'LIHAT' => 1,
        'TAMBAH' => 2,
        'KEMASKINI' => 3,
        'PADAM' => 4,
    ],

    // User roles
    'roles' => [
        'admin' => 'Pentadbir',
        'jj' => 'Jurutera Jalan',
        'ck' => 'Kerani',
        'user' => 'Pengguna',
    ],

    // Priorities
    'priorities' => [
        'low' => 'Low',
        'medium' => 'Medium',
        'high' => 'High',
    ],
];