<?php

namespace App\Http\Controllers\Pengguna\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengguna\KirimPesanRequest;
use App\Models\Percakapan;
// Modul 1. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class ChatAdminController extends Controller
{
    /** Daftar percakapan (33-admin-chat). FR-1.6 */
    public function index()
    {
        // TODO: lengkapi data untuk view
        return view('admin.chat.index');
    }

    /** Isi percakapan. FR-1.6 */
    public function show(Percakapan $percakapan)
    {
        // TODO: lengkapi data untuk view
        return view('admin.chat.show', ['item' => $percakapan]);
    }

    /** Balas chat. FR-1.6 */
    public function store(KirimPesanRequest $request, Percakapan $percakapan)
    {
        // TODO: simpan pesan_chat dengan id_pengirim petugas
        abort(501, 'Belum diimplementasikan.');
    }
}
