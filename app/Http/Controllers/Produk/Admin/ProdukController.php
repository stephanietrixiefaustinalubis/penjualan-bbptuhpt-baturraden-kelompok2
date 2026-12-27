<?php

namespace App\Http\Controllers\Produk\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Produk\SimpanProdukRequest;
use App\Models\FotoProduk;   // BARU: model tabel foto_produk
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

// Modul 2. Kelola produk (wireframe 27 dan 28, FR-2.5).
class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));   // kata pencarian

        $items = Produk::with(['kategori', 'varianHarga'])  // muat relasi sekaligus
            ->when($cari !== '', function ($q) use ($cari) {  // saring hanya kalau ada kata
                $q->where(function ($w) use ($cari) {
                    $w->where('nama_produk', 'like', "%{$cari}%")->orWhere('sku', 'like', "%{$cari}%");
                });
            })
            ->orderBy('nama_produk')
            ->paginate(10)            // 10 per halaman
            ->withQueryString();      // kata cari tetap ada saat ganti halaman

        return view('admin.produk.index', compact('items', 'cari'));
    }

    public function create()
    {
        return view('admin.produk.create', [
            'item' => new Produk(['status_aktif' => true, 'cara_jual' => 'pesan']),  // nilai awal form
            'kategori' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    public function store(SimpanProdukRequest $request)
    {
        DB::transaction(function () use ($request) {   // produk + foto: tersimpan bersama
            $data = $request->safe()->except('foto');
            $data['status_aktif'] = $request->boolean('status_aktif');
            $produk = Produk::create($data + ['stok' => 0]);   // stok awal selalu 0
            $this->simpanFoto($request, $produk);
        });

        return redirect()->route('admin.produk.index')->with('sukses', 'Produk ditambahkan. Isi stoknya di menu Stok.');
    }

    public function edit(Produk $produk)
    {
        return view('admin.produk.edit', [
            'item' => $produk->load('fotoProduk'),
            'kategori' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    public function update(SimpanProdukRequest $request, Produk $produk)
    {
        DB::transaction(function () use ($request, $produk) {
            $data = $request->safe()->except('foto');
            $data['status_aktif'] = $request->boolean('status_aktif');  // tak dicentang = false
            $produk->update($data);
            $this->simpanFoto($request, $produk);
        });

        return redirect()->route('admin.produk.index')->with('sukses', 'Produk diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        // Pernah dipesan, diminta, atau ada riwayat stok?
        $punyaRiwayat = $produk->itemPesanan()->exists()
            || $produk->permohonan()->exists()
            || $produk->riwayatStok()->exists();

        if ($punyaRiwayat) {
            $produk->update(['status_aktif' => false]);   // cukup disembunyikan

            return back()->with('sukses', 'Produk sudah punya riwayat, jadi hanya dinonaktifkan.');
        }

        DB::transaction(function () use ($produk) {       // hapus beserta turunannya
            foreach ($produk->fotoProduk as $foto) {
                Storage::disk('public')->delete($foto->nama_file);
            }
            $produk->fotoProduk()->delete();
            $produk->varianHarga()->delete();
            $produk->itemKeranjang()->delete();
            $produk->delete();
        });

        return back()->with('sukses', 'Produk dihapus.');
    }

    // BARU: hapus satu foto
    public function hapusFoto(Produk $produk, FotoProduk $foto)
    {
        // tolak kalau foto ini bukan milik produk tersebut
        abort_unless($foto->id_produk == $produk->id_produk, 404);

        Storage::disk('public')->delete($foto->nama_file);   // hapus file gambar
        $foto->delete();                                     // hapus baris di database

        return back()->with('sukses', 'Foto dihapus.');
    }

    private function simpanFoto(Request $request, Produk $produk): void
    {
        $urutan = (int) $produk->fotoProduk()->max('urutan');   // nomor foto terakhir

        foreach ($request->file('foto', []) as $berkas) {
            $produk->fotoProduk()->create([
                'nama_file' => $berkas->store('produk', 'public'),  // simpan file
                'urutan' => ++$urutan,
            ]);
        }
    }
}