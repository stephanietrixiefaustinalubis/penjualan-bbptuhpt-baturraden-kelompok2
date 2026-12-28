<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengguna\KirimPesanRequest;
use App\Models\Percakapan;
use App\Models\PesanChat;
use App\Models\Pesanan;

class ChatController extends Controller
{
    public function index()
    {
        $percakapan = $this->percakapanSaya();

        // Balasan admin ditandai sudah dibaca saat halaman dibuka.
        PesanChat::where('id_percakapan', $percakapan->id_percakapan)
            ->where('dibaca', false)
            ->where('id_pengirim', '!=', auth()->id())
            ->update(['dibaca' => true]);

        $pesan = PesanChat::where('id_percakapan', $percakapan->id_percakapan)
            ->orderBy('id_pesan')
            ->get();

        // Pesanan yang terkait percakapan; kalau tidak ada, pesanan terakhir yang masih berjalan.
        $pesananTerkait = Pesanan::with('itemPesanan.produk')
            ->where('id_pengguna', auth()->id())
            ->when($percakapan->id_pesanan,
                fn ($q) => $q->where('id_pesanan', $percakapan->id_pesanan),
                fn ($q) => $q->whereNotIn('status', ['Selesai', 'Dibatalkan', 'Ditolak']))
            ->orderByDesc('id_pesanan')
            ->first();

        return view('chat.index', compact('percakapan', 'pesan', 'pesananTerkait'));
    }

    public function store(KirimPesanRequest $request)
    {
        $percakapan = $this->percakapanSaya();

        // forceCreate: isinya kita yang menentukan (bukan input mentah), jadi tidak
        // bergantung pada $fillable di model PesanChat.
        PesanChat::forceCreate([
            'id_percakapan' => $percakapan->id_percakapan,
            'id_pengirim' => $request->user()->getKey(),
            'isi' => $request->validated()['isi'],
            'waktu' => now(),
            'dibaca' => false,
        ]);

        $percakapan->forceFill(['terakhir_diperbarui' => now()])->save();

        return redirect()->route('chat.index');
    }

    /** Satu pelanggan punya satu percakapan umum (id_pesanan kosong), dibuat saat pertama dibuka. */
    private function percakapanSaya(): Percakapan
    {
        $percakapan = Percakapan::where('id_pengguna', auth()->id())
            ->whereNull('id_pesanan')
            ->first();

        if (! $percakapan) {
            $percakapan = (new Percakapan)->forceFill([
                'id_pengguna' => auth()->id(),
                'id_pesanan' => null,
                'terakhir_diperbarui' => now(),
            ]);
            $percakapan->save();
        }

        return $percakapan;
    }
}