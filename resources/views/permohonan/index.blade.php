@extends('layouts.app')
@section('judul', 'Daftar Permohonan')
@section('isi')
<h1>Permohonan</h1>
<p><a href="{{ route('permohonan.create') }}">+ Tambah</a></p>
<table>
    <thead><tr><th>no permohonan</th><th>pengguna</th><th>produk</th><th>jenis</th><th>jumlah</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr><td>{{ $item->no_permohonan }}</td><td>{{ $item->pengguna->nama_lengkap ?? '-' }}</td><td>{{ $item->produk->nama_produk ?? '-' }}</td><td>{{ $item->jenis }}</td><td>{{ $item->jumlah }}</td><td>
            <a href="{{ route('permohonan.show', $item) }}">Lihat</a> |
            <a href="{{ route('permohonan.edit', $item) }}">Ubah</a> |
            <form action="{{ route('permohonan.destroy', $item) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus data ini?')">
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
