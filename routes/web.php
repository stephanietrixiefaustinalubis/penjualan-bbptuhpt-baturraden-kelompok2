<?php

use Illuminate\Support\Facades\Route;

// Berkas ini hanya diubah oleh Ketua teknis (docs/implementation-plan.md bagian 5).
// Route tiap modul ada di berkasnya sendiri agar tidak saling konflik di Git.

require __DIR__.'/pengguna.php';   // Modul 1
require __DIR__.'/produk.php';     // Modul 2
require __DIR__.'/pesanan.php';    // Modul 3
require __DIR__.'/permohonan.php'; // Modul 4
