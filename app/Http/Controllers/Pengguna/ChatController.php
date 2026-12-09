<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengguna\KirimPesanRequest;
// Modul 1. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class ChatController extends Controller
{
    /** Chat ke admin (09-chat-admin). Hanya pelanggan login. FR-1.5 */
    public function index()
    {
        // TODO: lengkapi data untuk view
        return view('chat.index');
    }

    /** Kirim pesan. FR-1.5 */
    public function store(KirimPesanRequest $request)
    {
        // TODO: cari atau buat percakapan milik pengguna, simpan pesan_chat
        abort(501, 'Belum diimplementasikan.');
    }
}
