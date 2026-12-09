<?php

namespace App\Http\Controllers\Pengguna\Admin;

use App\Http\Controllers\Controller;

// Modul 1. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class RingkasanController extends Controller
{
    /** Dashboard (21-admin-ringkasan). FR-1.10. Dikerjakan paling akhir */
    public function index()
    {
        // TODO: lengkapi data untuk view
        return view('admin.ringkasan');
    }
}
