<?php

namespace App\Services\Permohonan;

use RuntimeException;

/** Aksi yang tidak boleh dilakukan. Pesannya aman ditampilkan ke pengguna. */
class AksiDitolak extends RuntimeException {}