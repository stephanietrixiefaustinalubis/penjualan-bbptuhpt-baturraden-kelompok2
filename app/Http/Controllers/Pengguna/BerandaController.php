<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Produk;

class BerandaController extends Controller
{
    /** Beranda tamu dan beranda login */
    public function index()
    {
        // Ringkasan stok + kartu "Pilih Kategori".
        $kategori = Kategori::orderBy('id_kategori')->get()->map(function ($k) {
            $aktif = Produk::where('id_kategori', $k->id_kategori)->where('status_aktif', true);
            $contoh = (clone $aktif)->orderBy('id_produk')->first();
            $k->total_stok = $aktif->sum('stok');
            $k->satuan = $contoh?->satuan;
            $k->olahan = $contoh?->cara_jual === 'pesan';

            return $k;
        });

        // Satu produk olahan ditampilkan di samping video profil.
        $unggulan = Produk::with(['kategori', 'varianHarga', 'fotoProduk' => fn ($q) => $q->orderBy('urutan')])
            ->where('status_aktif', true)
            ->where('cara_jual', 'pesan')
            ->orderBy('id_produk')
            ->first();

        if (! view()->exists('produk.partials.kartu')) {
            $unggulan = null;
        }

        // Kartu "Pesanan Aktif", hanya untuk yang sudah masuk.
        $pesananAktif = 0;
        if (auth()->check()) {
            $pesananAktif = Pesanan::where('id_pengguna', auth()->id())
                ->whereNotIn('status', ['selesai', 'dibatalkan', 'ditolak'])
                ->count();
        }

        return view('beranda.index', compact('kategori', 'unggulan', 'pesananAktif'));
    }
}