<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengguna\StorePenggunaRequest;
use App\Http\Requests\Pengguna\UpdatePenggunaRequest;
use App\Models\Pengguna;

// Modul 1 - CRUD Pengguna. TODO: tambah logika bisnis sesuai docs/PRD.md dan docs/user-flow.md
class PenggunaController extends Controller
{
    public function index()
    {
        $items = Pengguna::latest('id_pengguna')->paginate(10);

        return view('pengguna.index', compact('items'));
    }

    public function create()
    {
        return view('pengguna.create', ['item' => new Pengguna()]);
    }

    public function store(StorePenggunaRequest $request)
    {
        $data = $request->validated();
        Pengguna::create($data);

        return redirect()->route('pengguna.index')->with('sukses', 'Pengguna berhasil ditambahkan.');
    }

    public function show(Pengguna $pengguna)
    {
        return view('pengguna.show', ['item' => $pengguna]);
    }

    public function edit(Pengguna $pengguna)
    {
        return view('pengguna.edit', ['item' => $pengguna]);
    }

    public function update(UpdatePenggunaRequest $request, Pengguna $pengguna)
    {
        $pengguna->update($request->validated());

        return redirect()->route('pengguna.index')->with('sukses', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(Pengguna $pengguna)
    {
        $pengguna->delete();

        return redirect()->route('pengguna.index')->with('sukses', 'Pengguna berhasil dihapus.');
    }
}
