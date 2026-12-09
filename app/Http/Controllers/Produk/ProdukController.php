<?php

namespace App\Http\Controllers\Produk;

use App\Http\Controllers\Controller;
use App\Http\Requests\Produk\StoreProdukRequest;
use App\Http\Requests\Produk\UpdateProdukRequest;
use App\Models\Produk;

// Modul 2 - CRUD Produk. TODO: tambah logika bisnis sesuai docs/PRD.md dan docs/user-flow.md
class ProdukController extends Controller
{
    public function index()
    {
        $items = Produk::with(['kategori'])->latest('id_produk')->paginate(10);

        return view('produk.index', compact('items'));
    }

    public function create()
    {
        return view('produk.create', ['item' => new Produk()]);
    }

    public function store(StoreProdukRequest $request)
    {
        $data = $request->validated();
        Produk::create($data);

        return redirect()->route('produk.index')->with('sukses', 'Produk berhasil ditambahkan.');
    }

    public function show(Produk $produk)
    {
        return view('produk.show', ['item' => $produk]);
    }

    public function edit(Produk $produk)
    {
        return view('produk.edit', ['item' => $produk]);
    }

    public function update(UpdateProdukRequest $request, Produk $produk)
    {
        $produk->update($request->validated());

        return redirect()->route('produk.index')->with('sukses', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();

        return redirect()->route('produk.index')->with('sukses', 'Produk berhasil dihapus.');
    }
}
