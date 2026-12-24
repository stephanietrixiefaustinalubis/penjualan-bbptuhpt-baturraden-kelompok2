<?php

namespace App\Http\Controllers\Produk\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Produk\TambahStokRequest;
use App\Models\Produk;
use App\Models\RiwayatStok;
use App\Services\Produk\StokService;
use RuntimeException;

// Modul 2. Stok dan riwayatnya (wireframe 29, FR-2.8 dan FR-2.9).
class StokController extends Controller
{
    public function index()
    {
        return view('admin.stok.index', [
            'produk' => Produk::orderBy('nama_produk')->get(),
            'riwayat' => RiwayatStok::with('produk')->orderByDesc('id_riwayat')->limit(30)->get(),
        ]);
    }

    public function store(TambahStokRequest $request, StokService $stok)
    {
        $data = $request->validated();
        $id = (int) $data['id_produk'];
        $jumlah = (int) $data['jumlah'];
        $keterangan = $data['keterangan'] ?? null;

        try {
            if (($data['aksi'] ?? 'tambah') === 'kurang') {
                $stok->potongStok($id, $jumlah, $keterangan, auth()->id());
            } else {
                $stok->tambahStok($id, $jumlah, $keterangan, auth()->id());
            }
        } catch (RuntimeException $e) {
            return back()->with('galat', $e->getMessage());
        }

        return back()->with('sukses', 'Stok diperbarui dan tercatat di riwayat.');
    }
}