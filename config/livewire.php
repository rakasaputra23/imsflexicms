<?php

/*
 | Hanya mengubah batas payload; pengaturan Livewire lain tetap memakai bawaan.
 | Editor teks kaya (daftar bersarang) di dalam modal + repeater menghasilkan path
 | properti yang lebih dalam dari batas bawaan 10, sehingga menyimpan section gagal.
 | Seluruh isi 'payload' harus ditulis karena Livewire menggabungkan config per kunci utama.
 */
return [
    'payload' => [
        'max_size' => 1024 * 1024,
        'max_nesting_depth' => 40,
        'max_calls' => 50,
        'max_components' => 200,
    ],
];