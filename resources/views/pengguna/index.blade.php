@extends('layouts.app')
@section('judul', 'Daftar Pengguna')
@section('isi')
<h1>Pengguna</h1>
<p><a href="{{ route('pengguna.create') }}">+ Tambah</a></p>
<table>
    <thead><tr><th>nama lengkap</th><th>no hp</th><th>email</th><th>kota kabupaten</th><th>peran</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr><td>{{ $item->nama_lengkap }}</td><td>{{ $item->no_hp }}</td><td>{{ $item->email }}</td><td>{{ $item->kota_kabupaten }}</td><td>{{ $item->peran }}</td><td>
            <a href="{{ route('pengguna.show', $item) }}">Lihat</a> |
            <a href="{{ route('pengguna.edit', $item) }}">Ubah</a> |
            <form action="{{ route('pengguna.destroy', $item) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus data ini?')">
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
