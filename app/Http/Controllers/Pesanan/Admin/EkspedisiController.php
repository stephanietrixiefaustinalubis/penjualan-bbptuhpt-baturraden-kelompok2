<?php

namespace App\Http\Controllers\Pesanan\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ekspedisi;
use Illuminate\Http\Request;

class EkspedisiController extends Controller
{
    private function aturan(): array
    {
        return [
            'kurir' => ['required', 'string', 'max:50'],
            'layanan' => ['required', 'string', 'max:50'],
            'estimasi' => ['required', 'string', 'max:50'],
            'biaya' => ['required', 'numeric', 'min:0'],
            'status_aktif' => ['required', 'boolean'],
        ];
    }

    public function index()
    {
        $ekspedisi = Ekspedisi::orderBy('kurir')->orderBy('layanan')->get();

        return view('GANTI_DENGAN_NAMA_VIEW_YANG_ADA', compact('ekspedisi'));
    }

    public function store(Request $request)
    {
        Ekspedisi::create($request->validate($this->aturan()));

        return back()->with('success', 'Ekspedisi berhasil ditambahkan.');
    }

    public function update(Request $request, Ekspedisi $ekspedisi)
    {
        $ekspedisi->update($request->validate($this->aturan()));

        return back()->with('success', 'Ekspedisi berhasil diperbarui.');
    }

    public function destroy(Ekspedisi $ekspedisi)
    {
        $ekspedisi->delete();

        return back()->with('success', 'Ekspedisi berhasil dihapus.');
    }
}