<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Durasi default simulasi (menit)
    |--------------------------------------------------------------------------
    | SKD CPNS: 100 menit untuk 110 soal.
    */
    'duration_minutes' => 100,

    /*
    |--------------------------------------------------------------------------
    | Komposisi default paket soal
    |--------------------------------------------------------------------------
    | Kunci = kode kategori akar subtes (categories.code, is_scored_root = true).
    | Nilai = jumlah soal yang diambil dari bank soal. Urutan = urutan bagian.
    | Komposisi ini hanya default saat paket dibuat; admin bisa mengubahnya
    | per paket.
    */
    'composition' => [
        'TWK' => 30,
        'TIU' => 35,
        'TKP' => 45,
    ],

    /*
    |--------------------------------------------------------------------------
    | Pengacakan default
    |--------------------------------------------------------------------------
    | Diterapkan saat peserta menekan Mulai (urutan dibekukan per attempt).
    */
    'shuffle_questions' => false,
    'shuffle_options' => false,

    /*
    |--------------------------------------------------------------------------
    | Toleransi jaringan (detik)
    |--------------------------------------------------------------------------
    | Jawaban yang tiba beberapa detik setelah waktu habis masih diterima,
    | supaya peserta tidak dirugikan oleh latensi jaringan.
    */
    'grace_seconds' => 5,

];
