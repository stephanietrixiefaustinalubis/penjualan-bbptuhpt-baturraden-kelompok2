<?php

namespace App\Http\Controllers\Produk\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Produk\SimpanKategoriRequest;   // aturan validasi
use App\Models\Kategori;                              // model tabel kategori

// Modul 2. Kelola kategori (wireframe 35, FR-2.6).
class KategoriController extends Controller
{
    public function index()
    {
        // ambil kategori + hitung produknya (jadi produk_count), urut A-Z
        $items = Kategori::withCount('produk')->orderBy('nama_kategori')->get();

        return view('admin.kategori.index', compact('items'));   // kirim ke halaman
    }

    public function store(SimpanKategoriRequest $request)
    {
        Kategori::create($request->validated());   // simpan data yang lolos validasi

        return back()->with('sukses', 'Kategori ditambahkan.');
    }

    public function update(SimpanKategoriRequest $request, Kategori $kategori)
    {
        $kategori->update($request->validated());  // ubah baris yang dipilih

        return back()->with('sukses', 'Kategori diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->produk()->exists()) {       // masih dipakai produk?
            return back()->with('galat', 'Kategori masih dipakai produk, jadi tidak bisa dihapus.');
        }

        $kategori->delete();                       // aman, hapus

        return back()->with('sukses', 'Kategori dihapus.');
    }
}