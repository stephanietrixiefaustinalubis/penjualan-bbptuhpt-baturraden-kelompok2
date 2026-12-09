<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;

// Modul 1. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class BantuanController extends Controller
{
    /** Pusat bantuan (10-bantuan). FR-1.11 */
    public function index()
    {
        // TODO: lengkapi data untuk view
        return view('bantuan.index');
    }
}
