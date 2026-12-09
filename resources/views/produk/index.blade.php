@extends('layouts.app')
@section('judul', 'Daftar Produk')
@section('isi')
<h1>Produk</h1>
<p><a href="{{ route('produk.create') }}">+ Tambah</a></p>
<table>
    <thead><tr><th>kategori</th><th>sku</th><th>nama produk</th><th>jenis ras</th><th>satuan</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr><td>{{ $item->kategori->nama_kategori ?? '-' }}</td><td>{{ $item->sku }}</td><td>{{ $item->nama_produk }}</td><td>{{ $item->jenis_ras }}</td><td>{{ $item->satuan }}</td><td>
            <a href="{{ route('produk.show', $item) }}">Lihat</a> |
            <a href="{{ route('produk.edit', $item) }}">Ubah</a> |
            <form action="{{ route('produk.destroy', $item) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus data ini?')">
                @csrf @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td></tr>
    @empty
        <tr><td colspan="6">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $items->links() }}
@endsection
