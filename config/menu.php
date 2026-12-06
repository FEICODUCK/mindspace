<?php
// Menu sidebar per hak akses: [label, page, action]
return [
    'admin' => [
        ['Dashboard', 'dashboard', 'index'],
        ['Mahasiswa', 'mahasiswa', 'index'],
        ['Konselor', 'konselor', 'index'],
        ['Layanan', 'layanan', 'index'],
        ['Instrumen Asesmen', 'instrumen', 'index'],
        ['Janji Konseling', 'janji', 'index'],
        ['Hasil Asesmen', 'asesmen', 'riwayat'],
    ],
    'konselor' => [
        ['Dashboard', 'dashboard', 'index'],
        ['Jadwal Praktik', 'jadwal', 'index'],
        ['Janji Masuk', 'janji', 'index'],
        ['Sesi Konseling', 'sesi', 'index'],
        ['Catatan Konseling', 'catatan', 'index'],
    ],
    'mahasiswa' => [
        ['Dashboard', 'dashboard', 'index'],
        ['Asesmen', 'asesmen', 'index'],
        ['Riwayat Asesmen', 'asesmen', 'riwayat'],
        ['Jadwal Konselor', 'jadwal_tersedia', 'index'],
        ['Janji Saya', 'janji', 'index'],
    ],
];
