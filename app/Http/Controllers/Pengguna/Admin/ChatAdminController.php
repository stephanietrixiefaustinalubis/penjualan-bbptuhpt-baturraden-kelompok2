<?php

namespace App\Http\Controllers\Pengguna\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengguna\KirimPesanRequest;
use App\Models\Percakapan;
use App\Models\PesanChat;
use Illuminate\Support\Facades\DB;

class ChatAdminController extends Controller
{
    // Membuka percakapan terbaru (kalau ada).
    public function index()
    {
        return $this->tampil(null);
    }

    public function show(Percakapan $percakapan)
    {
        return $this->tampil($percakapan);
    }

    public function store(KirimPesanRequest $request, Percakapan $percakapan)
    {
        PesanChat::forceCreate([
            'id_percakapan' => $percakapan->id_percakapan,
            'id_pengirim' => $request->user()->getKey(),
            'isi' => $request->validated()['isi'],
            'waktu' => now(),
            'dibaca' => false,
        ]);

        $percakapan->forceFill(['terakhir_diperbarui' => now()])->save();

        return redirect()->route('admin.chat.show', $percakapan);
    }

    private function tampil(?Percakapan $aktif)
    {
        // Daftar percakapan, yang terbaru di atas. Nama pelanggan dimuat sekali (cegah N+1).
        $daftar = Percakapan::query()
            ->with('pengguna')
            ->orderByDesc('terakhir_diperbarui')
            ->limit(50)
            ->get();

        $aktif ??= $daftar->first();
        $ids = $daftar->pluck('id_percakapan');

        // Jumlah pesan belum dibaca per percakapan: pesan dari pelanggan pemilik percakapan.
        $belumDibaca = DB::table('pesan_chat')
            ->join('percakapan', 'percakapan.id_percakapan', '=', 'pesan_chat.id_percakapan')
            ->whereColumn('pesan_chat.id_pengirim', 'percakapan.id_pengguna')
            ->where('pesan_chat.dibaca', false)
            ->whereIn('pesan_chat.id_percakapan', $ids)
            ->groupBy('pesan_chat.id_percakapan')
            ->selectRaw('pesan_chat.id_percakapan as id, count(*) as total')
            ->pluck('total', 'id');

        // Pesan terakhir tiap percakapan untuk cuplikan di daftar.
        $terakhir = DB::table('pesan_chat')
            ->whereIn('id_pesan', function ($q) use ($ids) {
                $q->selectRaw('max(id_pesan)')
                    ->from('pesan_chat')
                    ->whereIn('id_percakapan', $ids)
                    ->groupBy('id_percakapan');
            })
            ->get()
            ->keyBy('id_percakapan');

        $pesan = collect();
        $pesananTerkait = null;

        if ($aktif) {
            $aktif->loadMissing('pengguna');

            // Membuka percakapan = pesan pelanggan dianggap sudah dibaca.
            PesanChat::where('id_percakapan', $aktif->id_percakapan)
                ->where('id_pengirim', $aktif->id_pengguna)
                ->where('dibaca', false)
                ->update(['dibaca' => true]);
            $belumDibaca->put($aktif->id_percakapan, 0);

            $pesan = PesanChat::where('id_percakapan', $aktif->id_percakapan)
                ->orderBy('id_pesan')
                ->get();

            $pesananTerkait = $aktif->id_pesanan
                ? DB::table('pesanan')->where('id_pesanan', $aktif->id_pesanan)->first(['id_pesanan', 'no_pesanan', 'total', 'status'])
                : null;
        }

        return view('admin.chat.index', compact('daftar', 'aktif', 'pesan', 'belumDibaca', 'terakhir', 'pesananTerkait'));
    }
}