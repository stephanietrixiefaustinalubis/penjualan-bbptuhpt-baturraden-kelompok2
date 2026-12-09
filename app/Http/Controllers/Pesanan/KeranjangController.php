<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\TambahKeranjangRequest;
use App\Models\ItemKeranjang;
use Illuminate\Http\Request;
// Modul 3. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class KeranjangController extends Controller
{
    /** Keranjang dan keadaan kosong (04). FR-3.1 */
    public function index()
    {
        // TODO: lengkapi data untuk view
        return view('keranjang.index');
    }

    /** Tambah item. FR-3.1 */
    public function store(TambahKeranjangRequest $request)
    {
        // TODO: hanya produk dengan cara_jual = pesan yang boleh masuk keranjang
        abort(501, 'Belum diimplementasikan.');
    }

    /** Ubah jumlah. FR-3.1 */
    public function update(Request $request, ItemKeranjang $item)
    {
        // TODO: validasi jumlah minimal 1
        abort(501, 'Belum diimplementasikan.');
    }

    /** Hapus item. FR-3.1 */
    public function destroy(ItemKeranjang $item)
    {
        // TODO: pastikan item milik keranjang pengguna yang login
        abort(501, 'Belum diimplementasikan.');
    }
}
