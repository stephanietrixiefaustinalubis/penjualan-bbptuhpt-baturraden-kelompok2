<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;

// Halaman statis, boleh dibuka tamu.
class BantuanController extends Controller
{
    public function index()
    {
        return view('bantuan.index');
    }
}