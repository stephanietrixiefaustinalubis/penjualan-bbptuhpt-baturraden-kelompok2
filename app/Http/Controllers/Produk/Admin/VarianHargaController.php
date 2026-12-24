<?php

namespace App\Http\Controllers\Produk\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Produk\SimpanVarianHargaRequest;
use App\Models\Produk;
use App\Models\VarianHarga;

// Modul 2. Daftar harga per varian (wireframe 30, FR-2.7).
class VarianHargaController extends Controller
{
    public function index()
    {
        $produk = Produk::with(['kategori', 'varianHarga' => fn ($q) => $q->orderBy('id_varian')])
            ->orderBy('nama_produk')
            ->get();

        return view('admin.harga.index', compact('produk'));
    }

    public function store(SimpanVarianHargaRequest $request)
    {
        VarianHarga::create($request->validated());

        return back()->with('sukses', 'Varian harga ditambahkan.');
    }

    public function update(SimpanVarianHargaRequest $request, VarianHarga $harga)
    {
        $harga->update($request->validated());

        return back()->with('sukses', 'Varian harga diperbarui.');
    }

    public function destroy(VarianHarga $harga)
    {
        $harga->delete();

        return back()->with('sukses', 'Varian harga dihapus.');
    }
}