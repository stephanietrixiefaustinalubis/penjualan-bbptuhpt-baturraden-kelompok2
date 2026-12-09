<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;

// Modul 1. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class BerandaController extends Controller
{
    /** Beranda tamu dan beranda login (01-beranda). FR-1.3 */
    public function index()
    {
        // TODO: lengkapi data untuk view
        return view('beranda.index');
    }
}
