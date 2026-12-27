<?php

namespace App\Http\Controllers\Pengguna\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengguna\SimpanPelangganRequest;
use App\Models\Pengguna;
use App\Support\StatusBisnis;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PelangganController extends Controller
{
    /** Daftar pelanggan. */
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $pola = '%'.addcslashes($cari, '%_\\').'%';

        $items = Pengguna::query()
            ->where('peran', 'pelanggan')
            ->when($cari !== '', function ($query) use ($pola) {
                $query->where(function ($q) use ($pola) {
                    $q->where('nama_lengkap', 'like', $pola)
                        ->orWhere('email', 'like', $pola)
                        ->orWhere('no_hp', 'like', $pola)
                        ->orWhere('kota_kabupaten', 'like', $pola);
                });
            })
            ->orderByDesc('id_pengguna')
            ->paginate(15)
            ->withQueryString();

        // Angka per pelanggan dihitung sekali untuk satu halaman (bukan satu query per baris).
        $ids = $items->pluck('id_pengguna');
        $jumlahPesanan = $this->hitungPer('pesanan', $ids);
        $jumlahPermohonan = $this->hitungPer('permohonan', $ids);
        $totalLunas = DB::table('pembayaran')
            ->whereIn('id_pengguna', $ids)
            ->whereIn('status', StatusBisnis::PEMBAYARAN_LUNAS)
            ->groupBy('id_pengguna')
            ->selectRaw('id_pengguna, sum(jumlah) as total')
            ->pluck('total', 'id_pengguna');

        return view('admin.pelanggan.index', compact('items', 'cari', 'jumlahPesanan', 'jumlahPermohonan', 'totalLunas'));
    }

    /** Form tambah pelanggan. */
    public function create()
    {
        return view('admin.pelanggan.form', ['item' => new Pengguna]);
    }

    public function store(SimpanPelangganRequest $request)
    {
        // Peran dan status ditentukan di server, bukan dari isian form.
        Pengguna::create($request->validated() + ['peran' => 'pelanggan', 'status_akun' => 'aktif']);

        return redirect()->route('admin.pelanggan.index')->with('sukses', 'Pelanggan berhasil ditambahkan.');
    }

    /** Form ubah data pelanggan. */
    public function edit(Pengguna $pengguna)
    {
        $this->pastikanPelanggan($pengguna);

        return view('admin.pelanggan.form', ['item' => $pengguna]);
    }

    public function perbarui(SimpanPelangganRequest $request, Pengguna $pengguna)
    {
        $this->pastikanPelanggan($pengguna);

        $data = $request->validated();
        if (empty($data['kata_sandi'])) {
            unset($data['kata_sandi']);
        }
        $pengguna->update($data);

        return redirect()->route('admin.pelanggan.show', $pengguna)->with('sukses', 'Data pelanggan diperbarui.');
    }

    /** Detail pelanggan beserta riwayat pesanan dan permohonan. */
    public function show(Request $request, Pengguna $pengguna)
    {
        $this->pastikanPelanggan($pengguna);
        $id = $pengguna->getKey();

        // Pesanan beserta ringkasan isinya ("Susu Milky Raden ×10").
        $pesanan = DB::table('pesanan')
            ->where('id_pengguna', $id)
            ->orderByDesc('id_pesanan')
            ->limit(50)
            ->get(['id_pesanan', 'no_pesanan', 'total', 'status', 'tanggal_pesan']);

        $isiPesanan = DB::table('item_pesanan')
            ->join('produk', 'produk.id_produk', '=', 'item_pesanan.id_produk')
            ->whereIn('item_pesanan.id_pesanan', $pesanan->pluck('id_pesanan'))
            ->get(['item_pesanan.id_pesanan', 'produk.nama_produk', 'item_pesanan.jumlah'])
            ->groupBy('id_pesanan');

        // Permohonan beserta produk dan nilai kontraknya (kalau sudah ada).
        $permohonan = DB::table('permohonan')
            ->leftJoin('produk', 'produk.id_produk', '=', 'permohonan.id_produk')
            ->leftJoin('kontrak', 'kontrak.id_permohonan', '=', 'permohonan.id_permohonan')
            ->where('permohonan.id_pengguna', $id)
            ->orderByDesc('permohonan.id_permohonan')
            ->limit(50)
            ->get([
                'permohonan.id_permohonan', 'permohonan.no_permohonan', 'permohonan.jumlah',
                'permohonan.satuan', 'permohonan.status', 'permohonan.tanggal_kirim',
                'produk.nama_produk', 'kontrak.nilai_kontrak',
            ]);

        $riwayat = collect();
        foreach ($pesanan as $p) {
            $isi = collect($isiPesanan->get($p->id_pesanan, []))
                ->map(fn ($i) => $i->nama_produk.' ×'.$i->jumlah)
                ->implode(', ');
            $riwayat->push([
                'jenis' => 'Pesanan',
                'kode' => $p->no_pesanan,
                'isi' => $isi !== '' ? $isi : '-',
                'tanggal' => $this->tanggal($p->tanggal_pesan),
                'urut' => $this->urut($p->tanggal_pesan),
                'nilai' => $p->total,
                'status' => $p->status,
                'url' => route('admin.pesanan.show', $p->id_pesanan),
            ]);
        }
        foreach ($permohonan as $m) {
            $riwayat->push([
                'jenis' => 'Permohonan bibit',
                'kode' => $m->no_permohonan,
                'isi' => ($m->nama_produk ?? 'Produk').' ×'.$m->jumlah.' '.$m->satuan,
                'tanggal' => $this->tanggal($m->tanggal_kirim),
                'urut' => $this->urut($m->tanggal_kirim),
                'nilai' => $m->nilai_kontrak,
                'status' => $m->status,
                'url' => route('admin.permohonan.show', $m->id_permohonan),
            ]);
        }

        // Filter tab: semua, pesanan, atau permohonan.
        $tampil = in_array($request->query('tampil'), ['pesanan', 'permohonan'], true) ? $request->query('tampil') : 'semua';
        $jumlah = ['semua' => $riwayat->count(), 'pesanan' => $pesanan->count(), 'permohonan' => $permohonan->count()];
        if ($tampil === 'pesanan') {
            $riwayat = $riwayat->where('jenis', 'Pesanan');
        } elseif ($tampil === 'permohonan') {
            $riwayat = $riwayat->where('jenis', 'Permohonan bibit');
        }
        $riwayat = $riwayat->sortByDesc('urut')->values();

        $totalLunas = (float) DB::table('pembayaran')
            ->where('id_pengguna', $id)
            ->whereIn('status', StatusBisnis::PEMBAYARAN_LUNAS)
            ->sum('jumlah');

        $idPercakapan = DB::table('percakapan')->where('id_pengguna', $id)->orderBy('id_percakapan')->value('id_percakapan');

        return view('admin.pelanggan.show', [
            'item' => $pengguna,
            'riwayat' => $riwayat,
            'jumlah' => $jumlah,
            'tampil' => $tampil,
            'totalLunas' => $totalLunas,
            'idPercakapan' => $idPercakapan,
            'terdaftar' => $this->tanggal($pengguna->tanggal_daftar),
        ]);
    }

    /** Aktifkan atau nonaktifkan akun. */
    public function update(Request $request, Pengguna $pengguna)
    {
        $this->pastikanPelanggan($pengguna);

        $data = $request->validate([
            'status_akun' => ['required', 'in:aktif,nonaktif'],
        ]);

        $pengguna->forceFill($data)->save();

        return back()->with('sukses', 'Status akun diubah menjadi '.$data['status_akun'].'.');
    }

    public function destroy(Pengguna $pengguna)
    {
        $this->pastikanPelanggan($pengguna);

        if ($this->punyaRiwayat($pengguna)) {
            return $this->nonaktifkanSaja($pengguna);
        }

        try {
            DB::transaction(function () use ($pengguna) {
                // Keranjang kosong ikut dihapus.
                DB::table('keranjang')->where('id_pengguna', $pengguna->getKey())->delete();
                $pengguna->delete();
            });
        } catch (QueryException) {
            // Masih ada data lain yang merujuk akun ini: nonaktifkan saja.
            return $this->nonaktifkanSaja($pengguna);
        }

        return redirect()->route('admin.pelanggan.index')->with('sukses', 'Pelanggan berhasil dihapus.');
    }

    private function nonaktifkanSaja(Pengguna $pengguna)
    {
        $pengguna->forceFill(['status_akun' => 'nonaktif'])->save();

        return redirect()
            ->route('admin.pelanggan.index')
            ->with('sukses', 'Pelanggan punya riwayat data, jadi akunnya dinonaktifkan, bukan dihapus.');
    }

    private function punyaRiwayat(Pengguna $pengguna): bool
    {
        $id = $pengguna->getKey();

        $adaIsiKeranjang = DB::table('item_keranjang')
            ->join('keranjang', 'keranjang.id_keranjang', '=', 'item_keranjang.id_keranjang')
            ->where('keranjang.id_pengguna', $id)
            ->exists();

        return $adaIsiKeranjang
            || DB::table('pesanan')->where('id_pengguna', $id)->exists()
            || DB::table('permohonan')->where('id_pengguna', $id)->exists()
            || DB::table('pembayaran')->where('id_pengguna', $id)->exists()
            || DB::table('percakapan')->where('id_pengguna', $id)->exists();
    }

    /** Admin hanya mengelola akun pelanggan, bukan sesama admin atau petugas. */
    private function pastikanPelanggan(Pengguna $pengguna): void
    {
        abort_if($pengguna->peran !== 'pelanggan', 404);
    }

    private function hitungPer(string $tabel, Collection $ids): Collection
    {
        return DB::table($tabel)
            ->whereIn('id_pengguna', $ids)
            ->groupBy('id_pengguna')
            ->selectRaw('id_pengguna, count(*) as total')
            ->pluck('total', 'id_pengguna');
    }

    private function tanggal($nilai): string
    {
        return $nilai ? Carbon::parse($nilai)->format('d M Y') : '-';
    }

    private function urut($nilai): int
    {
        return $nilai ? Carbon::parse($nilai)->getTimestamp() : 0;
    }
}