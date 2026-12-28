<?php

namespace App\Http\Controllers\Pesanan\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\SimpanEkspedisiRequest;
use App\Models\Ekspedisi;

// Modul 3. Layanan ekspedisi (wireframe 36, FR-3.13).
class EkspedisiController extends Controller
{
    public function index()
    {
        return view('admin.ekspedisi.index', ['items' => Ekspedisi::orderBy('kurir')->get()]);
    }

    public function store(SimpanEkspedisiRequest $request)
    {
        Ekspedisi::create($this->data($request));

        return back()->with('sukses', 'Layanan ditambahkan.');
    }

    public function update(SimpanEkspedisiRequest $request, Ekspedisi $ekspedisi)
    {
        $ekspedisi->update($this->data($request));

        return back()->with('sukses', 'Layanan diperbarui.');
    }

    public function destroy(Ekspedisi $ekspedisi)
    {
        // Layanan yang pernah dipakai tetap disimpan agar riwayat pesanan utuh.
        if ($ekspedisi->pesanan()->exists()) {
            $ekspedisi->update(['status_aktif' => false]);

            return back()->with('sukses', 'Layanan sudah pernah dipakai, jadi dinonaktifkan.');
        }

        $ekspedisi->delete();

        return back()->with('sukses', 'Layanan dihapus.');
    }

    private function data(SimpanEkspedisiRequest $request): array
    {
        return array_merge($request->validated(), ['status_aktif' => $request->boolean('status_aktif')]);
    }
}