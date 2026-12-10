<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

// Modul 1. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class BerandaController extends Controller
{
    /** Beranda tamu dan beranda login (01-beranda). FR-1.3 */
    public function index()
    {
        // Ringkasan stok + kartu "Pilih Kategori" (data Modul 2).
        $kategori = Kategori::orderBy('id_kategori')->get()->map(function ($k) {
            $k->total_stok = Produk::where('id_kategori', $k->id_kategori)
                ->where('status_aktif', true)
                ->sum('stok');

            return $k;
        });

        // Produk terbaru, harga dari varian termurah (data Modul 2).
        $produkTerbaru = Produk::where('status_aktif', true)
            ->orderByDesc('id_produk')
            ->take(4)
            ->get()
            ->map(function ($p) {
                $p->harga_mulai = DB::table('varian_harga')
                    ->where('id_produk', $p->id_produk)
                    ->min('harga');

                return $p;
            });

        // Kartu "Pesanan Aktif", hanya untuk yang sudah masuk (data Modul 3).
        // SESUAIKAN nilai status dengan enum pesanan milik Modul 3.
        $pesananAktif = 0;
        if (auth()->check()) {
            $pesananAktif = Pesanan::where('id_pengguna', auth()->id())
                ->whereNotIn('status', ['selesai', 'dibatalkan', 'ditolak'])
                ->count();
        }

        return view('beranda.index', compact('kategori', 'produkTerbaru', 'pesananAktif'));
    }
}