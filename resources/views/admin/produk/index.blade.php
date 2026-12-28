@extends('layouts.admin')

@section('judul', 'Produk')

@section('isi')
<div class="hd">
    <div>
        <h1 class="t">Data Produk</h1>
        <p>Ternak, hijauan, dan produk olahan yang tampil di katalog.</p>
    </div>
    <div><a class="b b-p" href="{{ route('admin.produk.create') }}">+ Tambah Produk</a></div>
</div>

<div class="card">
    <form method="GET" action="{{ route('admin.produk.index') }}" class="bar">
        <input class="inp" style="max-width:340px" name="cari" value="{{ $cari }}" placeholder="Cari nama atau SKU">
        <button class="b b-p" type="submit">Cari</button>
    </form>

    <div class="tblw">
        <table class="tbl">
            <thead><tr><th>SKU</th><th>Produk</th><th>Kategori</th><th>Cara jual</th><th>Harga</th><th>Stok</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($items as $p)
                    <tr>
                        <td>{{ $p->sku }}</td>
                        <td><b>{{ $p->nama_produk }}</b></td>
                        <td>{{ $p->kategori->nama_kategori }}</td>
                        <td>{{ $p->cara_jual === 'pesan' ? 'Keranjang' : 'Permohonan' }}</td>
                        <td class="nowrap">{{ $p->varianHarga->isEmpty() ? '-' : 'Rp '.number_format((float) $p->varianHarga->min('harga'), 0, ',', '.') }}</td>
                        <td>{{ $p->stok }} {{ $p->satuan }} @if ($p->stok <= 8)<span class="pill wait">Menipis</span>@endif</td>
                        <td><span class="pill {{ $p->status_aktif ? 'ok' : 'mute' }}">{{ $p->status_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="r nowrap">
                            <a class="b b-o b-s" href="{{ route('admin.produk.edit', $p) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.produk.destroy', $p) }}" style="display:inline"
                                  onsubmit="return confirm('Hapus produk ini? Kalau sudah punya riwayat, produk hanya dinonaktifkan.')">
                                @csrf
                                @method('DELETE')
                                <button class="b b-d b-s" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8">Produk tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px">{{ $items->links('partials.halaman') }}</div>
</div>
@endsection