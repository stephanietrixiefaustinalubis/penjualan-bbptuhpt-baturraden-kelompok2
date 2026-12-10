<?php

namespace App\Http\Controllers\Admin;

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
        return view('admin.ekspedisi.index', compact('ekspedisi'));
    }

    public function create()
    {
        return view('admin.ekspedisi.create');
    }

    public function store(Request $request)
    {
        Ekspedisi::create($request->validate($this->aturan()));

        return redirect()->route('admin.ekspedisi.index')
            ->with('success', 'Ekspedisi berhasil ditambahkan.');
    }

    public function edit(Ekspedisi $ekspedisi)
    {
        return view('admin.ekspedisi.edit', compact('ekspedisi'));
    }

    public function update(Request $request, Ekspedisi $ekspedisi)
    {
        $ekspedisi->update($request->validate($this->aturan()));

        return redirect()->route('admin.ekspedisi.index')
            ->with('success', 'Ekspedisi berhasil diperbarui.');
    }

    public function destroy(Ekspedisi $ekspedisi)
    {
        // Ekspedisi yang sudah dipakai pesanan tidak dihapus, hanya dinonaktifkan
        if (\DB::getSchemaBuilder()->hasTable('pesanan')
            && \DB::table('pesanan')->where('id_ekspedisi', $ekspedisi->id_ekspedisi)->exists()) {
            $ekspedisi->update(['status_aktif' => false]);
            return redirect()->route('admin.ekspedisi.index')
                ->with('success', 'Ekspedisi sudah dipakai pesanan, jadi dinonaktifkan.');
        }

        $ekspedisi->delete();

        return redirect()->route('admin.ekspedisi.index')
            ->with('success', 'Ekspedisi berhasil dihapus.');
    }
}