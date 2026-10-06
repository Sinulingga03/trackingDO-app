<?php

return [
    // Kolom yang dipakai untuk mengenali "baris yang sama" antara CSV dan database.
    // Gabungan kolom ini harus unik untuk setiap baris data.
    'key' => ['po_no', 'no_urut'],

    // Jumlah baris awal CSV yang dilewati (baris judul + baris header).
    'lewati' => 2,
];
